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

$message = '';
$error = '';

// Proses Tambah Data
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $action = $_POST['action'];
    
    if ($action == 'add') {
        $jenis = $conn->real_escape_string($_POST['jenis']);
        $nama = $conn->real_escape_string($_POST['nama']);
        $nip = $conn->real_escape_string($_POST['nip']);
        $jabatan = $conn->real_escape_string($_POST['jabatan']);
        $bidang = $conn->real_escape_string($_POST['bidang']);
        $urutan = intval($_POST['urutan']);
        
        $sql = "INSERT INTO struktur_organisasi (jenis, nama, nip, jabatan, bidang, urutan) 
                VALUES ('$jenis', '$nama', '$nip', '$jabatan', '$bidang', '$urutan')";
        
        if ($conn->query($sql)) {
            $message = "Data berhasil ditambahkan!";
        } else {
            $error = "Gagal menambahkan: " . $conn->error;
        }
    }
    
    elseif ($action == 'edit') {
        $id = intval($_POST['id']);
        $jenis = $conn->real_escape_string($_POST['jenis']);
        $nama = $conn->real_escape_string($_POST['nama']);
        $nip = $conn->real_escape_string($_POST['nip']);
        $jabatan = $conn->real_escape_string($_POST['jabatan']);
        $bidang = $conn->real_escape_string($_POST['bidang']);
        $urutan = intval($_POST['urutan']);
        
        $sql = "UPDATE struktur_organisasi SET 
                jenis = '$jenis', 
                nama = '$nama', 
                nip = '$nip', 
                jabatan = '$jabatan', 
                bidang = '$bidang', 
                urutan = '$urutan' 
                WHERE id = $id";
        
        if ($conn->query($sql)) {
            $message = "Data berhasil diupdate!";
        } else {
            $error = "Gagal mengupdate: " . $conn->error;
        }
    }
    
    elseif ($action == 'delete') {
        $id = intval($_POST['id']);
        
        $sql = "DELETE FROM struktur_organisasi WHERE id = $id";
        
        if ($conn->query($sql)) {
            $message = "Data berhasil dihapus!";
        } else {
            $error = "Gagal menghapus: " . $conn->error;
        }
    }
    
    header("Location: struktur-organisasi.php?msg=" . urlencode($message) . "&error=" . urlencode($error));
    exit();
}

if (isset($_GET['msg'])) {
    $message = $_GET['msg'];
}
if (isset($_GET['error'])) {
    $error = $_GET['error'];
}

// Ambil data dari database
$kepala = $conn->query("SELECT * FROM struktur_organisasi WHERE jenis = 'kepala' ORDER BY urutan LIMIT 1")->fetch_assoc();
$koordinator = $conn->query("SELECT * FROM struktur_organisasi WHERE jenis = 'koordinator' ORDER BY urutan");
$staff_data = $conn->query("SELECT * FROM struktur_organisasi WHERE jenis = 'staff' ORDER BY bidang, urutan");

