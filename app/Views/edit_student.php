<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Mahasiswa</title>
</head>
<body>
    <style>
        h2 {
            text-align: center;
        }
        form {
            background: #fff;
            max-width: 500px;
            margin: 20px auto;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        label {
            display: block;
            margin: 12px 0 6px;
            font-weight: bold;
            color: #333;
        }
        input {
            width: 95%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 6px;
        }
        button {
            margin-top: 20px;
            background: #007bff;
            color: #fff;
            border: none;
            padding: 12px 20px;
            border-radius: 6px;
            cursor: pointer;
            width: 100%;
            font-size: 16px;
        }
    </style>
    <h2>Edit Mahasiswa</h2>
    <form action="<?= site_url('/admin/students/update/' .$mhs['user_id']) ?>" method="post">
        
        <label>Username Akun</label><br>
        <input type="text" name="username" value="<?= esc($mhs['username']) ?>" required><br><br>

        <label>Nama Lengkap</label><br>
        <input type="text" name="full_name" value="<?= esc($mhs['full_name']) ?>" required><br><br>

        <label>Tahun Masuk</label><br>
        <input type="date" name="entry_year" value="<?= esc($mhs['entry_year']) ?>" required><br><br>
        
        <button type="submit">Update</button>
    </form>
</body>
</html>