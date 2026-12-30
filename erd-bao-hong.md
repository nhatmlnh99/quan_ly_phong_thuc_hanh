# ERD chức năng báo hỏng thiết bị

```mermaid
erDiagram
    nguoi_dung ||--o{ bao_hong : gui
    phong ||--o{ thiet_bi : chua
    thiet_bi ||--o{ bao_hong : bi_bao
    nguoi_dung {
        int id PK
        varchar ma_so UK
        varchar ho_ten
        varchar email UK
    }
    phong {
        int id PK
        varchar ma_phong UK
        varchar ten_phong
    }
    thiet_bi {
        int id PK
        varchar ma_thiet_bi UK
        varchar ten_thiet_bi
        int phong_id FK
    }
    bao_hong {
        int id PK
        int nguoi_dung_id FK
        int thiet_bi_id FK
        enum muc_do
        varchar mo_ta
        enum trang_thai
        datetime ngay_bao
    }
```
