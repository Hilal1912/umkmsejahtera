<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - Staf Portal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f8f9fa; height: 100vh; display: flex; align-items: center; }
        .login-card { border: none; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); }
    </style>
</head>
<body>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-4">
            <div class="card login-card p-4">
                <div class="card-body">
                    <h4 class="text-center mb-4 fw-bold">ADMIN LOGIN</h4>
                    
                    <?php if(isset($_SESSION['error'])): ?>
                        <div class="alert alert-danger p-2 small text-center"><?= $_SESSION['error']; unset($_SESSION['error']); ?></div>
                    <?php endif; ?>

                    <form action="proses_login.php" method="POST">
                        <div class="mb-3">
                            <label class="form-label">Username</label>
                            <input type="text" name="username" class="form-control" required placeholder="Masukkan username">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Password</label>
                            <input type="password" name="password" class="form-control" required placeholder="******">
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label d-block">Captcha</label>
                            <div class="d-flex align-items-center mb-2">
                                <img src="captcha.php" alt="captcha" class="rounded me-2 border">
                                <input type="text" name="captcha" class="form-control" maxlength="4" placeholder="4 digit" required>
                            </div>
                            <small class="text-muted">Masukkan huruf besar/kecil dengan benar.</small>
                        </div>

                        <button type="submit" class="btn btn-primary w-100 py-2 fw-bold shadow-sm">MASUK</button>
                    </form>
                </div>
            </div>
            <p class="text-center mt-4 text-muted small">&copy; 2026 Admin Panel - Staf System</p>
        </div>
    </div>
</div>

</body>
</html>