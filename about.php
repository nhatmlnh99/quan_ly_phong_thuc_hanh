<?php
$nhom = "Nhóm 4";
$deTai = "Hệ thống quản lý phòng thực hành và thiết bị";
$thanhVien = [
    "Đặng Đức Anh",
    "Nguyễn Hà Khanh",
    "Nguyễn Vũ Thu Phương",
    "Đới Nhật Minh",
    "Phạm Bùi Anh Đức",
    "Đỗ Gia Bảo",
];
$chucNang = [
    "Quản lý danh sách phòng thực hành",
    "Quản lý thiết bị trong từng phòng",
    "Đăng ký lịch sử dụng phòng",
    "Báo hỏng và theo dõi sửa chữa thiết bị",
    "Đăng nhập và phân quyền người dùng",
];
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Giới thiệu - <?= htmlspecialchars($nhom) ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <h1><?= htmlspecialchars($nhom) ?></h1>
    <p><strong>Đề tài dự kiến:</strong> <?= htmlspecialchars($deTai) ?></p>

    <h2>Thành viên</h2>
    <ol>
        <?php foreach ($thanhVien as $tv): ?>
            <li><?= htmlspecialchars($tv) ?></li>
        <?php endforeach; ?>
    </ol>

    <h2>Chức năng dự kiến</h2>
    <ul>
        <?php foreach ($chucNang as $cn): ?>
            <li><?= htmlspecialchars($cn) ?></li>
        <?php endforeach; ?>
    </ul>
</body>
</html>
