<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Mahasiswa oleh Nama dan NIM</title>
    <style>
        /* 🌴 Tema Pantai Tropis 🌊 */
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(to bottom, #87CEEB 0%, #FFF8DC 100%);
            background-attachment: fixed;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            position: relative;
            overflow: hidden;
        }

        /* Efek ombak animasi lembut */
        body::after {
            content: "";
            position: absolute;
            bottom: 0;
            left: 0;
            width: 200%;
            height: 120px;
            background: radial-gradient(circle at 50% 0%, #00bcd4 25%, transparent 70%);
            opacity: 0.3;
            animation: wave 6s infinite linear;
        }

        @keyframes wave {
            0% { transform: translateX(0); }
            100% { transform: translateX(-50%); }
        }

        /* 🌞 Matahari dan 🌴 Pohon Kelapa */
        .sun {
            position: absolute;
            top: 50px;
            right: 80px;
            width: 80px;
            height: 80px;
            background: radial-gradient(circle, #FFD54F, #FFA000);
            border-radius: 50%;
            box-shadow: 0 0 25px rgba(255, 193, 7, 0.6);
        }

        .palm {
            position: absolute;
            bottom: 0;
            left: 60px;
            width: 50px;
            height: 110px;
            background: linear-gradient(to bottom, #4e342e, #3e2723);
            border-radius: 8px;
        }

        .palm::before,
        .palm::after {
            content: "";
            position: absolute;
            width: 80px;
            height: 25px;
            background: linear-gradient(to right, #2e7d32, #66bb6a);
            border-radius: 50%;
        }

        .palm::before {
            top: -25px;
            left: -30px;
            transform: rotate(-35deg);
        }

        .palm::after {
            top: -25px;
            left: 10px;
            transform: rotate(35deg);
        }

        /* Kotak form */
        .container {
            background-color: rgba(255, 255, 255, 0.9);
            padding: 30px 40px;
            border-radius: 15px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
            width: 360px;
            z-index: 2;
        }

        h1 {
            text-align: center;
            color: #006994;
            font-size: 24px;
            margin-bottom: 25px;
            font-weight: bold;
            text-shadow: 1px 1px 3px rgba(0, 0, 0, 0.15);
        }

        form label {
            display: block;
            font-weight: 600;
            margin-bottom: 5px;
            color: #004d61;
        }

        form input[type="text"],
        select {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #00bcd4;
            border-radius: 8px;
            font-size: 14px;
            background-color: #fdfdfd;
        }

        form input[type="text"]:focus,
        select:focus {
            border-color: #0097a7;
            outline: none;
            box-shadow: 0 0 6px rgba(0, 151, 167, 0.4);
        }

        form input[type="submit"] {
            width: 100%;
            background-color: #00bcd4;
            color: white;
            font-weight: bold;
            border: none;
            padding: 12px;
            border-radius: 8px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        form input[type="submit"]:hover {
            background-color: #008ba3;
        }
    </style>
</head>

<body>
    <div class="sun"></div>
    <div class="palm"></div>

    <div class="container">
        <h1>Form Tambah Mahasiswa</h1>
        <form action="<?= site_url('mahasiswa/simpan') ?>" method="post">
            <label for="nim">NIM</label>
            <input type="text" name="nim">

            <label for="nama_mhs">Nama Mahasiswa</label>
            <input type="text" name="nama_mhs">

            <label for="id_prodi">Program Studi</label>
            <select name="id_prodi">    
                <?php foreach ($prodi as $p) : ?>
                    <option value="<?php echo $p->id_prodi ?>"><?php echo $p->nama_prodi ?></option>
                <?php endforeach; ?>
            </select>

            <input type="submit" value="Simpan">
        </form>
    </div>
</body>

</html>
