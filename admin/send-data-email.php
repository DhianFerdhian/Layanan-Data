<?php
session_start();

// Cek login admin
if (!isset($_SESSION['user_logged_in']) || $_SESSION['user_logged_in'] !== true) {
    header("Location: ../login.php");
    exit();
}

if ($_SESSION['user_role'] !== 'admin') {
    header("Location: ../dashboard-user.php");
    exit();
}

require_once '../config.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$type = isset($_GET['type']) ? $_GET['type'] : 'cuaca';

// Tentukan tabel dan field berdasarkan tipe
if ($type == 'cuaca') {
    $table = 'permintaan_data';
    $nama_field = 'nama_pemohon';
    $result = $conn->query("SELECT * FROM $table WHERE id = $id");
} elseif ($type == 'skripsi') {
    $table = 'permintaan_skripsi';
    $nama_field = 'nama_mahasiswa';
    $result = $conn->query("SELECT * FROM $table WHERE id = $id");
} elseif ($type == 'pnbp') {
    $table = 'permintaan_pnbp';
    $nama_field = 'nama_instansi';
    $result = $conn->query("SELECT * FROM $table WHERE id = $id");
} elseif ($type == 'magang') {
    $table = 'pendaftaran_magang';
    $nama_field = 'nama';
    $result = $conn->query("SELECT * FROM $table WHERE id = $id");
} else {
    $table = 'survey_masyarakat';
    $nama_field = 'nama';
    $result = $conn->query("SELECT * FROM $table WHERE id = $id");
}

$row = $result->fetch_assoc();

