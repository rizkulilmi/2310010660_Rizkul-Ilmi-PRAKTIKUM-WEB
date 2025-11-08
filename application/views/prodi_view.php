<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Mahasiswa oleh Rizkul Ilmi 2310010660</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        /* === Tema Pantai (Beach Theme) === */
        body {
            background: linear-gradient(to bottom, #87CEEB 0%, #fdf6e3 100%);
            background-attachment: fixed;
            font-family: 'Poppins', sans-serif;
            color: #333;
            position: relative;
            min-height: 100vh;
            overflow-x: hidden;
        }

        /* Efek ombak lembut di bawah */
        body::after {
            content: "";
            position: absolute;
            bottom: 0;
            left: 0;
            width: 200%;
            height: 120px;
            background: radial-gradient(circle at 50% 0%, #00bcd4 20%, transparent 70%);
            opacity: 0.3;
            animation: wave 6s infinite linear;
        }

        @keyframes wave {
            0% {
                transform: translateX(0);
            }

            100% {
                transform: translateX(-50%);
            }
        }

        h1 {
            color: #006994;
            font-weight: bold;
            text-shadow: 1px 2px 3px rgba(0, 0, 0, 0.2);
        }

        .container {
            background-color: rgba(255, 255, 255, 0.85);
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0px 6px 20px rgba(0, 0, 0, 0.2);
            backdrop-filter: blur(5px);
        }

        .table {
            background-color: #ffffffcc;
            border-radius: 10px;
            overflow: hidden;
        }

        .table thead {
            background-color: #00bcd4;
            color: white;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .btn-warning {
            background-color: #ffb74d;
            border: none;
        }

        .btn-danger {
            background-color: #f4511e;
            border: none;
        }

        .btn-warning:hover {
            background-color: #ffa000;
        }

        .btn-danger:hover {
            background-color: #d84315;
        }

        /* Aksen tambahan (matahari dan pohon kelapa) */
        .sun {
            position: absolute;
            top: 30px;
            right: 80px;
            width: 80px;
            height: 80px;
            background: radial-gradient(circle, #FFD54F, #FFA000);
            border-radius: 50%;
            box-shadow: 0 0 30px rgba(255, 193, 7, 0.7);
        }

        .palm {
            position: absolute;
            bottom: 0;
            left: 50px;
            width: 60px;
            height: 120px;
            background: linear-gradient(to bottom, #3e2723, #4e342e);
            border-radius: 10px;
        }

        .palm::before,
        .palm::after {
            content: "";
            position: absolute;
            width: 80px;
            height: 30px;
            background: linear-gradient(to right, #2e7d32, #66bb6a);
            border-radius: 50%;
        }

        .palm::before {
            top: -20px;
            left: -30px;
            transform: rotate(-30deg);
        }

        .palm::after {
            top: -20px;
            left: 10px;
            transform: rotate(30deg);
        }

    </style>
</head>

<body>
    <div class="sun"></div>
    <div class="palm"></div>

    <div class="container my-5">
        <h1 class="text-center mb-4">Selamat Datang di Web Rizkul</h1>
        
        <table class="table table-striped table-hover table-bordered shadow-sm">
            <thead>
                <tr>
                    <th>NO</th>
                    <th>Kode Prodi</th>
                    <th>Nama Prodi</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            
            <tbody>
                <?php
                $no = 1;
                foreach ($prodi as $row) { ?>
                    <tr>
                        <td><?php echo $no++ ?></td>
                        <td><?php echo $row->kode_prodi ?></td>
                        <td><?php echo $row->nama_prodi ?></td>
                        <td>
                            <a href="<?php echo site_url('prodi/edit/' . $row->id_prodi) ?>" class="btn btn-sm btn-warning">Edit</a>
                            <a href="<?php echo site_url('prodi/hapus/' . $row->id_prodi) ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus data ini?')">Hapus</a>
                        </td>
                    </tr>
                <?php 
                }
                ?>
            </tbody>
        </table>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
