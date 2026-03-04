# 🏆 MLM Bonus Distribution System

Hệ thống quản lý tính thưởng dông chia 1% cho mạng lưới phân phối Multi-Level Marketing (MLM) của công ty BIVACO.

## 📋 Mô Tả Dự Án

Dự án này cung cấp một giải pháp hoàn chỉnh để:
- Quản lý cấu trúc phân phối (Hierarchical NPP Network)
- Theo dõi doanh số cá nhân và cầu trúc nhánh
- Tự động tính toán thưởng dông chia dựa trên tiêu chí cụ thể
- Lưu lịch sử thưởng và báo cáo phân phối

## 🎯 Tiêu Chí Đủ Điều Kiện Nhận Thưởng

### 1. Doanh Số Cá Nhân
- **Yêu cầu:** Doanh số cá nhân >= 5,000,000 VNĐ/tháng
- **Tính chất:** Phải duy trì trong 3 tháng liên tiếp (T, T-1, T-2)

### 2. Cấu Trúc Nhánh
- **Yêu cầu:** Tối thiểu 2 nhánh, mỗi nhánh có doanh số >= 250,000,000 VNĐ/tháng
- **Tính chất:** Phải duy trì trong 3 tháng liên tiếp (T, T-1, T-2)

### 3. Công Thức Tính Thưởng
```
Quỹ Thưởng (Tháng T) = 1% × Tổng Doanh Số Toàn Hệ Thống (Tháng T)
Thưởng/NPP = Quỹ Thưởng ÷ Số NPP Đủ Điều Kiện
```

## 🛠️ Cấu Trúc Dự Án

```
app/
├── Http/Controllers/
│   ├── UserController.php       # Quản lý distributors (NPP)
│   ├── OrderController.php      # Quản lý orders
│   └── BonusController.php      # Quản lý bonus calculations
├── Models/
│   ├── User.php                 # Model NPP/Distributor
│   ├── Order.php                # Model Order
│   └── BonusDistribution.php    # Model Bonus Distribution
├── Services/
│   └── BonusCalculationService.php  # Logic tính thưởng
└── Providers/
    └── AppServiceProvider.php

database/
├── migrations/
│   ├── *_create_users_table.php
│   ├── *_create_orders_table.php
│   └── *_create_bonus_distributions_table.php
└── seeders/
    └── DatabaseSeeder.php       # Dữ liệu mẫu

routes/
└── web.php                      # API routes

resources/views/
├── layout.blade.php             # Main layout
├── users/                       # User management views
│   ├── index.blade.php
│   ├── create.blade.php
│   ├── edit.blade.php
│   └── show.blade.php
├── orders/                      # Order management views
│   ├── index.blade.php
│   ├── create.blade.php
│   ├── edit.blade.php
│   └── show.blade.php
└── bonuses/                     # Bonus management views
    ├── index.blade.php
    ├── calculate.blade.php
    ├── show.blade.php
    └── summary.blade.php
```

## 🚀 Cài Đặt & Chạy

### Prerequisites
- PHP 8.4+
- MySQL/MariaDB
- Composer
- Laragon (hoặc server PHP khác)

### Setup

1. **Clone/Download dự án**
   ```bash
   cd c:\laragon\www\example-test
   ```

2. **Cài đặt dependencies**
   ```bash
   composer install
   ```

3. **Cấu hình environment**
   - Copy `.env.example` thành `.env`
   - Cập nhật database credentials:
   ```
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=example_test
   DB_USERNAME=root
   DB_PASSWORD=
   ```

4. **Generate application key**
   ```bash
   php artisan key:generate
   ```

5. **Chạy migrations**
   ```bash
   php artisan migrate
   ```

6. **Seed sample data**
   ```bash
   php artisan db:seed
   ```

7. **Start development server**
   ```bash
   php artisan serve
   ```

   Truy cập: http://localhost:8000

## 📚 Hướng Dẫn Sử Dụng

