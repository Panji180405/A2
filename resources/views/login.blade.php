<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - DriveEase Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
</head>
<body style="background: linear-gradient(135deg, #1a1a2e 0%, #16213e 50%, #0f3460 100%); min-vh-100; display: flex; align-items: center; justify-content: center; padding: 20px;">

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-5 col-lg-4 @if($errors->any() || session('error')) animate__animated animate__shakeX @endif">
            
            <div class="text-center mb-4 animate__animated animate__fadeInDown">
                <h2 class="fw-bold text-white fs-3">
                    <i class="fas fa-car me-2 " style="color: #e94560;"></i>Drive<span style="color: #e94560;">Ease</span>
                </h2>
                <p class="text-white-50 small">Panel Manajemen Rental Mobil</p>
            </div>

            <div class="card border-0 shadow-lg p-3 custom-card animate__animated animate__fadeInUp" 
                 style="background-color: rgba(22, 33, 62, 0.8); backdrop-filter: blur(10px); border-radius: 20px;">
                
                <div class="card-body">
                    <h4 class="text-white fw-bold mb-4 text-center">Masuk Akun</h4>

                    @if($errors->any() || session('error'))
                        <div class="error-glow alert border-0 small text-start py-2.5 px-3 mb-4 d-flex align-items-center animate__animated animate__headShake" 
                             style="background: rgba(233, 69, 96, 0.3); border-left: 5px solid #e94560; border-radius: 10px;">
                            
                            <div class="me-3 d-flex align-items-center justify-content-center rounded-circle shadow" style="width: 35px; height: 35px; min-width: 35px; background-color: #e94560;">
                                <i class="fas fa-exclamation-triangle text-white animate__animated animate__bounceIn"></i>
                            </div>
                            
                            <div>
                                <strong class="d-block text-white mb-0.5" style="font-size: 0.9rem; letter-spacing: 0.5px;">Gagal Masuk!</strong>
                                <span class="fw-medium" style="font-size: 0.8rem; color: #ffebef;">
                                    @if(session('error'))
                                        {{ session('error') }}
                                    @else
                                        {{ $errors->first() }}
                                    @endif
                                </span>
                            </div>
                        </div>
                    @endif

                    <form method="POST" action="{{ url('/login') }}">
                        @csrf

                        <div class="mb-3">
                            <label class="text-white-50 small mb-2"><i class="fas fa-user me-2"></i>Username</label>
                            <input type="text" name="username" class="form-control text-white border-0 py-2.5 px-3 custom-input" placeholder="Masukkan username" required style="background-color: #1a1a2e; border-radius: 10px;">
                        </div>

                        <div class="mb-4">
                            <label class="text-white-50 small mb-2"><i class="fas fa-lock me-2"></i>Password</label>
                            <input type="password" name="password" class="form-control text-white border-0 py-2.5 px-3 custom-input" placeholder="Masukkan password" required style="background-color: #1a1a2e; border-radius: 10px;">
                        </div>

                        <button type="submit" class="btn btn-danger w-100 py-2.5 fw-bold text-white rounded-pill btn-login shadow" style="background-color: #e94560; border: none;">
                            <i class="fas fa-sign-in-alt me-2"></i>Masuk
                        </button>
                    </form>

                </div>
            </div><div class="text-center mt-4">
    <p class="text-white-50 small mb-0">Belum punya akun pelanggan? 
        <a href="/register" class="text-decoration-none fw-semibold" style="color: #e94560;">Daftar akun baru</a>
    </p>
</div>@if(session('success'))
    <div class="alert border-0 small text-start py-2.5 px-3 mb-4 d-flex align-items-center animate__animated animate__fadeIn" 
         style="background: rgba(46, 204, 113, 0.2); border-left: 5px solid #2ecc71; border-radius: 10px;">
        <i class="fas fa-check-circle text-success me-3 fs-5"></i>
        <div>
            <strong class="d-block text-white">Registrasi Sukses!</strong>
            <span class="fw-medium" style="color: #e8f8f0;">{{ session('success') }}</span>
        </div>
    </div>
@endif
            <div class="text-center mt-4 animate__animated animate__fadeInUp">
                <a href="/" class="text-white-50 text-decoration-none small hover-link">
                    <i class="fas fa-arrow-left me-1"></i> Kembali ke Beranda
                </a>
            </div>

        </div>
    </div>
</div>

<style>
    .custom-card {
        border: 1px solid rgba(233, 69, 96, 0.2) !important;
        transition: all 0.4s ease;
    }
    
    /* Efek menyala merah jika terdeteksi error jenis apa pun */
    @if($errors->any() || session('error'))
    .custom-card {
        border: 1px solid rgba(233, 69, 96, 0.7) !important;
        box-shadow: 0 0 25px rgba(233, 69, 96, 0.25) !important;
    }
    @endif

    /* Efek Glow menyala pada kotak error */
    .error-glow {
        box-shadow: 0 4px 15px rgba(233, 69, 96, 0.2);
    }

    .custom-input {
        color: #ffffff !important;
        transition: all 0.3s ease;
    }
    
    .custom-input:focus {
        background-color: #16213e !important;
        box-shadow: 0 0 0 0.25rem rgba(233, 69, 96, 0.25) !important;
        outline: 0;
    }

    .btn-login:hover {
        background-color: #ff5270 !important;
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(233, 69, 96, 0.4) !important;
        transition: all 0.3s ease;
    }

    .hover-link:hover {
        color: #e94560 !important;
        transition: color 0.3s ease;
    }
</style>

</body>
</html>