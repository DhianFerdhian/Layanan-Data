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
        $jenis_data = $conn->real_escape_string($_POST['jenis_data']);
        $tarif = (int)str_replace(['Rp', '.', ' '], '', $_POST['tarif']);
        $keterangan = $conn->real_escape_string($_POST['keterangan']);
        $urutan = intval($_POST['urutan']);
        
        $sql = "INSERT INTO master_tarif_pnbp (jenis_data, tarif, keterangan, urutan) 
                VALUES ('$jenis_data', '$tarif', '$keterangan', '$urutan')";
        
        if ($conn->query($sql)) {
            $message = "Tarif berhasil ditambahkan!";
        } else {
            $error = "Gagal menambahkan: " . $conn->error;
        }
    }
    elseif ($action == 'edit') {
        $id = intval($_POST['id']);
        $jenis_data = $conn->real_escape_string($_POST['jenis_data']);
        $tarif = (int)str_replace(['Rp', '.', ' '], '', $_POST['tarif']);
        $keterangan = $conn->real_escape_string($_POST['keterangan']);
        $urutan = intval($_POST['urutan']);
        
        $sql = "UPDATE master_tarif_pnbp SET 
                jenis_data = '$jenis_data', 
                tarif = '$tarif', 
                keterangan = '$keterangan', 
                urutan = '$urutan' 
                WHERE id = $id";
        
        if ($conn->query($sql)) {
            $message = "Tarif berhasil diupdate!";
        } else {
            $error = "Gagal mengupdate: " . $conn->error;
        }
    }
    elseif ($action == 'delete') {
        $id = intval($_POST['id']);
        $sql = "DELETE FROM master_tarif_pnbp WHERE id = $id";
        
        if ($conn->query($sql)) {
            $message = "Tarif berhasil dihapus!";
        } else {
            $error = "Gagal menghapus: " . $conn->error;
        }
    }
    
    header("Location: manage-tarif-pnbp.php?msg=" . urlencode($message) . "&error=" . urlencode($error));
    exit();
}

if (isset($_GET['msg'])) {
    $message = $_GET['msg'];
}
if (isset($_GET['error'])) {
    $error = $_GET['error'];
}

