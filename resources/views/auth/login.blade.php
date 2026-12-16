<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Login - Sistem Informasi Perpustakaan</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css"
          rel="stylesheet">

    <style>
        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #172554, #2563eb);
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: Arial, sans-serif;
        }

        .login-card {
            width: 100%;
            max-width: 430px;
            border: none;
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 10px 35px rgba(0,0,0,0.2);
        }

        .login-header {
            background: #172554;
            color: white;
            text-align: center;
            padding: 30px 20px;
        }

        .login-header i {
            font-size: 45px;
        }

        .login-body {
            padding: 30px;
            background: white;
        }

        .form-control {
            padding: 12px;
        }

        .btn-login {
            background: #2563eb;
            color: white;
            padding: 12px;
            border: none;
        }

        .btn-login:hover {
            background: #1d4ed8;
            color: white;
        }
    </style>
</head>

<body>

<div class="container px-3">

    <div class="card login-card mx-auto">

        <div class="login-header">
            <i class="bi bi-book-half"></i>

            <h3 class="mt-3">Perpustakaan</h3>

            <p class="mb-0">
                Sistem Informasi Perpustakaan
            </p>
        </div>

        <div class="login-body">

            <h4 class="text-center mb-2">Selamat Datang</h4>

            <p class="text-center text-muted mb-4">
                Silakan login menggunakan akun Anda
            </p>

            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('login.process') }}" method="POST">

                @csrf

                <div class="mb-3">
                    <label class="form-label">Email</label>

                    <div class="input-group">
                        <span class="input-group-text">
                            <i class="bi bi-envelope"></i>
                        </span>

                        <input
                            type="email"
                            name="email"
                            class="form-control"
                            placeholder="Masukkan email"
                            value="{{ old('email') }}"
                            required
                            autofocus
                        >
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label">Password</label>

                    <div class="input-group">
                        <span class="input-group-text">
                            <i class="bi bi-lock"></i>
                        </span>

                        <input
                            type="password"
                            name="password"
                            class="form-control"
                            placeholder="Masukkan password"
                            required
                        >
                    </div>
                </div>

                <button type="submit" class="btn btn-login w-100">
                    <i class="bi bi-box-arrow-in-right me-2"></i>
                    Login
                </button>

            </form>

            <hr>

            <p class="text-center text-muted small mb-0">
                &copy; {{ date('Y') }} Sistem Informasi Perpustakaan
            </p>

        </div>
    </div>

</div>

</body>
</html>
