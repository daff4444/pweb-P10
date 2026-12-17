// Contoh sederhana: konfirmasi hapus pakai SweetAlert
function confirmDelete(url) {
    Swal.fire({
        title: 'Yakin hapus data?',
        text: 'Data tidak bisa dikembalikan!',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonText: 'Batal',
        confirmButtonText: 'Hapus'
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = url;
        }
    });
}