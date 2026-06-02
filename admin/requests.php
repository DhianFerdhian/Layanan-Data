<?php
session_start();

if (!isset($_SESSION['user_logged_in']) || $_SESSION['user_logged_in'] !== true) {
    header("Location: ../login.php");
    exit();
}

if ($_SESSION['user_role'] !== 'admin') {
    header("Location: ../dashboard-user.php");
    exit();
}

include '../config.php';

$type = isset($_GET['type']) ? $_GET['type'] : 'cuaca';
$message = '';
$error = '';

// Tentukan konfigurasi berdasarkan tipe
if ($type == 'cuaca') {
    $title = "Permintaan Data Nol Rupiah";
    $table_name = 'permintaan_data';
    $nama_field = 'nama_pemohon';
    $email_field = 'email';
    $fields = ['id', 'created_at', 'nama_pemohon', 'email', 'jenis_data'];
    $headers = ['ID', 'Tanggal', 'Nama Pemohon', 'Email', 'Jenis Data', 'File KTP', 'File Surat', 'Status', 'Aksi', 'Chat'];
    $file_fields = ['file_ktp' => 'KTP', 'file_surat' => 'Surat'];
    $upload_folders = ['file_ktp' => 'ktp', 'file_surat' => 'surat'];
} elseif ($type == 'skripsi') {
    $title = "Permintaan Data Skripsi";
    $table_name = 'permintaan_skripsi';
    $nama_field = 'nama_mahasiswa';
    $email_field = 'email';
    $fields = ['id', 'created_at', 'nama_mahasiswa', 'email', 'jenis_data'];
    $headers = ['ID', 'Tanggal', 'Nama Mahasiswa', 'Email', 'Jenis Data', 'File KTP', 'File Surat', 'File Proposal', 'Status', 'Aksi', 'Chat'];
    $file_fields = ['file_ktp' => 'KTP', 'file_surat' => 'Surat', 'file_proposal' => 'Proposal'];
    $upload_folders = ['file_ktp' => 'ktp', 'file_surat' => 'skripsi', 'file_proposal' => 'skripsi'];
} elseif ($type == 'pnbp') {
    $title = "Permintaan PNBP";
    $table_name = 'permintaan_pnbp';
    $nama_field = 'nama_instansi';
    $email_field = 'email';
    $fields = ['id', 'created_at', 'nama_instansi', 'email', 'jenis_data'];
    $headers = ['ID', 'Tanggal', 'Instansi', 'Email', 'Jenis Data', 'File KTP', 'File Surat', 'Status', 'Aksi', 'Chat'];
    $file_fields = ['file_ktp' => 'KTP', 'file_surat' => 'Surat'];
    $upload_folders = ['file_ktp' => 'ktp', 'file_surat' => 'pnbp'];
} elseif ($type == 'magang') {
    $title = "Pendaftaran Magang";
    $table_name = 'pendaftaran_magang';
    $nama_field = 'nama';
    $email_field = 'email';
    $fields = ['id', 'created_at', 'nama', 'email', 'universitas', 'nim'];
    $headers = ['ID', 'Tanggal', 'Nama', 'NIM', 'Universitas', 'Email', 'File KTP', 'File Surat', 'File CV', 'File Proposal', 'Status', 'Aksi', 'Chat'];
    $file_fields = [
        'file_ktp' => 'KTP/KTM',
        'surat_permohonan' => 'Surat Permohonan',
        'cv_file' => 'CV & Dokumen',
        'proposal_magang' => 'Proposal Magang'
    ];
    $upload_folders = [
        'file_ktp' => 'ktp',
        'surat_permohonan' => 'magang',
        'cv_file' => 'magang',
        'proposal_magang' => 'magang'
    ];
} else {
    $title = "Survey Masyarakat";
    $table_name = 'survey_masyarakat';
    $nama_field = 'nama';
    $email_field = 'email';
    $fields = ['id', 'created_at', 'nama', 'email', 'kepuasan'];
    $headers = ['ID', 'Tanggal', 'Nama', 'Email', 'Kepuasan', 'Aksi', 'Chat'];
    $file_fields = [];
    $upload_folders = [];
}

