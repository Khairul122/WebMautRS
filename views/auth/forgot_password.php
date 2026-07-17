<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lupa Password - Sistem Informasi Rumah Sakit</title>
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
        <i class="fas fa-key text-primary" style="font-size: 3rem;"></i>
        <h4 class="mt-2">Lupa Password</h4>
        <p class="text-muted">Masukkan email akun Anda untuk menerima tautan reset password</p>
    </div>

    <?php if (isset($_GET['error'])): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($_GET['error']) ?></div>
    <?php endif; ?>

    <form action="index.php?controller=Auth&action=prosesForgotPassword" method="POST">
        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" name="email" class="form-control" placeholder="Masukkan email terdaftar" required>
        </div>

        <button type="submit" class="btn btn-primary w-100">Kirim Tautan Reset</button>
    </form>

    <div class="text-center mt-4">
        <small class="text-muted">
            Ingat password Anda?
            <a href="index.php?controller=Auth&action=login">Masuk di sini</a>
        </small>
    </div>
</div>

</body>
</html>
