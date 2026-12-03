<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="<?= e($baseUrl) ?>/assets/js/script.js"></script>
<?php
$flash = consumeFlash();
if ($flash):
?>
<script>
Swal.fire({
    icon: <?= json_encode($flash['type']) ?>,
    title: <?= json_encode($flash['message']) ?>,
    confirmButtonColor: '#7b1e2b'
});
</script>
<?php endif; ?>
</body>
</html>
