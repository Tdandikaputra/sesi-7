<?php

$nama = "";
$harga = "";
$deskripsi = "";
$pesan = "";

if(isset($_POST['submit'])){

    $nama = $_POST['nama'];
    $harga = $_POST['harga'];
    $deskripsi = $_POST['deskripsi'];

    // Validasi
    if($nama == "" || $harga == "" || $deskripsi == ""){
        $pesan = "Semua data wajib diisi!";
    } else {
        $pesan = "Produk berhasil ditambahkan!";
    }
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Tugas PHP</title>

    <style>
        body{
            font-family: Arial;
            background: #f4f4f4;
            padding: 40px;
        }

        .container{
            width: 400px;
            background: white;
            padding: 20px;
            margin: auto;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.2);
        }

        input, textarea{
            width: 100%;
            padding: 10px;
            margin-top: 10px;
        }

        button{
            margin-top: 15px;
            padding: 10px;
            width: 100%;
            background: blue;
            color: white;
            border: none;
        }

        .pesan{
            margin-top: 15px;
            color: red;
        }
    </style>
</head>

<body>

<div class="container">

    <h2>Form Produk</h2>

    <form method="POST">

        <input type="text" name="nama" placeholder="Nama Produk">

        <input type="number" name="harga" placeholder="Harga Produk">

        <textarea name="deskripsi" placeholder="Deskripsi Produk"></textarea>

        <button type="submit" name="submit">
            Simpan Produk
        </button>

    </form>

    <div class="pesan">
        <?php echo $pesan; ?>
    </div>

</div>

</body>
</html>