// Proses hapus data
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    
    // Ambil semua file yang akan dihapus
    if (!empty($file_fields)) {
        $file_fields_keys = array_keys($file_fields);
        $result = $conn->query("SELECT " . implode(", ", $file_fields_keys) . " FROM $table_name WHERE id = $id");
        if ($row = $result->fetch_assoc()) {
            foreach ($file_fields_keys as $field) {
                if (!empty($row[$field])) {
                    $folder = $upload_folders[$field] ?? 'uploads';
                    $file_path = "../uploads/" . $folder . "/" . $row[$field];
                    if (file_exists($file_path)) {
                        unlink($file_path);
                    }
                }
            }
        }
    }
    
    if ($conn->query("DELETE FROM $table_name WHERE id = $id")) {
        $message = "Data berhasil dihapus!";
    } else {
        $error = "Gagal menghapus data!";
    }
    header("Location: requests.php?type=$type&msg=" . urlencode($message));
    exit();
}

if (isset($_GET['msg'])) {
    $message = $_GET['msg'];
}

// Pastikan kolom file_ktp ada di tabel pendaftaran_magang
if ($type == 'magang') {
    $check_column = $conn->query("SHOW COLUMNS FROM pendaftaran_magang LIKE 'file_ktp'");
    if ($check_column->num_rows == 0) {
        $conn->query("ALTER TABLE pendaftaran_magang ADD COLUMN file_ktp VARCHAR(255) NULL");
    }
}

$sql = "SELECT * FROM $table_name ORDER BY created_at DESC";
$result = $conn->query($sql);

function getStatusBadge($status) {
    if ($status == 'selesai' || $status == 'completed' || $status == 'diterima') {
        return '<span class="status-completed">✅ Selesai</span>';
    } else {
        return '<span class="status-pending">⏳ Menunggu</span>';
    }
}

// Fungsi untuk mendapatkan user_id berdasarkan email
function getUserIdByEmail($conn, $email) {
    $result = $conn->query("SELECT id FROM users WHERE email = '$email'");
    if ($result && $result->num_rows > 0) {
        $row = $result->fetch_assoc();
        return $row['id'];
    }
    return 0;
}

