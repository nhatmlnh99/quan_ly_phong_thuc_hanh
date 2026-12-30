# Kiểm thử script cơ sở dữ liệu

Đã chạy `schema.sql` rồi `seed.sql` trên MariaDB 10.11, không có lỗi. Số dòng dữ liệu mẫu: nguoi_dung 8, phong 4, loai_thiet_bi 4, thiet_bi 8, lich_dat_phong 4, bao_hong 5.

## Kiểm thử ràng buộc
| # | Thao tác | Kết quả mong đợi | Kết quả |
|---|---|---|---|
| 1 | Thêm lịch trùng phòng, ngày, ca | Bị từ chối (UNIQUE `uq_lich_phong_ngay_ca`) | Đạt |
| 2 | Thêm thiết bị vào phòng không tồn tại (`phong_id = 99`) | Bị từ chối (foreign key) | Đạt |
| 3 | Thêm người dùng trùng `ten_dang_nhap` | Bị từ chối (UNIQUE) | Đạt |
| 4 | Thêm phòng có `suc_chua = 0` | Bị từ chối (CHECK) | Đạt |
| 5 | Xóa phòng đang có thiết bị | Bị từ chối (foreign key) | Đạt |
| 6 | Hai người dùng cùng để trống `ma_so` | Được phép (UNIQUE cho phép nhiều NULL) | Đạt |

## Kiểm thử tiếng Việt
Dữ liệu như "Đặng Đức Anh", "Máy đo dao động ký", "Phòng mạng máy tính" được lưu và truy vấn đúng dấu. Câu `LIKE '%Máy tính%'` tìm đúng kết quả.
