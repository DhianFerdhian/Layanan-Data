<?php 
session_start();

if (!isset($_SESSION['user_logged_in']) || $_SESSION['user_logged_in'] !== true) {
    header("Location: login.php");
    exit();
}

require_once 'config.php';

$user_id = $_SESSION['user_id'];
$user_nama = $_SESSION['user_nama'];
$user_email = $_SESSION['user_email'];

// Ambil statistik personal user
$total_permintaan = $conn->query("SELECT COUNT(*) as total FROM (
    SELECT id FROM permintaan_data WHERE email = '$user_email'
    UNION ALL
    SELECT id FROM permintaan_skripsi WHERE email = '$user_email'
    UNION ALL
    SELECT id FROM pendaftaran_magang WHERE email = '$user_email'
    UNION ALL
    SELECT id FROM permintaan_pnbp WHERE email = '$user_email'
) as semua")->fetch_assoc()['total'] ?? 0;

// Ambil permintaan terbaru user
$requests = [];

$cuaca = $conn->query("SELECT id, created_at, jenis_data, status, 'cuaca' as tipe FROM permintaan_data WHERE email = '$user_email' ORDER BY created_at DESC LIMIT 5");
while ($row = $cuaca->fetch_assoc()) {
    $row['jenis_tampilan'] = 'Permintaan Data Cuaca';
    $requests[] = $row;
}

$skripsi = $conn->query("SELECT id, created_at, jenis_data, status, 'skripsi' as tipe FROM permintaan_skripsi WHERE email = '$user_email' ORDER BY created_at DESC LIMIT 5");
while ($row = $skripsi->fetch_assoc()) {
    $row['jenis_tampilan'] = 'Permintaan Data Skripsi';
    $requests[] = $row;
}

$magang = $conn->query("SELECT id, created_at, program_magang as jenis_data, status, 'magang' as tipe FROM pendaftaran_magang WHERE email = '$user_email' ORDER BY created_at DESC LIMIT 5");
while ($row = $magang->fetch_assoc()) {
    $row['jenis_tampilan'] = 'Pendaftaran Magang';
    $requests[] = $row;
}

$pnbp = $conn->query("SELECT id, created_at, jenis_data, status, 'pnbp' as tipe FROM permintaan_pnbp WHERE email = '$user_email' ORDER BY created_at DESC LIMIT 5");
while ($row = $pnbp->fetch_assoc()) {
    $row['jenis_tampilan'] = 'Permintaan PNBP';
    $requests[] = $row;
}

usort($requests, function($a, $b) {
    return strtotime($b['created_at']) - strtotime($a['created_at']);
});

$notifikasi = $conn->query("SELECT * FROM user_notifikasi WHERE user_id = $user_id AND dibaca = 0 ORDER BY created_at DESC LIMIT 5");
$saran_terakhir = $conn->query("SELECT saran, created_at FROM user_saran WHERE user_id = $user_id ORDER BY created_at DESC LIMIT 1")->fetch_assoc();

// Proses update profil
$update_message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_profil'])) {
    $nama_baru = $conn->real_escape_string($_POST['nama']);
    $no_wa_baru = $conn->real_escape_string($_POST['no_wa']);
    $instansi_baru = $conn->real_escape_string($_POST['instansi']);
    
    $conn->query("UPDATE users SET nama = '$nama_baru', no_wa = '$no_wa_baru', instansi = '$instansi_baru' WHERE id = $user_id");
    $_SESSION['user_nama'] = $nama_baru;
    $user_nama = $nama_baru;
    $update_message = "Profil berhasil diupdate!";
}

// Proses ganti password
$pass_message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['ganti_password'])) {
    $password_lama = $_POST['password_lama'];
    $password_baru = $_POST['password_baru'];
    $password_konfirmasi = $_POST['password_konfirmasi'];
    
    $user = $conn->query("SELECT password FROM users WHERE id = $user_id")->fetch_assoc();
    
    if (md5($password_lama) !== $user['password']) {
        $pass_message = "Password lama salah!";
    } elseif ($password_baru !== $password_konfirmasi) {
        $pass_message = "Password baru dan konfirmasi tidak sama!";
    } elseif (strlen($password_baru) < 6) {
        $pass_message = "Password minimal 6 karakter!";
    } else {
        $pass_baru_hash = md5($password_baru);
        $conn->query("UPDATE users SET password = '$pass_baru_hash' WHERE id = $user_id");
        $pass_message = "Password berhasil diubah!";
    }
}

