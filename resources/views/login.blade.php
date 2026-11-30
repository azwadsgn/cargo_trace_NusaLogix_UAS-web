<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - NusaLogix Visibility Platform</title>
    <!-- Google Fonts: Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #f0fdf4 0%, #f8fafc 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
        }
        .login-card {
            background-color: #ffffff;
            border-radius: 20px;
            box-shadow: 0 16px 40px rgba(0, 0, 0, 0.06);
            border: 1px solid #e2e8f0;
            width: 100%;
            max-width: 440px;
        }
        .form-control:focus {
            border-color: #16a34a;
            box-shadow: 0 0 0 3px rgba(22, 163, 74, 0.15);
        }
    </style>
</head>
<body>
    <div class="card login-card p-4 p-sm-5">
        <!-- Logo & Judul -->
        <div class="text-center mb-4">
            <div class="rounded-3 p-2 text-white mx-auto mb-3" style="background-color: #16a34a; width: 48px; height: 48px; display: flex; align-items: center; justify-content: center; box-shadow: 0 4px 12px rgba(22, 163, 74, 0.3);">
                <i class="fa-solid fa-ship fa-xl"></i>
            </div>
            <h4 class="fw-bold text-dark mb-1">Masuk ke NusaLogix</h4>
            <p class="text-secondary small mb-0">Platform Visibilitas & Pelacakan Kargo Elektronik Global</p>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger rounded-3 border-0 small py-2 px-3 mb-3" role="alert">
                <i class="fa-solid fa-circle-exclamation me-1"></i> {{ $errors->first() }}
            </div>
        @endif

        @if (session('info'))
            <div class="alert alert-info rounded-3 border-0 small py-2 px-3 mb-3" role="alert">
                <i class="fa-solid fa-circle-info me-1"></i> {{ session('info') }}
            </div>
        @endif

        <form action="{{ url('/login') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label for="email" class="form-label small fw-semibold text-secondary">Alamat Email</label>
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0 text-muted"><i class="fa-regular fa-envelope"></i></span>
                    <input type="email" class="form-control border-start-0" id="email" name="email" value="{{ old('email') }}" required autofocus placeholder="nama@email.com">
                </div>
            </div>

            <div class="mb-4">
                <label for="password" class="form-label small fw-semibold text-secondary">Password</label>
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0 text-muted"><i class="fa-solid fa-lock"></i></span>
                    <input type="password" class="form-control border-start-0" id="password" name="password" required placeholder="Masukkan password">
                </div>
            </div>

            <button type="submit" class="btn btn-primary w-100 py-2 rounded-3 fw-semibold shadow-sm" style="background-color: #16a34a; border-color: #16a34a;">
                <i class="fa-solid fa-right-to-bracket me-2"></i> Masuk Sekarang
            </button>
        </form>

        <div class="text-center mt-4">
            <small class="text-muted">Belum punya akun? <a href="{{ url('/register') }}" class="fw-semibold text-decoration-none" style="color: #16a34a;">Daftar Akun Baru</a></small>
        </div>

        <div class="text-center mt-4 pt-3 border-top">
            <a href="{{ route('home') }}" class="small text-muted text-decoration-none d-block mb-1">
                <i class="fa-solid fa-arrow-left me-1"></i> Kembali ke Beranda NusaLogix
            </a>
            <small class="text-muted" style="font-size: 0.75rem;">&copy; {{ date('Y') }} NusaLogix &bull; Maritime & Cargo Platform</small>
        </div>
    </div>
</body>
</html>
