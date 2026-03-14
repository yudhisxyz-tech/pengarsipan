// Konfirmasi sebelum hapus arsip
function konfirmasiHapus() {
    return confirm("Apakah Anda yakin ingin menghapus arsip ini?");
}

// Notifikasi setelah data berhasil disimpan
function berhasilTambah() {
    alert("Arsip berhasil ditambahkan!");
}

// Notifikasi setelah data diedit
function berhasilEdit() {
    alert("Arsip berhasil diperbarui!");
}

// Validasi form sederhana
function validasiForm() {
    var judul = document.getElementById("judul").value;

    if (judul == "") {
        alert("Judul arsip tidak boleh kosong!");
        return false;
    }

    return true;
}
