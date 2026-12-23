# Quy tắc validation

**Nguyên tắc chung**
- Luôn kiểm tra ở server, kể cả khi trình duyệt đã kiểm tra.
- Chuẩn hóa trước (`chuan_hoa()`), kiểm tra sau.
- Giá trị chọn từ danh sách phải nằm trong danh sách cho phép.
- Mã hóa bằng `e()` (`htmlspecialchars`) mỗi khi in dữ liệu ra HTML.
- Form POST đều có mã CSRF.

## Form báo hỏng thiết bị (đã triển khai)
| Trường | Bắt buộc | Quy tắc | Thông báo lỗi |
|---|---|---|---|
| Họ tên | Có | 2-50 ký tự, chỉ chữ cái, khoảng trắng, `. ' -` | Họ tên chỉ gồm chữ cái và khoảng trắng. |
| Mã số | Có | 6-12 ký tự chữ hoặc số, không dấu | Mã số gồm 6 đến 12 chữ hoặc số, không dấu. |
| Email | Có | Đúng định dạng, tối đa 100 ký tự | Email không đúng định dạng. |
| Phòng | Có | Thuộc danh sách phòng | Vui lòng chọn phòng trong danh sách. |
| Tên thiết bị | Có | 2-100 ký tự | Tên thiết bị dài từ 2 đến 100 ký tự. |
| Mức độ | Có | Nhẹ / Trung bình / Nghiêm trọng | Vui lòng chọn mức độ. |
| Mô tả | Có | 10-500 ký tự | Mô tả dài từ 10 đến 500 ký tự. |

## Form đăng nhập (dự kiến)
| Trường | Bắt buộc | Quy tắc |
|---|---|---|
| Tên đăng nhập | Có | 4-30 ký tự, chữ, số, `_` |
| Mật khẩu | Có | 8-64 ký tự |

## Form đặt lịch (dự kiến)
| Trường | Bắt buộc | Quy tắc |
|---|---|---|
| Phòng | Có | Thuộc danh sách phòng |
| Ngày | Có | Đúng định dạng ngày, không ở quá khứ |
| Ca | Có | Sáng / Chiều / Tối |
| Mục đích | Có | 5-200 ký tự |

## Form thêm thiết bị (dự kiến)
| Trường | Bắt buộc | Quy tắc |
|---|---|---|
| Mã thiết bị | Có | 3-20 ký tự chữ hoặc số, không trùng |
| Tên thiết bị | Có | 2-100 ký tự |
| Phòng | Có | Thuộc danh sách phòng |
| Tình trạng | Có | Tốt / Đang sửa / Hỏng |