// Proses kirim saran
$saran_message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['kirim_saran'])) {
    $saran = $conn->real_escape_string($_POST['saran']);
    $conn->query("INSERT INTO user_saran (user_id, saran) VALUES ($user_id, '$saran')");
    $saran_message = "Terima kasih atas saran Anda!";
}

$user_data = $conn->query("SELECT no_wa, instansi FROM users WHERE id = $user_id")->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BMKG Stasiun Klimatologi Jambi - <?php echo $page_title; ?></title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        /* ========== OVERRIDE UNTUK DASHBOARD ========== */
        
        /* Container agar konsisten dengan profil */
        .profile-section {
    background: white;
    padding: 30px;
    border-radius: 10px;
    margin-bottom: 30px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
}

.profile-header {
    text-align: center;
    margin-bottom: 30px;
    border-bottom: 2px solid #ffcc00;
    padding-bottom: 20px;
}

.profile-header h2 {
    color: #00337c;
    margin-bottom: 5px;
    font-size: 1.5rem;
}

.profile-header h3 {
    color: #001a33;
    margin-bottom: 15px;
    font-size: 1.2rem;
}

.profile-header img {
    margin-top: 10px;
}
        
        /* User menu di header (logout) */
        .user-menu {
            margin-left: auto;
            display: flex;
            align-items: center;
            gap: 15px;
        }
        .user-menu span {
            font-weight: bold;
        }
        .btn-logout {
            background: #dc3545;
            color: white;
            padding: 8px 15px;
            border-radius: 5px;
            text-decoration: none;
            font-size: 14px;
        }
        .btn-logout:hover {
            background: #c82333;
        }
        
        nav {
            background: #00337c;
            padding: 0;
        }
        nav ul {
            list-style: none;
            display: flex;
            margin: 0;
            padding: 0;
        }
        nav ul li a {
            display: block;
            padding: 12px 20px;
            color: white;
            text-decoration: none;
            transition: 0.3s;
        }
        nav ul li a:hover,
        nav ul li a.active {
            background: #ffcc00;
            color: #00337c;
        }
        
        /* Main content */
        main {
            padding: 30px 0;
        }
        
        /* Welcome Card - DIBUAT LEBIH NAMPAK */
        .welcome-card {
            background: linear-gradient(135deg, #00337c 0%, #001a33 100%);
            color: white;
            padding: 30px;
            border-radius: 10px;
            margin-bottom: 30px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        .welcome-card h2 {
    margin-bottom: 10px;
    font-size: 1.8rem;
    color: #ffcc00;  
}

.welcome-card h2 span {
    font-weight: bold;
}
        .welcome-card p {
            font-size: 1rem;
            opacity: 0.95;
        }
        
        /* Stats Grid */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        .stat-card {
            background: white;
            padding: 20px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            gap: 15px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.05);
            transition: transform 0.2s;
        }
        .stat-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        .stat-icon {
            font-size: 45px;
        }
        .stat-info h3 {
            font-size: 28px;
            color: #00337c;
            margin: 0;
        }
        .stat-info p {
            color: #666;
            margin: 5px 0 0;
            font-size: 13px;
        }
        
        /* Dashboard Grid */
        .dashboard-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 25px;
        }
        
        /* Card */
        .card {
            background: white;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.05);
        }
        .card h3 {
            margin-top: 0;
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 2px solid #e0e0e0;
            color: #00337c;
        }
        
        /* Quick Buttons */
        .quick-buttons {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }
        .quick-btn {
            display: block;
            background: #e8f4f8;
            color: #00337c;
            padding: 12px 15px;
            border-radius: 5px;
            text-decoration: none;
            transition: 0.3s;
        }
        .quick-btn:hover {
            background: #00337c;
            color: white;
            transform: translateX(5px);
        }
        
        /* Riwayat Table */
        .riwayat-table {
            width: 100%;
            border-collapse: collapse;
        }
        .riwayat-table th,
        .riwayat-table td {
            padding: 10px 8px;
            text-align: left;
            border-bottom: 1px solid #eee;
            font-size: 13px;
        }
        .riwayat-table th {
            background: #f5f5f5;
            color: #00337c;
            font-weight: bold;
        }
        
        /* Status Badges */
        .status-badge {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: bold;
        }
        .status-pending {
            background: #ff9800;
            color: white;
        }
        .status-proses {
            background: #2196f3;
            color: white;
        }
        .status-selesai {
            background: #4caf50;
            color: white;
        }
        
        /* Form */
        .form-group {
            margin-bottom: 15px;
        }
        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
            font-size: 13px;
            color: #00337c;
        }
        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-family: inherit;
        }
        .btn-submit {
            background: #00337c;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-weight: bold;
            transition: 0.3s;
        }
        .btn-submit:hover {
            background: #ffcc00;
            color: #00337c;
        }
        
        /* Alerts */
        .alert-success {
            background: #d4edda;
            color: #155724;
            padding: 12px;
            border-radius: 5px;
            margin-bottom: 15px;
            border-left: 4px solid #28a745;
        }
        .alert-error {
            background: #f8d7da;
            color: #721c24;
            padding: 12px;
            border-radius: 5px;
            margin-bottom: 15px;
            border-left: 4px solid #dc3545;
        }
        
        /* Notifikasi */
        .notifikasi-card {
            background: white;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 30px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.05);
        }
        .notifikasi-card h3 {
            margin-bottom: 15px;
            color: #00337c;
        }
        .notifikasi-item {
            display: flex;
            gap: 15px;
            padding: 12px 0;
            border-bottom: 1px solid #eee;
        }
        .notif-icon {
            font-size: 24px;
        }
        .notif-content {
            flex: 1;
        }
        .notif-content strong {
            display: block;
            margin-bottom: 5px;
        }
        .notif-content p {
            color: #666;
            font-size: 13px;
            margin-bottom: 5px;
        }
        .notif-content small {
            color: #999;
            font-size: 11px;
        }
        
        /* Saran Terakhir */
        .saran-terakhir {
            background: #f0f7ff;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 15px;
            font-size: 13px;
            border-left: 3px solid #ffcc00;
        }
        .empty-text {
            text-align: center;
            padding: 30px;
            color: #999;
        }
        
        /* Footer - SAMA DENGAN PROFIL */
        footer {
            background: #001a33;
            color: white;
            text-align: center;
            padding: 20px;
            margin-top: 50px;
            font-size: 0.9rem;
        }
        
        /* Chat Widget */
        .chat-widget {
            position: fixed;
            bottom: 20px;
            right: 20px;
            width: 350px;
            background: white;
            border-radius: 12px;
            box-shadow: 0 5px 25px rgba(0,0,0,0.2);
            z-index: 1000;
        }
        .chat-widget-header {
            background: linear-gradient(135deg, #00337c 0%, #001a33 100%);
            color: white;
            padding: 12px 16px;
            border-radius: 12px 12px 0 0;
            cursor: pointer;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .chat-widget-title {
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .chat-icon {
            font-size: 20px;
        }
        .chat-toggle-icon {
            font-size: 12px;
            transition: transform 0.3s;
        }
        .chat-widget-header.open .chat-toggle-icon {
            transform: rotate(180deg);
        }
        .chat-widget-body {
            height: 450px;
            display: flex;
            flex-direction: column;
            background: #f8f9fa;
            border-radius: 0 0 12px 12px;
        }
        .chat-toolbar {
            padding: 8px 12px;
            background: white;
            border-bottom: 1px solid #e0e0e0;
            display: flex;
            justify-content: flex-end;
        }
        .chat-delete-all-btn {
            background: #dc3545;
            color: white;
            border: none;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
            cursor: pointer;
        }
        .chat-delete-all-btn:hover {
            background: #c82333;
        }
        .chat-messages-area {
            flex: 1;
            overflow-y: auto;
            padding: 15px;
            display: flex;
            flex-direction: column;
            gap: 10px;
        }
        .chat-empty-state {
            text-align: center;
            padding: 40px 20px;
            color: #999;
        }
        .chat-empty-state .empty-icon {
            font-size: 48px;
            margin-bottom: 10px;
        }
        .chat-message {
            display: flex;
            flex-direction: column;
            max-width: 85%;
            position: relative;
            margin-bottom: 10px;
        }
        .chat-message-user {
            align-self: flex-end;
        }
        .chat-message-admin {
            align-self: flex-start;
        }
        .chat-bubble {
            padding: 10px 14px;
            border-radius: 18px;
            word-wrap: break-word;
            font-size: 13px;
            line-height: 1.4;
        }
        .chat-message-user .chat-bubble {
            background: #00337c;
            color: white;
            border-radius: 18px 18px 4px 18px;
        }
        .chat-message-admin .chat-bubble {
            background: white;
            color: #333;
            border-radius: 18px 18px 18px 4px;
            box-shadow: 0 1px 2px rgba(0,0,0,0.1);
        }
        .chat-message-actions {
            position: absolute;
            top: -10px;
            right: 0;
            display: none;
            gap: 5px;
            background: white;
            border-radius: 20px;
            padding: 2px 8px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        }
        .chat-message-user:hover .chat-message-actions {
            display: flex;
        }
        .chat-edit-btn, .chat-delete-msg-btn {
            background: none;
            border: none;
            cursor: pointer;
            font-size: 12px;
            padding: 2px 5px;
            border-radius: 3px;
        }
        .chat-edit-btn:hover {
            background: #ffc107;
            color: #333;
        }
        .chat-delete-msg-btn:hover {
            background: #dc3545;
            color: white;
        }
        .chat-time {
            font-size: 10px;
            color: #999;
            margin-top: 4px;
            margin-left: 8px;
        }
        .chat-message-user .chat-time {
            text-align: right;
            margin-right: 8px;
        }
        .chat-input-area-widget {
            padding: 12px;
            background: white;
            border-top: 1px solid #e0e0e0;
            border-radius: 0 0 12px 12px;
        }
        .chat-input-widget {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 8px;
            resize: vertical;
            font-family: inherit;
            font-size: 13px;
            box-sizing: border-box;
        }
        .chat-input-buttons {
            margin-top: 8px;
        }
        .chat-send-btn {
            width: 100%;
            background: #00337c;
            color: white;
            border: none;
            padding: 8px;
            border-radius: 8px;
            cursor: pointer;
            font-weight: bold;
        }
        .chat-send-btn:hover {
            background: #ffcc00;
            color: #00337c;
        }
        .chat-unread-badge {
            background: #dc3545;
            color: white;
            border-radius: 12px;
            padding: 2px 8px;
            font-size: 11px;
            margin-left: 5px;
        }
        
        /* Modal Edit */
        .modal-overlay {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0,0,0,0.5);
            z-index: 2000;
        }
        .edit-modal {
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 5px 25px rgba(0,0,0,0.3);
            z-index: 2001;
            width: 320px;
        }
        .edit-modal textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            margin-bottom: 10px;
            resize: vertical;
            font-family: inherit;
        }
        .edit-modal-buttons {
            display: flex;
            gap: 10px;
            justify-content: flex-end;
        }
        .edit-save {
            background: #28a745;
            color: white;
            padding: 8px 15px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        .edit-cancel {
            background: #6c757d;
            color: white;
            padding: 8px 15px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        
        @media (max-width: 768px) {
            .dashboard-grid {
                grid-template-columns: 1fr;
            }
            .stats-grid {
                grid-template-columns: 1fr;
            }
            header .container {
                flex-direction: column;
                text-align: center;
            }
            .user-menu {
                margin-left: 0;
            }
            nav ul {
                flex-wrap: wrap;
                justify-content: center;
            }
        }
        
        @media (max-width: 480px) {
            .chat-widget {
                width: calc(100% - 40px);
                right: 20px;
                left: 20px;
                bottom: 20px;
            }
        }
    </style>
</head>
<body>
    <!-- HEADER - SAMA PERSIS DENGAN PROFIL.PHP -->
    <header>
        <div class="container">
            <a href="dashboard-user.php">
                <img src="assets/logo-bmkg.webp" alt="BMKG JAMBI" width="80" style="cursor: pointer;" />
            </a>
            <div>
                <h1>Stasiun Klimatologi Jambi</h1>
                <p>Badan Meteorologi, Klimatologi, dan Geofisika</p>
            </div>
            <div class="user-menu">
                <span>👤 <?php echo htmlspecialchars($user_nama); ?></span>
                <a href="logout-user.php" class="btn-logout">Logout</a>
            </div>
        </div>
    </header>

    <!-- NAVBAR - SAMA PERSIS DENGAN PROFIL.PHP -->
    <nav>
        <div class="container">
            <ul>
                <li><a href="dashboard-user.php" class="active">Dashboard</a></li>
                <li><a href="profil.php">Profil</a></li>
                <li><a href="pelayanan-data.php">Pelayanan Data</a></li>
                <li><a href="informasi-magang.php">Informasi Magang</a></li>
            </ul>
        </div>
    </nav>

    <main>
        <div class="container">
            <!-- WELCOME CARD - NAMA USER DIBUAT NAMPAK -->
            <div class="welcome-card">
                <h2>Selamat Datang, <span><?php echo htmlspecialchars($user_nama); ?></span>! 👋</h2>
                <p>Anda telah login sebagai User. Silakan ajukan permintaan data melalui menu di bawah.</p>
            </div>

            <!-- STATISTIK -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon">📋</div>
                    <div class="stat-info">
                        <h3><?php echo $total_permintaan; ?></h3>
                        <p>Total Permintaan Anda</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">⏳</div>
                    <div class="stat-info">
                        <h3 id="pendingCount">0</h3>
                        <p>Menunggu Diproses</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">✅</div>
                    <div class="stat-info">
                        <h3 id="selesaiCount">0</h3>
                        <p>Data Selesai</p>
                    </div>
                </div>
            </div>

            <!-- NOTIFIKASI -->
            <?php if ($notifikasi && $notifikasi->num_rows > 0): ?>
            <div class="notifikasi-card">
                <h3>🔔 Notifikasi</h3>
                <div class="notifikasi-list">
                    <?php while ($notif = $notifikasi->fetch_assoc()): ?>
                    <div class="notifikasi-item">
                        <div class="notif-icon">📧</div>
                        <div class="notif-content">
                            <strong><?php echo htmlspecialchars($notif['judul']); ?></strong>
                            <p><?php echo htmlspecialchars($notif['pesan']); ?></p>
                            <small><?php echo date('d/m/Y H:i', strtotime($notif['created_at'])); ?></small>
                        </div>
                    </div>
                    <?php endwhile; ?>
                </div>
            </div>
            <?php endif; ?>

            <!-- DASHBOARD GRID -->
            <div class="dashboard-grid">
                <!-- Card Akses Cepat -->
                <div class="card">
                    <h3>⚡ Akses Cepat</h3>
                    <div class="quick-buttons">
                        <a href="pelayanan-data.php" class="quick-btn">📝 Permintaan Data Nol Rupiah</a>
                        <a href="pelayanan-pnbp.php" class="quick-btn">💰 Permintaan PNBP</a>
                        <a href="permintaan-data-skripsi.php" class="quick-btn">📚 Permintaan Data Skripsi</a>
                        <a href="informasi-magang.php" class="quick-btn">🎓 Pendaftaran Magang</a>
                    </div>
                </div>

                <!-- Card Riwayat Permintaan -->
                <div class="card">
                    <h3>📋 Riwayat Permintaan Anda</h3>
                    <?php if (count($requests) > 0): ?>
                    <table class="riwayat-table">
                        <thead>
                            <tr><th>Tanggal</th><th>Jenis</th><th>Detail</th><th>Status</th>
                        </thead>
                        <tbody>
                        <?php foreach ($requests as $req): ?>
                            <tr>
                                <td><?php echo date('d/m/Y', strtotime($req['created_at'])); ?></td>
                                <td><?php echo $req['jenis_tampilan']; ?></td>
                                <td><?php echo htmlspecialchars(substr($req['jenis_data'] ?? '-', 0, 30)); ?></td>
                                <td>
                                    <?php if ($req['status'] == 'pending'): ?>
                                        <span class="status-badge status-pending">⏳ Menunggu</span>
                                    <?php elseif ($req['status'] == 'proses'): ?>
                                        <span class="status-badge status-proses">🔄 Diproses</span>
                                    <?php else: ?>
                                        <span class="status-badge status-selesai">✅ Selesai</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                    <?php else: ?>
                    <p class="empty-text">Belum ada permintaan. Silakan ajukan permintaan data.</p>
                    <?php endif; ?>
                </div>

                <!-- Card Edit Profil -->
                <div class="card">
                    <h3>✏️ Edit Profil</h3>
                    <?php if ($update_message): ?>
                        <div class="alert-success"><?php echo $update_message; ?></div>
                    <?php endif; ?>
                    <form method="POST">
                        <div class="form-group">
                            <label>Nama Lengkap</label>
                            <input type="text" name="nama" value="<?php echo htmlspecialchars($user_nama); ?>" required>
                        </div>
                        <div class="form-group">
                            <label>Email</label>
                            <input type="email" value="<?php echo htmlspecialchars($user_email); ?>" disabled>
                            <small>Email tidak dapat diubah</small>
                        </div>
                        <div class="form-group">
                            <label>No. WhatsApp</label>
                            <input type="tel" name="no_wa" value="<?php echo htmlspecialchars($user_data['no_wa'] ?? ''); ?>">
                        </div>
                        <div class="form-group">
                            <label>Instansi/Profesi</label>
                            <input type="text" name="instansi" value="<?php echo htmlspecialchars($user_data['instansi'] ?? ''); ?>">
                        </div>
                        <button type="submit" name="update_profil" class="btn-submit">Update Profil</button>
                    </form>
                </div>

                <!-- Card Ganti Password -->
                <div class="card">
                    <h3>🔒 Ganti Password</h3>
                    <?php if ($pass_message): ?>
                        <div class="alert-<?php echo strpos($pass_message, 'berhasil') !== false ? 'success' : 'error'; ?>">
                            <?php echo $pass_message; ?>
                        </div>
                    <?php endif; ?>
                    <form method="POST">
                        <div class="form-group">
                            <label>Password Lama</label>
                            <input type="password" name="password_lama" required>
                        </div>
                        <div class="form-group">
                            <label>Password Baru (min. 6)</label>
                            <input type="password" name="password_baru" required>
                        </div>
                        <div class="form-group">
                            <label>Konfirmasi Password</label>
                            <input type="password" name="password_konfirmasi" required>
                        </div>
                        <button type="submit" name="ganti_password" class="btn-submit">Ganti Password</button>
                    </form>
                </div>

                <!-- Card Saran & Masukan -->
                <div class="card">
                    <h3>💬 Saran & Masukan</h3>
                    <?php if ($saran_message): ?>
                        <div class="alert-success"><?php echo $saran_message; ?></div>
                    <?php endif; ?>
                    <?php if ($saran_terakhir): ?>
                    <div class="saran-terakhir">
                        <small>Saran terakhir (<?php echo date('d/m/Y', strtotime($saran_terakhir['created_at'])); ?>):</small>
                        <p>"<?php echo htmlspecialchars(substr($saran_terakhir['saran'], 0, 100)); ?>"</p>
                    </div>
                    <?php endif; ?>
                    <form method="POST">
                        <div class="form-group">
                            <textarea name="saran" rows="4" placeholder="Tulis saran Anda..." required></textarea>
                        </div>
                        <button type="submit" name="kirim_saran" class="btn-submit">Kirim Saran</button>
                    </form>
                </div>
            </div>
        </div>
    </main>

    <!-- FOOTER - SAMA DENGAN PROFIL -->
    <footer>
        <div class="container">
            <p>&copy; <?php echo date('Y'); ?> BMKG Stasiun Klimatologi Jambi. All rights reserved.</p>
        </div>
    </footer>

    <!-- CHAT WIDGET -->
    <div id="chatWidget" class="chat-widget">
        <div class="chat-widget-header" onclick="toggleChat()">
            <div class="chat-widget-title">
                <span class="chat-icon">💬</span>
                <span>Hubungi Admin</span>
            </div>
            <div class="chat-widget-actions">
                <span id="chatUnreadBadge" class="chat-unread-badge" style="display:none;">0</span>
                <span class="chat-toggle-icon">▼</span>
            </div>
        </div>
        <div class="chat-widget-body" id="chatWidgetBody" style="display: none;">
            <div class="chat-toolbar">
                <button id="deleteAllChatBtn" class="chat-delete-all-btn" title="Hapus semua chat">🗑️ Hapus Semua Chat</button>
            </div>
            <div class="chat-messages-area" id="chatMessagesArea">
                <div class="chat-empty-state">
                    <div class="empty-icon">💬</div>
                    <p>Kirim pesan ke admin BMKG</p>
                    <small>Admin akan membalas dalam jam kerja</small>
                </div>
            </div>
            <div class="chat-input-area-widget">
                <textarea id="chatInput" class="chat-input-widget" placeholder="Tulis pesan Anda..." rows="2"></textarea>
                <div class="chat-input-buttons">
                    <button id="sendChatBtn" class="chat-send-btn">Kirim</button>
                </div>
            </div>
        </div>
    </div>

    <script>
    // Hitung statistik
    <?php 
    $pending = 0; $selesai = 0;
    foreach ($requests as $req) {
        if ($req['status'] == 'pending') $pending++;
        if ($req['status'] == 'selesai') $selesai++;
    }
    ?>
    document.getElementById('pendingCount').innerText = <?php echo $pending; ?>;
    document.getElementById('selesaiCount').innerText = <?php echo $selesai; ?>;

    // Chat Widget Functions
    let chatRefreshInterval = null;
    let isLoadingMessages = false;

    function toggleChat() {
        const body = document.getElementById('chatWidgetBody');
        const header = document.querySelector('.chat-widget-header');
        const isVisible = body.style.display !== 'none';
        
        if (isVisible) {
            body.style.display = 'none';
            header.classList.remove('open');
            if (chatRefreshInterval) {
                clearInterval(chatRefreshInterval);
                chatRefreshInterval = null;
            }
        } else {
            body.style.display = 'flex';
            header.classList.add('open');
            loadChatMessages();
            if (chatRefreshInterval) clearInterval(chatRefreshInterval);
            chatRefreshInterval = setInterval(loadChatMessages, 5000);
        }
    }

    async function loadChatMessages() {
        if (isLoadingMessages) return;
        isLoadingMessages = true;
        
        try {
            const response = await fetch('chat/load.php');
            const data = await response.json();
            
            const container = document.getElementById('chatMessagesArea');
            
            if (data.messages && data.messages.length > 0) {
                if (container.querySelector('.chat-empty-state')) {
                    container.innerHTML = '';
                }
                
                data.messages.forEach(msg => {
                    if (document.getElementById('chat-msg-' + msg.id)) return;
                    
                    const div = document.createElement('div');
                    div.id = 'chat-msg-' + msg.id;
                    div.className = `chat-message ${msg.is_from_user == 1 ? 'chat-message-user' : 'chat-message-admin'}`;
                    
                    let content = `<div class="chat-bubble">`;
                    content += `<div class="chat-bubble-text">${escapeHtml(msg.pesan)}</div>`;
                    content += `<div class="chat-time">${msg.time}</div>`;
                    content += `</div>`;
                    
                    if (msg.is_from_user == 1) {
                        content += `<div class="chat-message-actions">
                            <button class="chat-edit-btn" onclick="editMessage(${msg.id}, '${escapeHtml(msg.pesan).replace(/'/g, "\\'")}')">✏️</button>
                            <button class="chat-delete-msg-btn" onclick="deleteMessage(${msg.id})">🗑️</button>
                        </div>`;
                    }
                    
                    div.innerHTML = content;
                    container.appendChild(div);
                });
                
                container.scrollTop = container.scrollHeight;
                
                const unreadCount = data.messages.filter(m => m.is_from_user == 0).length;
                const badge = document.getElementById('chatUnreadBadge');
                if (unreadCount > 0) {
                    badge.style.display = 'inline-block';
                    badge.textContent = unreadCount;
                } else {
                    badge.style.display = 'none';
                }
            }
        } catch (error) {
            console.error('Error loading messages:', error);
        } finally {
            isLoadingMessages = false;
        }
    }

    async function sendChatMessage() {
        const input = document.getElementById('chatInput');
        const pesan = input.value.trim();
        
        if (!pesan) return;
        
        const sendBtn = document.getElementById('sendChatBtn');
        sendBtn.disabled = true;
        sendBtn.textContent = 'Mengirim...';
        
        try {
            const response = await fetch('chat/send.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ pesan: pesan })
            });
            const data = await response.json();
            
            if (data.success) {
                input.value = '';
                loadChatMessages();
            } else {
                alert('Gagal mengirim pesan: ' + (data.message || 'Terjadi kesalahan'));
            }
        } catch (error) {
            console.error('Error sending message:', error);
            alert('Gagal mengirim pesan');
        } finally {
            sendBtn.disabled = false;
            sendBtn.textContent = 'Kirim';
        }
    }

    function editMessage(messageId, oldPesan) {
        const overlay = document.createElement('div');
        overlay.className = 'modal-overlay';
        overlay.id = 'editOverlay';
        
        const modal = document.createElement('div');
        modal.className = 'edit-modal';
        modal.innerHTML = `
            <textarea id="editMessageInput" rows="3">${oldPesan}</textarea>
            <div class="edit-modal-buttons">
                <button class="edit-save" onclick="saveEditMessage(${messageId})">Simpan</button>
                <button class="edit-cancel" onclick="closeEditModal()">Batal</button>
            </div>
        `;
        
        document.body.appendChild(overlay);
        document.body.appendChild(modal);
        document.getElementById('editMessageInput').focus();
    }

    async function saveEditMessage(messageId) {
        const newPesan = document.getElementById('editMessageInput').value.trim();
        if (!newPesan) {
            alert('Pesan tidak boleh kosong');
            return;
        }
        
        try {
            const response = await fetch('chat/edit-message.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ message_id: messageId, pesan: newPesan })
            });
            const data = await response.json();
            
            if (data.success) {
                closeEditModal();
                loadChatMessages();
            } else {
                alert('Gagal mengedit pesan: ' + data.message);
            }
        } catch (error) {
            console.error('Error editing message:', error);
            alert('Gagal mengedit pesan');
        }
    }

    async function deleteMessage(messageId) {
        if (!confirm('Hapus pesan ini?')) return;
        
        try {
            const response = await fetch('chat/delete-message.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ message_id: messageId })
            });
            const data = await response.json();
            
            if (data.success) {
                const msgElement = document.getElementById('chat-msg-' + messageId);
                if (msgElement) msgElement.remove();
                
                if (document.getElementById('chatMessagesArea').children.length === 0) {
                    document.getElementById('chatMessagesArea').innerHTML = `
                        <div class="chat-empty-state">
                            <div class="empty-icon">💬</div>
                            <p>Kirim pesan ke admin BMKG</p>
                            <small>Admin akan membalas dalam jam kerja</small>
                        </div>
                    `;
                }
            } else {
                alert('Gagal menghapus pesan: ' + data.message);
            }
        } catch (error) {
            console.error('Error deleting message:', error);
            alert('Gagal menghapus pesan');
        }
    }

    async function deleteAllChat() {
        if (confirm('Hapus SEMUA riwayat chat? Tindakan ini TIDAK DAPAT DIBATALKAN!')) {
            try {
                const response = await fetch('chat/delete-all-user.php', { method: 'POST' });
                const data = await response.json();
                
                if (data.success) {
                    document.getElementById('chatMessagesArea').innerHTML = `
                        <div class="chat-empty-state">
                            <div class="empty-icon">💬</div>
                            <p>Kirim pesan ke admin BMKG</p>
                            <small>Admin akan membalas dalam jam kerja</small>
                        </div>
                    `;
                    const badge = document.getElementById('chatUnreadBadge');
                    badge.style.display = 'none';
                    alert('✅ Semua riwayat chat berhasil dihapus');
                } else {
                    alert('Gagal menghapus chat');
                }
            } catch (error) {
                console.error('Error deleting chat:', error);
                alert('Gagal menghapus chat');
            }
        }
    }

    function closeEditModal() {
        const overlay = document.getElementById('editOverlay');
        const modals = document.querySelectorAll('.edit-modal');
        if (overlay) overlay.remove();
        modals.forEach(modal => modal.remove());
    }

    function escapeHtml(text) {
        if (!text) return '';
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }

    // Event listeners
    document.getElementById('sendChatBtn').onclick = sendChatMessage;
    document.getElementById('deleteAllChatBtn').onclick = deleteAllChat;
    document.getElementById('chatInput').addEventListener('keypress', (e) => {
        if (e.key === 'Enter' && !e.shiftKey) {
            e.preventDefault();
            sendChatMessage();
        }
    });

    // Load messages on page load
    document.addEventListener('DOMContentLoaded', () => {
        loadChatMessages();
    });

    document.addEventListener('visibilitychange', () => {
        if (!document.hidden && document.getElementById('chatWidgetBody').style.display !== 'none') {
            loadChatMessages();
        }
    });
    </script>
</body>
</html>