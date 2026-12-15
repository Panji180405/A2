<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun - DriveEase</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
</head>
<body style="background: linear-gradient(135deg, #1a1a2e 0%, #16213e 50%, #0f3460 100%); min-vh-100; display: flex; align-items: center; justify-content: center; padding: 20px;">

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            
            <div class="text-center mb-4 animate__animated animate__fadeInDown">
                <h2 class="fw-bold text-white fs-3">
                    <i class="fas fa-car me-2" style="color: #e94560;"></i>Drive<span style="color: #e94560;">Ease</span>
                </h2>
                <p class="text-white-50 small">Pendaftaran Akun Pelanggan Baru</p>
            </div>

            <div class="card border-0 shadow-lg p-3 custom-card animate__animated animate__fadeInUp" 
                 style="background-color: rgba(22, 33, 62, 0.8); backdrop-filter: blur(10px); border-radius: 20px;">
                
                <div class="card-body">
                    <h4 class="text-white fw-bold mb-4 text-center">Buat Akun Anda</h4>

                    @if($errors->any())
                        <div class="alert border-0 small text-start py-2 px-3 mb-4 text-white" 
                             style="background: rgba(233, 69, 96, 0.3); border-left: 5px solid #e94560; border-radius: 10px;">
                            <ul class="mb-0 ps-3">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ url('/register') }}">
                        @csrf

                        <div class="mb-3">
                            <label class="text-white-50 small mb-2"><i class="fas fa-id-card me-2"></i>Nama Lengkap</label>
                            <input type="text" name="nama" class="form-control text-white border-0 py-2.5 px-3 custom-input" placeholder="Masukkan nama lengkap Anda" value="{{ old('nama') }}" required style="background-color: #1a1a2e; border-radius: 10px;">
                        </div>

                        <div class="mb-3">
                            <label class="text-white-50 small mb-2"><i class="fas fa-user me-2"></i>Username</label>
                            <input type="text" name="username" class="form-control text-white border-0 py-2.5 px-3 custom-input" placeholder="Buat username unik" value="{{ old('username') }}" required style="background-color: #1a1a2e; border-radius: 10px;">
                        </div>

                        <div class="mb-3">
                            <label class="text-white-50 small mb-2"><i class="fas fa-envelope me-2"></i>Email Aktif</label>
                            <input type="email" name="email" class="form-control text-white border-0 py-2.5 px-3 custom-input" placeholder="nama@email.com" value="{{ old('email') }}" required style="background-color: #1a1a2e; border-radius: 10px;">
                        </div>

                        <div class="mb-4">
                            <label class="text-white-50 small mb-2"><i class="fas fa-lock me-2"></i>Password</label>
                            <input type="password" name="password" class="form-control text-white border-0 py-2.5 px-3 custom-input" placeholder="Minimal 6 karakter" required style="background-color: #1a1a2e; border-radius: 10px;">
                        </div>

                        <button type="submit" class="btn btn-danger w-100 py-2.5 fw-bold text-white rounded-pill btn-register shadow" style="background-color: #e94560; border: none;">
                            <i class="fas fa-user-plus me-2"></i>Daftar Sekarang
                        </button>
                    </form>

                    <div class="text-center mt-4">
                        <p class="text-white-50 small mb-0">Sudah punya akun? 
                            <a href="/login" class="text-decoration-none fw-semibold" style="color: #e94560;">Masuk disini</a>
                        </p>
                    </div>

                </div>
            </div>

        </div>
    </div>
</div>

<style>
    .custom-card { border: 1px solid rgba(233, 69, 96, 0.2) !important; }
    .custom-input { color: #ffffff !important; transition: all 0.3s ease; }
    .custom-input:focus { background-color: #16213e !important; box-shadow: 0 0 0 0.25rem rgba(233, 69, 96, 0.25) !important; outline: 0; }
    .btn-register:hover { background-color: #ff5270 !important; transform: translateY(-2px); box-shadow: 0 8px 20px rgba(233, 69, 96, 0.4) !important; transition: all 0.3s ease; }
</style>

</body>
</html>