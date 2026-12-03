document.querySelectorAll('.vote-button').forEach(function(button) {
  button.addEventListener('click', function() {
    const form = button.closest('form');
    Swal.fire({
      title: 'Konfirmasi Pilihan',
      text: 'Pilih ' + button.dataset.name + '? Suara tidak dapat diubah.',
      icon: 'warning',
      showCancelButton: true,
      confirmButtonText: 'Ya, Pilih',
      cancelButtonText: 'Batal',
      confirmButtonColor: '#7b1e2b'
    }).then(function(result) {
      if (result.isConfirmed) form.submit();
    });
  });
});
