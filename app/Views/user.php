<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Page</title>
</head>
<body>
    <style>
        .container {
            padding: 40px;
            background-color: #fff;
            border-radius: 12px;
            max-width: 900px;
            width: 90%;
        }

        h2 {
            font-size: 32px;
            font-weight: 600;
            color: #007bff;
            margin-bottom: 5px;
        }

        h3 {
            font-size: 20px;
            font-weight: 400;
            color: #6c757d;
            margin-top: 0;
            margin-bottom: 30px;
        }

        .menu {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-top: 30px;
        }

        .card {
            background: #ffff;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
            text-align: center;
            transition: transform 0.2s, box-shadow 0.2s;
            border: 1px solid #e9ecef;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.1);
        }

        .card h4 {
            font-size: 18px;
            font-weight: 600;
            color: #343a40;
            margin-bottom: 5px;
        }

        .card p {
            font-size: 14px;
            color: #6c757d;
            margin: 0 0 15px 0;
        }

        .card a {
            text-decoration: none;
            font-weight: 600;
            color: #007bff;
            display: inline-block;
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
    <h2>Selamat Datang</h2>
    <div class="container">
        <h3>Ada yang bisa dibantu?</h3>
        <div class="menu">
            <div class="card">
                <h4>Daftar Courses</h4>
                <p>Lihat Courses yang Tersedia</p>
                <a href="<?= base_url('/user/courses')?>">Daftar Courses</a>
            </div>
            <div class="card">
                <h4>My Course</h4>
                <p>Lihat Course yang Sudah Diambil</p>
                <a href=" <?= base_url('/user/mycourses') ?>">Lihat Course Saya</a>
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
