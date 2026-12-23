# Hệ thống quản lý phòng thực hành và thiết bị

Đồ án của **Nhóm 4**.

## Thành viên và phân công
| Thành viên | Công việc Buổi 3 |
|---|---|
| Đặng Đức Anh | _(điền)_ |
| Nguyễn Hà Khanh | _(điền)_ |
| Nguyễn Vũ Thu Phương | _(điền)_ |
| Đới Nhật Minh | Form báo hỏng và validation (`bao-hong.php`, `includes/validation.php`) |
| Phạm Bùi Anh Đức | _(điền)_ |
| Đỗ Gia Bảo | _(điền)_ |

Gợi ý chia việc: wireframe, quy tắc validation, danh sách route, README, rà soát form, kiểm thử.

## Yêu cầu
- XAMPP (Apache, PHP, MySQL/MariaDB)
- Trình duyệt web

## Cách chạy project trên máy (local)
1. Cài XAMPP.
2. Trên GitHub, bấm **Code → Download ZIP** rồi giải nén.
3. Đổi tên thư mục thành `quan-ly-phong-thuc-hanh` và chép vào `C:\xampp\htdocs\`.
4. Mở XAMPP Control Panel, bấm **Start** ở **Apache** (và **MySQL** khi project có cơ sở dữ liệu).
5. Mở http://localhost/quan-ly-phong-thuc-hanh/

## Cấu trúc thư mục
| Đường dẫn | Nội dung |
|---|---|
| `index.php` | Trang chủ (thống kê, lịch sắp tới) |
| `phong.php`, `thiet-bi.php` | Danh sách phòng, thiết bị (dữ liệu mẫu) |
| `dat-lich.php`, `dang-nhap.php` | Giao diện đặt lịch, đăng nhập (chưa xử lý) |
| `about.php` | Giới thiệu nhóm và đề tài |
| `bao-hong.php` | Form báo hỏng thiết bị (có validation an toàn) |
| `includes/header.php`, `footer.php` | Khung giao diện dùng chung |
| `includes/data.php` | Dữ liệu mẫu, sẽ thay bằng MySQL |
| `includes/validation.php` | Hàm chuẩn hóa, kiểm tra dữ liệu, mã hóa đầu ra |
| `assets/` | CSS, JavaScript, hình ảnh |
| `config/` | Cấu hình kết nối cơ sở dữ liệu |
| `database/` | File SQL |
| `docs/` | Wireframe, quy tắc validation, danh sách route |

## Form đã tích hợp: Báo hỏng thiết bị
Mở http://localhost/quan-ly-phong-thuc-hanh/bao-hong.php
- Kiểm tra dữ liệu phía server cho 7 trường
- Hiện lỗi tại từng trường, giữ lại dữ liệu đã nhập khi có lỗi
- Chuẩn hóa đầu vào, mã hóa đầu ra chống XSS, mã CSRF
- Chưa lưu cơ sở dữ liệu

## Tài liệu thiết kế
- [Wireframe](docs/wireframe.md)
- [Quy tắc validation](docs/validation-rules.md)
- [Route dự kiến](docs/routes.md)

## Trạng thái
Đã xong: giao diện các trang chính, form báo hỏng. Chưa làm: cơ sở dữ liệu, đăng nhập, xử lý đặt lịch.
