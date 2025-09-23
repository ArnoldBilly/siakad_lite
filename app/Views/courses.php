<!DOCTYPE html>
<html lang="en">
<body>
    <style>
        h2 {
            text-align: center;
        }
        p {
            text-align: center;
            margin-bottom: 20px;
        }
        p a {
            background: #007bff;
            color: #fff;
            padding: 8px 14px;
            border-radius: 4px;
            text-decoration: none;
            margin: 0 5px;
            font-size: 14px;
        }
        table {
            width: 80%;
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
    <h2>Daftar Courses</h2>
    <p>
        <a href=" <?= base_url('/admin/courses/inputcourses')?>">Tambah Mata Kuliah</a> ||
        <a href=" <?= base_url('/admin') ?>">Main Menu Admin</a><br><br>
    </p>
    <table border="1" cellpadding="5">
        <tr>
            <th>ID</th>
            <th>Nama Course</th>
            <th>SKS</th>
            <th>Aksi</th>
        </tr>
        <?php foreach($courses as $c): ?>
        <tr>
            <td><?= esc($c['course_id']) ?></td>
            <td><?= esc($c['course_name']) ?></td>
            <td><?= esc($c['credits']) ?></td>
            <td>
                <a href="<?= site_url('/admin/courses/edit/'.$c['course_id']) ?>">Edit</a> || <a href="<?= site_url('/admin/courses/deletecourses/' .$c['course_id']); ?>" onclick="return confirm('Betul hapus mata kuliah <?= $c['course_name'] ?> ?')">Delete</a></a>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>