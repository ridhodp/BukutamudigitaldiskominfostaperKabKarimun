<?php
// Penutup partials/app_atas.php. Skrip khusus halaman ditulis setelah include file ini.
if (!isset($judul_halaman)) {
    exit;
}
?>
        </main>
    </div>

    <?php if ($pakai_tabel): ?>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <?php endif; ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <?php if ($pakai_tabel): ?>
    <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap5.min.js"></script>
    <script src="js/tabel.js"></script>
    <?php endif; ?>
