# Hệ thống quản lý phòng thực hành và thiết bị

Đồ án của **Nhóm 4**.

## Thành viên và phân công
| Thành viên | Công việc Buổi 3 | File phụ trách |
|---|---|---|
| Đặng Đức Anh | Rà soát và thống nhất các form chính của hệ thống (đăng nhập, đặt lịch, thêm thiết bị, báo hỏng) | `docs/wireframe.md` |
| Nguyễn Hà Khanh | Hoàn thiện wireframe cho các màn hình/form quan trọng | `docs/wireframe.md` (mục 1-3) |
| Nguyễn Vũ Thu Phương | Xác định quy tắc validation cho từng trường dữ liệu và các quy tắc nghiệp vụ liên quan | `docs/validation-rules.md` |
| Đỗ Gia Bảo | Tích hợp form báo hỏng có validation an toàn vào project | `bao-hong.php`, `includes/validation.php` |
| Phạm Bùi Anh Đức | Xác định danh sách route dự kiến cho các chức năng chính | `docs/routes.md` |
| Đới Nhật Minh | Cập nhật README (form, validation, route, phân công) và kiểm thử form với dữ liệu đúng, thiếu, sai định dạng, HTML/JavaScript | `README.md`, `docs/kiem-thu.md` |

## Yêu cầu
- XAMPP (Apache, PHP, MySQL/MariaDB)
- Trình duyệt web

## Chạy project trên máy (local)
Mở http://localhost/quan-ly-phong-thuc-hanh/

## Cấu trúc thư mục
| Đường dẫn | Nội dung |
|---|---|
| `index.php` | Trang chủ (hiện chuyển đến trang giới thiệu) |
| `about.php` | Giới thiệu nhóm và đề tài |
| `bao-hong.php` | Form báo hỏng thiết bị (có validation an toàn) |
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
Đã xong: cấu trúc, trang giới thiệu, form báo hỏng. Chưa làm: cơ sở dữ liệu, đăng nhập, các chức năng còn lại.
