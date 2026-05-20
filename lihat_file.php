<?php

$folder = "uploads/";

if(isset($_GET['hapus'])){

    $file = $folder . $_GET['hapus'];

    if(file_exists($file)){
        unlink($file);
    }

    header("Location: lihat_file.php");
    exit();
}

$files = array_diff(scandir($folder), array('.', '..'));

?>

<!DOCTYPE html>
<html>
<head>
    <title>Daftar File</title>

    <style>

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:Arial;
        }

        body{
            background:#dfe7f2;
            padding:40px;
        }

        .container{
            max-width:900px;
            margin:auto;
            background:white;
            padding:30px;
            border-radius:15px;
            box-shadow:0 4px 15px rgba(0,0,0,0.1);
        }

        h2{
            margin-bottom:25px;
        }

        table{
            width:100%;
            border-collapse:collapse;
        }

        th, td{
            padding:15px;
            border-bottom:1px solid #eee;
            text-align:left;
        }

        th{
            background:#f2f2f2;
        }

        img{
            width:55px;
            height:55px;
            object-fit:contain;
        }

        .aksi{
            display:flex;
            gap:10px;
        }

        .btn{
            padding:7px 12px;
            border-radius:7px;
            text-decoration:none;
            font-size:13px;
        }

        .unduh{
            border:1px solid #9fd6aa;
            color:green;
        }

        .hapus{
            border:1px solid #ffb3b3;
            color:red;
        }

        .kembali{
            display:inline-block;
            margin-top:25px;
            padding:12px 18px;
            background:#00b7ff;
            color:white;
            border-radius:8px;
            text-decoration:none;
        }

    </style>
</head>

<body>

<div class="container">

    <h2>Daftar Berkas yang Diunggah</h2>

    <table>

        <tr>
            <th>Preview</th>
            <th>Nama File</th>
            <th>Ukuran</th>
            <th>Aksi</th>
        </tr>

        <?php foreach($files as $file): ?>

            <?php

                $path = $folder . $file;
                $size = round(filesize($path)/1024,2);

                $isImage = @getimagesize($path);

            ?>

            <tr>

                <td>

                    <?php if($isImage): ?>

                        <img src="<?php echo $path; ?>">

                    <?php else: ?>

                        Tidak ada preview

                    <?php endif; ?>

                </td>

                <td><?php echo $file; ?></td>

                <td><?php echo $size; ?> KB</td>

                <td>

                    <div class="aksi">

                        <a 
                            href="<?php echo $path; ?>"
                            download
                            class="btn unduh"
                        >
                            Unduh
                        </a>

                        <a 
                            href="?hapus=<?php echo $file; ?>"
                            class="btn hapus"
                            onclick="return confirm('Hapus file ini?')"
                        >
                            Hapus
                        </a>

                    </div>

                </td>

            </tr>

        <?php endforeach; ?>

    </table>

    <a href="./" class="kembali">
        Unggah File Baru
    </a>

</div>

</body>
</html>