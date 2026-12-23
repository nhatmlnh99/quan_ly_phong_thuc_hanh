<?php
$tieuDe = 'Giới thiệu'; $trang = 'about';
require __DIR__ . '/includes/header.php';
$nhom = 'Nhóm 4';
$deTai = 'Hệ thống quản lý phòng thực hành và thiết bị';
$thanhVien = ['Đặng Đức Anh', 'Nguyễn Hà Khanh', 'Nguyễn Vũ Thu Phương', 'Đới Nhật Minh', 'Phạm Bùi Anh Đức', 'Đỗ Gia Bảo'];
$chucNang = [
    'Quản lý danh sách phòng thực hành',
    'Quản lý thiết bị trong từng phòng',
    'Đăng ký lịch sử dụng phòng',
    'Báo hỏng và theo dõi sửa chữa thiết bị',
    'Đăng nhập và phân quyền người dùng',
];
?>
<h1>Giới thiệu <?= e($nhom) ?></h1>
<p class="lead"><strong>Đề tài dự kiến:</strong> <?= e($deTai) ?></p>
<div class="grid g2">
    <div class="card">
        <h2 style="margin-top:0">Thành viên</h2>
        <ol class="members"><?php foreach ($thanhVien as $tv): ?><li><?= e($tv) ?></li><?php endforeach; ?></ol>
    </div>
    <div class="card">
        <h2 style="margin-top:0">Chức năng dự kiến</h2>
        <ul class="members"><?php foreach ($chucNang as $cn): ?><li><?= e($cn) ?></li><?php endforeach; ?></ul>
    </div>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