if (!$row) {
    die("Data tidak ditemukan!");
}

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $subject = isset($_POST['subject']) ? $conn->real_escape_string($_POST['subject']) : 'Balasan Permintaan Data - BMKG Jambi';
    $message_body = isset($_POST['message']) ? $conn->real_escape_string($_POST['message']) : '';
    $attachment = $_FILES['attachment'] ?? null;
    
    $to = $row['email'];
    $from_email = "noreply@bmkg-jambi.com";
    $from_name = "BMKG Stasiun Klimatologi Jambi";
    
    // Simpan file attachment ke server
    $attachment_path = '';
    $attachment_name = '';
    if ($attachment && $attachment['error'] == 0 && $attachment['size'] > 0) {
        $upload_dir = "../uploads/data_files/";
        if (!file_exists($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }
        $attachment_name = time() . "_" . preg_replace('/[^a-zA-Z0-9._-]/', '', basename($attachment['name']));
        $attachment_path = $upload_dir . $attachment_name;
        move_uploaded_file($attachment['tmp_name'], $attachment_path);
    }
    
    $boundary = md5(time());
    
    $headers = "MIME-Version: 1.0\r\n";
    $headers .= "From: $from_name <$from_email>\r\n";
    $headers .= "Reply-To: bmkg.jambi@bmkg.go.id\r\n";
    $headers .= "Content-Type: multipart/mixed; boundary=\"$boundary\"\r\n";
    
    $body = "--$boundary\r\n";
    $body .= "Content-Type: text/html; charset=UTF-8\r\n";
    $body .= "Content-Transfer-Encoding: 7bit\r\n\r\n";
    $body .= "<html><body><div style='font-family: Arial, sans-serif; max-width: 600px; margin: auto;'>
        <div style='background:#1a5276; color:white; padding:20px; text-align:center;'>
            <img src='https://bmkg-jambi.com/assets/logo-bmkg.webp' style='width:50px; margin-bottom:10px;'>
            <h2 style='margin:0;'>BMKG Stasiun Klimatologi Jambi</h2>
        </div>
        <div style='padding:20px;'>
            <p>Yth. <strong>" . htmlspecialchars($row[$nama_field] ?? 'Pemohon') . "</strong>,</p>
            <div style='line-height:1.6;'>" . nl2br(htmlspecialchars($message_body)) . "</div>
            <br>
            <p>Terima kasih atas perhatiannya.</p>
        </div>
        <div style='background:#f4f4f4; padding:15px; text-align:center; font-size:12px; color:#666;'>
            <p>Email ini dikirim otomatis oleh sistem BMKG Stasiun Klimatologi Jambi</p>
            <p>Jl. Jambi - Muara Bulian No.Km.18, Simpang Sungai Duren, Jambi 36361</p>
        </div>
    </div></body></html>\r\n\r\n";
    
    if ($attachment_path && file_exists($attachment_path)) {
        $file_content = file_get_contents($attachment_path);
        $file_content = chunk_split(base64_encode($file_content));
        
        $body .= "--$boundary\r\n";
        $body .= "Content-Type: application/octet-stream; name=\"$attachment_name\"\r\n";
        $body .= "Content-Transfer-Encoding: base64\r\n";
        $body .= "Content-Disposition: attachment; filename=\"$attachment_name\"\r\n\r\n";
        $body .= $file_content . "\r\n\r\n";
    }
    
    $body .= "--$boundary--";
    
    if (mail($to, $subject, $body, $headers)) {
        // UPDATE STATUS MENJADI "selesai" setelah email berhasil dikirim
        // Hanya update kolom status, abaikan processed_at jika tidak ada
        $update_sql = "UPDATE $table SET status = 'selesai' WHERE id = $id";
        
        // Cek apakah kolom processed_at ada, jika ada maka update juga
        $check_column = $conn->query("SHOW COLUMNS FROM $table LIKE 'processed_at'");
        if ($check_column && $check_column->num_rows > 0) {
            $update_sql = "UPDATE $table SET status = 'selesai', processed_at = NOW() WHERE id = $id";
        }
        
        $conn->query($update_sql);
        
        // Redirect kembali ke halaman requests dengan pesan sukses
        header("Location: requests.php?type=$type&msg=" . urlencode("Email berhasil dikirim ke " . $to));
        exit();
    } else {
        $error = "Gagal mengirim email. Silakan coba lagi.";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kirim Email - BMKG Jambi</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #f4f6f9; }
        .container { max-width: 800px; margin: 30px auto; background: white; border-radius: 12px; padding: 30px; box-shadow: 0 5px 20px rgba(0,0,0,0.1); }
        h2 { color: #1a5276; margin-bottom: 20px; border-bottom: 2px solid #ffcc00; padding-bottom: 10px; }
        .info-box { background: #e8f4f8; padding: 15px 20px; border-radius: 10px; margin-bottom: 20px; border-left: 4px solid #ffcc00; }
        .info-box p { margin: 8px 0; }
        .info-box strong { color: #1a5276; }
        .form-group { margin-bottom: 20px; }
        label { font-weight: 600; display: block; margin-bottom: 8px; color: #1a5276; }
        input, textarea, select { 
            width: 100%; 
            padding: 12px; 
            border: 1px solid #ddd; 
            border-radius: 8px; 
            font-family: inherit;
            transition: 0.3s;
        }
        input:focus, textarea:focus, select:focus { outline: none; border-color: #ffcc00; }
        textarea { resize: vertical; }
        .btn-submit { 
            background: #28a745; 
            color: white; 
            padding: 12px 25px; 
            border: none; 
            border-radius: 8px; 
            cursor: pointer; 
            font-size: 16px;
            font-weight: 600;
            transition: 0.3s;
        }
        .btn-submit:hover { background: #218838; }
        .btn-cancel { 
            background: #6c757d; 
            color: white; 
            padding: 12px 25px; 
            border: none; 
            border-radius: 8px; 
            cursor: pointer; 
            text-decoration: none; 
            display: inline-block; 
            margin-left: 10px;
            font-size: 16px;
            font-weight: 600;
            transition: 0.3s;
        }
        .btn-cancel:hover { background: #5a6268; }
        .alert-success { background: #d4edda; color: #155724; padding: 12px 15px; border-radius: 8px; margin-bottom: 20px; border-left: 4px solid #28a745; }
        .alert-error { background: #f8d7da; color: #721c24; padding: 12px 15px; border-radius: 8px; margin-bottom: 20px; border-left: 4px solid #dc3545; }
        .template-buttons { 
            display: flex; 
            gap: 10px; 
            margin-bottom: 15px; 
            flex-wrap: wrap; 
        }
        .btn-template { 
            background: #e9ecef; 
            padding: 8px 15px; 
            border: none; 
            border-radius: 20px; 
            cursor: pointer; 
            font-size: 12px;
            transition: 0.3s;
        }
        .btn-template:hover { background: #ffcc00; color: #1a5276; }
        .btn-back {
            display: inline-block;
            margin-top: 20px;
            color: #6c757d;
            text-decoration: none;
        }
        .btn-back:hover { color: #1a5276; }
    </style>
</head>
<body>
    <div class="container">
        <h2>✉️ Kirim Email ke Pemohon</h2>
        
        <?php if ($error): ?>
            <div class="alert-error">❌ <?php echo $error; ?></div>
        <?php endif; ?>
        
        <div class="info-box">
            <p><strong>📋 Data Pemohon:</strong></p>
            <p>Nama: <?php echo htmlspecialchars($row[$nama_field] ?? '-'); ?></p>
            <p>Email: <strong><?php echo htmlspecialchars($row['email'] ?? '-'); ?></strong></p>
            <p>Jenis Layanan: <?php echo htmlspecialchars($type); ?></p>
            <p>Jenis Data: <?php echo htmlspecialchars($row['jenis_data'] ?? '-'); ?></p>
        </div>
        
        <form method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label>Subject Email</label>
                <input type="text" name="subject" value="Balasan Permintaan <?php echo strtoupper($type); ?> - BMKG Jambi" required>
            </div>
            
            <div class="form-group">
                <label>Template Pesan</label>
                <div class="template-buttons">
                    <button type="button" class="btn-template" onclick="setTemplate('data')">📊 Template Data Cuaca</button>
                    <button type="button" class="btn-template" onclick="setTemplate('skripsi')">📚 Template Skripsi</button>
                    <button type="button" class="btn-template" onclick="setTemplate('magang')">🎓 Template Magang</button>
                    <button type="button" class="btn-template" onclick="setTemplate('pnbp')">💰 Template PNBP</button>
                </div>
            </div>
            
            <div class="form-group">
                <label>Isi Pesan</label>
                <textarea name="message" id="message" rows="12" required><?php 
                    $nama_penerima = htmlspecialchars($row[$nama_field] ?? 'Pemohon');
                    $jenis_layanan = strtoupper($type);
                    
                    if ($type == 'magang') {
                        echo "Yth. $nama_penerima,\n\n";
                        echo "Kami telah menerima pendaftaran magang Anda di BMKG Stasiun Klimatologi Jambi.\n\n";
                        echo "Berkas yang Anda kirimkan sedang kami proses. Kami akan menghubungi Anda lebih lanjut untuk informasi jadwal dan kelengkapan administrasi.\n\n";
                        echo "Terima kasih atas minat Anda untuk magang di BMKG Stasiun Klimatologi Jambi.\n\n";
                        echo "Hormat kami,\n";
                        echo "BMKG Stasiun Klimatologi Jambi";
                    } else {
                        echo "Yth. $nama_penerima,\n\n";
                        echo "Bersama ini kami sampaikan data yang Anda minta terlampir.\n\n";
                        echo "Silakan digunakan sebagaimana mestinya.\n\n";
                        echo "Terima kasih atas perhatiannya.\n\n";
                        echo "Hormat kami,\n";
                        echo "BMKG Stasiun Klimatologi Jambi";
                    }
                ?></textarea>
            </div>
            
            <div class="form-group">
                <label>Lampiran File (PDF, Word, Excel, ZIP)</label>
                <input type="file" name="attachment" accept=".pdf,.doc,.docx,.xlsx,.xls,.csv,.zip,.jpg,.jpeg,.png">
                <small>Pilih file yang akan dikirim ke pemohon (maksimal 10MB)</small>
            </div>
            
            <div class="form-group">
                <button type="submit" class="btn-submit">✉️ Kirim Email</button>
                <a href="requests.php?type=<?php echo $type; ?>" class="btn-cancel">Batal</a>
            </div>
        </form>
        
        <a href="requests.php?type=<?php echo $type; ?>" class="btn-back">← Kembali ke Daftar Permintaan</a>
    </div>
    
    <script>
    function setTemplate(type) {
        const nama = "<?php echo addslashes(htmlspecialchars($row[$nama_field] ?? 'Pemohon')); ?>";
        let template = '';
        
        if (type === 'data') {
            template = `Yth. ${nama},

Bersama ini kami sampaikan data cuaca/klimatologi yang Anda minta terlampir.

Silakan digunakan sebagaimana mestinya.

Terima kasih atas perhatiannya.

Hormat kami,
BMKG Stasiun Klimatologi Jambi`;
        } else if (type === 'skripsi') {
            template = `Yth. ${nama} (Mahasiswa),

Bersama ini kami sampaikan data untuk keperluan skripsi yang Anda minta terlampir.

Semoga data ini bermanfaat untuk penelitian skripsi Anda.

Terima kasih.

Hormat kami,
BMKG Stasiun Klimatologi Jambi`;
        } else if (type === 'magang') {
            template = `Yth. ${nama},

Kami telah menerima pendaftaran magang Anda di BMKG Stasiun Klimatologi Jambi.

Berkas yang Anda kirimkan sedang kami proses. Kami akan menghubungi Anda lebih lanjut untuk informasi jadwal dan kelengkapan administrasi.

Terima kasih atas minat Anda untuk magang di BMKG Stasiun Klimatologi Jambi.

Hormat kami,
BMKG Stasiun Klimatologi Jambi`;
        } else if (type === 'pnbp') {
            template = `Yth. ${nama},

Bersama ini kami sampaikan konfirmasi terkait permintaan data PNBP Anda.

Silakan lakukan pembayaran sesuai dengan tarif yang telah ditentukan ke rekening:

Bank: Bank Negara Indonesia (BNI)
Nomor Rekening: 1234567890
Atas Nama: BMKG Stasiun Klimatologi Jambi

Setelah melakukan pembayaran, harap konfirmasi ke nomor WhatsApp kami.

Terima kasih.

Hormat kami,
BMKG Stasiun Klimatologi Jambi`;
        }
        
        document.getElementById('message').value = template;
    }
    </script>
</body>
</html>