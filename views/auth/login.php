<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sistem Informasi Rumah Sakit</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #1e88e5, #0d47a1);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .login-card {
            background: white;
            border-radius: 15px;
            padding: 2rem;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
            width: 100%;
            max-width: 400px;
        }
    </style>
</head>
<body>

<div class="login-card">
    <div class="text-center mb-4">
        <i class="fas fa-hospital-alt text-primary" style="font-size: 3rem;"></i>
        <h4 class="mt-2">Selamat Datang</h4>
        <p class="text-muted">Sistem Informasi Rumah Sakit</p>
    </div>

    <?php if (isset($_GET['error'])): ?>
        <div class="alert alert-danger"><?= $_GET['error'] ?></div>
    <?php endif; ?>

    <?php if (isset($_GET['success'])): ?>
        <div class="alert alert-success"><?= $_GET['success'] ?></div>
    <?php endif; ?>

    <form action="index.php?controller=Auth&action=prosesLogin" method="POST">
        <div class="mb-3">
            <label for="username" class="form-label">Username</label>
            <input type="text" name="username" class="form-control" placeholder="Masukkan username" required>
        </div>
        
        <div class="mb-3">
            <label for="password" class="form-label">Password</label>
            <input type="password" name="password" class="form-control" placeholder="Masukkan password" required>
        </div>

        <div class="text-end mb-3">
            <a href="index.php?controller=Auth&action=forgotPassword" class="small">Lupa password?</a>
        </div>

        <button type="submit" class="btn btn-primary w-100">Masuk</button>
    </form>

    <div class="text-center mt-4">
        <small class="text-muted">
            Belum punya akun?
            <a href="index.php?controller=Auth&action=register">Daftar di sini</a>
        </small>
    </div>

    <div class="row mt-4">
        <div class="col-6">
            <div class="card border-primary">
                <div class="card-body text-center py-2">
                    <i class="fas fa-user-shield text-primary"></i>
                    <h6 class="mb-0 text-primary">Administrator</h6>
                    <small class="text-muted">Admin</small>
                </div>
            </div>
        </div>
        <div class="col-6">
            <div class="card border-success">
                <div class="card-body text-center py-2">
                    <i class="fas fa-user-cog text-success"></i>
                    <h6 class="mb-0 text-success">Operator</h6>
                    <small class="text-muted">Staff</small>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>