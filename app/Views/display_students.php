<!DOCTYPE html>
<html>
<body>
    <style>
        h3 {
            text-align: center;
            color: #007bff;
        }
        .card {
            background: #fff;
            width: 50%;
            margin: 20px auto;
            padding: 20px;
            border-radius: 6px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        .card p {
            font-size: 16px;
            margin: 10px 0;
        }
        .card p b {
            display: inline-block;
            width: 150px;
            color: #333;
        }
        .back-btn {
            display: inline-block;
            margin-top: 20px;
            padding: 8px 14px;
            background: #007bff;
            color: #fff;
            text-decoration: none;
            border-radius: 4px;
            font-size: 14px;
        }
        .back-btn:hover {
            background: #0056b3;
        }
    </style>
    <h3>Detail Mahasiswa</h3>

    <div class="card">
        <?php if (!empty($mhs)): ?>
            <p><b>NIM:</b> <?= esc($mhs['student_id']) ?></p>
            <p><b>Username:</b> <?= esc($mhs['username']) ?></p>
            <p><b>Nama Lengkap:</b> <?= esc($mhs['full_name']) ?></p>
            <p><b>Tanggal Masuk:</b> <?= esc($mhs['entry_year']) ?></p>
        <?php else: ?>
            <p>Data tidak ditemukan.</p>
        <?php endif; ?>

        <a href="<?= site_url('/admin/students/') ?>" class="back-btn">Kembali</a>
    </div>
</body>
</html>