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

// Proses Tambah
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $action = $_POST['action'];
    $jenis = $conn->real_escape_string($_POST['jenis']);
    $judul = $conn->real_escape_string($_POST['judul']);
    $deskripsi = $conn->real_escape_string($_POST['deskripsi']);
    $link = $conn->real_escape_string($_POST['link']);
    $tanggal = $conn->real_escape_string($_POST['tanggal']);
    $urutan = intval($_POST['urutan']);
    
    // Upload gambar
    $gambar = '';
    if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] == 0) {
        $upload_dir = '../assets/konten/';
        if (!file_exists($upload_dir)) mkdir($upload_dir, 0777, true);
        $gambar = time() . '_' . basename($_FILES['gambar']['name']);
        move_uploaded_file($_FILES['gambar']['tmp_name'], $upload_dir . $gambar);
    }
    
    if ($action == 'add') {
        $sql = "INSERT INTO konten_beranda (jenis, judul, deskripsi, gambar, link, tanggal, urutan) 
                VALUES ('$jenis', '$judul', '$deskripsi', '$gambar', '$link', '$tanggal', '$urutan')";
        if ($conn->query($sql)) $message = "Konten berhasil ditambahkan!";
        else $error = "Gagal: " . $conn->error;
    }
    elseif ($action == 'edit') {
        $id = intval($_POST['id']);
        if ($gambar) {
            $sql = "UPDATE konten_beranda SET jenis='$jenis', judul='$judul', deskripsi='$deskripsi', gambar='$gambar', link='$link', tanggal='$tanggal', urutan='$urutan' WHERE id=$id";
        } else {
            $sql = "UPDATE konten_beranda SET jenis='$jenis', judul='$judul', deskripsi='$deskripsi', link='$link', tanggal='$tanggal', urutan='$urutan' WHERE id=$id";
        }
        if ($conn->query($sql)) $message = "Konten berhasil diupdate!";
        else $error = "Gagal: " . $conn->error;
    }
    elseif ($action == 'delete') {
        $id = intval($_POST['id']);
        $sql = "DELETE FROM konten_beranda WHERE id=$id";
        if ($conn->query($sql)) $message = "Konten berhasil dihapus!";
        else $error = "Gagal: " . $conn->error;
    }
    
    header("Location: manage-konten.php?msg=" . urlencode($message) . "&error=" . urlencode($error));
    exit();
}

if (isset($_GET['msg'])) $message = $_GET['msg'];
if (isset($_GET['error'])) $error = $_GET['error'];

