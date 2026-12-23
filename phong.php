<?php
$tieuDe = 'Danh sách phòng'; $trang = 'phong';
require __DIR__ . '/includes/header.php';
require __DIR__ . '/includes/data.php';
?>
<h1>Phòng thực hành</h1>
<p class="lead">Danh sách phòng và trạng thái hiện tại.</p>
<div class="grid g2">
<?php foreach ($PHONG as $p): ?>
    <div class="card room">
        <h3><?= e($p['ten']) ?></h3>
        <div class="meta"><?= e($p['mo_ta']) ?> · Sức chứa <?= (int)$p['suc_chua'] ?> chỗ</div>
        <?= badge($p['trang_thai']) ?>
        <?php if ($p['trang_thai'] === 'Trống'): ?>
            <a class="btn btn-sm btn-line" style="float:right" href="dat-lich.php">Đặt lịch</a>
        <?php endif; ?>
    </div>
<?php endforeach; ?>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
