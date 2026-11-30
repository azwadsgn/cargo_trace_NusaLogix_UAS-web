<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Customer Baru - NusaLogix</title>
    <!-- Google Fonts: Inter -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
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
        .register-card {
            background-color: #ffffff;
            border-radius: 20px;
            box-shadow: 0 16px 40px rgba(0, 0, 0, 0.06);
            width: 100%;
            max-width: 520px;
            border: 1px solid #e2e8f0;
        }
        .form-control:focus {
            border-color: #16a34a;
            box-shadow: 0 0 0 3px rgba(22, 163, 74, 0.15);
        }
    </style>
</head>
<body>
    <div class="card register-card p-4 p-md-5">
        <div class="text-center mb-4">
            <div class="rounded-3 p-2 text-white mx-auto mb-2" style="background-color: #16a34a; width: 44px; height: 44px; display: flex; align-items: center; justify-content: center; box-shadow: 0 4px 12px rgba(22, 163, 74, 0.3);">
                <i class="fa-solid fa-ship fa-lg"></i>
            </div>
            <h4 class="fw-bold text-dark">Daftar Customer Baru</h4>
            <p class="text-secondary small">Buat akun untuk mulai melacak pengiriman kargo Anda.</p>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger rounded-3 border-0 small py-2 px-3 mb-3">
                <i class="fa-solid fa-circle-exclamation me-1"></i> {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ url('/register') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label small fw-semibold text-secondary">Nama Lengkap / Perusahaan</label>
                <input type="text" name="name" class="form-control rounded-3" value="{{ old('name') }}" placeholder="Contoh: PT Sumber Rezeki" required autofocus>
            </div>

            <div class="mb-3">
                <label class="form-label small fw-semibold text-secondary">Email Address</label>
                <input type="email" name="email" class="form-control rounded-3" value="{{ old('email') }}" placeholder="email@perusahaan.com" required>
            </div>

            <div class="mb-3">
                <label class="form-label small fw-semibold text-secondary">Password</label>
                <input type="password" name="password" class="form-control rounded-3" placeholder="Minimal 8 karakter" required>
            </div>

            <div class="mb-4">
                <label class="form-label small fw-semibold text-secondary">Konfirmasi Password</label>
                <input type="password" name="password_confirmation" class="form-control rounded-3" placeholder="Ulangi password" required>
            </div>

            <button type="submit" class="btn btn-primary w-100 py-2 rounded-3 fw-semibold shadow-sm" style="background-color: #16a34a; border-color: #16a34a;">
                Daftar Sebagai Customer
            </button>
        </form>

        <div class="text-center mt-4">
            <small class="text-muted">Sudah punya akun? <a href="{{ route('login') }}" class="fw-semibold text-decoration-none" style="color: #16a34a;">Masuk di sini</a></small>
        </div>

        <div class="text-center mt-3 pt-2 border-top">
            <a href="{{ route('home') }}" class="small text-muted text-decoration-none">
                <i class="fa-solid fa-arrow-left me-1"></i> Kembali ke Beranda NusaLogix
            </a>
        </div>
    </div>
</body>
</html>
