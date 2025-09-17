<?php 
$id = $_GET['id'] ?? null;
$apiUrl = "http://localhost/managekelas/api_kelas.php";

// Ambil data lama dulu
$response = file_get_contents($apiUrl);
$data = json_decode($response, true);
$kelas = null;
foreach ($data as $row) {
    if ($row['id'] == $id) {
        $kelas = $row;
        break;
    }
}

if (!$kelas) {
    die("Data kelas tidak ditemukan");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $updateData = [
        "id"           => $id,
        "nama_kelas"   => $_POST['nama_kelas'],
        "status"       => $_POST['status'],
        "jumlah_siswa" => (int)$_POST['jumlah_siswa']
    ];
 
    $options = [
        "http" => [
            "header"  => "Content-Type: application/json\r\n",
            "method"  => "PUT",
            "content" => json_encode($updateData)
        ]
    ];
 
    $context  = stream_context_create($options);
    $result = file_get_contents($apiUrl, false, $context);
 
    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Kelas</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
        }

        .header {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            top: 20px;
            padding: 20px;
            margin-top: 0px;
            color: white;
            margin-bottom: 40px;
        }

        .header-content {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .header h1 {
            font-size: 40px;
            font-weight: 300;
            letter-spacing: 1px;
            font-family: 'Gill Sans', 'Gill Sans MT', Calibri, 'Trebuchet MS', sans-serif;
        }

        .header-actions {
            display: flex;
            gap: 15px;
        }

        .btn-header {
            padding: 12px 24px;
            background: rgba(255, 255, 255, 0.2);
            color: white;
            text-decoration: none;
            border-radius: 50px;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.3);
            font-weight: 500;
            transition: all 0.3s ease;
            font-size: 14px;
        }

        .btn-header:hover {
            background: rgba(255, 255, 255, 0.3);
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.2);
        }

        .container {
            max-width: 600px;
            margin: 0 auto;
            padding: 0 20px;
            margin-bottom: 70px;
        }

        .form-wrapper {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border-radius: 24px;
            border: 1px solid rgba(255, 255, 255, 0.2);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            animation: fadeInUp 0.6s ease forwards;
        }

        .form-header {
            background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
            padding: 30px;
            text-align: center;
            border-bottom: 1px solid #e2e8f0;
        }

        .form-header h2 {
            color: #1e293b;
            font-size: 28px;
            font-weight: 600;
            margin-bottom: 8px;
        }

        .form-header p {
            color: #64748b;
            font-size: 16px;
        }

        .form-container {
            padding: 40px;
        }

        .form-info {
            background: linear-gradient(135deg, #fef7f0 0%, #fed7aa 100%);
            padding: 20px;
            border-radius: 16px;
            margin-bottom: 30px;
            border-left: 4px solid;
            border-image: linear-gradient(135deg, #ea580c 0%, #dc2626 100%) 1;
            position: relative;
            overflow: hidden;
        }

        .form-info::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(135deg, #ea580c 0%, #dc2626 100%);
        }

        .form-info p {
            margin: 0;
            color: #c2410c;
            font-size: 15px;
            font-weight: 500;
        }

        .form-group {
            margin-bottom: 25px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #374151;
            font-size: 15px;
        }

        input[type="text"], 
        input[type="number"], 
        select {
            width: 100%;
            padding: 16px 20px;
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            font-size: 16px;
            font-family: inherit;
            transition: all 0.3s ease;
            background: #ffffff;
        }

        input[type="text"]:focus, 
        input[type="number"]:focus, 
        select:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.1);
            transform: translateY(-2px);
        }

        select {
            cursor: pointer;
            appearance: none;
            background-image: url("data:image/svg+xml;charset=UTF-8,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='currentColor' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3e%3cpolyline points='6,9 12,15 18,9'%3e%3c/polyline%3e%3c/svg%3e");
            background-repeat: no-repeat;
            background-position: right 16px center;
            background-size: 16px;
            padding-right: 50px;
        }

        .button-group {
            display: flex;
            gap: 20px;
            margin-top: 40px;
        }

        .btn {
            flex: 1;
            padding: 16px 32px;
            border: none;
            border-radius: 12px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            text-align: center;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .btn-primary {
            background: linear-gradient(135deg, #ea580c 0%, #dc2626 100%);
            color: white;
        }

        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 30px rgba(234, 88, 12, 0.4);
        }

        .btn-secondary {
            background: linear-gradient(135deg, #6b7280 0%, #4b5563 100%);
            color: white;
        }

        .btn-secondary:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 30px rgba(107, 114, 128, 0.4);
        }

        .btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(
                90deg,
                transparent,
                rgba(255, 255, 255, 0.2),
                transparent
            );
            transition: left 0.5s;
        }

        .btn:hover::before {
            left: 100%;
        }

        /* Animations */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .form-group {
            animation: fadeInUp 0.6s ease forwards;
        }

        .form-group:nth-child(1) { animation-delay: 0.1s; }
        .form-group:nth-child(2) { animation-delay: 0.2s; }
        .form-group:nth-child(3) { animation-delay: 0.3s; }
        .form-group:nth-child(4) { animation-delay: 0.4s; }
        .button-group { animation-delay: 0.5s; }

        /* Responsive */
        @media (max-width: 768px) {
            .header-content {
                flex-direction: column;
                gap: 20px;
            }

            .header h1 {
                font-size: 24px;
            }

            .container {
                padding: 0 15px;
            }
            
            .form-container {
                padding: 30px 25px;
            }
            
            .form-header {
                padding: 25px;
            }
            
            .form-header h2 {
                font-size: 24px;
            }
            
            .button-group {
                flex-direction: column;
                gap: 15px;
            }

            .btn {
                padding: 14px 28px;
            }
        }

        @media (max-width: 480px) {
            .form-container {
                padding: 25px 20px;
            }

            .form-header {
                padding: 20px;
            }
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="header-content">
            <h1>📚 Manajemen Kelas</h1>
            <div class="header-actions">
                <a href="index.php" class="btn-header">← Kembali ke Dashboard</a>
            </div>
        </div>
    </div>

    <div class="container">
        <div class="form-wrapper">
            <div class="form-header">
                <h2>Edit Kelas</h2>
                <p>Ubah informasi kelas yang diperlukan</p>
            </div>
            
            <div class="form-container">
                <div class="form-info">
                    <p>✏️ Anda sedang mengedit kelas: <strong><?= htmlspecialchars($kelas['nama_kelas']) ?></strong></p>
                </div>
                
                <form method="POST">
                    <div class="form-group">
                        <label for="nama_kelas">Nama Kelas</label>
                        <input type="text" id="nama_kelas" name="nama_kelas" value="<?= htmlspecialchars($kelas['nama_kelas']) ?>" placeholder="Contoh: Kelas 7A, Matematika Dasar, dll." required>
                    </div>
                    
                    <div class="form-group">
                        <label for="status">Status Kelas</label>
                        <select id="status" name="status" required>
                            <option value="open" <?= $kelas['status'] == 'open' ? 'selected' : '' ?>>Aktif - Kelas sedang berjalan</option>
                            <option value="close" <?= $kelas['status'] == 'close' ? 'selected' : '' ?>>Non-aktif - Kelas tidak aktif</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="jumlah_siswa">Jumlah Siswa</label>
                        <input type="number" id="jumlah_siswa" name="jumlah_siswa" value="<?= $kelas['jumlah_siswa'] ?>" placeholder="Masukkan jumlah siswa" min="0" max="100" required>
                    </div>
                    
                    <div class="button-group">
                        <button type="submit" class="btn btn-primary">💾 Update Kelas</button>
                        <a href="index.php" class="btn btn-secondary">↩️ Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>