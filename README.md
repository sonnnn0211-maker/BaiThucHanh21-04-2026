# 🔐 ĐĂNG NHẬP GOOGLE & FACEBOOK VỚI LARAVEL (SOCIALITE)

## 📌 Thông tin sinh viên

* **Họ tên:** Nguyễn Ngọc Sơn
* **Mã sinh viên:** 23810310424
* **Lớp:** D18CNPM3

---

## 📖 Mô tả dự án

Dự án xây dựng chức năng đăng nhập bằng tài khoản bên thứ ba (**Google & Facebook**) sử dụng **Laravel** và thư viện **Laravel Socialite**.

Hệ thống cho phép:

* Đăng nhập nhanh bằng Google / Facebook
* Lưu thông tin người dùng vào database
* Tự động tạo tài khoản nếu chưa tồn tại
* Quản lý session đăng nhập
* Hiển thị thông tin sinh viên sau khi đăng nhập
* Đăng xuất (logout)

---

## ⚙️ Công nghệ sử dụng

* PHP (Laravel Framework)
* Laravel Socialite
* MySQL
* OAuth 2.0 (Google & Facebook)

---

## 🚀 Cách cài đặt dự án

### Bước 1: Clone project

```bash
git clone https://github.com/your-username/your-project.git
cd your-project
```

### Bước 2: Cài đặt thư viện

```bash
composer install
```

### Bước 3: Tạo file môi trường

```bash
cp .env.example .env
php artisan key:generate
```

### Bước 4: Cấu hình database trong `.env`

```env
DB_DATABASE=laravel_social
DB_USERNAME=root
DB_PASSWORD=
```

### Bước 5: Chạy migration

```bash
php artisan migrate
```

---

## 🧩 Cấu hình Laravel Socialite

### Cài Socialite

```bash
composer require laravel/socialite
```

---

## 🔑 Cấu hình đăng nhập Google

### Bước 1: Truy cập

👉 https://console.cloud.google.com/

### Bước 2: Tạo Project

### Bước 3: Tạo OAuth Client ID

* Chọn **Web Application**
* Authorized redirect URI:

```text
http://localhost:8000/auth/google/callback
```

### Bước 4: Lấy thông tin

* Client ID
* Client Secret

### Bước 5: Thêm vào `.env`

```env
GOOGLE_CLIENT_ID=xxxx
GOOGLE_CLIENT_SECRET=xxxx
GOOGLE_REDIRECT_URI=http://localhost:8000/auth/google/callback
```

---

## 🔵 Cấu hình đăng nhập Facebook

### Bước 1: Truy cập

👉 https://developers.facebook.com/

### Bước 2: Tạo App

### Bước 3: Thêm sản phẩm **Facebook Login**

### Bước 4: Cấu hình redirect URL

```text
http://localhost:8000/auth/facebook/callback
```

### Bước 5: Lấy thông tin

* App ID
* App Secret

### Bước 6: Thêm vào `.env`

```env
FACEBOOK_CLIENT_ID=xxxx
FACEBOOK_CLIENT_SECRET=xxxx
FACEBOOK_REDIRECT_URI=http://localhost:8000/auth/facebook/callback
```

---

## ⚙️ Cấu hình `config/services.php`

```php
'google' => [
    'client_id' => env('GOOGLE_CLIENT_ID'),
    'client_secret' => env('GOOGLE_CLIENT_SECRET'),
    'redirect' => env('GOOGLE_REDIRECT_URI'),
],

'facebook' => [
    'client_id' => env('FACEBOOK_CLIENT_ID'),
    'client_secret' => env('FACEBOOK_CLIENT_SECRET'),
    'redirect' => env('FACEBOOK_REDIRECT_URI'),
],
```

---

## 🗄️ Cấu trúc database

### Bảng `users` (migration)

```php
Schema::create('users', function (Blueprint $table) {
    $table->id();
    $table->string('name');
    $table->string('email')->unique();
    $table->string('avatar')->nullable();
    $table->string('provider')->nullable();
    $table->string('provider_id')->nullable();
    $table->string('student_id'); // MSSV
    $table->timestamps();
});
```

---

## 🎯 Luồng xử lý đăng nhập

1. Người dùng click "Login with Google/Facebook"
2. Redirect tới trang xác thực OAuth
3. Sau khi xác thực:

   * Nếu user tồn tại → login
   * Nếu chưa tồn tại → tạo mới
4. Lưu thông tin:

   * Name
   * Email
   * Avatar
   * Student ID
5. Redirect về trang dashboard

---


## 🧠 Xử lý lỗi

Hệ thống xử lý các trường hợp:

* Người dùng từ chối quyền
* Token hết hạn
* Lỗi kết nối OAuth
* Email không tồn tại

---

## 🖥️ Giao diện sau đăng nhập

Hiển thị:

* Họ tên
* Email
* Avatar
* **Mã sinh viên**

---

## 🔓 Đăng xuất

```php
Auth::logout();
return redirect('/');
```

---

## ▶️ Chạy dự án

```bash
php artisan serve
```

Truy cập:

```
http://localhost:8000
```

---

## 🎥 Demo yêu cầu

Video :

* Đăng nhập bằng Google
* Đăng nhập bằng Facebook
* Hiển thị thông tin sinh viên
* Logout


---

## 📦 Upload GitHub


---

## ✅ Kết luận

Dự án đã hoàn thành:

* ✔ Đăng nhập Google
* ✔ Đăng nhập Facebook
* ✔ Lưu user vào DB
* ✔ Hiển thị thông tin sinh viên
* ✔ Logout
* ✔ Xử lý lỗi cơ bản

---
