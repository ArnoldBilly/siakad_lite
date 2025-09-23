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
    <form id="formEditMhs" action="<?= site_url('/admin/students/update/'.$mhs['user_id']) ?>" method="post">
        <label>Username Akun</label><br>
        <input type="text" name="username" id="edit_username" value="<?= esc($mhs['username']) ?>">
        <span id="editUsernameError" style="color:red"></span><br><br>

        <label>Nama Lengkap</label><br>
        <input type="text" name="full_name" id="edit_fullname" value="<?= esc($mhs['full_name']) ?>">
        <span id="editFullnameError" style="color:red"></span><br><br>

        <label>Tahun Masuk</label><br>
        <input type="date" name="entry_year" id="edit_entryyear" value="<?= esc($mhs['entry_year']) ?>">
        <span id="editEntryyearError" style="color:red"></span><br><br>
        
        <button type="submit">Update</button>
    </form>

    <script>
    document.getElementById("formEditMhs").addEventListener("submit", function(e) {
        let valid = true;

        let username = document.getElementById("edit_username").value.trim();
        let fullname = document.getElementById("edit_fullname").value.trim();
        let entryyear = document.getElementById("edit_entryyear").value.trim();

        document.getElementById("editUsernameError").innerText = "";
        document.getElementById("editFullnameError").innerText = "";
        document.getElementById("editEntryyearError").innerText = "";

        if(username === "") {
            document.getElementById("editUsernameError").innerText = "Username tidak boleh kosong!";
            valid = false;
        }
        if(fullname === "") {
            document.getElementById("editFullnameError").innerText = "Nama Lengkap wajib diisi!";
            valid = false;
        }
        if(entryyear === "") {
            document.getElementById("editEntryyearError").innerText = "Tahun Masuk wajib dipilih!";
            valid = false;
        }

        if(!valid) e.preventDefault();
    });
    </script>

</body>
</html>