// Tabel data dengan pencarian dan halaman, teks berbahasa Indonesia.
$(function () {
    $('#dataTable').DataTable({
        autoWidth: false,
        language: {
            search: '',
            searchPlaceholder: 'Cari...',
            lengthMenu: 'Tampilkan _MENU_',
            info: '_START_-_END_ dari _TOTAL_ data',
            infoEmpty: 'Tidak ada data',
            infoFiltered: '(disaring dari _MAX_)',
            zeroRecords: 'Data tidak ditemukan',
            emptyTable: 'Belum ada data',
            paginate: { previous: 'Sebelumnya', next: 'Berikutnya' }
        }
    });
});
