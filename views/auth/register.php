<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi - Sistem Informasi Rumah Sakit</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #1e88e5, #0d47a1);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            padding: 20px 0;
        }
        .register-card {
            border-radius: 1.5rem;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
            padding: 2.5rem;
            background-color: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            transition: transform 0.3s ease;
            margin: 20px 0;
        }
        .register-card:hover {
            transform: translateY(-5px);
        }
        .form-control {
            border-radius: 0.75rem;
            padding: 0.75rem 1rem;
            border: 1px solid #e0e0e0;
            transition: all 0.3s ease;
        }
        .form-control:focus {
            box-shadow: 0 0 0 3px rgba(30,136,229,0.2);
            border-color: #1e88e5;
        }
        .form-select {
            border-radius: 0.75rem;
            padding: 0.75rem 1rem;
            border: 1px solid #e0e0e0;
            transition: all 0.3s ease;
        }
        .form-select:focus {
            box-shadow: 0 0 0 3px rgba(30,136,229,0.2);
            border-color: #1e88e5;
        }
        .btn-primary {
            background: linear-gradient(45deg, #1e88e5, #1976d2);
            border: none;
            border-radius: 0.75rem;
            padding: 0.75rem;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(30,136,229,0.3);
        }
        .btn-primary:hover {
            background: linear-gradient(45deg, #1976d2, #0d47a1);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(30,136,229,0.4);
        }
        .btn-outline-secondary {
            border-radius: 0.75rem;
            transition: all 0.3s ease;
        }
        .logo-container {
            text-align: center;
            margin-bottom: 2rem;
        }
        .logo-container img {
            max-width: 120px;
            margin-bottom: 1rem;
        }
        .password-strength {
            font-size: 0.8rem;
            margin-top: 0.25rem;
        }
        .strength-weak { color: #dc3545; }
        .strength-medium { color: #ffc107; }
        .strength-strong { color: #28a745; }
    </style>
</head>
<body>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <div class="register-card">
                <div class="logo-container">
                    <div class="hospital-icon mb-3">
                        <i class="fas fa-hospital-alt" style="font-size: 4rem; color: #1e88e5;"></i>
                    </div>
                    <h4 class="text-center mb-2" style="color: #0d47a1; font-weight: 700;">Registrasi Akun</h4>
                    <p class="text-muted text-center">Sistem Informasi Rumah Sakit</p>
                    <div class="medical-icons mt-2">
                        <i class="fas fa-user-plus me-2" style="color: #1e88e5;"></i>
                        <i class="fas fa-clipboard-list me-2" style="color: #e53935;"></i>
                        <i class="fas fa-shield-alt" style="color: #43a047;"></i>
                    </div>
                </div>

                <?php if (isset($_GET['error'])): ?>
                    <div class="alert alert-danger text-center">
                        <i class="fas fa-exclamation-circle me-2"></i><?= htmlspecialchars($_GET['error']) ?>
                    </div>
                <?php endif; ?>

                <?php if (isset($_GET['success'])): ?>
                    <div class="alert alert-success text-center">
                        <i class="fas fa-check-circle me-2"></i><?= htmlspecialchars($_GET['success']) ?>
                    </div>
                <?php endif; ?>

                <form action="index.php?controller=Auth&action=prosesRegister" method="POST" id="registerForm">
                    <div class="row">
                        <div class="col-md-12 mb-3">
                            <label for="nama_lengkap" class="form-label">
                                <i class="fas fa-user me-2"></i>Nama Lengkap
                            </label>
                            <input type="text" name="nama_lengkap" class="form-control" placeholder="Masukkan nama lengkap" required>
                        </div>
                        
                        <div class="col-md-12 mb-3">
                            <label for="username" class="form-label">
                                <i class="fas fa-user-circle me-2"></i>Username
                            </label>
                            <input type="text" name="username" class="form-control" placeholder="Masukkan username" required>
                            <div class="form-text">Username harus minimal 3 karakter dan hanya boleh mengandung huruf, angka, dan underscore</div>
                        </div>
                        
                        <div class="col-md-12 mb-3">
                            <label for="email" class="form-label">
                                <i class="fas fa-envelope me-2"></i>Email
                            </label>
                            <input type="email" name="email" class="form-control" placeholder="Masukkan email" required>
                            <div class="form-text">Email digunakan untuk reset password</div>
                        </div>

                        <div class="col-md-12 mb-3">
                            <label for="jabatan" class="form-label">
                                <i class="fas fa-briefcase me-2"></i>Jabatan
                            </label>
                            <select name="jabatan" class="form-select" required>
                                <option value="">Pilih Jabatan</option>
                                <option value="Admin">Admin</option>
                                <option value="Operator">Operator</option>
                            </select>
                        </div>
                        
                        <div class="col-md-12 mb-3">
                            <label for="password" class="form-label">
                                <i class="fas fa-lock me-2"></i>Kata Sandi
                            </label>
                            <div class="input-group">
                                <input type="password" name="password" class="form-control" placeholder="Masukkan kata sandi" required id="password">
                                <button class="btn btn-outline-secondary" type="button" id="togglePassword">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                            <div id="passwordStrength" class="password-strength"></div>
                        </div>
                        
                        <div class="col-md-12 mb-4">
                            <label for="confirm_password" class="form-label">
                                <i class="fas fa-shield-alt me-2"></i>Konfirmasi Kata Sandi
                            </label>
                            <div class="input-group">
                                <input type="password" name="confirm_password" class="form-control" placeholder="Konfirmasi kata sandi" required id="confirmPassword">
                                <button class="btn btn-outline-secondary" type="button" id="toggleConfirmPassword">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                            <div id="passwordMatch" class="form-text"></div>
                        </div>
                    </div>
                    
                    <div class="d-grid gap-2 mb-3">
                        <button type="submit" class="btn btn-primary" id="submitBtn" disabled>
                            <i class="fas fa-user-plus me-2"></i>Daftar Sekarang
                        </button>
                    </div>
                </form>

                <div class="text-center mt-4">
                    <p class="text-muted mb-2" style="font-size: 0.9rem;">&copy; <?= date('Y') ?> Sistem Informasi Rumah Sakit</p>
                    <small class="text-muted">Melayani dengan sepenuh hati</small>
                </div>
                
                <div class="text-center mt-3">
                    <small class="text-muted">
                        Sudah punya akun? 
                        <a href="index.php?controller=Auth&action=login" class="text-decoration-none" style="color: #1e88e5; font-weight: 600;">Masuk di sini</a>
                    </small>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const togglePassword = document.querySelector('#togglePassword');
    const password = document.querySelector('#password');
    const toggleConfirmPassword = document.querySelector('#toggleConfirmPassword');
    const confirmPassword = document.querySelector('#confirmPassword');
    const passwordStrength = document.querySelector('#passwordStrength');
    const passwordMatch = document.querySelector('#passwordMatch');
    const submitBtn = document.querySelector('#submitBtn');
    
    togglePassword.addEventListener('click', function() {
        const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
        password.setAttribute('type', type);
        this.querySelector('i').classList.toggle('fa-eye');
        this.querySelector('i').classList.toggle('fa-eye-slash');
    });
    
    toggleConfirmPassword.addEventListener('click', function() {
        const type = confirmPassword.getAttribute('type') === 'password' ? 'text' : 'password';
        confirmPassword.setAttribute('type', type);
        this.querySelector('i').classList.toggle('fa-eye');
        this.querySelector('i').classList.toggle('fa-eye-slash');
    });
    
    function checkPasswordStrength(password) {
        let strength = 0;
        let feedback = [];
        
        if (password.length >= 8) strength += 1;
        else feedback.push('minimal 8 karakter');
        
        if (/[a-z]/.test(password)) strength += 1;
        else feedback.push('huruf kecil');
        
        if (/[A-Z]/.test(password)) strength += 1;
        else feedback.push('huruf besar');
        
        if (/[0-9]/.test(password)) strength += 1;
        else feedback.push('angka');
        
        if (/[^A-Za-z0-9]/.test(password)) strength += 1;
        else feedback.push('simbol');
        
        return { strength, feedback };
    }
    
    password.addEventListener('input', function() {
        const pwd = this.value;
        const result = checkPasswordStrength(pwd);
        
        if (pwd.length === 0) {
            passwordStrength.innerHTML = '';
            return;
        }
        
        let strengthText = '';
        let strengthClass = '';
        
        if (result.strength <= 2) {
            strengthText = 'Lemah';
            strengthClass = 'strength-weak';
        } else if (result.strength <= 3) {
            strengthText = 'Sedang';
            strengthClass = 'strength-medium';
        } else {
            strengthText = 'Kuat';
            strengthClass = 'strength-strong';
        }
        
        passwordStrength.innerHTML = `<span class="${strengthClass}">Kekuatan: ${strengthText}</span>`;
        if (result.feedback.length > 0) {
            passwordStrength.innerHTML += `<br><small>Perlu: ${result.feedback.join(', ')}</small>`;
        }
        
        checkFormValidity();
    });
    
    confirmPassword.addEventListener('input', function() {
        const pwd = password.value;
        const confirmPwd = this.value;
        
        if (confirmPwd.length === 0) {
            passwordMatch.innerHTML = '';
            return;
        }
        
        if (pwd === confirmPwd) {
            passwordMatch.innerHTML = '<span class="text-success"><i class="fas fa-check"></i> Kata sandi cocok</span>';
        } else {
            passwordMatch.innerHTML = '<span class="text-danger"><i class="fas fa-times"></i> Kata sandi tidak cocok</span>';
        }
        
        checkFormValidity();
    });
    
    function checkFormValidity() {
        const pwd = password.value;
        const confirmPwd = confirmPassword.value;
        const result = checkPasswordStrength(pwd);
        
        if (pwd.length > 0 && confirmPwd.length > 0 && pwd === confirmPwd && result.strength >= 3) {
            submitBtn.disabled = false;
            submitBtn.classList.remove('btn-secondary');
            submitBtn.classList.add('btn-primary');
        } else {
            submitBtn.disabled = true;
            submitBtn.classList.remove('btn-primary');
            submitBtn.classList.add('btn-secondary');
        }
    }
    
    const form = document.querySelector('#registerForm');
    const inputs = form.querySelectorAll('.form-control, .form-select');
    
    inputs.forEach(input => {
        input.addEventListener('focus', function() {
            this.parentElement.style.transform = 'translateX(5px)';
        });
        
        input.addEventListener('blur', function() {
            this.parentElement.style.transform = 'translateX(0)';
        });
    });
    
    form.addEventListener('submit', function(e) {
        const pwd = password.value;
        const confirmPwd = confirmPassword.value;
        
        if (pwd !== confirmPwd) {
            e.preventDefault();
            alert('Kata sandi dan konfirmasi kata sandi tidak cocok!');
            return false;
        }
        
        if (checkPasswordStrength(pwd).strength < 3) {
            e.preventDefault();
            alert('Kata sandi terlalu lemah! Gunakan minimal 8 karakter dengan kombinasi huruf besar, kecil, angka, dan simbol.');
            return false;
        }
    });
});
</script>
</body>
</html>