// Fungsi untuk menampilkan file
function displayFileLink($filename, $label, $field, $upload_folders) {
    if (empty($filename)) {
        return '<span style="color:#999;">-</span>';
    }
    
    $folder = $upload_folders[$field] ?? 'uploads';
    $path = "../uploads/" . $folder . "/" . $filename;
    
    // Ikon berdasarkan jenis file
    $ext = pathinfo($filename, PATHINFO_EXTENSION);
    $icon = '📄';
    if (in_array(strtolower($ext), ['jpg', 'jpeg', 'png', 'gif', 'webp'])) {
        $icon = '🖼️';
    } elseif (strtolower($ext) == 'pdf') {
        $icon = '📕';
    }
    
    return '<a href="' . $path . '" target="_blank" class="file-link" title="Lihat ' . $label . '">' . $icon . ' ' . $label . '</a>';
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $title; ?> - Admin BMKG Jambi</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #f0f2f5; }
        
        /* Sidebar */
        .sidebar { 
            width: 260px; 
            background: linear-gradient(180deg, #001a33 0%, #000d1a 100%);
            color: white; 
            position: fixed; 
            left: 0; 
            top: 0; 
            bottom: 0;
            overflow-y: auto;
            z-index: 100;
        }
        .sidebar-header { 
            padding: 20px; 
            text-align: center; 
            border-bottom: 1px solid #003366;
        }
        .sidebar-header img { width: 50px; margin-bottom: 10px; }
        .sidebar-header h3 { font-size: 16px; color: #ffcc00; }
        .sidebar-menu { list-style: none; padding: 0; margin: 0; }
        .sidebar-menu li a { 
            display: block; 
            padding: 12px 20px; 
            color: #ddd; 
            text-decoration: none; 
            transition: 0.3s;
        }
        .sidebar-menu li a:hover, .sidebar-menu li a.active { 
            background: #003366; 
            color: #ffcc00;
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
            padding: 12px 20px;
            font-size: 14px;
            cursor: pointer;
            text-decoration: none;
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
            padding: 10px 20px 10px 40px;
            color: #bbb;
            text-decoration: none;
            font-size: 13px;
        }
        .dropdown-content li a:hover, .dropdown-content li a.active {
            background: #003366;
            color: #ffcc00;
            padding-left: 45px;
        }
        .dropdown.show .dropdown-content { display: block; }
        .dropdown.show .dropdown-btn { background: #003366; color: #ffcc00; }
        
        /* Main Content */
        .main-content { margin-left: 260px; padding: 20px; }
        .top-bar {
            background: white;
            padding: 15px 20px;
            border-radius: 10px;
            margin-bottom: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 5px rgba(0,0,0,0.05);
        }
        .top-bar h2 { color: #003366; }
        .user-info { font-weight: bold; }
        
        .table-container {
            background: white;
            border-radius: 10px;
            padding: 20px;
            overflow-x: auto;
        }
        .data-table {
            width: 100%;
            border-collapse: collapse;
            min-width: 1200px;
        }
        .data-table th {
            text-align: center;
            padding: 14px 12px;
            background: #1a5276;
            color: white;
            font-weight: 600;
            font-size: 12px;
        }
        .data-table td {
            padding: 12px;
            border-bottom: 1px solid #eef2f6;
            vertical-align: middle;
            font-size: 12px;
            text-align: center;
        }
        .data-table tr:hover { background: #f8fafc; }
        
        .status-pending, .status-completed {
            display: inline-block;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
            text-align: center;
            min-width: 90px;
        }
        .status-pending { background: #ff9800; color: white; }
        .status-completed { background: #28a745; color: white; }
        
        .action-buttons {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
            justify-content: center;
        }
        .btn-email, .btn-reply, .btn-delete, .btn-view, .btn-chat {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 4px;
            font-size: 11px;
            text-decoration: none;
            border: none;
            cursor: pointer;
        }
        .btn-view { background: #6c757d; color: white; }
        .btn-view:hover { background: #5a6268; }
        .btn-email { background: #1a5276; color: white; }
        .btn-email:hover { background: #2e86c1; }
        .btn-reply { background: #17a2b8; color: white; }
        .btn-reply:hover { background: #138496; }
        .btn-delete { background: #dc3545; color: white; }
        .btn-delete:hover { background: #c82333; }
        .btn-chat { background: #28a745; color: white; }
        .btn-chat:hover { background: #218838; }
        .btn-selesai {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 4px;
            font-size: 11px;
            background: #28a745;
            color: white;
            cursor: default;
        }
        
        .file-link {
            display: inline-block;
            margin: 2px;
            padding: 4px 8px;
            background: #17a2b8;
            color: white;
            border-radius: 4px;
            text-decoration: none;
            font-size: 10px;
            transition: 0.2s;
        }
        .file-link:hover {
            background: #138496;
            transform: translateY(-1px);
        }
        
        .alert {
            padding: 12px 15px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        .alert-success { background: #d4edda; color: #155724; border-left: 4px solid #28a745; }
        .alert-error { background: #f8d7da; color: #721c24; border-left: 4px solid #dc3545; }
        .empty-data { text-align: center; padding: 50px; color: #999; }
        
        /* Modal Chat */
        .chat-modal {
            display: none;
            position: fixed;
            z-index: 2000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0,0,0,0.5);
        }
        .chat-modal-content {
            background-color: white;
            margin: 5% auto;
            width: 90%;
            max-width: 500px;
            border-radius: 12px;
            box-shadow: 0 5px 25px rgba(0,0,0,0.3);
        }
        .chat-modal-header {
            background: linear-gradient(135deg, #00337c 0%, #001a33 100%);
            color: white;
            padding: 15px 20px;
            border-radius: 12px 12px 0 0;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .chat-modal-header h3 { margin: 0; }
        .chat-modal-close {
            background: none;
            border: none;
            color: white;
            font-size: 24px;
            cursor: pointer;
        }
        .chat-modal-body {
            height: 400px;
            display: flex;
            flex-direction: column;
        }
        .chat-messages {
            flex: 1;
            overflow-y: auto;
            padding: 15px;
            background: #f8f9fa;
            display: flex;
            flex-direction: column;
            gap: 10px;
        }
        .chat-message {
            display: flex;
            flex-direction: column;
            max-width: 85%;
        }
        .chat-message-admin {
            align-self: flex-end;
        }
        .chat-message-user {
            align-self: flex-start;
        }
        .chat-bubble {
            padding: 10px 14px;
            border-radius: 18px;
            font-size: 13px;
            word-wrap: break-word;
        }
        .chat-message-admin .chat-bubble {
            background: #00337c;
            color: white;
            border-radius: 18px 18px 4px 18px;
        }
        .chat-message-user .chat-bubble {
            background: #e9ecef;
            color: #333;
            border-radius: 18px 18px 18px 4px;
        }
        .chat-time {
            font-size: 10px;
            color: #999;
            margin-top: 4px;
            margin-left: 8px;
        }
        .chat-message-admin .chat-time {
            text-align: right;
            margin-right: 8px;
        }
        .chat-input-area {
            padding: 12px;
            background: white;
            border-top: 1px solid #e0e0e0;
            display: flex;
            gap: 8px;
        }
        .chat-input {
            flex: 1;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 20px;
            resize: none;
            font-family: inherit;
            font-size: 13px;
        }
        .chat-send {
            background: #00337c;
            color: white;
            border: none;
            padding: 8px 16px;
            border-radius: 20px;
            cursor: pointer;
        }
        .chat-send:hover {
            background: #ffcc00;
            color: #00337c;
        }
        .chat-loading {
            text-align: center;
            padding: 20px;
            color: #999;
        }
        
        @media (max-width: 768px) {
            .sidebar { width: 200px; }
            .main-content { margin-left: 200px; }
        }
    </style>
</head>
<body>
    <div class="sidebar">
        <div class="sidebar-header">
            <img src="../assets/logo-bmkg.webp" width="50">
            <h3>Admin Panel</h3>
        </div>
        <ul class="sidebar-menu">
            <li><a href="dashboard.php">📊 Dashboard</a></li>
            <li class="dropdown <?php echo (strpos($_SERVER['PHP_SELF'], 'requests.php') !== false) ? 'show' : ''; ?>">
                <a href="javascript:void(0)" class="dropdown-btn">📋 Permintaan Data ▼</a>
                <ul class="dropdown-content">
                    <li><a href="requests.php?type=cuaca" class="<?php echo $type == 'cuaca' ? 'active' : ''; ?>">📝 Permintaan Data 0 Rupiah</a></li>
                    <li><a href="requests.php?type=pnbp" class="<?php echo $type == 'pnbp' ? 'active' : ''; ?>">💰 Permintaan PNBP</a></li>
                    <li><a href="requests.php?type=skripsi" class="<?php echo $type == 'skripsi' ? 'active' : ''; ?>">📚 Permintaan Data Skripsi</a></li>
                    <li><a href="requests.php?type=magang" class="<?php echo $type == 'magang' ? 'active' : ''; ?>">🎓 Pendaftaran Magang</a></li>
                    <li><a href="requests.php?type=survey" class="<?php echo $type == 'survey' ? 'active' : ''; ?>">📋 Survey Masyarakat</a></li>
                </ul>
            </li>
            <li><a href="manage-konten.php">📰 Kelola Konten Beranda</a></li>
            <li><a href="struktur-organisasi.php">🏢 Kelola Struktur Organisasi</a></li>
            <li><a href="manage-tarif-pnbp.php">💰 Kelola Tarif PNBP</a></li>
            <li><a href="../beranda-utama.php">🏠 Beranda</a></li>
            <li><a href="logout.php">🚪 Logout</a></li>
        </ul>
    </div>
    
    <div class="main-content">
        <div class="top-bar">
            <h2><?php echo $title; ?></h2>
            <div class="user-info">👤 <?php echo $_SESSION['user_nama']; ?></div>
        </div>
        
        <?php if ($message): ?>
            <div class="alert alert-success">✅ <?php echo htmlspecialchars($message); ?></div>
        <?php endif; ?>
        
        <?php if ($error): ?>
            <div class="alert alert-error">❌ <?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
        
        <div class="table-container">
            <?php if ($result && $result->num_rows > 0): ?>
                <table class="data-table">
                    <thead>
                        <tr>
                            <?php foreach ($headers as $header): ?>
                                <th><?php echo $header; ?></th>
                            <?php endforeach; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <?php foreach ($fields as $field): ?>
                                <td>
                                    <?php 
                                    if ($field == 'created_at') {
                                        echo date('d/m/Y H:i', strtotime($row[$field]));
                                    } else {
                                        echo htmlspecialchars(substr($row[$field] ?? '-', 0, 30));
                                    }
                                    ?>
                                </td>
                            <?php endforeach; ?>
                            
                            <!-- Kolom File -->
                            <?php foreach ($file_fields as $field => $label): ?>
                                <td style="text-align: center;">
                                    <?php 
                                    if (isset($row[$field]) && !empty($row[$field])) {
                                        echo displayFileLink($row[$field], $label, $field, $upload_folders);
                                    } else {
                                        echo '<span style="color:#999;">-</span>';
                                    }
                                    ?>
                                </td>
                            <?php endforeach; ?>
                            
                            <!-- Kolom Status -->
                            <td style="text-align: center;">
                                <?php echo getStatusBadge($row['status'] ?? 'pending'); ?>
                            </td>
                            
                            <!-- Kolom Aksi -->
                            <td style="text-align: center;">
                                <div class="action-buttons">
                                    <button class="btn-view" onclick="showDetail(<?php echo htmlspecialchars(json_encode($row)); ?>)">📋 Detail</button>
                                    <a href="send-data-email.php?id=<?php echo $row['id']; ?>&type=<?php echo $type; ?>" class="btn-email">✉️ Kirim Email</a>
                                    <a href="?type=<?php echo $type; ?>&delete=<?php echo $row['id']; ?>" class="btn-delete" onclick="return confirm('Yakin ingin menghapus data ini?')">🗑️ Hapus</a>
                                </div>
                            </td>
                            
                            <!-- Kolom Chat -->
                            <td style="text-align: center;">
                                <?php 
                                $user_email = $row['email'] ?? '';
                                $user_id = getUserIdByEmail($conn, $user_email);
                                if ($user_id > 0): 
                                ?>
                                <button class="btn-chat" onclick="openChatModal(<?php echo $user_id; ?>, '<?php echo addslashes(htmlspecialchars($row[$nama_field] ?? 'User')); ?>')">💬 Chat</button>
                                <?php else: ?>
                                <span style="color:#999;">-</span>
                                <?php endif; ?>
                            </td>
                         </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p class="empty-data">📭 Belum ada data permintaan</p>
            <?php endif; ?>
        </div>
    </div>
    
    <!-- Modal Chat -->
    <div id="chatModal" class="chat-modal">
        <div class="chat-modal-content">
            <div class="chat-modal-header">
                <h3 id="chatModalTitle">💬 Chat dengan User</h3>
                <button class="chat-modal-close" onclick="closeChatModal()">&times;</button>
            </div>
            <div class="chat-modal-body">
                <div class="chat-messages" id="chatMessages">
                    <div class="chat-loading">Memuat pesan...</div>
                </div>
                <div class="chat-input-area">
                    <textarea id="chatInput" class="chat-input" placeholder="Tulis pesan..." rows="2"></textarea>
                    <button id="chatSendBtn" class="chat-send">Kirim</button>
                </div>
            </div>
        </div>
    </div>
    
    <script>
    let currentUserId = null;
    let chatRefreshInterval = null;
    let lastMessageId = 0;
    
    function openChatModal(userId, userName) {
        currentUserId = userId;
        lastMessageId = 0;
        document.getElementById('chatModalTitle').innerHTML = `💬 Chat dengan: ${userName}`;
        document.getElementById('chatModal').style.display = 'block';
        loadChatMessages();
        if (chatRefreshInterval) clearInterval(chatRefreshInterval);
        chatRefreshInterval = setInterval(loadChatMessages, 3000);
    }
    
    function closeChatModal() {
        document.getElementById('chatModal').style.display = 'none';
        if (chatRefreshInterval) {
            clearInterval(chatRefreshInterval);
            chatRefreshInterval = null;
        }
        currentUserId = null;
    }
    
    async function loadChatMessages() {
        if (!currentUserId) return;
        
        try {
            const response = await fetch(`chat/load-messages.php?user_id=${currentUserId}&t=${Date.now()}`);
            const data = await response.json();
            
            const container = document.getElementById('chatMessages');
            
            if (data.messages && data.messages.length > 0) {
                if (container.querySelector('.chat-loading')) {
                    container.innerHTML = '';
                }
                
                data.messages.forEach(msg => {
                    if (document.getElementById('chat-msg-' + msg.id)) return;
                    
                    const div = document.createElement('div');
                    div.id = 'chat-msg-' + msg.id;
                    div.className = `chat-message ${msg.is_from_user == 0 ? 'chat-message-admin' : 'chat-message-user'}`;
                    
                    div.innerHTML = `
                        <div class="chat-bubble">${escapeHtml(msg.pesan)}</div>
                        <div class="chat-time">${msg.time}</div>
                    `;
                    container.appendChild(div);
                    
                    if (msg.id > lastMessageId) {
                        lastMessageId = msg.id;
                    }
                });
                
                container.scrollTop = container.scrollHeight;
            } else if (container.innerHTML === '' || container.querySelector('.chat-loading')) {
                container.innerHTML = '<div class="chat-loading">Belum ada pesan. Kirim pesan ke user ini.</div>';
            }
        } catch (error) {
            console.error('Error loading messages:', error);
        }
    }
    
    async function sendChatMessage() {
        const input = document.getElementById('chatInput');
        const pesan = input.value.trim();
        
        if (!pesan || !currentUserId) return;
        
        const sendBtn = document.getElementById('chatSendBtn');
        sendBtn.disabled = true;
        sendBtn.textContent = 'Mengirim...';
        
        try {
            const response = await fetch('chat/send.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ user_id: currentUserId, pesan: pesan })
            });
            const data = await response.json();
            
            if (data.success) {
                input.value = '';
                await loadChatMessages();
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
    
    function escapeHtml(text) {
        if (!text) return '';
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }
    
    function showDetail(data) {
        let detailText = "📋 DETAIL PERMINTAAN\n\n";
        for (let key in data) {
            if (data[key] && !key.includes('file_') && key !== 'file_ktp' && key !== 'file_surat' && key !== 'file_kuasa' && key !== 'file_proposal' && key !== 'cv_file' && key !== 'surat_permohonan') {
                detailText += `${key}: ${data[key]}\n`;
            }
        }
        alert(detailText);
    }
    
    // Event listeners
    document.getElementById('chatSendBtn').onclick = sendChatMessage;
    document.getElementById('chatInput').addEventListener('keypress', (e) => {
        if (e.key === 'Enter' && !e.shiftKey) {
            e.preventDefault();
            sendChatMessage();
        }
    });
    
    // Tutup modal saat klik di luar
    window.onclick = function(event) {
        const modal = document.getElementById('chatModal');
        if (event.target == modal) {
            closeChatModal();
        }
    }
    
    // Dropdown Toggle
    document.querySelectorAll('.dropdown-btn').forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            const parent = this.closest('.dropdown');
            document.querySelectorAll('.dropdown').forEach(drop => {
                if (drop !== parent) drop.classList.remove('show');
            });
            parent.classList.toggle('show');
        });
    });
    
    document.addEventListener('click', function(e) {
        if (!e.target.closest('.dropdown')) {
            document.querySelectorAll('.dropdown').forEach(dropdown => {
                dropdown.classList.remove('show');
            });
        }
    });
    </script>
</body>
</html>