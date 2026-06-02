<?php
session_start();

// Cek login dan role admin
if (!isset($_SESSION['user_logged_in']) || $_SESSION['user_logged_in'] !== true) {
    header("Location: ../login.php");
    exit();
}

if ($_SESSION['user_role'] !== 'admin') {
    header("Location: ../dashboard-user.php");
    exit();
}

include '../config.php';

// Ambil data statistik dari database
$total_permintaan_cuaca = $conn->query("SELECT COUNT(*) as total FROM permintaan_data")->fetch_assoc()['total'] ?? 0;
$total_permintaan_pnbp = $conn->query("SELECT COUNT(*) as total FROM permintaan_pnbp")->fetch_assoc()['total'] ?? 0;
$total_permintaan_skripsi = $conn->query("SELECT COUNT(*) as total FROM permintaan_skripsi")->fetch_assoc()['total'] ?? 0;
$total_pendaftaran_magang = $conn->query("SELECT COUNT(*) as total FROM pendaftaran_magang")->fetch_assoc()['total'] ?? 0;
$total_survey = $conn->query("SELECT COUNT(*) as total FROM survey_masyarakat")->fetch_assoc()['total'] ?? 0;

$total_pending_cuaca = $conn->query("SELECT COUNT(*) as total FROM permintaan_data WHERE status = 'pending'")->fetch_assoc()['total'] ?? 0;
$total_pending_pnbp = $conn->query("SELECT COUNT(*) as total FROM permintaan_pnbp WHERE status = 'pending'")->fetch_assoc()['total'] ?? 0;
$total_pending_skripsi = $conn->query("SELECT COUNT(*) as total FROM permintaan_skripsi WHERE status = 'pending'")->fetch_assoc()['total'] ?? 0;
$total_pending_magang = $conn->query("SELECT COUNT(*) as total FROM pendaftaran_magang WHERE status = 'pending'")->fetch_assoc()['total'] ?? 0;
$total_pending = $total_pending_cuaca + $total_pending_pnbp + $total_pending_skripsi + $total_pending_magang;

// Ambil 5 permintaan terbaru dari semua tabel
$recent_requests = [];

$cuaca = $conn->query("SELECT 'cuaca' as jenis, id, nama_pemohon as nama, created_at as tanggal, status FROM permintaan_data ORDER BY created_at DESC LIMIT 3");
while ($row = $cuaca->fetch_assoc()) {
    $row['jenis_tampilan'] = 'Permintaan Data Nol Rupiah';
    $recent_requests[] = $row;
}

$pnbp = $conn->query("SELECT 'pnbp' as jenis, id, nama_instansi as nama, created_at as tanggal, status FROM permintaan_pnbp ORDER BY created_at DESC LIMIT 3");
while ($row = $pnbp->fetch_assoc()) {
    $row['jenis_tampilan'] = 'Permintaan PNBP';
    $recent_requests[] = $row;
}

$skripsi = $conn->query("SELECT 'skripsi' as jenis, id, nama_mahasiswa as nama, created_at as tanggal, status FROM permintaan_skripsi ORDER BY created_at DESC LIMIT 3");
while ($row = $skripsi->fetch_assoc()) {
    $row['jenis_tampilan'] = 'Permintaan Data Skripsi';
    $recent_requests[] = $row;
}

$magang = $conn->query("SELECT 'magang' as jenis, id, nama, created_at as tanggal, status FROM pendaftaran_magang ORDER BY created_at DESC LIMIT 3");
while ($row = $magang->fetch_assoc()) {
    $row['jenis_tampilan'] = 'Pendaftaran Magang';
    $recent_requests[] = $row;
}

$survey = $conn->query("SELECT 'survey' as jenis, id, nama, created_at as tanggal, NULL as status FROM survey_masyarakat ORDER BY created_at DESC LIMIT 3");
while ($row = $survey->fetch_assoc()) {
    $row['jenis_tampilan'] = 'Survey Masyarakat';
    $row['status'] = 'selesai';
    $recent_requests[] = $row;
}

usort($recent_requests, function($a, $b) {
    return strtotime($b['tanggal']) - strtotime($a['tanggal']);
});

