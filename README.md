<div align="center">

# 🎂 La Cuisine Ngọt — Laravel Edition

**Chuẩn hoá cấu trúc dự án theo tiêu chuẩn Laravel, vẫn bảo toàn toàn bộ mã nguồn cũ để tiếp tục phát triển.**

</div>

---

## 📂 Cấu trúc mới

- `app/`, `bootstrap/`, `config/`, `routes/`, `resources/`, `storage/`, `tests/`: chuẩn Laravel 11.
- `public/legacy/` chứa toàn bộ giao diện HTML/CSS/JS và các endpoint PHP cũ, vẫn hoạt động tại các URL cũ (`/legacy/...`).
- `database/legacy/schema.sql`: file schema + seed gốc để import nhanh.
- `docs/LEGACY_README.md`: tài liệu gốc của nhóm, giữ nguyên không chỉnh sửa.
- `docker/`, `Dockerfile`, `docker-compose.yml`, `docker-run.*`: tiếp tục dùng cho môi trường container mới.

> Trang chủ Laravel (`/`) đã được redirect sang `public/legacy/pages/home/home.html` để người dùng cuối không bị gián đoạn.

---

## 🚀 Chạy dự án

### 1. Chuẩn bị
- PHP 8.2+
- Composer 2.5+
- Node 20+ & PNPM/NPM (nếu build asset bằng Vite)
- MySQL/MariaDB (hoặc Docker Desktop nếu chạy bằng container)

### 2. Thiết lập
```bash
cp .env.example .env        # hoặc copy thủ công trên Windows
php artisan key:generate
composer install
npm install && npm run build   # tùy chọn, dùng khi build asset mới
```

### 3. Database
```bash
mysql -u root -p < database/legacy/schema.sql
```
Hoặc dùng Docker: xem `DOCKER.md` / `QUICKSTART_DOCKER.md`.

### 4. Chạy server
```bash
php artisan serve           # http://localhost:8000 -> redirect tới legacy home
php artisan serve --host=0.0.0.0 --port=8080   # ví dụ khi chạy trong Docker
```

Các trang hiện hữu:
- Trang chủ: `http://localhost:8000/legacy/pages/home/home.html`
- Admin: `http://localhost:8000/legacy/admin/admin.html`
- Staff: `http://localhost:8000/legacy/staff/ViewOders/order.html`
- API cũ: `http://localhost:8000/legacy/api/products.php`, v.v.

---

## 🔧 Định hướng chuyển đổi sang Laravel

1. **Tách lớp dịch vụ**: lần lượt chuyển các file trong `public/legacy/api/*.php` thành controller/service trong `app/`.
2. **Routing**: ánh xạ API mới vào `routes/api.php`, thay thế dần các endpoint legacy.
3. **Views**: chuyển HTML trong `public/legacy/pages` sang Blade (`resources/views/...`), dùng Vite để bundle CSS/JS.
4. **Auth & Middleware**: triển khai `app/Http/Middleware` tương ứng với `api/auth/middleware.php`.
5. **Database**: tạo migration + seeder dựa trên `database/legacy/schema.sql`.

Hoàn thành từng bước nhỏ rồi xoá phần legacy tương ứng để giữ repo gọn gàng.

---

## 🧭 Tài liệu tham khảo

- **Tài liệu legacy đầy đủ**: `docs/LEGACY_README.md`
- **Docker chi tiết**: `DOCKER.md`
- **HDSD Docker nhanh**: `QUICKSTART_DOCKER.md`
- **Laravel Doc**: [https://laravel.com/docs](https://laravel.com/docs)

---

## ✅ Tình trạng hiện tại

- [x] Chuẩn hoá cây thư mục chuẩn Laravel.
- [x] Giữ nguyên toàn bộ giao diện/API cũ dưới `public/legacy`.
- [x] Thiết lập route mặc định redirect sang legacy UI.
- [ ] Chưa migrate code legacy vào controller/migration — cần thực hiện trong các sprint tiếp theo.

---

**Made with ❤️ by Nhóm 1 - Ca 4 - CNPM** (Laravel hoá bởi GPT-5.1 Codex)
