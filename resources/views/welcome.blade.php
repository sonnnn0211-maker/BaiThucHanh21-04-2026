<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng nhập hệ thống</title>
    <style>
        body { font-family: Arial, sans-serif; display: flex; justify-content: center; align-items: center; height: 100vh; background-color: #f4f4f9; }
        .login-box { background: #fff; padding: 30px; border-radius: 8px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); text-align: center; width: 350px; }
        .btn { display: block; width: 100%; padding: 10px; margin: 10px 0; color: #fff; text-decoration: none; border-radius: 5px; box-sizing: border-box;}
        .btn-google { background-color: #db4437; }
        .btn-facebook { background-color: #4267B2; }
        .error { color: red; margin-bottom: 15px; }
    </style>
</head>
<body>
    <div class="login-box">
        <h2>Đăng nhập Hệ thống</h2>
        
        @if($errors->any())
            <div class="error">{{ $errors->first() }}</div>
        @endif

        <a href="{{ route('social.redirect', 'google') }}" class="btn btn-google">Đăng nhập bằng Google</a>
        <a href="{{ route('social.redirect', 'facebook') }}" class="btn btn-facebook">Đăng nhập bằng Facebook</a>
    </div>
</body>
</html>