// Kelompokkan staff berdasarkan bidang
$staff_by_bidang = [];
while ($row = $staff_data->fetch_assoc()) {
    $staff_by_bidang[$row['bidang']][] = $row;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Struktur Organisasi - Admin BMKG Jambi</title>
    <link rel="stylesheet" href="../css/admin-style.css">
    <style>
        .container-fluid { padding: 20px; }
        .card { background: white; border-radius: 10px; margin-bottom: 20px; overflow: hidden; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        .card-header { background: #1a5276; color: white; padding: 12px 20px; font-weight: bold; }
        .card-body { padding: 20px; }
        .btn-add {
            background: #28a745;
            color: white;
            padding: 8px 15px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            margin-bottom: 15px;
            text-decoration: none;
            display: inline-block;
        }
        .btn-edit { background: #ffc107; color: #333; padding: 4px 8px; border-radius: 3px; text-decoration: none; font-size: 11px; display: inline-block; margin: 0 2px; }
        .btn-delete { background: #dc3545; color: white; padding: 4px 8px; border-radius: 3px; text-decoration: none; font-size: 11px; display: inline-block; margin: 0 2px; cursor: pointer; border: none; }
        .btn-save { background: #28a745; color: white; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer; }
        .btn-cancel { background: #6c757d; color: white; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer; }
        .data-table { width: 100%; border-collapse: collapse; }
        .data-table th, .data-table td { padding: 10px; text-align: left; border-bottom: 1px solid #ddd; }
        .data-table th { background: #f5f5f5; }
        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0,0,0,0.5);
        }
        .modal-content {
            background-color: white;
            margin: 5% auto;
            width: 90%;
            max-width: 500px;
            border-radius: 10px;
        }
        .modal-header {
            background: #1a5276;
            color: white;
            padding: 15px;
            border-radius: 10px 10px 0 0;
        }
        .modal-body { padding: 20px; }
        .modal-footer { padding: 15px; text-align: right; border-top: 1px solid #ddd; }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; font-weight: bold; }
        .form-group input, .form-group select { width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px; }
        .alert { padding: 12px; border-radius: 5px; margin-bottom: 20px; }
        .alert-success { background: #d4edda; color: #155724; border-left: 4px solid #28a745; }
        .alert-error { background: #f8d7da; color: #721c24; border-left: 4px solid #dc3545; }
        .toolbar { margin-bottom: 20px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px; }
        .preview-link {
            background: #17a2b8;
            color: white;
            padding: 8px 15px;
            border-radius: 5px;
            text-decoration: none;
        }
        .preview-link:hover { background: #138496; color: white; }
        h4 { margin: 15px 0 10px 0; color: #1a5276; }
        
        /* Navbar Admin */
        .admin-nav {
            background: #1a5276;
            color: white;
            padding: 10px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .admin-nav a {
            color: white;
            text-decoration: none;
            background: #ffc107;
            padding: 5px 15px;
            border-radius: 5px;
            color: #333;
        }
        .admin-nav a:hover { background: #e0a800; }
    </style>
</head>
<body>

    <div class="sidebar">
    <div class="sidebar-header">
        <img src="../assets/logo-bmkg.webp" alt="BMKG" width="50">
        <h3>Admin Panel</h3>
    </div>
    <ul class="sidebar-menu">
        <li><a href="dashboard.php" <?php echo basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'class="active"' : ''; ?>>📊 Dashboard</a></li>
        
        <!-- DROPDOWN PERMINTAAN DATA -->
        <li class="dropdown <?php echo (strpos($_SERVER['PHP_SELF'], 'requests.php') !== false) ? 'show' : ''; ?>">
            <a href="javascript:void(0)" class="dropdown-btn">📋 Permintaan Data ▼</a>
            <ul class="dropdown-content">
                <li><a href="requests.php?type=cuaca" <?php echo (isset($_GET['type']) && $_GET['type'] == 'cuaca') ? 'class="active"' : ''; ?>>📝 Permintaan Data 0 Rupiah</a></li>
                <li><a href="requests.php?type=pnbp" <?php echo (isset($_GET['type']) && $_GET['type'] == 'pnbp') ? 'class="active"' : ''; ?>>💰 Permintaan PNBP</a></li>
                <li><a href="requests.php?type=skripsi" <?php echo (isset($_GET['type']) && $_GET['type'] == 'skripsi') ? 'class="active"' : ''; ?>>📚 Permintaan Data Skripsi</a></li>
                <li><a href="requests.php?type=magang" <?php echo (isset($_GET['type']) && $_GET['type'] == 'magang') ? 'class="active"' : ''; ?>>🎓 Pendaftaran Magang</a></li>
                <li><a href="requests.php?type=survey" <?php echo (isset($_GET['type']) && $_GET['type'] == 'survey') ? 'class="active"' : ''; ?>>📋 Survey Masyarakat</a></li>
            </ul>
        </li>
        
        <li><a href="manage-konten.php" <?php echo basename($_SERVER['PHP_SELF']) == 'manage-konten.php' ? 'class="active"' : ''; ?>>📰 Kelola Konten Beranda</a></li>
        <li><a href="struktur-organisasi.php" <?php echo basename($_SERVER['PHP_SELF']) == 'struktur-organisasi.php' ? 'class="active"' : ''; ?>>🏢 Kelola Struktur Organisasi</a></li>
        <li><a href="../beranda-utama.php">🏠 Beranda</a></li>
        <li><a href="logout.php" class="logout">🚪 Logout</a></li>
    </ul>
</div>

<style>
/* Dropdown Menu Styles */
.dropdown {
    position: relative;
}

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
    box-sizing: border-box;
}

.dropdown-btn:hover {
    background: #00337c;
    color: #ffcc00;
}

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
    transition: all 0.3s;
}

.dropdown-content li a:hover,
.dropdown-content li a.active {
    background: #00337c;
    color: #ffcc00;
    padding-left: 45px;
}

.dropdown.show .dropdown-content {
    display: block;
}

.dropdown.show .dropdown-btn {
    background: #00337c;
    color: #ffcc00;
}

.sidebar-menu li a.active {
    background: #00337c;
    color: #ffcc00;
    border-left: 3px solid #ffcc00;
}
</style>

<script>
// Dropdown Toggle
document.querySelectorAll('.dropdown-btn').forEach(btn => {
    btn.addEventListener('click', function(e) {
        e.preventDefault();
        e.stopPropagation();
        const parent = this.closest('.dropdown');
        // Tutup dropdown lain
        document.querySelectorAll('.dropdown').forEach(drop => {
            if (drop !== parent) {
                drop.classList.remove('show');
            }
        });
        parent.classList.toggle('show');
    });
});

// Close dropdown when clicking outside
document.addEventListener('click', function(e) {
    if (!e.target.closest('.dropdown')) {
        document.querySelectorAll('.dropdown').forEach(dropdown => {
            dropdown.classList.remove('show');
        });
    }
});
</script>
        
        <div class="main-content">
            <div class="top-bar">
                <h2>Kelola Struktur Organisasi</h2>
                <div class="user-info">👤 <?php echo $_SESSION['user_nama']; ?></div>
            </div>
            
            <div class="container-fluid">
                <?php if ($message): ?>
                    <div class="alert alert-success">✅ <?php echo htmlspecialchars($message); ?></div>
                <?php endif; ?>
                <?php if ($error): ?>
                    <div class="alert alert-error">❌ <?php echo htmlspecialchars($error); ?></div>
                <?php endif; ?>
                
                <div class="toolbar">
                    <button class="btn-add" onclick="openModal('add')">+ Tambah Pegawai</button>
                    <a href="../profil.php" class="preview-link" target="_blank">👁️ Lihat Halaman Profil</a>
                </div>
                
                <!-- KEPALA STASIUN -->
                <div class="card">
                    <div class="card-header">KEPALA STASIUN</div>
                    <div class="card-body">
                        <table class="data-table">
                            <thead>
                                <tr><th>Nama</th><th>NIP</th><th>Jabatan</th><th>Aksi</th></tr>
                            </thead>
                            <tbody>
                                <?php if ($kepala): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($kepala['nama']); ?></td>
                                    <td><?php echo htmlspecialchars($kepala['nip'] ?? '-'); ?></td>
                                    <td><?php echo htmlspecialchars($kepala['jabatan']); ?></td>
                                    <td>
                                        <button class="btn-edit" onclick="openModal('edit', <?php echo htmlspecialchars(json_encode($kepala)); ?>)">✏️ Edit</button>
                                    </td>
                                </tr>
                                <?php else: ?>
                                <tr><td colspan="4">Belum ada data</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                
                <!-- KOORDINATOR -->
                <div class="card">
                    <div class="card-header">KOORDINATOR</div>
                    <div class="card-body">
                        <table class="data-table">
                            <thead><tr><th>Nama</th><th>NIP</th><th>Bidang</th><th>Aksi</th></tr></thead>
                            <tbody>
                                <?php while ($row = $koordinator->fetch_assoc()): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($row['nama']); ?></td>
                                    <td><?php echo htmlspecialchars($row['nip'] ?? '-'); ?></td>
                                    <td><?php echo htmlspecialchars($row['bidang']); ?></td>
                                    <td>
                                        <button class="btn-edit" onclick="openModal('edit', <?php echo htmlspecialchars(json_encode($row)); ?>)">✏️ Edit</button>
                                        <button class="btn-delete" onclick="deleteData(<?php echo $row['id']; ?>)">🗑️ Hapus</button>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                
                <!-- STAFF -->
                <div class="card">
                    <div class="card-header">STAFF</div>
                    <div class="card-body">
                        <?php if (count($staff_by_bidang) > 0): ?>
                            <?php foreach ($staff_by_bidang as $bidang => $staff_list): ?>
                                <h4>▸ <?php echo htmlspecialchars($bidang); ?></h4>
                                <table class="data-table" style="margin-bottom: 15px;">
                                    <thead><tr><th>Nama</th><th>NIP</th><th>Aksi</th></tr></thead>
                                    <tbody>
                                        <?php foreach ($staff_list as $staff): ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($staff['nama']); ?></td>
                                            <td><?php echo htmlspecialchars($staff['nip'] ?? '-'); ?></td>
                                            <td>
                                                <button class="btn-edit" onclick="openModal('edit', <?php echo htmlspecialchars(json_encode($staff)); ?>)">✏️ Edit</button>
                                                <button class="btn-delete" onclick="deleteData(<?php echo $staff['id']; ?>)">🗑️ Hapus</button>
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <p>Belum ada data staff</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- MODAL FORM -->
    <div id="dataModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3 id="modalTitle">Tambah Pegawai</h3>
            </div>
            <form method="POST" id="dataForm">
                <div class="modal-body">
                    <input type="hidden" name="action" id="formAction">
                    <input type="hidden" name="id" id="formId">
                    
                    <div class="form-group">
                        <label>Jenis</label>
                        <select name="jenis" id="jenis" required>
                            <option value="kepala">Kepala Stasiun</option>
                            <option value="koordinator">Koordinator</option>
                            <option value="staff">Staff</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label>Nama Lengkap</label>
                        <input type="text" name="nama" id="nama" required>
                    </div>
                    
                    <div class="form-group">
                        <label>NIP (opsional)</label>
                        <input type="text" name="nip" id="nip">
                    </div>
                    
                    <div class="form-group">
                        <label>Jabatan</label>
                        <input type="text" name="jabatan" id="jabatan" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Bidang (untuk Koordinator/Staff)</label>
                        <input type="text" name="bidang" id="bidang" placeholder="Contoh: DATA DAN INFORMASI, TATA USAHA, OBSERVASI DAN TEKNISI">
                    </div>
                    
                    <div class="form-group">
                        <label>Urutan Tampil</label>
                        <input type="number" name="urutan" id="urutan" value="0">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-cancel" onclick="closeModal()">Batal</button>
                    <button type="submit" class="btn-save">Simpan</button>
                </div>
            </form>
        </div>
    </div>
    
    <script>
    function openModal(action, data = null) {
        const modal = document.getElementById('dataModal');
        const formAction = document.getElementById('formAction');
        const modalTitle = document.getElementById('modalTitle');
        
        if (action === 'add') {
            formAction.value = 'add';
            modalTitle.innerHTML = 'Tambah Pegawai Baru';
            document.getElementById('dataForm').reset();
            document.getElementById('formId').value = '';
            document.getElementById('jenis').value = 'staff';
        } else if (action === 'edit' && data) {
            formAction.value = 'edit';
            modalTitle.innerHTML = 'Edit Pegawai';
            document.getElementById('formId').value = data.id;
            document.getElementById('jenis').value = data.jenis;
            document.getElementById('nama').value = data.nama;
            document.getElementById('nip').value = data.nip || '';
            document.getElementById('jabatan').value = data.jabatan;
            document.getElementById('bidang').value = data.bidang || '';
            document.getElementById('urutan').value = data.urutan;
        }
        
        modal.style.display = 'block';
    }
    
    function closeModal() {
        document.getElementById('dataModal').style.display = 'none';
    }
    
    function deleteData(id) {
        if (confirm('Yakin ingin menghapus data ini?')) {
            const form = document.createElement('form');
            form.method = 'POST';
            form.innerHTML = `
                <input type="hidden" name="action" value="delete">
                <input type="hidden" name="id" value="${id}">
            `;
            document.body.appendChild(form);
            form.submit();
        }
    }
    
    window.onclick = function(event) {
        const modal = document.getElementById('dataModal');
        if (event.target == modal) {
            closeModal();
        }
    }
    </script>
</body>
</html>