// Ambil data tarif
$tarif_data = $conn->query("SELECT * FROM master_tarif_pnbp ORDER BY urutan ASC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Tarif PNBP - Admin BMKG Jambi</title>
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
        
        /* Card */
        .card {
            background: white;
            border-radius: 12px;
            padding: 25px;
            margin-bottom: 25px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        }
        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 2px solid #e0e0e0;
        }
        .card-header h3 { color: #003366; font-size: 1.3rem; }
        .btn-add {
            background: #28a745;
            color: white;
            padding: 8px 20px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 14px;
            transition: 0.3s;
        }
        .btn-add:hover { background: #218838; }
        
        /* Table */
        .data-table {
            width: 100%;
            border-collapse: collapse;
        }
        .data-table th {
            background: #003366;
            color: white;
            padding: 12px 15px;
            text-align: left;
            font-weight: 600;
        }
        .data-table td {
            padding: 12px 15px;
            border-bottom: 1px solid #eef2f6;
        }
        .data-table tr:hover { background: #f8fafc; }
        
        .btn-edit, .btn-delete {
            display: inline-block;
            padding: 5px 12px;
            border-radius: 4px;
            font-size: 12px;
            text-decoration: none;
            border: none;
            cursor: pointer;
            margin: 0 3px;
        }
        .btn-edit { background: #ffc107; color: #333; }
        .btn-edit:hover { background: #e0a800; }
        .btn-delete { background: #dc3545; color: white; }
        .btn-delete:hover { background: #c82333; }
        
        /* Modal */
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
            border-radius: 12px;
        }
        .modal-header {
            background: #003366;
            color: white;
            padding: 15px 20px;
            border-radius: 12px 12px 0 0;
        }
        .modal-body { padding: 20px; }
        .modal-footer {
            padding: 15px 20px;
            text-align: right;
            border-top: 1px solid #ddd;
        }
        .form-group {
            margin-bottom: 15px;
        }
        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
            color: #003366;
        }
        .form-group input, .form-group select, .form-group textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-family: inherit;
        }
        .btn-save {
            background: #28a745;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }
        .btn-cancel {
            background: #6c757d;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            margin-right: 10px;
        }
        
        .alert {
            padding: 12px 15px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        .alert-success { background: #d4edda; color: #155724; border-left: 4px solid #28a745; }
        .alert-error { background: #f8d7da; color: #721c24; border-left: 4px solid #dc3545; }
        
        .tarif-display {
            font-weight: bold;
            color: #28a745;
        }
        
        @media (max-width: 768px) {
            .sidebar { width: 200px; }
            .main-content { margin-left: 200px; }
            .data-table { font-size: 12px; }
            .data-table th, .data-table td { padding: 8px; }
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
                <li><a href="dashboard.php">📊 Dashboard</a></li>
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
                <li><a href="manage-konten.php">📰 Kelola Konten Beranda</a></li>
                <li><a href="struktur-organisasi.php">🏢 Kelola Struktur Organisasi</a></li>
                <li><a href="manage-tarif-pnbp.php" class="active">💰 Kelola Tarif PNBP</a></li>
                <li><a href="../beranda-utama.php">🏠 Beranda</a></li>
                <li><a href="logout.php">🚪 Logout</a></li>
            </ul>
        </div>

        <!-- Main Content -->
        <div class="main-content">
            <div class="top-bar">
                <h2>Kelola Tarif PNBP</h2>
                <div class="user-info">
                    <span>👤 <?php echo htmlspecialchars($_SESSION['user_nama']); ?></span>
                </div>
            </div>
            
            <?php if ($message): ?>
                <div class="alert alert-success">✅ <?php echo htmlspecialchars($message); ?></div>
            <?php endif; ?>
            
            <?php if ($error): ?>
                <div class="alert alert-error">❌ <?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>
            
            <div class="card">
                <div class="card-header">
                    <h3>💰 Daftar Tarif Layanan Data PNBP</h3>
                    <button class="btn-add" onclick="openAddModal()">+ Tambah Tarif</button>
                </div>
                
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Jenis Data</th>
                            <th>Tarif</th>
                            <th>Keterangan</th>
                            <th>Urutan</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $no = 1;
                        while ($row = $tarif_data->fetch_assoc()): 
                            $formatted_tarif = 'Rp ' . number_format($row['tarif'], 0, ',', '.');
                        ?>
                        <tr>
                            <td><?php echo $no++; ?></td>
                            <td><strong><?php echo htmlspecialchars($row['jenis_data']); ?></strong></td>
                            <td><span class="tarif-display"><?php echo $formatted_tarif; ?></span></td>
                            <td><?php echo htmlspecialchars($row['keterangan'] ?? '-'); ?></td>
                            <td><?php echo $row['urutan']; ?></td>
                            <td>
                                <button class="btn-edit" onclick="openEditModal(<?php echo htmlspecialchars(json_encode($row)); ?>)">✏️ Edit</button>
                                <button class="btn-delete" onclick="deleteTarif(<?php echo $row['id']; ?>, '<?php echo htmlspecialchars($row['jenis_data']); ?>')">🗑️ Hapus</button>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                        <?php if ($tarif_data->num_rows == 0): ?>
                            <tr><td colspan="6" style="text-align: center; padding: 40px;">Belum ada data tarif. Silakan tambah tarif baru.</span></td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
            
            <!-- Informasi -->
            <div class="card" style="background: #e8f4f8;">
                <h3 style="color: #003366; margin-bottom: 15px;">📌 Informasi Tarif PNBP</h3>
                <p>Tarif ini akan ditampilkan di halaman <strong>Pelayanan PNBP</strong> untuk user. User akan melihat daftar tarif saat mengajukan permintaan data PNBP.</p>
                <ul style="margin-top: 10px; margin-left: 20px;">
                    <li>Tarif ditampilkan dalam format Rupiah (Rp)</li>
                    <li>Urutan menentukan posisi tampil di form user</li>
                    <li>Data yang dihapus tidak dapat dikembalikan</li>
                </ul>
            </div>
        </div>
    </div>
    
    <!-- Modal Tambah/Edit -->
    <div id="tarifModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3 id="modalTitle">Tambah Tarif PNBP</h3>
            </div>
            <form method="POST" id="tarifForm">
                <div class="modal-body">
                    <input type="hidden" name="action" id="formAction">
                    <input type="hidden" name="id" id="formId">
                    
                    <div class="form-group">
                        <label>Jenis Data *</label>
                        <input type="text" name="jenis_data" id="jenis_data" required placeholder="Contoh: Data Klimatologi Dasar">
                    </div>
                    
                    <div class="form-group">
                        <label>Tarif *</label>
                        <input type="text" name="tarif" id="tarif" required placeholder="Contoh: 250000" onkeyup="formatRupiah(this)">
                        <small>Masukkan angka tanpa titik atau koma (contoh: 250000)</small>
                    </div>
                    
                    <div class="form-group">
                        <label>Keterangan</label>
                        <input type="text" name="keterangan" id="keterangan" placeholder="Contoh: per parameter/tahun">
                    </div>
                    
                    <div class="form-group">
                        <label>Urutan Tampil</label>
                        <input type="number" name="urutan" id="urutan" value="0" placeholder="Semakin kecil semakin atas">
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
    function formatRupiah(input) {
        let value = input.value.replace(/[^0-9]/g, '');
        if (value) {
            input.value = new Intl.NumberFormat('id-ID').format(value);
        }
    }
    
    function openAddModal() {
        document.getElementById('modalTitle').innerText = 'Tambah Tarif PNBP';
        document.getElementById('formAction').value = 'add';
        document.getElementById('formId').value = '';
        document.getElementById('jenis_data').value = '';
        document.getElementById('tarif').value = '';
        document.getElementById('keterangan').value = '';
        document.getElementById('urutan').value = '0';
        document.getElementById('tarifModal').style.display = 'block';
    }
    
    function openEditModal(data) {
        document.getElementById('modalTitle').innerText = 'Edit Tarif PNBP';
        document.getElementById('formAction').value = 'edit';
        document.getElementById('formId').value = data.id;
        document.getElementById('jenis_data').value = data.jenis_data;
        document.getElementById('tarif').value = new Intl.NumberFormat('id-ID').format(data.tarif);
        document.getElementById('keterangan').value = data.keterangan || '';
        document.getElementById('urutan').value = data.urutan;
        document.getElementById('tarifModal').style.display = 'block';
    }
    
    function deleteTarif(id, nama) {
        if (confirm(`Yakin ingin menghapus tarif "${nama}"?`)) {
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
    
    function closeModal() {
        document.getElementById('tarifModal').style.display = 'none';
    }
    
    window.onclick = function(event) {
        const modal = document.getElementById('tarifModal');
        if (event.target == modal) {
            closeModal();
        }
    }
    
    // Format tarif sebelum submit
    document.getElementById('tarifForm').addEventListener('submit', function(e) {
        const tarifInput = document.getElementById('tarif');
        // Convert from formatted to number
        tarifInput.value = tarifInput.value.replace(/[^0-9]/g, '');
    });
    </script>
</body>
</html>