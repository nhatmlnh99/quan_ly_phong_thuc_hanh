<?php
$tieuDe = 'Danh sách thiết bị'; $trang = 'thiet-bi';
require __DIR__ . '/includes/header.php';
require __DIR__ . '/includes/data.php';
$locPhong = (string)($_GET['phong'] ?? '');
$tenPhong = array_column($PHONG, 'ten');
if (!in_array($locPhong, $tenPhong, true)) $locPhong = '';
$ds = array_filter($THIET_BI, fn($t) => $locPhong === '' || $t['phong'] === $locPhong);
?>
<h1>Thiết bị</h1>
<p class="lead">Tình trạng thiết bị trong các phòng thực hành.</p>
<form class="toolbar" method="get">
    <select name="phong" onchange="this.form.submit()" aria-label="Lọc theo phòng">
        <option value="">Tất cả phòng</option>
        <?php foreach ($tenPhong as $t): ?>
            <option value="<?= e($t) ?>" <?= $t === $locPhong ? 'selected' : '' ?>><?= e($t) ?></option>
        <?php endforeach; ?>
    </select>
    <a class="btn btn-sm" href="bao-hong.php">Báo hỏng thiết bị</a>
</form>
<div class="table-wrap"><table>
    <thead><tr><th>Mã</th><th>Tên thiết bị</th><th>Phòng</th><th>Tình trạng</th></tr></thead>
    <tbody>
    <?php foreach ($ds as $t): ?>
        <tr><td><?= e($t['ma']) ?></td><td><?= e($t['ten']) ?></td><td><?= e($t['phong']) ?></td><td><?= badge($t['tinh_trang']) ?></td></tr>
    <?php endforeach; ?>
    <?php if (!$ds): ?><tr><td colspan="4">Không có thiết bị.</td></tr><?php endif; ?>
    </tbody>
</table></div>
<?php require __DIR__ . '/includes/footer.php'; ?>
