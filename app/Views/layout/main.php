<?= $this->include('partials/navbar'); ?>

<div id="page-loader" style="position:fixed;top:0;left:0;width:100%;height:100%;display:flex;justify-content:center;align-items:center;background:#fff;z-index:9999;">
    <img src="<?= base_url('public/assets/icons/loading.gif'); ?>" alt="Loading">
</div> -->

<?= $this->include('partials/sidebar'); ?>

<!-- Success or Error Alert show -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<?php if (session()->getFlashdata('success')): ?>
<script>
Swal.fire({
    icon: 'success',
    title: 'Success!',
    text: '<?= session()->getFlashdata('success') ?>',
    showConfirmButton: false,
    timer: 2000,
    timerProgressBar: true
});
</script>
<?php endif; ?>

<!-- Dynamic Content -->
<?= $content ?>

<script>
 window.addEventListener('load', function () {
 document.getElementById('page-loader').style.display = 'none';
 });
</script>

<?= $this->include('partials/footer'); ?>