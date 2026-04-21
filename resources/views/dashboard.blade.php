<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trang tổng quan</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f9; padding: 20px; }
        .container { max-width: 600px; margin: 0 auto; background: #fff; padding: 30px; border-radius: 8px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
        .student-info { background: #e9ecef; padding: 15px; border-radius: 8px; margin-bottom: 20px; border-left: 5px solid #007bff; }
        .student-info h3 { margin-top: 0; color: #333; }
        .user-info { text-align: center; margin-top: 20px; padding-top: 20px; border-top: 1px solid #eee;}
        .user-info img { border-radius: 50%; border: 3px solid #ddd; object-fit: cover;}
        .btn-logout { background-color: #dc3545; color: #fff; border: none; padding: 10px 20px; border-radius: 5px; cursor: pointer; margin-top: 15px; font-weight: bold;}
        .btn-logout:hover { background-color: #c82333; }
    </style>
</head>
<body>
    <div class="container">
        <div class="student-info">
            <h3>👩‍💻 Thông tin người thực hiện:</h3>
            <p><strong>Họ tên sinh viên:</strong> Nguyễn Ngọc Sơn</p>
            <p><strong>Mã sinh viên:</strong> 23810310424</p>
            <p><strong>Lớp:</strong> D18CNPM3</p>
        </div>

        <div class="user-info">
            <h2>Chào mừng bạn trở lại!</h2>
            
            @if(Auth::user()->avatar)
                <img src="{{ Auth::user()->avatar }}" alt="Avatar" width="120" height="120">
            @endif
            
            <h3>{{ Auth::user()->name }}</h3>
            <p><strong>Email:</strong> {{ Auth::user()->email }}</p>
            <p><strong>Đăng nhập qua:</strong> {{ ucfirst(Auth::user()->provider) }}</p>
            
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn-logout">Đăng xuất</button>
            </form>
        </div>
    </div>
</body>
</html>