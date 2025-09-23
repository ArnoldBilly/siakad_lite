<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Mata Kuliah</title>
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
            background: #28a745;
            color: #fff;
            border: none;
            padding: 12px 20px;
            border-radius: 6px;
            cursor: pointer;
            width: 100%;
            font-size: 16px;
        }
    </style>
</head>
<body>
    <h2>Tambah Mata Kuliah</h2>

    <form id="course_form" action="<?= site_url('/admin/courses/store') ?>" method="post">
        <label>Nama Mata Kuliah</label>
        <input type="text" name="course_name" id="course_name">
        <span id="course_name_error" style="color:red"></span>
        <br><br>

        <label>SKS</label>
        <input type="text" name="credits" id="credits">
        <span id="credits_error" style="color:red"></span>
        <br><br>

        <button type="submit">Simpan</button>
    </form>

    <script>
    document.getElementById("course_form").addEventListener("submit", function(e) {
        let valid = true;

        let course_name = document.getElementById("course_name").value.trim();
        let credits = document.getElementById("credits").value.trim();

        document.getElementById("course_name_error").innerText = "";
        document.getElementById("credits_error").innerText = "";

        if(course_name === "") {
            document.getElementById("course_name_error").innerText = "Nama Mata Kuliah tidak boleh kosong!";
            valid = false;
        }

        if(credits === "") {
            document.getElementById("credits_error").innerText = "SKS tidak boleh kosong!";
            valid = false;
        } else if(isNaN(credits)) {
            document.getElementById("credits_error").innerText = "SKS harus berupa angka!";
            valid = false;
        }

        if(!valid) {
            e.preventDefault();
        }
    });
    </script>

</body>
</html>
