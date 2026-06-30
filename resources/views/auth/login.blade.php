<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Rekayasa Web</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            /* Background gambar gedung. Ganti URL ini jika Anda punya gambar gedung UNPAM di folder public (misal: url('/images/gedung.jpg')) */
            background-image: url('https://images.unsplash.com/photo-1541339907198-e08756dedf3f?ixlib=rb-1.2.1&auto=format&fit=crop&w=1920&q=80');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            background-attachment: fixed;
            height: 100vh;
            margin: 0;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .login-wrapper {
            background-color: rgba(255, 255, 255, 0.85); /* Efek semi transparan/kaca */
            backdrop-filter: blur(4px);
            padding: 40px 35px 30px;
            border-radius: 10px;
            box-shadow: 0 8px 32px rgba(0,0,0,0.2);
            width: 100%;
            max-width: 380px;
        }
        .login-title {
            color: #0d6efd; /* Warna biru mirip di gambar */
            font-weight: 500;
            font-size: 24px;
            margin-bottom: 25px;
        }
        .form-label {
            font-size: 13px;
            color: #333;
            margin-bottom: 5px;
            font-weight: 500;
        }
        .form-control {
            border-radius: 4px;
            padding: 10px 12px;
            font-size: 14px;
            border: 1px solid #ced4da;
        }
        .btn-login {
            background-color: #0d6efd;
            border: none;
            padding: 10px;
            font-weight: 500;
            margin-top: 15px;
            border-radius: 4px;
        }
        .footer-text {
            font-size: 11px;
            color: #555;
            margin-top: 25px;
            padding-top: 15px;
            border-top: 1px solid rgba(0,0,0,0.1);
        }
    </style>
</head>
<body>

    <div class="login-wrapper text-center">
        <h2 class="login-title">Login</h2>
        
        @if($errors->any())
            <div class="alert alert-danger py-2 text-start" style="font-size: 13px;">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('login') }}" method="POST" class="text-start">
            @csrf
            
            <div class="mb-3">
                <label class="form-label">Username</label>
                <input type="text" name="username" class="form-control" required autofocus>
            </div>
            
            <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            
            <button type="submit" class="btn btn-primary w-100 btn-login">Login</button>
        </form>
        
        <div class="footer-text">
            Rekayasa Web | SI UNPAM
        </div>
    </div>

</body>
</html>