// Ambil data
$peta = $conn->query("SELECT * FROM konten_beranda WHERE jenis='peta' ORDER BY urutan");
$buletin = $conn->query("SELECT * FROM konten_beranda WHERE jenis='buletin' ORDER BY urutan");
$kuesioner = $conn->query("SELECT * FROM konten_beranda WHERE jenis='kuesioner' ORDER BY urutan");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Konten Beranda - Admin BMKG Jambi</title>
    <link rel="stylesheet" href="../css/admin-style.css">
    <style>
        .container-fluid { padding: 20px; }
        .card { background: white; border-radius: 10px; margin-bottom: 20px; overflow: hidden; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        .card-header { background: #00337c; color: white; padding: 12px 20px; font-weight: bold; }
        .card-body { padding: 20px; }
        .btn-add { background: #28a745; color: white; padding: 8px 15px; border: none; border-radius: 5px; cursor: pointer; margin-bottom: 15px; }
        .btn-edit { background: #ffc107; color: #333; padding: 4px 8px; border-radius: 3px; text-decoration: none; font-size: 11px; display: inline-block; margin: 0 2px; }
        .btn-delete { background: #dc3545; color: white; padding: 4px 8px; border-radius: 3px; text-decoration: none; font-size: 11px; display: inline-block; margin: 0 2px; cursor: pointer; border: none; }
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
            max-width: 600px;
            border-radius: 10px;
        }
        .modal-header { background: #00337c; color: white; padding: 15px; border-radius: 10px 10px 0 0; }
        .modal-body { padding: 20px; }
        .modal-footer { padding: 15px; text-align: right; border-top: 1px solid #ddd; }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; font-weight: bold; }
        .form-group input, .form-group select, .form-group textarea { width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px; }
        .alert { padding: 12px; border-radius: 5px; margin-bottom: 20px; }
        .alert-success { background: #d4edda; color: #155724; border-left: 4px solid #28a745; }
        .alert-error { background: #f8d7da; color: #721c24; border-left: 4px solid #dc3545; }
        .preview-img { width: 50px; height: 50px; object-fit: cover; border-radius: 5px; }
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
                <h2>Kelola Konten Beranda</h2>
                <div class="user-info">👤 <?php echo $_SESSION['user_nama']; ?></div>
            </div>
            
            <div class="container-fluid">
                <?php if ($message): ?>
                    <div class="alert alert-success">✅ <?php echo htmlspecialchars($message); ?></div>
                <?php endif; ?>
                <?php if ($error): ?>
                    <div class="alert alert-error">❌ <?php echo htmlspecialchars($error); ?></div>
                <?php endif; ?>
                
                <!-- PETA SECTION -->
                <div class="card">
                    <div class="card-header">
                        🗺️ PETA & INFORMASI IKLIM
                        <button class="btn-add" style="float: right; margin-top: -5px;" onclick="openModal('add', 'peta')">+ Tambah Peta</button>
                    </div>
                    <div class="card-body">
                        <table class="data-table">
                            <thead><tr><th>Gambar</th><th>Judul</th><th>Deskripsi</th><th>Tanggal</th><th>Urutan</th><th>Aksi</th></tr></thead>
                            <tbody>
                                <?php while($row = $peta->fetch_assoc()): ?>
                                <tr>
                                    <td><?php if($row['gambar']) echo "<img src='../assets/konten/".$row['gambar']."' class='preview-img'>"; else echo "-"; ?></td>
                                    <td><?php echo htmlspecialchars($row['judul']); ?></td>
                                    <td><?php echo htmlspecialchars(substr($row['deskripsi'], 0, 50)); ?>..</td>
                                    <td><?php echo $row['tanggal']; ?></td>
                                    <td><?php echo $row['urutan']; ?></td>
                                    <td>
                                        <button class="btn-edit" onclick="openModal('edit', '<?php echo $row['jenis']; ?>', <?php echo htmlspecialchars(json_encode($row)); ?>)">✏️ Edit</button>
                                        <button class="btn-delete" onclick="deleteData(<?php echo $row['id']; ?>)">🗑️ Hapus</button>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                
                <!-- BUILETIN SECTION -->
                <div class="card">
                    <div class="card-header">
                        📰 BUILETIN & ARTIKEL
                        <button class="btn-add" style="float: right; margin-top: -5px;" onclick="openModal('add', 'buletin')">+ Tambah Buletin</button>
                    </div>
                    <div class="card-body">
                        <table class="data-table">
                            <thead><tr><th>Gambar</th><th>Judul</th><th>Deskripsi</th><th>Link</th><th>Tanggal</th><th>Urutan</th><th>Aksi</th></tr></thead>
                            <tbody>
                                <?php while($row = $buletin->fetch_assoc()): ?>
                                <tr>
                                    <td><?php if($row['gambar']) echo "<img src='../assets/konten/".$row['gambar']."' class='preview-img'>"; else echo "-"; ?></td>
                                    <td><?php echo htmlspecialchars($row['judul']); ?></td>
                                    <td><?php echo htmlspecialchars(substr($row['deskripsi'], 0, 50)); ?>..</td>
                                    <td><a href="<?php echo $row['link']; ?>" target="_blank">Link</a></td>
                                    <td><?php echo $row['tanggal']; ?></td>
                                    <td><?php echo $row['urutan']; ?></td>
                                    <td>
                                        <button class="btn-edit" onclick="openModal('edit', '<?php echo $row['jenis']; ?>', <?php echo htmlspecialchars(json_encode($row)); ?>)">✏️ Edit</button>
                                        <button class="btn-delete" onclick="deleteData(<?php echo $row['id']; ?>)">🗑️ Hapus</button>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                
                <!-- KUESIONER SECTION -->
                <div class="card">
                    <div class="card-header">
                        📋 KUESIONER
                        <button class="btn-add" style="float: right; margin-top: -5px;" onclick="openModal('add', 'kuesioner')">+ Tambah Kuesioner</button>
                    </div>
                    <div class="card-body">
                        <table class="data-table">
                            <thead><tr><th>Gambar</th><th>Judul</th><th>Deskripsi</th><th>Link</th><th>Tanggal</th><th>Urutan</th><th>Aksi</th></tr></thead>
                            <tbody>
                                <?php while($row = $kuesioner->fetch_assoc()): ?>
                                <tr>
                                    <td><?php if($row['gambar']) echo "<img src='../assets/konten/".$row['gambar']."' class='preview-img'>"; else echo "-"; ?></td>
                                    <td><?php echo htmlspecialchars($row['judul']); ?></td>
                                    <td><?php echo htmlspecialchars(substr($row['deskripsi'], 0, 50)); ?>..</td>
                                    <td><a href="<?php echo $row['link']; ?>" target="_blank">Link</a></td>
                                    <td><?php echo $row['tanggal']; ?></td>
                                    <td><?php echo $row['urutan']; ?></td>
                                    <td>
                                        <button class="btn-edit" onclick="openModal('edit', '<?php echo $row['jenis']; ?>', <?php echo htmlspecialchars(json_encode($row)); ?>)">✏️ Edit</button>
                                        <button class="btn-delete" onclick="deleteData(<?php echo $row['id']; ?>)">🗑️ Hapus</button>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- MODAL FORM -->
    <div id="dataModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3 id="modalTitle">Tambah Konten</h3>
            </div>
            <form method="POST" enctype="multipart/form-data" id="dataForm">
                <div class="modal-body">
                    <input type="hidden" name="action" id="formAction">
                    <input type="hidden" name="id" id="formId">
                    <input type="hidden" name="jenis" id="jenis">
                    
                    <div class="form-group">
                        <label>Judul</label>
                        <input type="text" name="judul" id="judul" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Deskripsi</label>
                        <textarea name="deskripsi" id="deskripsi" rows="3"></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label>Gambar</label>
                        <input type="file" name="gambar" id="gambar" accept="image/*">
                        <small>Format JPG, PNG. Ukuran maks 2MB</small>
                    </div>
                    
                    <div class="form-group">
                        <label>Link (untuk Buletin/Kuesioner)</label>
                        <input type="url" name="link" id="link" placeholder="https://...">
                    </div>
                    
                    <div class="form-group">
                        <label>Tanggal</label>
                        <input type="date" name="tanggal" id="tanggal">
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
    
    <style>
        .btn-save { background: #28a745; color: white; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer; }
        .btn-cancel { background: #6c757d; color: white; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer; margin-right: 10px; }
    </style>
    
    <script>
    function openModal(action, jenis, data = null) {
        const modal = document.getElementById('dataModal');
        const formAction = document.getElementById('formAction');
        const modalTitle = document.getElementById('modalTitle');
        const jenisField = document.getElementById('jenis');
        
        jenisField.value = jenis;
        
        if (action === 'add') {
            formAction.value = 'add';
            modalTitle.innerHTML = 'Tambah ' + (jenis === 'peta' ? 'Peta' : (jenis === 'buletin' ? 'Buletin' : 'Kuesioner'));
            document.getElementById('dataForm').reset();
            document.getElementById('formId').value = '';
        } else if (action === 'edit' && data) {
            formAction.value = 'edit';
            modalTitle.innerHTML = 'Edit ' + (jenis === 'peta' ? 'Peta' : (jenis === 'buletin' ? 'Buletin' : 'Kuesioner'));
            document.getElementById('formId').value = data.id;
            document.getElementById('judul').value = data.judul;
            document.getElementById('deskripsi').value = data.deskripsi || '';
            document.getElementById('link').value = data.link || '';
            document.getElementById('tanggal').value = data.tanggal;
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
            form.innerHTML = `<input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="${id}">`;
            document.body.appendChild(form);
            form.submit();
        }
    }
    
    window.onclick = function(event) {
        const modal = document.getElementById('dataModal');
        if (event.target == modal) closeModal();
    }
    </script>
</body>
</html>