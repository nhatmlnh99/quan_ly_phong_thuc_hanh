# Thiết kế cơ sở dữ liệu

Tên database: `quan_ly_phong_thuc_hanh` (utf8mb4, hỗ trợ tiếng Việt). Sơ đồ ERD: [erd.png](erd.png), mã nguồn [erd.mmd](erd.mmd).

## Danh sách bảng và field tối thiểu
| Bảng | Field | Ràng buộc |
|---|---|---|
| **nguoi_dung** | id, ten_dang_nhap, mat_khau_hash, ho_ten, email, ma_so, vai_tro, ngay_tao | PK `id`; UNIQUE `ten_dang_nhap`, `email`, `ma_so` |
| **phong** | id, ma_phong, ten_phong, suc_chua, mo_ta, trang_thai | PK `id`; UNIQUE `ma_phong`; CHECK `suc_chua > 0` |
| **loai_thiet_bi** | id, ten_loai | PK `id`; UNIQUE `ten_loai` |
| **thiet_bi** | id, ma_thiet_bi, ten_thiet_bi, loai_id, phong_id, tinh_trang | PK `id`; UNIQUE `ma_thiet_bi`; FK `loai_id`, `phong_id` |
| **lich_dat_phong** | id, phong_id, nguoi_dung_id, ngay, ca, muc_dich, trang_thai, ngay_tao | PK `id`; FK `phong_id`, `nguoi_dung_id`; UNIQUE (`phong_id`, `ngay`, `ca`) |
| **bao_hong** | id, thiet_bi_id, nguoi_bao_id, muc_do, mo_ta, trang_thai, ngay_bao, ngay_xong | PK `id`; FK `thiet_bi_id`, `nguoi_bao_id` |

## Quan hệ
| Quan hệ | Ý nghĩa |
|---|---|
| phong 1 - N thiet_bi | Một phòng chứa nhiều thiết bị |
| loai_thiet_bi 1 - N thiet_bi | Một loại có nhiều thiết bị |
| phong 1 - N lich_dat_phong | Một phòng có nhiều lịch đặt |
| nguoi_dung 1 - N lich_dat_phong | Một người đặt nhiều lịch |
| thiet_bi 1 - N bao_hong | Một thiết bị có thể bị báo hỏng nhiều lần |
| nguoi_dung 1 - N bao_hong | Một người gửi nhiều báo cáo |

## Quy ước
- Tên bảng, tên cột viết thường, không dấu, nối bằng `_`.
- Mật khẩu chỉ lưu dạng băm (`password_hash` của PHP), không lưu mật khẩu thật.
- Trạng thái dùng `ENUM` để chỉ nhận giá trị cho phép.
- Khóa ngoại không dùng `ON DELETE CASCADE`: muốn xóa phòng hay thiết bị đang có dữ liệu liên quan thì MySQL từ chối, tránh mất lịch sử.
- `lich_dat_phong` có `UNIQUE (phong_id, ngay, ca)` nên một phòng chỉ có một lịch trong mỗi ca. Lịch bị từ chối vẫn chiếm ca đó, muốn đặt lại phải xóa hoặc sửa bản ghi cũ.
- Form `bao-hong.php` hiện nhận họ tên, mã số, email. Khi nối CSDL, người dùng phải đăng nhập để lấy `nguoi_bao_id`.
