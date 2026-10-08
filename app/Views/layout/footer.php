<style>
/* FOOTER */
.footer {
  background: #ffffff;
  color: var(--text-muted);
  padding: 24px 0;
  margin-top: auto;
  margin-left: 280px;
  border-top: 1px solid rgba(0,0,0,0.05);
  transition: 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}

@media (max-width: 991px) {
    .footer {
        margin-left: 0;
    }
}
</style>

<footer class="footer">
  <div class="container-fluid px-4 d-flex justify-content-between align-items-center flex-wrap gap-2 flex-column flex-md-row">
    <div class="mb-2 mb-md-0">
      <p class="mb-0 fw-semibold text-dark">Nurul Iman Alhasanah</p>
      <small>Sistem digital terintegrasi untuk mendukung layanan.</small>
    </div>
    <div class="text-md-end">
      <small>&copy; <?= date('Y') ?> All Rights Reserved.</small>
    </div>
  </div>
</footer>

<script src="<?= base_url('js/bootstrap.bundle.min.js') ?>"></script>

<!-- Global SweetAlert Flashdata -->
<script>
<?php if (session()->getFlashdata('success')): ?>
    Swal.fire({
        icon: 'success',
        title: 'Berhasil!',
        text: '<?= session()->getFlashdata('success') ?>',
        timer: 2500,
        showConfirmButton: false
    });
<?php endif; ?>

<?php if (session()->getFlashdata('error')): ?>
    Swal.fire({
        icon: 'error',
        title: 'Terjadi Kesalahan',
        text: '<?= session()->getFlashdata('error') ?>'
    });
<?php endif; ?>
</script>

    <!-- Universal DOM Pagination -->
    <script src="<?= base_url('js/pagination.js') ?>"></script>
    
    <!-- Universal AJAX Realtime Filter -->
    <script src="<?= base_url('js/realtime-filter.js') ?>"></script>

</body>
</html>

