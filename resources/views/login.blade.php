<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng nhập hệ thống</title>
    <style>
        body { font-family: Arial, sans-serif; display: flex; justify-content: center; align-items: center; height: 100vh; background-color: #f4f4f9; margin: 0;}
        .login-box { background: #fff; padding: 40px; border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); text-align: center; width: 350px; }
        .btn { display: block; width: 100%; padding: 12px; margin: 10px 0; color: #fff; text-decoration: none; border-radius: 5px; box-sizing: border-box; font-weight: bold; transition: 0.3s;}
        .btn-google { background-color: #db4437; }
        .btn-google:hover { background-color: #c23321; }
        .btn-facebook { background-color: #4267B2; }
        .btn-facebook:hover { background-color: #365899; }
        .error { color: #fff; background-color: #dc3545; padding: 10px; border-radius: 5px; margin-bottom: 15px; font-size: 14px;}
    </style>
</head>
<body>
    <div class="login-box">
        <h2>Đăng nhập Hệ thống</h2>
        
        @if($errors->any())
            <div class="error">{{ $errors->first() }}</div>
        @endif

        <a href="{{ route('social.redirect', ['provider' => 'google']) }}" class="btn btn-google">Đăng nhập bằng Google</a>
        <a href="{{ route('social.redirect', ['provider' => 'facebook']) }}" class="btn btn-facebook">Đăng nhập bằng Facebook</a>
    </div>
</body>
</html>