<?php
session_start();
require_once '../config/config.php';
requireLogin();

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $motor_brand = trim($_POST['motor_brand']);
    $motor_model = trim($_POST['motor_model']);
    $motor_year = trim($_POST['motor_year']);
    $plate_number = trim($_POST['plate_number']);
    $owner_name = trim($_POST['owner_name']);
    $owner_phone = trim($_POST['owner_phone']);
    $service_type = $_POST['service_type'];
    $service_date = $_POST['service_date'];
    $service_time = $_POST['service_time'];
    $complaints = trim($_POST['complaints']);
    
    // Validasi input
    if (empty($motor_brand) || empty($motor_model) || empty($plate_number) || 
        empty($owner_name) || empty($owner_phone) || empty($service_date) || empty($service_time)) {
        $error = 'Semua field wajib diisi!';
    } elseif (!preg_match('/^[A-Z0-9\s\-]+$/', strtoupper($plate_number))) {
        $error = 'Format nomor plat tidak valid!';
    } else {
        $conn = getDBConnection();
        
        $stmt = $conn->prepare("INSERT INTO service_registrations 
            (user_id, motor_brand, motor_model, motor_year, plate_number, owner_name, 
             owner_phone, service_type, service_date, service_time, complaints, status) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'pending')");
        
        $year = !empty($motor_year) ? intval($motor_year) : null;
        $stmt->bind_param("issssssssss", 
            $_SESSION['user_id'], $motor_brand, $motor_model, $year, 
            strtoupper($plate_number), $owner_name, $owner_phone, 
            $service_type, $service_date, $service_time, $complaints);
        
        if ($stmt->execute()) {
            setFlashMessage('success', 'Pendaftaran service berhasil! Silakan tunggu konfirmasi dari kami.');
            redirect('service/my-services.php');
        } else {
            $error = 'Terjadi kesalahan. Silakan coba lagi.';
        }
        $stmt->close();
        $conn->close();
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pendaftaran Service - Motor Service</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <?php include '../includes/header.php'; ?>
    
    <div class="main-container">
        <?php include '../includes/sidebar.php'; ?>
        
        <div class="content">
            <div class="page-header">
                <h1>📝 Pendaftaran Service Motor</h1>
                <p>Isi formulir di bawah untuk mendaftarkan motor Anda</p>
            </div>
            
            <?php if ($error): ?>
                <div class="alert alert-error"><?= sanitize($error) ?></div>
            <?php endif; ?>
            
            <div class="form-card">
                <form method="POST" class="service-form">
                    <div class="form-section">
                        <h3>📋 Informasi Pemilik</h3>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label for="owner_name">Nama Pemilik</label>
                                <input type="text" id="owner_name" name="owner_name" 
                                       value="<?= isset($_POST['owner_name']) ? sanitize($_POST['owner_name']) : sanitize($_SESSION['user_name']) ?>"
                                       placeholder="Nama lengkap pemilik" required>
                            </div>
                            
                            <div class="form-group">
                                <label for="owner_phone">Nomor Telepon</label>
                                <input type="tel" id="owner_phone" name="owner_phone" 
                                       value="<?= isset($_POST['owner_phone']) ? sanitize($_POST['owner_phone']) : '' ?>"
                                       placeholder="Contoh: 081234567890" required>
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-section">
                        <h3>🏍️ Informasi Motor</h3>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label for="motor_brand">Merek Motor</label>
                                <select id="motor_brand" name="motor_brand" required>
                                    <option value="">-- Pilih Merek --</option>
                                    <option value="Honda" <?= (isset($_POST['motor_brand']) && $_POST['motor_brand'] == 'Honda') ? 'selected' : '' ?>>Honda</option>
                                    <option value="Yamaha" <?= (isset($_POST['motor_brand']) && $_POST['motor_brand'] == 'Yamaha') ? 'selected' : '' ?>>Yamaha</option>
                                    <option value="Suzuki" <?= (isset($_POST['motor_brand']) && $_POST['motor_brand'] == 'Suzuki') ? 'selected' : '' ?>>Suzuki</option>
                                    <option value="Kawasaki" <?= (isset($_POST['motor_brand']) && $_POST['motor_brand'] == 'Kawasaki') ? 'selected' : '' ?>>Kawasaki</option>
                                    <option value="TVS" <?= (isset($_POST['motor_brand']) && $_POST['motor_brand'] == 'TVS') ? 'selected' : '' ?>>TVS</option>
                                    <option value="BMW" <?= (isset($_POST['motor_brand']) && $_POST['motor_brand'] == 'BMW') ? 'selected' : '' ?>>BMW</option>
                                    <option value="Lainnya" <?= (isset($_POST['motor_brand']) && $_POST['motor_brand'] == 'Lainnya') ? 'selected' : '' ?>>Lainnya</option>
                                </select>
                            </div>
                            
                            <div class="form-group">
                                <label for="motor_model">Model Motor</label>
                                <input type="text" id="motor_model" name="motor_model" 
                                       value="<?= isset($_POST['motor_model']) ? sanitize($_POST['motor_model']) : '' ?>"
                                       placeholder="Contoh: Vario 150, NMAX, dll" required>
                            </div>
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label for="motor_year">Tahun Pembuatan</label>
                                <input type="number" id="motor_year" name="motor_year" 
                                       min="2000" max="<?= date('Y') ?>"
                                       value="<?= isset($_POST['motor_year']) ? sanitize($_POST['motor_year']) : '' ?>"
                                       placeholder="Contoh: 2023">
                            </div>
                            
                            <div class="form-group">
                                <label for="plate_number">Nomor Plat</label>
                                <input type="text" id="plate_number" name="plate_number" 
                                       value="<?= isset($_POST['plate_number']) ? sanitize($_POST['plate_number']) : '' ?>"
                                       placeholder="Contoh: B 1234 ABC" required 
                                       style="text-transform: uppercase;">
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-section">
                        <h3>🔧 Informasi Service</h3>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label for="service_type">Jenis Service</label>
                                <select id="service_type" name="service_type" required>
                                    <option value="">-- Pilih Jenis Service --</option>
                                    <option value="regular" <?= (isset($_POST['service_type']) && $_POST['service_type'] == 'regular') ? 'selected' : '' ?>>Service Regular/Berkala</option>
                                    <option value="warranty" <?= (isset($_POST['service_type']) && $_POST['service_type'] == 'warranty') ? 'selected' : '' ?>>Service Garansi</option>
                                    <option value="repair" <?= (isset($_POST['service_type']) && $_POST['service_type'] == 'repair') ? 'selected' : '' ?>>Perbaikan/Kerusakan</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label for="service_date">Tanggal Service</label>
                                <input type="date" id="service_date" name="service_date" 
                                       min="<?= date('Y-m-d') ?>"
                                       value="<?= isset($_POST['service_date']) ? sanitize($_POST['service_date']) : '' ?>"
                                       required>
                            </div>
                            
                            <div class="form-group">
                                <label for="service_time">Waktu Service</label>
                                <input type="time" id="service_time" name="service_time" 
                                       min="08:00" max="17:00"
                                       value="<?= isset($_POST['service_time']) ? sanitize($_POST['service_time']) : '' ?>"
                                       required>
                                <small>Jam operasional: 08:00 - 17:00</small>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label for="complaints">Keluhan/Keterangan Tambahan</label>
                            <textarea id="complaints" name="complaints" rows="4" 
                                      placeholder="Jelaskan keluhan atau kerusakan yang dialami (opsional)"><?= isset($_POST['complaints']) ? sanitize($_POST['complaints']) : '' ?></textarea>
                        </div>
                    </div>
                    
                    <div class="form-actions">
                        <a href="../dashboard.php" class="btn btn-secondary">Batal</a>
                        <button type="submit" class="btn btn-primary">Daftar Service</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
