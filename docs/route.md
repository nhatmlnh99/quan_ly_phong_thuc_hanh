# Danh sách route dự kiến

Project chưa dùng framework, mỗi route là một file PHP.

| Route | Phương thức | Chức năng | Quyền | Trạng thái |
|---|---|---|---|---|
| `/index.php` | GET | Trang chủ (hiện chuyển đến about) | Tất cả | Có |
| `/about.php` | GET | Giới thiệu nhóm, đề tài | Tất cả | Có |
| `/bao-hong.php` | GET, POST | Form báo hỏng thiết bị | Đã đăng nhập | **Có** |
| `/dang-nhap.php` | GET, POST | Đăng nhập | Tất cả | Dự kiến |
| `/dang-xuat.php` | GET | Đăng xuất | Đã đăng nhập | Dự kiến |
| `/phong.php` | GET | Danh sách phòng | Đã đăng nhập | Dự kiến |
| `/phong-chi-tiet.php?id=` | GET | Chi tiết phòng và thiết bị trong phòng | Đã đăng nhập | Dự kiến |
| `/thiet-bi.php` | GET | Danh sách thiết bị | Đã đăng nhập | Dự kiến |
| `/thiet-bi-them.php` | GET, POST | Thêm, sửa thiết bị | Quản trị | Dự kiến |
| `/dat-lich.php` | GET, POST | Đăng ký lịch sử dụng phòng | Đã đăng nhập | Dự kiến |
| `/quan-tri/duyet-lich.php` | GET, POST | Duyệt lịch đặt | Quản trị | Dự kiến |
| `/quan-tri/bao-hong.php` | GET, POST | Xử lý báo hỏng | Quản trị | Dự kiến |
