<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <style>
        h1 {
            text-align: center;
            color: #007bff;
        }
        h3 {
            text-align: center;
            margin-bottom: 20px;
        }
        h3 a {
            background: #28a745;
            color: #fff;
            padding: 8px 14px;
            border-radius: 4px;
            text-decoration: none;
            font-size: 14px;
        }
        table {
            width: 70%;
            margin: 0 auto;
            border-collapse: collapse;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            background: #fff;
        }
        th, td {
            padding: 12px 15px;
            text-align: center;
        }
        th {
            background: #007bff;
            color: #fff;
        }
        td a {
            color: #007bff;
            text-decoration: none;
            font-weight: bold;
            margin: 0 5px;
        }
    </style>
    <h1>Data Mahasiswa</h1>
    <h3><a href="<?= site_url('/admin/students/input') ?>">Tambah Mahasiswa</a></h3>
    <table border="1" cellpadding="5">
        <tr>
            <th>Username</th>
            <th>Aksi</th>
        </tr>
        <?php if(!empty($users)): ?>
            <?php foreach($users as $usr): ?>
                <?php if($usr['role'] === 'user'): ?>
                <tr>
                    <td><?= esc($usr['username'])?></td>
                    <td><a href=" <?= site_url('/admin/students/details/' .$usr['user_id']) ?>">Details</a> || <a href="<?= site_url('/admin/students/edit/' .$usr['user_id']) ?>">Edit</a> || <a href="<?= site_url('/admin/students/delete/' .$usr['user_id']); ?>" onclick="return confirm('Betul hapus akun username <?= $usr['username'] ?> ?')">Delete</a></td>
                </tr>
                <?php endif; ?>
            <?php endforeach; ?>
        <?php endif; ?>
    </table>
</body>
</html>