# Hệ thống quản lý phòng thực hành và thiết bị

Đồ án của **Nhóm 4**.

## Thành viên và phân công
| Thành viên | Công việc Buổi 3 | File phụ trách |
|---|---|---|
| Đặng Đức Anh | Rà soát và thống nhất giao diện trang chủ, liên kết đến các form chính của hệ thống | `index.php` |
| Nguyễn Hà Khanh | Hoàn thiện giao diện (wireframe) màn hình danh sách phòng và thiết bị | `phong.php`, `thiet-bi.php` |
| Nguyễn Vũ Thu Phương | Xác định quy tắc validation và nghiệp vụ cho form đặt lịch (ngày, ca, mục đích, không đặt ngày quá khứ) | `dat-lich.php` |
| Đới Nhật Minh | Tích hợp form báo hỏng có validation an toàn (chuẩn hóa, mã hóa chống XSS, CSRF) | `bao-hong.php`, `includes/validation.php` |
| Phạm Bùi Anh Đức | Xác định danh sách route dự kiến và quy tắc validation cho form đăng nhập | `dang-nhap.php`, `docs/routes.md` |
| Đỗ Gia Bảo | Cập nhật README (form, validation, route, phân công) và hoàn thiện trang giới thiệu nhóm | `README.md`, `about.php` |

## Yêu cầu
- XAMPP (Apache, PHP, MySQL/MariaDB)
- Trình duyệt web

## Cách chạy project trên máy (local)
1. Mở http://localhost/quan-ly-phong-thuc-hanh/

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
