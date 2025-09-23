<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Input Courses</title>
</head>
<body>
    <style>
        h2 {
            text-align: center;
        }
        .error-border {
        border: 2px solid red;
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
    <h2>Tambah Mahasiswa</h2>
    <form id="formTambahMhs" action="<?= site_url('/admin/students/store') ?>" method="post">
        <label>Username Akun</label><br>
        <input type="text" name="username" id="username">
        <span id="usernameError" style="color:red"></span><br><br>

        <label>Password</label><br>
        <input type="password" name="password" id="password">
        <span id="passwordError" style="color:red"></span><br><br>

        <label>Nama Lengkap</label><br>
        <input type="text" name="full_name" id="full_name">
        <span id="fullnameError" style="color:red"></span><br><br>

        <label>Tahun Masuk</label><br>
        <input type="date" name="entry_year" id="entry_year">
        <span id="entryyearError" style="color:red"></span><br><br>
        
        <button type="submit">Simpan</button>
    </form>

    <script>
    document.getElementById("formTambahMhs").addEventListener("submit", function(e) {
        let valid = true;

        let username = document.getElementById("username").value.trim();
        let password = document.getElementById("password").value.trim();
        let fullName = document.getElementById("full_name").value.trim();
        let entryYear = document.getElementById("entry_year").value.trim();

        document.getElementById("usernameError").innerText = "";
        document.getElementById("passwordError").innerText = "";
        document.getElementById("fullnameError").innerText = "";
        document.getElementById("entryyearError").innerText = "";

        if(username === "") {
            document.getElementById("usernameError").innerText = "Username tidak boleh kosong!";
            input.classList.add("error-border");
            valid = false;
        }
        if(password === "") {
            document.getElementById("passwordError").innerText = "Password tidak boleh kosong!";
            input.classList.add("error-border");
            valid = false;
        }
        if(fullName === "") {
            document.getElementById("fullnameError").innerText = "Nama Lengkap wajib diisi!";
            input.classList.add("error-border");
            valid = false;
        }
        if(entryYear === "") {
            document.getElementById("entryyearError").innerText = "Tahun Masuk wajib dipilih!";
            input.classList.add("error-border");
            valid = false;
        }

        if(!valid) e.preventDefault();
    });
    </script>

</body>
</html>