### 1. Quản Lý Distributors (NPP)
- **Xem danh sách:** `/users`
- **Tạo mới:** `/users/create`
- **Xem chi tiết:** `/users/{id}`
- **Chỉnh sửa:** `/users/{id}/edit`

**Dữ liệu cần nhập:**
- Tên (Full Name)
- Email (unique)
- NPP Code (unique)
- Parent Distributor (nếu có)
- Status (active/inactive)

### 2. Quản Lý Orders
- **Xem danh sách:** `/orders`
- **Tạo mới:** `/orders/create`
- **Xem chi tiết:** `/orders/{id}`
- **Chỉnh sửa:** `/orders/{id}/edit`
- **Xóa:** `/orders/{id}` (DELETE)

**Dữ liệu cần nhập:**
- Distributor (NPP)
- Order Code (unique)
- Order Amount (VNĐ)
- Status (pending/completed/cancelled)

### 3. Tính Thưởng Dông Chia
- **Tính thưởng:** `/bonuses/calculate`
- **Xem lịch sử:** `/bonuses`
- **Xem tóm tắt:** `/bonuses/summary`
- **Chi tiết:** `/bonuses/{id}`

## 🔍 Ví Dụ Dữ Liệu Mẫu

Dự án đi kèm với 5 distributors mẫu:
- **Admin (ADMIN001)** - Mức gốc
- **NPP0001** - Côi khách sạngHowever (Đủ điều kiện)
- **NPP0002** - Tran Thi B (Chưa đủ điều kiện)
- **NPP0101** - Le Van C (Chi nhánh của NPP0001)
- **NPP0102** - Pham Thi D (Chi nhánh của NPP0001)

Dữ liệu đơn hàng đã được tạo cho 3 tháng gần nhất để demo tính năng.

## 💻 Công Nghệ Sử Dụng

- **Framework:** Laravel 11
- **Database:** MySQL
- **Frontend:** Bootstrap 5
- **Language:** PHP 8.4

## 📊 Database Schema

### Users Table
```sql
- id (PK)
- name
- email (unique)
- password (hashed)
- npp_code (unique)
- parent_id (FK → users.id)
- status (active/inactive)
- timestamps
```

### Orders Table
```sql
- id (PK)
- user_id (FK → users.id)
- order_code (unique)
- total_amount (decimal)
- status (pending/completed/cancelled)
- timestamps
```

### Bonus Distributions Table
```sql
- id (PK)
- user_id (FK → users.id)
- month, year (composite index)
- total_system_revenue
- bonus_fund
- personal_revenue
- branch_count, qualified_branches
- bonus_amount
- is_qualified (boolean)
- qualification_reason (text)
- timestamps
```

## 🎓 Code Conventions

Dự án tuân theo các quy tắc:
1. **Naming:**
   - Biến/Hàm: camelCase
   - Constants: UPPER_CASE_SNAKE_CASE
   - Classes: PascalCase

2. **Comments:**
   - English cho comments
   - Chú thích cho logic phức tạp

3. **Code Style:**
   - PSR-12 Standard
   - Clean Code principles

## 🐛 Troubleshooting

### Database connection error
- Kiểm tra MySQL/MariaDB services đang chạy
- Xác nhận credentials trong `.env`
- Kiểm tra database `example_test` đã tồn tại

### PHP không tìm thấy
- Sử dụng full path: `C:\laragon\bin\php\php-8.4.15-nts-Win32-vs17-x64\php.exe`
- Hoặc add PHP vào PATH

### Migrations lỗi
- Reset: `php artisan migrate:reset`
- Re-run: `php artisan migrate --seed`

## 📝 License

This project is licensed under the MIT License.

## 👤 Contact

- Project: MLM Bonus Distribution System
- Created: March 4, 2026

---

**Note:** Dự án này được tạo dựa trên yêu cầu đề bài về hệ thống thưởng dông chia cho mạng lưới MLM.
