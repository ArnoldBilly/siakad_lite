<!DOCTYPE html>
<html>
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
    <body>
        <h2>Edit Course</h2>
        <form action="<?= site_url('/admin/courses/update/'.$course['course_id'])?>" method="post">
            
            <!-- Hidden untuk ID -->
            <input type="hidden" name="course_id" value="<?= esc($course['course_id']) ?>">

            <label>Nama Mata Kuliah</label><br>
            <input type="text" name="course_name" value="<?= esc($course['course_name']) ?>"><br><br>

            <label>SKS</label><br>
            <input type="text" name="credits" value="<?= esc($course['credits']) ?>"><br><br>
            
            <button type="submit">Update</button>
        </form>
    </body>
</html>
