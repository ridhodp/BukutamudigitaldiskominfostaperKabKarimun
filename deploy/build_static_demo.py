"""
Merekam aplikasi Buku Tamu (yang sedang berjalan lokal dengan data demo) menjadi situs statis
untuk Live Preview di hosting statis seperti Vercel.

Cara pakai:
  1. Jalankan aplikasi dengan database demo (deploy/reset_demo.php), mis.
     DB_HOST=127.0.0.1 DB_USER=root DB_NAME=bukutamu_demo FORCE_HTTPS=0 php -S 127.0.0.1:8092
  2. python deploy/build_static_demo.py http://127.0.0.1:8092 dist/static-demo

Butuh: pip install playwright beautifulsoup4 (Playwright memakai Microsoft Edge yang terpasang).
"""
import re
import shutil
import sys
from collections import deque
from pathlib import Path
from urllib.parse import parse_qsl, urlencode, urljoin, urlparse

from bs4 import BeautifulSoup
from playwright.sync_api import sync_playwright

BASE = sys.argv[1].rstrip("/") + "/"
OUT = Path(sys.argv[2])
HERE = Path(__file__).parent
MAX_PAGES = 800

# Dropdown periode laporan berisi semua minggu/bulan sampai beberapa tahun ke depan.
# Yang direkam hanya periode yang berisi data demo (bulan Jun-Nov 2025, minggu Okt-Nov 2025); pilihan lain memunculkan pesan.
ALLOWED_PERIODS = {
    "minggu": {f"2025-{w:02d}" for w in range(40, 47)},
    "bulan": {f"2025-{m:02d}" for m in range(6, 12)},
    "tahun": {"2025"},
}

# Menu dan tab laporan menuju periode yang ada datanya, bukan periode berjalan yang kosong di demo.
REPORT_LINKS = {
    f"data_laporan.php{q}": f"data_laporan.php?type={t}&{t}={v}&bidang="
    for q, t, v in (
        ("", "bulan", "2025-10"),
        ("?type=minggu", "minggu", "2025-41"),
        ("?type=bulan", "bulan", "2025-10"),
        ("?type=tahun", "tahun", "2025"),
    )
}

# Tautan yang mengubah data atau mengakhiri sesi: tidak pernah dibuka saat merekam.
SKIP = re.compile(r"(logout|hapus|cek_|proses_|toggle=|delete|register)", re.I)
# Halaman tujuan setelah login (form login di versi statis langsung menuju ke sini).
LOGIN_TARGETS = {"cek_login.php": "dashboard.php", "cek_admin_website.php": "admin_website_dashboard.php"}
LOGOUT_TARGETS = {"logout.php": "login.php", "admin_website_logout.php": "admin_website_login.php"}


def static_name(path: str, query: str = "") -> str:
    """dashboard.php?type=bulan&bulan=2025-10 -> dashboard__bulan-2025-10_type-bulan.html (sama dengan static-demo.js)."""
    path = path.lstrip("/") or "index.php"
    if not path.endswith(".php"):
        return path
    stem = path[:-4]
    params = sorted((k, v) for k, v in parse_qsl(query, keep_blank_values=True))
    if params:
        stem += "__" + "_".join(re.sub(r"[^A-Za-z0-9-]", "-", f"{k}-{v}") for k, v in params)
    return stem + (".pdf" if "generate_pdf" in dict(params) else ".html")


def local(url: str):
    """Mengembalikan (path, query) bila url ada di aplikasi ini, selain itu None."""
    full = urljoin(BASE, url)
    if not full.startswith(BASE):
        return None
    u = urlparse(full)
    return u.path, u.query


