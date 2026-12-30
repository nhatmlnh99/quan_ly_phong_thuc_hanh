## Cơ sở dữ liệu
Database `quan_ly_phong_thuc_hanh` gồm **6 bảng**: `nguoi_dung`, `phong`, `loai_thiet_bi`, `thiet_bi`, `lich_dat_phong`, `bao_hong`.

![Sơ đồ ERD](docs/erd.png)

- Chi tiết bảng, field, quan hệ: [docs/csdl.md](docs/csdl.md)
- Kết quả kiểm thử script: [docs/kiem-thu-csdl.md](docs/kiem-thu-csdl.md)
- Mã nguồn sơ đồ: [docs/erd.mmd](docs/erd.mmd)

### Hướng dẫn chạy script
**Cách 1: phpMyAdmin**
1. Bật **Apache** và **MySQL** trong XAMPP, mở http://localhost/phpmyadmin
2. Chọn tab **Import**, chọn file `database/schema.sql`, bấm **Import**.
3. Làm tương tự với `database/seed.sql`.

**Cách 2: dòng lệnh**
```
C:\xampp\mysql\bin\mysql.exe -u root --default-character-set=utf8mb4 < database\schema.sql
C:\xampp\mysql\bin\mysql.exe -u root --default-character-set=utf8mb4 < database\seed.sql
```
Phải chạy `schema.sql` **trước**. File này tự xóa và tạo lại database, nên dữ liệu cũ sẽ mất.

Tài khoản mẫu: `admin`, `gv_hung`, `nhat_minh`... mật khẩu chung `Matkhau@123`.

## Phân công Buổi 4
| Thành viên | Công việc | File phụ trách |
|---|---|---|
| Đặng Đức Anh | Chốt ERD nhóm | `docs/erd.mmd`, `docs/erd.png` |
| Nguyễn Hà Khanh | Tạo dữ liệu mẫu | `database/seed.sql` |
| Nguyễn Vũ Thu Phương | Chốt danh sách bảng/field tối thiểu | `docs/csdl.md` |
| Đới Nhật Minh | Tạo schema: khóa chính, foreign key, UNIQUE cần thiết | `database/schema.sql` |
| Phạm Bùi Anh Đức | Chạy thử script và ghi kết quả kiểm thử | `docs/kiem-thu-csdl.md` |
| Đỗ Gia Bảo | Cập nhật README: mô tả CSDL, ảnh ERD, hướng chạy script | `README.md` |
