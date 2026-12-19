// Perilaku form & tautan di versi statis demo Buku Tamu (dibuat oleh deploy/build_static_demo.py).
(function () {
  // Harus sama dengan static_name() di build_static_demo.py.
  function staticName(page, params) {
    var stem = page.replace(/\.php$/, "");
    var pairs = params
      .filter(function (p) { return p[0]; })
      .sort(function (a, b) { return a[0] < b[0] ? -1 : a[0] > b[0] ? 1 : a[1] < b[1] ? -1 : a[1] > b[1] ? 1 : 0; });
    if (pairs.length) {
      stem += "__" + pairs.map(function (p) { return (p[0] + "-" + p[1]).replace(/[^A-Za-z0-9-]/g, "-"); }).join("_");
    }
    return stem + ".html";
  }

  function notice(text) {
    var box = document.getElementById("demo-notice");
    if (!box) {
      box = document.createElement("div");
      box.id = "demo-notice";
      box.setAttribute("role", "status");
      box.style.cssText =
        "position:fixed;left:50%;bottom:20px;transform:translateX(-50%);z-index:99999;max-width:90vw;" +
        "background:#111827;color:#fff;padding:12px 18px;border-radius:10px;font:14px/1.4 system-ui,sans-serif;" +
        "box-shadow:0 10px 30px rgba(0,0,0,.3);transition:opacity .3s";
      document.body.appendChild(box);
    }
    box.textContent = text;
    box.style.opacity = "1";
    clearTimeout(box._t);
    box._t = setTimeout(function () { box.style.opacity = "0"; }, 3500);
  }

  // Penanda kecil bahwa ini demo.
  var badge = document.createElement("div");
  badge.textContent = "Demo • data contoh, perubahan tidak disimpan";
  badge.style.cssText =
    "position:fixed;right:12px;bottom:12px;z-index:99998;background:rgba(17,24,39,.85);color:#fff;" +
    "padding:6px 10px;border-radius:999px;font:12px system-ui,sans-serif;pointer-events:none";
  document.body.appendChild(badge);

  // Isi otomatis akun demo di halaman login.
  document.querySelectorAll("form[data-demo-login]").forEach(function (form) {
    form.querySelectorAll("input").forEach(function (input) {
      if (/^(user|username)$/.test(input.name)) input.value = "admin";
      if (/^(pwd|password)$/.test(input.name)) input.value = "demo123";
    });
  });

  function handleSubmit(form) {
    if (form.dataset.demoLogin) {
      location.href = form.dataset.demoLogin;
      return;
    }
    if (form.dataset.demoPage) {
      var params = [];
      new FormData(form).forEach(function (v, k) { params.push([k, String(v)]); });
      var target = staticName(form.dataset.demoPage, params);
      fetch(target, { method: "HEAD" }).then(function (r) {
        if (r.ok) location.href = target;
        else notice("Pilihan filter ini tidak tersedia di demo.");
      });
      return;
    }
    notice("Ini demo: data tidak disimpan.");
  }

  document.addEventListener("submit", function (e) {
    e.preventDefault();
    handleSubmit(e.target);
  }, true);
  // Dropdown filter memanggil form.submit(), yang tidak memicu event submit.
  HTMLFormElement.prototype.submit = function () { handleSubmit(this); };

  document.addEventListener("click", function (e) {
    var link = e.target.closest && e.target.closest("[data-demo-blocked]");
    if (link) {
      e.preventDefault();
      notice("Ini demo: menghapus/mengubah data dinonaktifkan.");
    }
  }, true);
})();
