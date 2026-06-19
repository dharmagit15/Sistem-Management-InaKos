<!DOCTYPE html>
<html lang="id">
<head>
    <title>Login Admin</title>
    <link rel="stylesheet" href="style.css"> 
    <style>
        /* CSS Tambahan Khusus Login agar di tengah layar */
        body { display: flex; justify-content: center; align-items: center; height: 100vh; background: #f3f5f9; }
        .login-box { background: white; padding: 40px; border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); width: 350px; text-align: center; }
        .form-control { margin-bottom: 15px; }
        .btn-primary { width: 100%; justify-content: center; }
    </style>
</head>
<body>

    <div class="login-box">
        <h2 style="margin-bottom: 20px; color: #2c3e50;">LOGIN INAKOS</h2>
        
        <?php if(isset($_GET['pesan']) && $_GET['pesan'] == 'gagal'): ?>
            <p style="color: red; font-size: 14px;">Username / Password Salah!</p>
        <?php endif; ?>

        <form action="proses_login.php" method="POST">
            <input type="text" name="username" class="form-control" placeholder="Username" required autocomplete="off">
            <input type="password" name="password" class="form-control" placeholder="Password" required>
            <button type="submit" class="btn btn-primary">MASUK</button>
        </form>
    </div>

</body>
</html>