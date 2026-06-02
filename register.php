<?php 
session_start();

require_once 'config.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    $confirm_password = trim($_POST['confirm_password']);
    $no_wa = trim($_POST['no_wa']);
    $instansi = trim($_POST['instansi']);
    
    if (empty($nama) || empty($email) || empty($password)) {
        $error = "Nama, Email, dan Password wajib diisi!";
    } elseif ($password !== $confirm_password) {
        $error = "Password dan Konfirmasi Password tidak sama!";
    } elseif (strlen($password) < 6) {
        $error = "Password minimal 6 karakter!";
    } else {
        $check = $conn->query("SELECT id FROM users WHERE email = '$email'");
        if ($check && $check->num_rows > 0) {
            $error = "Email sudah terdaftar! Gunakan email lain.";
        } else {
            $hashed_password = md5($password);
            $sql = "INSERT INTO users (nama, email, password, no_wa, instansi, role) 
                    VALUES ('$nama', '$email', '$hashed_password', '$no_wa', '$instansi', 'user')";
            if ($conn->query($sql)) {
                $success = "Pendaftaran berhasil! Silakan <a href='login.php'>login</a>.";
            } else {
                $error = "Gagal mendaftar: " . $conn->error;
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar - BMKG Jambi</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        body {
            background: linear-gradient(135deg, #00337c 0%, #001a33 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .auth-container {
            width: 100%;
            max-width: 500px;
            padding: 20px;
        }
        .auth-box {
            background: white;
            border-radius: 10px;
            padding: 40px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }
        .auth-header {
            text-align: center;
            margin-bottom: 30px;
        }
        .auth-header h2 {
            color: #00337c;
        }
        .form-group {
            margin-bottom: 20px;
        }
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
        }
        .form-group input {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 5px;
        }
        .btn-auth {
            width: 100%;
            padding: 12px;
            background: #00337c;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            font-weight: bold;
        }
        .btn-auth:hover {
            background: #ffcc00;
            color: #00337c;
        }
        .alert {
            padding: 12px;
            border-radius: 5px;
            margin-bottom: 20px;
            text-align: center;
        }
        .alert-error {
            background: #f8d7da;
            color: #721c24;
        }
        .alert-success {
            background: #d4edda;
            color: #155724;
        }
        .auth-footer {
            margin-top: 20px;
            text-align: center;
        }
        .auth-footer a {
            color: #00337c;
            text-decoration: none;
        }
    </style>
</head>
<body>
    <div class="auth-container">
        <div class="auth-box">
            <div class="auth-header">
                <img src="assets/logo-bmkg.webp" alt="BMKG Jambi" width="80">
                <h2>Daftar Akun</h2>
                <p>Buat akun baru untuk mengakses layanan</p>
            </div>
            
            <?php if ($error): ?>
                <div class="alert alert-error"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <?php if ($success): ?>
                <div class="alert alert-success"><?php echo $success; ?></div>
            <?php else: ?>
            <form method="POST" action="">
                <div class="form-group">
                    <label>Nama Lengkap *</label>
                    <input type="text" name="nama" required>
                </div>
                <div class="form-group">
                    <label>Email *</label>
                    <input type="email" name="email" required>
                </div>
                <div class="form-group">
                    <label>Password * (min. 6 karakter)</label>
                    <input type="password" name="password" required>
                </div>
                <div class="form-group">
                    <label>Konfirmasi Password *</label>
                    <input type="password" name="confirm_password" required>
                </div>
                <div class="form-group">
                    <label>No. WhatsApp</label>
                    <input type="tel" name="no_wa">
                </div>
                <div class="form-group">
                    <label>Instansi/Profesi</label>
                    <input type="text" name="instansi" placeholder="Mahasiswa, Swasta, PNS, dll">
                </div>
                <button type="submit" class="btn-auth">Daftar</button>
            </form>
            <?php endif; ?>
            
            <div class="auth-footer">
                <p>Sudah punya akun? <a href="login.php">Login di sini</a></p>
                <p><a href="beranda-utama.php">← Kembali ke Beranda</a></p>
            </div>
        </div>
    </div>
</body>
</html>