def main():
    if OUT.exists():
        shutil.rmtree(OUT)
    OUT.mkdir(parents=True)

    with sync_playwright() as p:
        browser = p.chromium.launch(channel="msedge")
        # Halaman login dialihkan ke dashboard bila sudah login, jadi direkam dengan sesi terpisah.
        anon = browser.new_context().request
        ctx = browser.new_context()
        page = ctx.new_page()
        # Login ke aplikasi buku tamu dan panel admin website dalam satu sesi.
        page.goto(BASE + "login.php")
        page.fill("[name=user]", "admin")
        page.fill("[name=pwd]", "demo123")
        page.keyboard.press("Enter")
        page.wait_for_load_state("networkidle")
        page.goto(BASE + "admin_website_login.php")
        page.fill("[name=username]", "admin")
        page.fill("[name=password]", "demo123")
        page.keyboard.press("Enter")
        page.wait_for_load_state("networkidle")
        api = ctx.request

        seen_pages, assets = set(), set()
        queue = deque(["index.php", "login.php", "admin_website_login.php", "dashboard.php", "data_laporan.php", "admin_website_dashboard.php"])

        def enqueue(url):
            loc = local(url)
            if not loc or SKIP.search(url):
                return None
            path, query = loc
            if path.endswith(".php"):
                key = path + ("?" + query if query else "")
                if key not in seen_pages and len(seen_pages) < MAX_PAGES:
                    seen_pages.add(key)
                    queue.append(key.lstrip("/"))
            elif path not in ("/", ""):
                assets.add(path)
            return static_name(path, query)

        for start in list(queue):
            seen_pages.add("/" + start)

        while queue:
            url = queue.popleft()
            path, query = local(url)
            client = anon if path.strip("/") in ("login.php", "admin_website_login.php") else api
            resp = client.get(BASE + url.lstrip("/"), max_redirects=0)
            if resp.status in (301, 302):
                continue
            ctype = resp.headers.get("content-type", "")
            name = static_name(path, query)
            if "pdf" in ctype:
                (OUT / name).write_bytes(resp.body())
                continue
            soup = BeautifulSoup(resp.text(), "html.parser")

            for tag, attr in (("a", "href"), ("link", "href"), ("script", "src"), ("img", "src"), ("source", "src")):
                for el in soup.find_all(tag):
                    val = el.get(attr)
                    if not val or val.startswith(("#", "mailto:", "tel:", "javascript:", "data:")):
                        continue
                    bare = urlparse(val).path.split("/")[-1]
                    if bare in LOGOUT_TARGETS:
                        el[attr] = static_name(LOGOUT_TARGETS[bare])
                        continue
                    if SKIP.search(val) and local(val):
                        el[attr] = "#"
                        el["data-demo-blocked"] = "1"
                        continue
                    new = enqueue(REPORT_LINKS.get(val, val))
                    if new:
                        el[attr] = new

            for el in soup.find_all(onclick=True):
                el["onclick"] = re.sub(
                    r"'([\w-]+\.php(?:\?[^']*)?)'",
                    lambda m: "'" + (enqueue(m.group(1)) or "#") + "'",
                    el["onclick"],
                )

            for form in soup.find_all("form"):
                method = (form.get("method") or "get").lower()
                action = form.get("action") or path
                bare = urlparse(action).path.split("/")[-1]
                if bare in LOGIN_TARGETS:
                    form["data-demo-login"] = static_name(LOGIN_TARGETS[bare])
                elif method == "get":
                    form["data-demo-page"] = urlparse(urljoin(BASE + path.lstrip("/"), action)).path.lstrip("/")
                    # Rekam semua pilihan dropdown filter agar bisa dibuka di versi statis.
                    fields = {i.get("name"): i.get("value", "") for i in form.find_all("input") if i.get("name")}
                    for sel in form.find_all("select"):
                        cur = sel.find("option", selected=True) or sel.find("option")
                        if sel.get("name") and cur:
                            fields[sel["name"]] = cur.get("value", cur.text)
                    for sel in form.find_all("select"):
                        for opt in sel.find_all("option"):
                            value = opt.get("value", opt.text)
                            if sel["name"] in ALLOWED_PERIODS and value not in ALLOWED_PERIODS[sel["name"]]:
                                continue
                            combo = dict(fields, **{sel["name"]: value})
                            enqueue(form["data-demo-page"] + "?" + urlencode(combo))
                form["action"] = "#"

            for el in soup.find_all(style=True):
                for u in re.findall(r"url\(['\"]?([^'\")]+)", el["style"]):
                    enqueue(u)

            body = soup.body or soup
            script = soup.new_tag("script", src="static-demo.js")
            body.append(script)
            (OUT / name).parent.mkdir(parents=True, exist_ok=True)
            (OUT / name).write_text(str(soup), encoding="utf-8")
            print("page", name)

        for asset in sorted(assets):
            resp = api.get(BASE + asset.lstrip("/"))
            if resp.ok:
                target = OUT / asset.lstrip("/")
                target.parent.mkdir(parents=True, exist_ok=True)
                target.write_bytes(resp.body())
        browser.close()

    shutil.copy(HERE / "static-demo.js", OUT / "static-demo.js")
    (OUT / "404.html").write_text(
        '<!doctype html><meta charset="utf-8"><title>Demo</title><body style="font-family:sans-serif;padding:3rem;text-align:center">'
        "<h1>Halaman ini tidak tersedia di demo</h1><p>Demo ini versi statis dengan data contoh.</p>"
        '<p><a href="dashboard.html">Kembali ke dashboard</a></p></body>',
        encoding="utf-8",
    )
    print(f"{len(seen_pages)} halaman, {len(assets)} aset -> {OUT}")
    if len(seen_pages) >= MAX_PAGES:
        sys.exit("Batas MAX_PAGES tercapai: sebagian halaman mungkin tidak terekam.")


if __name__ == "__main__":
    main()
