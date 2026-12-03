document.querySelectorAll('.delete-confirm').forEach(function(link) {
  link.addEventListener('click', function(event) {
    event.preventDefault();
    Swal.fire({title:'Hapus kontestan?',text:link.dataset.name,icon:'warning',showCancelButton:true,confirmButtonText:'Hapus',confirmButtonColor:'#7b1e2b'}).then(function(result){if(result.isConfirmed)window.location.href=link.href;});
  });
});
