<?php
$tieuDe = 'Trang chủ'; $trang = 'index';
require __DIR__ . '/includes/header.php';
require __DIR__ . '/includes/data.php';
$soTrong = count(array_filter($PHONG, fn($p) => $p['trang_thai'] === 'Trống'));
$soHong  = count(array_filter($THIET_BI, fn($t) => in_array($t['tinh_trang'], ['Hỏng', 'Đang sửa'], true)));
$soCho   = count(array_filter($LICH, fn($l) => $l['trang_thai'] === 'Chờ duyệt'));
?>
<section class="hero">
    <h1>Quản lý phòng thực hành và thiết bị</h1>
    <p>Theo dõi phòng, thiết bị, đăng ký lịch sử dụng và báo hỏng tại một nơi.</p>
    <a class="btn" href="dat-lich.php">Đặt lịch phòng</a>
    <a class="btn btn-line" href="bao-hong.php">Báo hỏng thiết bị</a>
</section>

<div class="grid g4">
    <div class="card stat"><div class="num"><?= count($PHONG) ?></div><div class="lbl">Phòng thực hành</div></div>
    <div class="card stat"><div class="num"><?= $soTrong ?></div><div class="lbl">Phòng đang trống</div></div>
    <div class="card stat"><div class="num"><?= $soHong ?></div><div class="lbl">Thiết bị cần xử lý</div></div>
    <div class="card stat"><div class="num"><?= $soCho ?></div><div class="lbl">Lịch chờ duyệt</div></div>
</div>

<h2>Lịch sử dụng sắp tới</h2>
<div class="table-wrap"><table>
    <thead><tr><th>Ngày</th><th>Ca</th><th>Phòng</th><th>Mục đích</th><th>Trạng thái</th></tr></thead>
    <tbody>
    <?php foreach ($LICH as $l): ?>
        <tr><td><?= e($l['ngay']) ?></td><td><?= e($l['ca']) ?></td><td><?= e($l['phong']) ?></td><td><?= e($l['muc_dich']) ?></td><td><?= badge($l['trang_thai']) ?></td></tr>
    <?php endforeach; ?>
    </tbody>
</table></div>
<?php require __DIR__ . '/includes/footer.php'; ?>