$recent_requests = array_slice($recent_requests, 0, 5);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - BMKG Stasiun Klimatologi Jambi</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #f0f2f5; }
        
        /* Admin Container */
        .admin-container { display: flex; min-height: 100vh; }
        
        /* Sidebar */
        .sidebar { 
            width: 280px; 
            background: linear-gradient(180deg, #001a33 0%, #000d1a 100%);
            color: white; 
            position: fixed; 
            left: 0; 
            top: 0; 
            bottom: 0;
            overflow-y: auto;
            z-index: 100;
            box-shadow: 2px 0 10px rgba(0,0,0,0.1);
        }
        .sidebar-header { 
            padding: 25px 20px; 
            text-align: center; 
            border-bottom: 1px solid #003366;
            margin-bottom: 20px;
        }
        .sidebar-header img { 
            width: 70px; 
            margin-bottom: 15px;
            background: white;
            border-radius: 10px;
            padding: 5px;
        }
        .sidebar-header h3 { font-size: 18px; color: #ffcc00; }
        .sidebar-header p { font-size: 11px; opacity: 0.7; margin-top: 5px; }
        .sidebar-menu { list-style: none; padding: 0; margin: 0; }
        .sidebar-menu li a { 
            display: block; 
            padding: 14px 24px; 
            color: #ddd; 
            text-decoration: none; 
            transition: all 0.3s ease;
            font-size: 14px;
            border-left: 3px solid transparent;
        }
        .sidebar-menu li a:hover, .sidebar-menu li a.active { 
            background: #003366; 
            color: #ffcc00;
            border-left-color: #ffcc00;
        }
        
        /* Dropdown */
        .dropdown { position: relative; }
        .dropdown-btn {
            display: flex;
            align-items: center;
            justify-content: space-between;
            width: 100%;
            background: none;
            border: none;
            color: #ddd;
            padding: 14px 24px;
            font-size: 14px;
            cursor: pointer;
            text-align: left;
        }
        .dropdown-btn:hover { background: #003366; color: #ffcc00; }
        .dropdown-content {
            display: none;
            list-style: none;
            padding: 0;
            margin: 0;
            background: #002244;
        }
        .dropdown-content li a {
            display: block;
            padding: 10px 24px 10px 48px;
            color: #bbb;
            text-decoration: none;
            font-size: 13px;
        }
        .dropdown-content li a:hover, .dropdown-content li a.active {
            background: #003366;
            color: #ffcc00;
            padding-left: 52px;
        }
        .dropdown.show .dropdown-content { display: block; }
        .dropdown.show .dropdown-btn { background: #003366; color: #ffcc00; }
        
        /* Main Content */
        .main-content { flex: 1; margin-left: 280px; padding: 20px; }
        .top-bar {
            background: white;
            padding: 15px 25px;
            border-radius: 12px;
            margin-bottom: 25px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        }
        .top-bar h2 { color: #003366; font-size: 1.5rem; }
        .user-info span { background: #003366; color: white; padding: 8px 15px; border-radius: 25px; font-size: 13px; }
        
        /* Stats */
        .stats-grid { 
            display: grid; 
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); 
            gap: 20px; 
            margin-bottom: 30px; 
        }
        .stat-card {
            background: white;
            padding: 20px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            gap: 15px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
            transition: transform 0.2s;
        }
        .stat-card:hover { transform: translateY(-3px); box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
        .stat-icon { font-size: 45px; }
        .stat-info h3 { font-size: 28px; color: #003366; margin: 0; }
        .stat-info p { color: #666; font-size: 13px; margin: 5px 0 0; }
        
        /* Recent Table */
        .recent-table { 
            background: white; 
            border-radius: 12px; 
            padding: 20px; 
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        }
        .recent-table h3 { margin-bottom: 20px; color: #003366; padding-bottom: 10px; border-bottom: 2px solid #e0e0e0; }
        .data-table { width: 100%; border-collapse: collapse; }
        .data-table th { background: #003366; color: white; padding: 12px 15px; text-align: left; }
        .data-table td { padding: 12px 15px; border-bottom: 1px solid #eef2f6; }
        .data-table tr:hover { background: #f8fafc; }
        .status-pending { background: #ff9800; color: white; padding: 5px 12px; border-radius: 20px; font-size: 11px; display: inline-block; }
        .status-completed { background: #4caf50; color: white; padding: 5px 12px; border-radius: 20px; font-size: 11px; display: inline-block; }
        .btn-detail { background: #003366; color: white; padding: 6px 14px; border-radius: 6px; text-decoration: none; font-size: 12px; }
        .btn-detail:hover { background: #ffcc00; color: #003366; }
        
        /* Admin Chat Widget */
        .admin-chat-widget {
            position: fixed;
            bottom: 20px;
            right: 20px;
            width: 600px;
            background: white;
            border-radius: 16px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
            z-index: 1000;
        }
        .admin-chat-header {
            background: linear-gradient(135deg, #00337c 0%, #001a33 100%);
            color: white;
            padding: 14px 18px;
            border-radius: 16px 16px 0 0;
            cursor: pointer;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .admin-chat-header:hover { background: linear-gradient(135deg, #004499 0%, #002244 100%); }
        .admin-chat-title { display: flex; align-items: center; gap: 10px; }
        .admin-chat-title .chat-icon { font-size: 22px; }
        .admin-chat-body {
            height: 550px;
            display: flex;
            background: #f7f9fc;
            border-radius: 0 0 16px 16px;
            overflow: hidden;
        }
        
        /* Chat Sidebar */
        .admin-chat-sidebar {
            width: 220px;
            background: white;
            border-right: 1px solid #e0e0e0;
            display: flex;
            flex-direction: column;
        }
        .admin-chat-search { padding: 12px; border-bottom: 1px solid #e0e0e0; }
        .chat-search-input { width: 100%; padding: 8px 12px; border: 1px solid #ddd; border-radius: 20px; font-size: 12px; outline: none; }
        .chat-search-input:focus { border-color: #003366; }
        .admin-chat-users { flex: 1; overflow-y: auto; }
        .chat-user-item {
            padding: 12px;
            border-bottom: 1px solid #f0f0f0;
            cursor: pointer;
            transition: all 0.2s;
            position: relative;
        }
        .chat-user-item:hover { background: #f5f5f5; }
        .chat-user-item.active { background: #e3f2fd; border-left: 3px solid #003366; }
        .chat-user-name { font-weight: 600; font-size: 13px; display: flex; justify-content: space-between; align-items: center; }
        .chat-user-unread { background: #dc3545; color: white; border-radius: 12px; padding: 2px 8px; font-size: 10px; }
        .chat-user-last { font-size: 11px; color: #999; margin-top: 5px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .chat-user-delete {
            position: absolute;
            right: 8px;
            bottom: 8px;
            background: #dc3545;
            color: white;
            border: none;
            border-radius: 15px;
            padding: 2px 8px;
            font-size: 10px;
            cursor: pointer;
            display: none;
        }
        .chat-user-item:hover .chat-user-delete { display: block; }
        .chat-user-delete:hover { background: #c82333; }
        
        /* Chat Main Area */
        .admin-chat-main { flex: 1; display: flex; flex-direction: column; }
        .admin-chat-main-header {
            padding: 12px 16px;
            background: white;
            border-bottom: 1px solid #e0e0e0;
            font-size: 14px;
            font-weight: 600;
            color: #003366;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .admin-chat-main-header button {
            background: #dc3545;
            color: white;
            border: none;
            border-radius: 20px;
            padding: 5px 12px;
            font-size: 11px;
            cursor: pointer;
        }
        .admin-chat-main-header button:hover { background: #c82333; }
        .admin-chat-messages {
            flex: 1;
            overflow-y: auto;
            padding: 15px;
            display: flex;
            flex-direction: column;
            gap: 12px;
        }
        .chat-placeholder { text-align: center; padding: 50px 20px; color: #999; font-size: 14px; }
        .admin-chat-message { position: relative; margin-bottom: 5px; max-width: 80%; }
        .admin-chat-message-user { align-self: flex-start; }
        .admin-chat-message-admin { align-self: flex-end; }
        .admin-chat-bubble {
            padding: 10px 14px;
            border-radius: 18px;
            font-size: 13px;
            line-height: 1.4;
            word-wrap: break-word;
        }
        .admin-chat-message-user .admin-chat-bubble {
            background: #e9ecef;
            color: #333;
            border-radius: 18px 18px 18px 4px;
        }
        .admin-chat-message-admin .admin-chat-bubble {
            background: #003366;
            color: white;
            border-radius: 18px 18px 4px 18px;
        }
        .admin-chat-message-actions {
            position: absolute;
            top: -8px;
            display: none;
            gap: 5px;
            background: white;
            border-radius: 20px;
            padding: 2px 8px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            z-index: 10;
        }
        .admin-chat-message-user .admin-chat-message-actions { right: 0; left: auto; }
        .admin-chat-message-admin .admin-chat-message-actions { left: 0; right: auto; }
        .admin-chat-message:hover .admin-chat-message-actions { display: flex; }
        .admin-chat-edit-btn, .admin-chat-delete-msg-btn {
            background: none;
            border: none;
            cursor: pointer;
            font-size: 12px;
            padding: 3px 6px;
            border-radius: 4px;
        }
        .admin-chat-edit-btn:hover { background: #ffc107; color: #333; }
        .admin-chat-delete-msg-btn:hover { background: #dc3545; color: white; }
        .admin-chat-time { font-size: 10px; color: #999; margin-top: 4px; margin-left: 8px; }
        .admin-chat-message-admin .admin-chat-time { text-align: right; margin-right: 8px; }
        
        /* Chat Input */
        .admin-chat-input-area {
            padding: 12px;
            background: white;
            border-top: 1px solid #e0e0e0;
            display: flex;
            gap: 10px;
        }
        .admin-chat-input {
            flex: 1;
            padding: 10px 14px;
            border: 1px solid #ddd;
            border-radius: 25px;
            resize: vertical;
            font-family: inherit;
            font-size: 13px;
            outline: none;
        }
        .admin-chat-input:focus { border-color: #003366; }
        .admin-chat-send {
            background: #003366;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 25px;
            cursor: pointer;
            font-weight: 600;
        }
        .admin-chat-send:hover { background: #ffcc00; color: #003366; }
        .admin-chat-badge { background: #dc3545; color: white; border-radius: 12px; padding: 2px 8px; font-size: 11px; margin-left: 8px; }
        .admin-chat-toggle { font-size: 12px; transition: transform 0.3s; }
        .admin-chat-header.open .admin-chat-toggle { transform: rotate(180deg); }
        .loading-users { text-align: center; padding: 30px; color: #999; font-size: 12px; }
        
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: #f1f1f1; }
        ::-webkit-scrollbar-thumb { background: #003366; border-radius: 3px; }
        
        @media (max-width: 768px) {
            .sidebar { transform: translateX(-100%); position: fixed; z-index: 1001; transition: transform 0.3s; width: 260px; }
            .sidebar.show { transform: translateX(0); }
            .main-content { margin-left: 0; }
            .admin-chat-widget { width: calc(100% - 40px); right: 20px; left: 20px; bottom: 20px; }
            .admin-chat-sidebar { width: 140px; }
        }
    </style>
</head>
<body>
    <div class="admin-container">
        <!-- Sidebar -->
        <div class="sidebar" id="sidebar">
            <div class="sidebar-header">
                <img src="../assets/logo-bmkg.webp" alt="BMKG">
                <h3>Admin Panel</h3>
                <p>BMKG Stasiun Klimatologi Jambi</p>
            </div>
            <ul class="sidebar-menu">
                <li><a href="dashboard.php" class="active">📊 Dashboard</a></li>
                <li class="dropdown">
                    <a href="javascript:void(0)" class="dropdown-btn">📋 Permintaan Data ▼</a>
                    <ul class="dropdown-content">
                        <li><a href="requests.php?type=cuaca">📝 Permintaan Data 0 Rupiah</a></li>
                        <li><a href="requests.php?type=pnbp">💰 Permintaan PNBP</a></li>
                        <li><a href="requests.php?type=skripsi">📚 Permintaan Data Skripsi</a></li>
                        <li><a href="requests.php?type=magang">🎓 Pendaftaran Magang</a></li>
                        <li><a href="requests.php?type=survey">📋 Survey Masyarakat</a></li>
                    </ul>
                </li>
                <li><a href="manage-tarif-pnbp.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'manage-tarif-pnbp.php' ? 'active' : ''; ?>">💰 Kelola Tarif PNBP</a></li>
                <li><a href="manage-konten.php">📰 Kelola Konten Beranda</a></li>
                <li><a href="struktur-organisasi.php">🏢 Kelola Struktur Organisasi</a></li>
                <li><a href="../beranda-utama.php">🏠 Beranda</a></li>
                <li><a href="logout.php">🚪 Logout</a></li>
            </ul>
        </div>

        <!-- Main Content -->
        <div class="main-content">
            <div class="top-bar">
                <h2>Dashboard Admin</h2>
                <div class="user-info">
                    <span>👤 <?php echo htmlspecialchars($_SESSION['user_nama']); ?></span>
                </div>
            </div>

            <!-- Statistics Cards -->
            <div class="stats-grid">
                <div class="stat-card"><div class="stat-icon">📝</div><div class="stat-info"><h3><?php echo number_format($total_permintaan_cuaca); ?></h3><p>Permintaan Nol Rupiah</p></div></div>
                <div class="stat-card"><div class="stat-icon">💰</div><div class="stat-info"><h3><?php echo number_format($total_permintaan_pnbp); ?></h3><p>Permintaan PNBP</p></div></div>
                <div class="stat-card"><div class="stat-icon">📚</div><div class="stat-info"><h3><?php echo number_format($total_permintaan_skripsi); ?></h3><p>Permintaan Skripsi</p></div></div>
                <div class="stat-card"><div class="stat-icon">🎓</div><div class="stat-info"><h3><?php echo number_format($total_pendaftaran_magang); ?></h3><p>Pendaftaran Magang</p></div></div>
                <div class="stat-card"><div class="stat-icon">📋</div><div class="stat-info"><h3><?php echo number_format($total_survey); ?></h3><p>Survey Masyarakat</p></div></div>
                <div class="stat-card"><div class="stat-icon">⏳</div><div class="stat-info"><h3><?php echo number_format($total_pending); ?></h3><p>Menunggu Diproses</p></div></div>
            </div>

            <!-- Recent Requests -->
            <div class="recent-table">
                <h3>📋 Permintaan Terbaru</h3>
                <table class="data-table">
                    <thead><tr><th>Tanggal</th><th>Nama</th><th>Jenis</th><th>Status</th><th>Aksi</th></tr></thead>
                    <tbody>
                        <?php if (count($recent_requests) > 0): ?>
                            <?php foreach ($recent_requests as $req): ?>
                            <tr>
                                <td><?php echo date('d/m/Y H:i', strtotime($req['tanggal'])); ?></td>
                                <td><?php echo htmlspecialchars(substr($req['nama'], 0, 30)); ?></td>
                                <td><?php echo $req['jenis_tampilan']; ?></td>
                                <td><?php echo $req['status'] == 'pending' ? '<span class="status-pending">⏳ Menunggu</span>' : '<span class="status-completed">✅ Selesai</span>'; ?></td>
                                <td><a href="requests.php?type=<?php echo $req['jenis']; ?>" class="btn-detail">Detail</a></td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr><td colspan="5" style="text-align: center; padding: 30px;">Belum ada permintaan数据</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Admin Chat Widget -->
    <div id="adminChatWidget" class="admin-chat-widget">
        <div class="admin-chat-header" onclick="toggleAdminChat()">
            <div class="admin-chat-title">
                <span class="chat-icon">💬</span>
                <span>Live Chat dengan Tamu</span>
            </div>
            <div class="admin-chat-actions">
                <span id="adminChatTotalBadge" class="admin-chat-badge" style="display:none;">0</span>
                <span class="admin-chat-toggle">▼</span>
            </div>
        </div>
        <div class="admin-chat-body" id="adminChatBody" style="display: none;">
            <div class="admin-chat-sidebar">
                <div class="admin-chat-search">
                    <input type="text" id="adminChatSearch" placeholder="🔍 Cari Tamu..." class="chat-search-input">
                </div>
                <div class="admin-chat-users" id="adminChatUsers">
                    <div class="loading-users">📱 Memuat daftar Tamu...</div>
                </div>
            </div>
            <div class="admin-chat-main" id="adminChatMain" style="display: none;">
                <div class="admin-chat-main-header" id="adminChatMainHeader">
                    <strong>💬 Pilih Tamu untuk memulai chat</strong>
                </div>
                <div class="admin-chat-messages" id="adminChatMessages">
                    <div class="chat-placeholder">👈 Pilih Tamu dari daftar sebelah kiri</div>
                </div>
                <div class="admin-chat-input-area">
                    <textarea id="adminChatInput" class="admin-chat-input" placeholder="Tulis pesan..." rows="2" disabled></textarea>
                    <button id="adminChatSendBtn" class="admin-chat-send" disabled>Kirim</button>
                </div>
            </div>
        </div>
    </div>

    <script>
    // ==================== DROPDOWN MENU ====================
    document.querySelectorAll('.dropdown-btn').forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            const parent = this.closest('.dropdown');
            document.querySelectorAll('.dropdown').forEach(drop => {
                if (drop !== parent) drop.classList.remove('show');
            });
            parent.classList.toggle('show');
        });
    });
    document.addEventListener('click', function(e) {
        if (!e.target.closest('.dropdown')) {
            document.querySelectorAll('.dropdown').forEach(dropdown => dropdown.classList.remove('show'));
        }
    });

    // ==================== ADMIN CHAT FUNCTIONS ====================
    let adminChatRefreshInterval = null;
    let adminCurrentUserId = null;
    let adminChatUsersList = [];

    async function toggleAdminChat() {
        const body = document.getElementById('adminChatBody');
        const header = document.querySelector('.admin-chat-header');
        const isVisible = body.style.display !== 'none';
        
        if (isVisible) {
            body.style.display = 'none';
            header.classList.remove('open');
            if (adminChatRefreshInterval) {
                clearInterval(adminChatRefreshInterval);
                adminChatRefreshInterval = null;
            }
        } else {
            body.style.display = 'flex';
            header.classList.add('open');
            await loadAdminChatUsers();
            if (adminChatRefreshInterval) clearInterval(adminChatRefreshInterval);
            adminChatRefreshInterval = setInterval(() => {
                if (adminCurrentUserId) loadAdminChatMessages(adminCurrentUserId);
                loadAdminChatUsers();
            }, 5000);
        }
    }

    async function loadAdminChatUsers() {
        try {
            const response = await fetch('chat/get-users.php');
            const data = await response.json();
            adminChatUsersList = data.users || [];
            
            const container = document.getElementById('adminChatUsers');
            const searchInput = document.getElementById('adminChatSearch');
            
            function renderUsers(users) {
                if (!users || users.length === 0) {
                    container.innerHTML = '<div class="loading-users">📭 Belum ada user yang chat</div>';
                    document.getElementById('adminChatTotalBadge').style.display = 'none';
                    return;
                }
                
                let totalUnread = 0;
                container.innerHTML = users.map(user => `
                    <div class="chat-user-item ${adminCurrentUserId == user.id ? 'active' : ''}" data-user-id="${user.id}" data-user-name="${escapeHtml(user.nama)}">
                        <div class="chat-user-name">
                            <span>${escapeHtml(user.nama.substring(0, 20))}</span>
                            ${user.unread > 0 ? `<span class="chat-user-unread">${user.unread}</span>` : ''}
                        </div>
                        <div class="chat-user-last">${escapeHtml(user.last_message || 'Belum ada pesan')}</div>
                        <button class="chat-user-delete" onclick="event.stopPropagation(); adminDeleteUserChat(${user.id}, '${escapeHtml(user.nama)}')" title="Hapus semua chat user">🗑️ Hapus</button>
                    </div>
                `).join('');
                
                users.forEach(user => { totalUnread += user.unread; });
                const badge = document.getElementById('adminChatTotalBadge');
                badge.style.display = totalUnread > 0 ? 'inline-block' : 'none';
                badge.textContent = totalUnread > 99 ? '99+' : totalUnread;
                
                document.querySelectorAll('.chat-user-item').forEach(item => {
                    item.addEventListener('click', (e) => {
                        if (e.target.classList.contains('chat-user-delete')) return;
                        const userId = parseInt(item.dataset.userId);
                        selectAdminChatUser(userId);
                    });
                });
            }
            
            renderUsers(adminChatUsersList);
            searchInput.oninput = () => {
                const search = searchInput.value.toLowerCase();
                renderUsers(adminChatUsersList.filter(u => u.nama.toLowerCase().includes(search)));
            };
        } catch (error) {
            console.error('Error loading users:', error);
            document.getElementById('adminChatUsers').innerHTML = '<div class="loading-users">❌ Gagal memuat user</div>';
        }
    }

    async function selectAdminChatUser(userId) {
        adminCurrentUserId = userId;
        
        document.querySelectorAll('.chat-user-item').forEach(item => {
            if (parseInt(item.dataset.userId) === userId) {
                item.classList.add('active');
            } else {
                item.classList.remove('active');
            }
        });
        
        const user = adminChatUsersList.find(u => u.id === userId);
        const userName = user?.nama || 'User';
        document.getElementById('adminChatMainHeader').innerHTML = `
            <strong>💬 Chat dengan: ${escapeHtml(userName)}</strong>
            <button onclick="adminDeleteUserChat(${userId}, '${escapeHtml(userName)}')">🗑️ Hapus Chat Tamu Ini</button>
        `;
        
        document.getElementById('adminChatMain').style.display = 'flex';
        document.getElementById('adminChatInput').disabled = false;
        document.getElementById('adminChatSendBtn').disabled = false;
        
        await loadAdminChatMessages(userId);
    }

    async function loadAdminChatMessages(userId) {
        if (!userId) return;
        
        try {
            const response = await fetch(`chat/load-messages.php?user_id=${userId}&t=${Date.now()}`);
            const data = await response.json();
            const container = document.getElementById('adminChatMessages');
            
            if (data.messages && data.messages.length > 0) {
                container.innerHTML = '';
                data.messages.forEach(msg => {
                    const div = document.createElement('div');
                    div.id = 'admin-msg-' + msg.id;
                    div.className = `admin-chat-message ${msg.is_from_user == 1 ? 'admin-chat-message-user' : 'admin-chat-message-admin'}`;
                    
                    let actions = '';
                    if (msg.is_from_user == 0) {
                        actions = `<div class="admin-chat-message-actions">
                            <button class="admin-chat-edit-btn" onclick="adminEditMessage(${msg.id}, '${escapeHtml(msg.pesan).replace(/'/g, "\\'")}')">✏️ Edit</button>
                            <button class="admin-chat-delete-msg-btn" onclick="adminDeleteMessage(${msg.id})">🗑️ Hapus</button>
                        </div>`;
                    } else {
                        actions = `<div class="admin-chat-message-actions">
                            <button class="admin-chat-delete-msg-btn" onclick="adminDeleteMessage(${msg.id})">🗑️ Hapus</button>
                        </div>`;
                    }
                    
                    div.innerHTML = `
                        <div class="admin-chat-bubble">
                            <div class="admin-chat-bubble-text">${escapeHtml(msg.pesan)}</div>
                            <div class="admin-chat-time">${msg.time}</div>
                        </div>
                        ${actions}
                    `;
                    container.appendChild(div);
                });
                container.scrollTop = container.scrollHeight;
            } else {
                container.innerHTML = '<div class="chat-placeholder">📝 Belum ada pesan. Kirim pesan ke user ini.</div>';
            }
        } catch (error) {
            console.error('Error loading messages:', error);
        }
    }

    async function sendAdminChatMessage() {
        const input = document.getElementById('adminChatInput');
        const pesan = input.value.trim();
        if (!pesan || !adminCurrentUserId) return;
        
        const sendBtn = document.getElementById('adminChatSendBtn');
        sendBtn.disabled = true;
        sendBtn.textContent = 'Mengirim...';
        
        try {
            const response = await fetch('chat/send.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ user_id: adminCurrentUserId, pesan: pesan })
            });
            const data = await response.json();
            
            if (data.success) {
                input.value = '';
                await loadAdminChatMessages(adminCurrentUserId);
                await loadAdminChatUsers();
            } else {
                alert('Gagal mengirim pesan: ' + (data.message || 'Error'));
            }
        } catch (error) {
            console.error('Error:', error);
            alert('Gagal mengirim pesan');
        } finally {
            sendBtn.disabled = false;
            sendBtn.textContent = 'Kirim';
        }
    }

    function adminEditMessage(messageId, oldPesan) {
        const newPesan = prompt('✏️ Edit pesan:', oldPesan);
        if (!newPesan || newPesan === oldPesan) return;
        
        fetch('chat/edit-message.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ message_id: messageId, pesan: newPesan })
        })
        .then(r => r.json())
        .then(data => {
            if (data.success) {
                loadAdminChatMessages(adminCurrentUserId);
            } else {
                alert('Gagal edit: ' + data.message);
            }
        })
        .catch(err => alert('Error: ' + err.message));
    }

    async function adminDeleteMessage(messageId) {
        if (!confirm('🗑️ Hapus pesan ini?')) return;
        
        try {
            const response = await fetch('chat/delete-message.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ message_id: messageId })
            });
            const data = await response.json();
            
            if (data.success) {
                document.getElementById('admin-msg-' + messageId)?.remove();
                if (document.getElementById('adminChatMessages').children.length === 0) {
                    document.getElementById('adminChatMessages').innerHTML = '<div class="chat-placeholder">📝 Belum ada pesan.</div>';
                }
                await loadAdminChatUsers();
            } else {
                alert('Gagal hapus: ' + data.message);
            }
        } catch (error) {
            console.error('Error:', error);
            alert('Gagal menghapus pesan');
        }
    }

    async function adminDeleteUserChat(userId, userName) {
        if (!confirm(`⚠️ Hapus SEMUA chat dari user "${userName}"? Tindakan ini TIDAK DAPAT DIBATALKAN!`)) return;
        
        try {
            const response = await fetch('chat/delete-user-chat.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ user_id: userId })
            });
            const data = await response.json();
            
            if (data.success) {
                alert(`✅ Berhasil menghapus semua chat dari user "${userName}"`);
                
                // Hapus user dari daftar di sidebar
                const userItem = document.querySelector(`.chat-user-item[data-user-id="${userId}"]`);
                if (userItem) userItem.remove();
                
                // Jika user yang dihapus adalah user yang sedang aktif
                if (adminCurrentUserId === userId) {
                    adminCurrentUserId = null;
                    document.getElementById('adminChatMain').style.display = 'none';
                    document.getElementById('adminChatInput').disabled = true;
                    document.getElementById('adminChatSendBtn').disabled = true;
                    document.getElementById('adminChatMessages').innerHTML = '<div class="chat-placeholder">👈 Pilih user dari daftar sebelah kiri</div>';
                }
                
                // Jika tidak ada user tersisa, tampilkan pesan
                if (document.querySelectorAll('.chat-user-item').length === 0) {
                    document.getElementById('adminChatUsers').innerHTML = '<div class="loading-users">📭 Belum ada user yang chat</div>';
                    document.getElementById('adminChatTotalBadge').style.display = 'none';
                }
            } else {
                alert('Gagal menghapus chat user: ' + (data.message || 'Terjadi kesalahan'));
            }
        } catch (error) {
            console.error('Error deleting user chat:', error);
            alert('Gagal menghapus chat user: ' + error.message);
        }
    }

    function escapeHtml(text) {
        if (!text) return '';
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }

    // Event listeners
    document.getElementById('adminChatSendBtn').onclick = sendAdminChatMessage;
    document.getElementById('adminChatInput').addEventListener('keypress', (e) => {
        if (e.key === 'Enter' && !e.shiftKey) {
            e.preventDefault();
            sendAdminChatMessage();
        }
    });
    </script>
</body>
</html>