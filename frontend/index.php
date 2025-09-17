<?php
// Ambil data dari backend
$apiUrl = "http://localhost/managekelas/api_kelas.php";

//Mengambil data json dari API
$response = file_get_contents($apiUrl);
$data = json_decode($response, true);

// Hitung statistik
$totalKelas = count($data);
$totalSiswa = 0;
$kelasAktif = 0;

if (!empty($data)) {
    foreach ($data as $row) {
        $totalSiswa += (int)$row['jumlah_siswa'];
        if (strtolower($row['status']) == 'open') {
            $kelasAktif++;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Kelas</title>
</head>

<body>
    <div class="header">
        <div class="header-content">
            <h1>📚 Manajemen Kelas</h1>
            <div class="header-actions">
                <a href="tambah.php" class="btn">+ Tambah Kelas</a>
                <a href="lihat_json.php" target="_blank" class="btn">📄 Lihat JSON</a>
            </div>
        </div>
    </div>

    <div class="container">
        <?php if (!empty($data)): ?>
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-number"><?= $totalKelas ?></div>
                    <div class="stat-label">Total Kelas</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number"><?= $totalSiswa ?></div>
                    <div class="stat-label">Total Siswa</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number"><?= $kelasAktif ?></div>
                    <div class="stat-label">Kelas Aktif</div>
                </div>
            </div>

            <div class="main-content">
                <div class="content-header">
                    <h2>Daftar Kelas Terdaftar</h2>
                </div>
                <div class="class-grid">
                    <?php foreach ($data as $row): ?>
                        <div class="class-item">
                            <div class="class-info">
                                <h3><?= htmlspecialchars($row['nama_kelas']) ?></h3>
                                <div class="class-meta">
                                    <span class="badge badge-id">ID: <?= $row['id'] ?></span>
                                    <span class="badge <?= $row['status'] == 'open' ? 'status-open' : 'status-close' ?>">
                                        <?= ucfirst($row['status']) ?>
                                    </span>
                                    <span class="badge badge-students"><?= $row['jumlah_siswa'] ?> siswa</span>
                                </div>
                            </div>
                            <div class="actions">
                                <a href="edit.php?id=<?= $row['id'] ?>" class="btn-action btn-edit">Edit</a>
                                <a href="hapus.php?id=<?= $row['id'] ?>" class="btn-action btn-delete"
                                    onclick="return confirm('Yakin ingin menghapus kelas <?= htmlspecialchars($row['nama_kelas']) ?>?')">
                                    Hapus
                                </a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

        <?php else: ?>
            <div class="main-content">
                <div class="empty-state">
                    <div class="empty-state-icon">📚</div>
                    <h3>Belum Ada Kelas</h3>
                    <p>Mulai dengan menambahkan kelas pertama Anda</p>
                </div>
            </div>
        <?php endif; ?>
    </div>
</body>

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
        padding: 20px 0;
        color: white;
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

    .btn {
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

    .btn:hover {
        background: rgba(255, 255, 255, 0.3);
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.2);
    }

    .container {
        max-width: 1400px;
        margin: 0 auto;
        padding: 30px 20px;
    }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 25px;
        margin-bottom: 40px;
    }

    .stat-card {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(20px);
        border-radius: 20px;
        padding: 30px;
        text-align: center;
        border: 1px solid rgba(255, 255, 255, 0.2);
        box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
        transition: transform 0.3s ease;
    }

    .stat-card:hover {
        transform: translateY(-5px);
    }

    .badge {
        padding: 4px 8px;
        border-radius: 4px;
        font-size: 12px;
        font-weight: bold;
        color: white;
    }

    .status-open {
        background-color: green;
    }

    .status-close {
        background-color: red;
    }



    .stat-number {
        font-size: 48px;
        font-weight: 700;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        margin-bottom: 10px;
    }

    .stat-label {
        color: #64748b;
        font-size: 16px;
        font-weight: 500;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    .main-content {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(20px);
        border-radius: 24px;
        border: 1px solid rgba(255, 255, 255, 0.2);
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
        overflow: hidden;
    }

    .content-header {
        background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
        padding: 25px 30px;
        border-bottom: 1px solid #e2e8f0;
    }

    .content-header h2 {
        color: #1e293b;
        font-size: 24px;
        font-weight: 600;
    }

    .class-grid {
        display: grid;
        gap: 1px;
        background: #e2e8f0;
    }

    .class-item {
        background: white;
        padding: 25px 30px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        transition: all 0.3s ease;
        position: relative;
    }

    .class-item:hover {
        background: #f8fafc;
        transform: translateX(5px);
    }

    .class-item::before {
        content: '';
        position: absolute;
        left: 0;
        top: 0;
        bottom: 0;
        width: 4px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        opacity: 0;
        transition: opacity 0.3s ease;
    }

    .class-item:hover::before {
        opacity: 1;
    }

    .class-info h3 {
        font-size: 20px;
        font-weight: 600;
        color: #1e293b;
        margin-bottom: 8px;
    }

    .class-meta {
        display: flex;
        align-items: center;
        gap: 15px;
        flex-wrap: wrap;
    }

    .badge {
        padding: 6px 14px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .badge-id {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
    }

    .badge-aktif {
        background: #dcfce7;
        color: #166534;
    }

    .badge-nonaktif {
        background: #fecaca;
        color: #991b1b;
    }

    .badge-students {
        background: #e0f2fe;
        color: #0369a1;
    }

    .actions {
        display: flex;
        gap: 12px;
    }

    .btn-action {
        padding: 10px 20px;
        border-radius: 12px;
        text-decoration: none;
        font-size: 14px;
        font-weight: 500;
        transition: all 0.3s ease;
        border: none;
        cursor: pointer;
    }

    .btn-edit {
        background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%);
        color: white;
    }

    .btn-delete {
        background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
        color: white;
    }

    .btn-action:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
    }

    .empty-state {
        text-align: center;
        padding: 80px 20px;
        color: #64748b;
    }

    .empty-state-icon {
        font-size: 64px;
        margin-bottom: 20px;
        opacity: 0.5;
    }

    .empty-state h3 {
        font-size: 24px;
        color: #374151;
        margin-bottom: 10px;
        font-weight: 600;
    }

    .empty-state p {
        font-size: 16px;
    }

    @media (max-width: 768px) {
        .header-content {
            flex-direction: column;
            gap: 20px;
        }

        .header h1 {
            font-size: 24px;
        }

        .stats-grid {
            grid-template-columns: 1fr;
        }

        .class-item {
            flex-direction: column;
            align-items: flex-start;
            gap: 20px;
        }

        .actions {
            align-self: stretch;
            justify-content: flex-end;
        }

        .class-meta {
            gap: 10px;
        }

        .container {
            padding: 20px 10px;
        }

        .content-header,
        .class-item {
            padding: 20px;
        }
    }

    /* Smooth animations */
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

    .stat-card,
    .main-content {
        animation: fadeInUp 0.6s ease forwards;
    }

    .stat-card:nth-child(1) {
        animation-delay: 0.1s;
    }

    .stat-card:nth-child(2) {
        animation-delay: 0.2s;
    }

    .stat-card:nth-child(3) {
        animation-delay: 0.3s;
    }

    .main-content {
        animation-delay: 0.4s;
    }
</style>

</html>