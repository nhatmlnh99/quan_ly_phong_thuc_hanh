<?php
$tieuDe = 'Đăng nhập'; $trang = 'dang-nhap';
require __DIR__ . '/includes/header.php';
$daGui = $_SERVER['REQUEST_METHOD'] === 'POST';
?>
<div class="center-box">
    <h1>Đăng nhập</h1>
    <p class="lead">Dành cho sinh viên, giảng viên và quản trị viên.</p>
    <?php if ($daGui): ?>
        <div class="thongbao info">Đây là giao diện mẫu, chức năng đăng nhập sẽ làm sau khi có cơ sở dữ liệu.</div>
    <?php endif; ?>
    <form class="form card" method="post" novalidate>
        <label for="tk">Tên đăng nhập</label>
        <input type="text" id="tk" name="tk" maxlength="30" autocomplete="username">
        <label for="mk">Mật khẩu</label>
        <input type="password" id="mk" name="mk" maxlength="64" autocomplete="current-password">
        <button class="btn" type="submit" style="width:100%">Đăng nhập</button>
    </form>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
