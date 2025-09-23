<!DOCTYPE html>
<html lang="en">
<body>
    <style>
        .container {
            padding: 30px;
            max-width: 960px;
            margin: auto;
            flex-grow: 1;
        }

        h3 {
            margin-bottom: 25px;
            font-size: 22px;
            font-weight: 600;
            color: #495057;
            border-bottom: 2px solid #007bff;
            padding-bottom: 5px;
            display: inline-block;
        }

        .menuadmin {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            background-color: #ffffff;
        }

        .card {
            background: #ffffff;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            text-align: center;
            transition: transform 0.2s, box-shadow 0.2s;
            border: 1px solid #e9ecef;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
        }

        .card h4 {
            font-size: 20px;
            font-weight: 600;
            margin-bottom: 10px;
            color: #007bff;
        }

        .card p {
            font-size: 14px;
            color: #6c757d;
            line-height: 1.5;
        }

        .card a {
            text-decoration: none;
            font-weight: 600;
            color: #007bff;
            display: inline-block;
            margin-top: 15px;
            padding: 10px 20px;
            border: 2px solid #007bff;
            border-radius: 25px;
            transition: background-color 0.2s, color 0.2s;
        }

        .card a:hover {
            background-color: #007bff;
            color: #fff;
        }
    </style>
    <div class="container">
        <h3>Ada yang bisa dibantu?</h3>
        <div class="menuadmin">
            <div class="card">
                <h4>Courses</h4>
                <p>Kelola data mata kuliah</p>
                <a href="<?= base_url('/admin/courses')?>">Pengelolaan Courses</a>
            </div>
            <div class="card">
                <h4>Mahasiswa</h4>
                <p>Kelola data mahasiswa</p>
                <a href=" <?= base_url('/admin/students') ?>">Pengelolaan Mahasiswa</a>
            </div>
            <div class="card">
                <h4>Logout</h4>
                <p>Logout dari sistem</p>
                <a href="<?= base_url('/logout')?>">Logout</a>
            </div>
        </div>
    </div>

</body>
</html>