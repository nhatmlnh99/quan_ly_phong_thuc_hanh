<?php
session_start();
require __DIR__ . '/includes/validation.php';
require __DIR__ . '/includes/data.php';

$dsPhong = array_column($PHONG, 'ten');
$dsMucDo = ['Nhẹ', 'Trung bình', 'Nghiêm trọng'];

if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));

$data = ['ho_ten'=>'','ma_so'=>'','email'=>'','phong'=>'','thiet_bi'=>'','muc_do'=>'','mo_ta'=>''];
$err = [];
$thanhCong = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!hash_equals($_SESSION['csrf'], (string)($_POST['csrf'] ?? ''))) {
        http_response_code(403);
        exit('Phiên làm việc không hợp lệ. Vui lòng tải lại trang.');
    }
    [$data, $err] = kiem_tra_bao_hong($_POST, $dsPhong, $dsMucDo);
    if (!$err) {
        $thanhCong = true; // Chưa lưu CSDL theo yêu cầu bài tập
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
}
function loi(array $err, string $k): string {
    return isset($err[$k]) ? '<span class="loi">' . e($err[$k]) . '</span>' : '';
}
$nhan = ['ho_ten'=>'Họ tên','ma_so'=>'Mã số','email'=>'Email','phong'=>'Phòng','thiet_bi'=>'Thiết bị','muc_do'=>'Mức độ','mo_ta'=>'Mô tả'];
$giu = $thanhCong ? array_map(fn() => '', $data) : $data; // làm trống form sau khi gửi thành công

$tieuDe = 'Báo hỏng thiết bị'; $trang = 'bao-hong';
require __DIR__ . '/includes/header.php';
?>
<h1 class="tc">Báo hỏng thiết bị</h1>
<p class="lead tc">Mục có dấu * là bắt buộc.</p>

<?php if ($thanhCong): ?>
<div class="thongbao ok form-wide">
    <strong>Đã ghi nhận báo cáo</strong> (chưa lưu cơ sở dữ liệu).
    <ul><?php foreach ($data as $k => $v): ?><li><?= e($nhan[$k]) ?>: <?= nl2br(e($v)) ?></li><?php endforeach; ?></ul>
</div>
<?php endif; ?>

<form class="form form-wide form-grid card" method="post" action="" novalidate>
  <input type="hidden" name="csrf" value="<?= e($_SESSION['csrf']) ?>">

  <div class="f">
    <label for="ho_ten">Họ tên *</label>
    <input type="text" id="ho_ten" name="ho_ten" maxlength="50" value="<?= e($giu['ho_ten']) ?>">
    <?= loi($err, 'ho_ten') ?>
  </div>

  <div class="f">
    <label for="ma_so">Mã số sinh viên *</label>
    <input type="text" id="ma_so" name="ma_so" maxlength="12" value="<?= e($giu['ma_so']) ?>">
    <?= loi($err, 'ma_so') ?>
  </div>

  <div class="f">
    <label for="email">Email *</label>
    <input type="email" id="email" name="email" maxlength="100" value="<?= e($giu['email']) ?>">
    <?= loi($err, 'email') ?>
  </div>

  <div class="f">
    <label for="phong">Phòng *</label>
    <select id="phong" name="phong">
      <option value="">-- Chọn phòng --</option>
      <?php foreach ($dsPhong as $p): ?>
        <option value="<?= e($p) ?>" <?= $giu['phong'] === $p ? 'selected' : '' ?>><?= e($p) ?></option>
      <?php endforeach; ?>
    </select>
    <?= loi($err, 'phong') ?>
  </div>

  <div class="f">
    <label for="thiet_bi">Tên thiết bị *</label>
    <input type="text" id="thiet_bi" name="thiet_bi" maxlength="100" value="<?= e($giu['thiet_bi']) ?>">
    <?= loi($err, 'thiet_bi') ?>
  </div>

  <div class="f">
    <label>Mức độ *</label>
    <div class="radios">
      <?php foreach ($dsMucDo as $m): ?>
        <label class="opt"><input type="radio" name="muc_do" value="<?= e($m) ?>" <?= $giu['muc_do'] === $m ? 'checked' : '' ?>> <?= e($m) ?></label>
      <?php endforeach; ?>
    </div>
    <?= loi($err, 'muc_do') ?>
  </div>

  <div class="f full">
    <label for="mo_ta">Mô tả sự cố *</label>
    <textarea id="mo_ta" name="mo_ta" rows="3" maxlength="500"><?= e($giu['mo_ta']) ?></textarea>
    <?= loi($err, 'mo_ta') ?>
  </div>

  <div class="f full tc">
    <button class="btn" type="submit">Gửi báo cáo</button>
  </div>
</form>
<?php require __DIR__ . '/includes/footer.php'; ?>
