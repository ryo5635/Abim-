<?php
// Didefinisikan nama file JSON
define('FILE_JSON', 'barang.json');

// Cek apakah file JSON ada
if (!file_exists(FILE_JSON)) {
    echo "<h3>Data barang belum tersedia.</h3>";
    exit;
}

// Baca isi file JSON
$data_json = file_get_contents(FILE_JSON);
$data_barang = json_decode($data_json, true);

// Cek jika data kosong
if (empty($data_barang)) {
    echo "<h3>Data barang masih kosong.</h3>";
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>View Data Barang</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 40px;
            background-color: #f5f5f5;
        }

        h2 {
            text-align: center;
            color: #333;
        }

        table {
            width: 80%;
            margin: 20px auto;
            border-collapse: collapse;
            background-color: white;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }

        th, td {
            padding: 12px 16px;
            border: 1px solid #ccc;
            text-align: center;
        }

        th {
            background-color: #4287f5;
            color: white;
        }

        tr:nth-child(even) {
            background-color: #f2f2f2;
        }

        .kembali {
            display: block;
            text-align: center;
            margin-top: 30px;
        }

        .kembali a {
            padding: 10px 20px;
            background-color: #4287f5;
            color: white;
            text-decoration: none;
            border-radius: 4px;
        }

        .kembali a:hover {
            background-color: #306cd6;
        }
    </style>
</head>
<body>

<h2>Data Barang dari JSON</h2>

<table>
    <thead>
        <tr>
            <th>No</th>
            <th>Kode Barang</th>
            <th>Nama Barang</th>
            <th>Harga</th>
            <th>Stok</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $no = 1;
        foreach ($data_barang as $barang) {
            echo "<tr>";
            echo "<td>" . $no++ . "</td>";
            echo "<td>" . htmlspecialchars($barang['kode']) . "</td>";
            echo "<td>" . htmlspecialchars($barang['nama']) . "</td>";
            echo "<td>Rp " . number_format($barang['harga'], 0, ',', '.') . "</td>";
            echo "<td>" . htmlspecialchars($barang['stok']) . "</td>";
            echo "</tr>";
        }
        ?>
    </tbody>
</table>

<div class="kembali">
    <a href="frmbarang.html">← Kembali ke Form</a>
</div>

</body>
</html>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        body{
            background-color:orange;
        }
    </style>
</head>
<body>
   
</body>
</html>
