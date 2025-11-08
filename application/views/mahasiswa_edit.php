<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Mahasiswa oleh Nama dan NIM</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f4f6f9;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        .form-container {
            background: #ffffff;
            padding: 30px 40px;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 400px;
        }

        h1 {
            text-align: center;
            color: #333;
            margin-bottom: 25px;
            font-size: 1.5rem;
        }

        label {
            display: block;
            margin-bottom: 6px;
            color: #444;
            font-weight: 500;
        }

        input[type="text"] {
            width: 100%;
            padding: 10px;
            margin-bottom: 16px;
            border: 1px solid #ccc;
            border-radius: 8px;
            font-size: 15px;
            box-sizing: border-box;
            transition: 0.2s;
        }

        input[type="text"]:focus {
            border-color: #007bff;
            outline: none;
            box-shadow: 0 0 5px rgba(0, 123, 255, 0.3);
        }

        input[type="submit"] {
            width: 100%;
            padding: 10px;
            background-color: #007bff;
            color: white;
            font-size: 16px;
            font-weight: bold;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            transition: 0.3s;
        }

        input[type="submit"]:hover {
            background-color: #0056b3;
        }
    </style>
</head>

<body>
    <div class="form-container">
        <h1>Form Edit Mahasiswa</h1>
        <form action="<?php echo site_url('mahasiswa/perbaharui/'. $mahasiswa->id_mahasiswa) ?>" method="post">
            <label for="nim">NIM</label>
            <input type="text" name="nim" value="<?php echo $mahasiswa->NIM ?>">

            <label for="nama_mhs">Nama Mahasiswa</label>
            <input type="text" name="nama_mhs" value="<?php echo $mahasiswa->nama_mhs ?>">

            <label for="id_prodi">Program Studi</label>
            <select name="id_prodi">    
                <?php foreach ($prodi as $p) : ?>
                    <option value="<?php echo $p->id_prodi ?>" <?php if ($p->id_prodi == $mahasiswa->id_prodi) echo 'selected'; ?>>
                        <?php echo $p->nama_prodi ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <input type="submit" value="Perbaharui">
        </form>
    </div>
</body>

</html>
1