<?php
$tieuDe = 'Đặt lịch phòng'; $trang = 'dat-lich';
require __DIR__ . '/includes/header.php';
require __DIR__ . '/includes/data.php';
$daGui = $_SERVER['REQUEST_METHOD'] === 'POST';
?>
<h1 class="tc">Đặt lịch sử dụng phòng</h1>
<p class="lead tc">Chọn phòng, ngày và ca sử dụng.</p>
<?php if ($daGui): ?>
    <div class="thongbao info form-wide">Đây là giao diện mẫu. Chức năng đặt lịch sẽ được làm ở các buổi sau, dữ liệu chưa được lưu.</div>
<?php endif; ?>
<form class="form form-wide form-grid card" method="post" novalidate>
    <div class="f">
        <label for="phong">Phòng</label>
        <select id="phong" name="phong">
            <?php foreach ($PHONG as $p): ?><option><?= e($p['ten']) ?></option><?php endforeach; ?>
        </select>
    </div>
    <div class="f">
        <label for="ngay">Ngày</label>
        <input type="date" id="ngay" name="ngay">
    </div>
    <div class="f">
        <label for="ca">Ca</label>
        <select id="ca" name="ca"><option>Sáng</option><option>Chiều</option><option>Tối</option></select>
    </div>
    <div class="f">
        <label for="muc_dich">Mục đích</label>
        <input type="text" id="muc_dich" name="muc_dich" maxlength="200">
    </div>
    <div class="f full tc"><button class="btn" type="submit">Đăng ký</button></div>
</form>

<h2 class="compact">Lịch đã đăng ký</h2>
<div class="table-wrap form-wide wide-table"><table>
    <thead><tr><th>Ngày</th><th>Ca</th><th>Phòng</th><th>Mục đích</th><th>Trạng thái</th></tr></thead>
    <tbody>
    <?php foreach ($LICH as $l): ?>
        <tr><td><?= e($l['ngay']) ?></td><td><?= e($l['ca']) ?></td><td><?= e($l['phong']) ?></td><td><?= e($l['muc_dich']) ?></td><td><?= badge($l['trang_thai']) ?></td></tr>
    <?php endforeach; ?>
    </tbody>
</table></div>
<?php require __DIR__ . '/includes/footer.php'; ?>
