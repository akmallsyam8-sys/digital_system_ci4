<?php
$b = $buku ?? [];
$gambar = !empty($b['gambar'])
    ? '/uploads/buku/' . $b['gambar']
    : 'https://via.placeholder.com/300x400?text=Buku';
?>

<div class="modal-header">
    <h5 class="modal-title"><?= esc($b['judul'] ?? '') ?></h5>
    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
</div>

<div class="modal-body">
    <div class="row">
        <div class="col-md-4 text-center">
            <img src="<?= $gambar ?>" class="img-fluid rounded" alt="<?= esc($b['judul'] ?? '') ?>">
        </div>
        <div class="col-md-8">
            <p><strong>Kategori:</strong> <?= esc($b['nama_kategori'] ?? '') ?></p>
            <p><strong>Penulis:</strong> <?= esc($b['penulis'] ?? '') ?></p>
            <p><strong>Tahun:</strong> <?= esc($b['tahun'] ?? '') ?></p>
            <p><strong>Deskripsi:</strong><br>
                <?= nl2br(esc($b['deskripsi'] ?? '')) ?>
            </p>
        </div>
    </div>
</div>

<div class="modal-footer">
    <button class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
</div>
