<?php
//didefinisikan nama file json,yaitu barang.json
define('FILE_JSON','barang.json');

/*prsedur umtuk cek apakah file json ada,
jika tidak ada maka buat file json dengan data kosong*/
function cekFileJson(){
    //jika file json tidak ada, maka
    if(!file_exists(FILE_JSON)){
        //BUAT FILE JSON DENGAN DATA kosong
        file_put_contents(FILE_JSON, json_encode([]));
    }
}
//fungsi untuk membaca data dari file JSON
function bacaDataJson() {
    /* PHP_tidak mengenal data JSON,yang ada tipe data ARRAY,
     jadi lakukan konversi data JSON ke ARRAY dengan perintah "json_decode".
     setelah di konversi,kembalikan hasil konversi ke fungsi yang memanggilnya
     menggunakan perintah "return".*/
return json_decode(file_get_contents(FILE_JSON),true);
}
//proses saat form dikirim
if($_SERVER['REQUEST_METHOD'] == 'POST')
{
    //PANGGIL PROSEDUR cekFileJson()
    cekFileJson();
    /*simpan ke variabel ambil data dari
                    form (name input type) */
    $kode = $_POST['kode'];
    $nama = $_POST['nama'];
    $harga = $_POST['harga'];
    $stok = $_POST['stok'];
    //panggil fungsi bacaDataJson()
    $data_barang = bacaDataJson();
    //cek apakah kode barang sudah ada 
    for($i = 0; $i < count($data_barang); $i++){
        /*perbandingan nilai (=), perbandingan tipe data(==),
        perbandingan nilai dan tipe data(===) */
    if($data_barang[$i]['kode'] === $kode){
        //tampilkan pesan barang sudah ada
        echo "<script>alert('barang dengan kode: $kode sudah ada!');</script>";
        //setelah tombol OK diklik pada pesan,alihkan halaman ke frmbarang.html
        echo "<script>window.location.href = 'frmbarang.html';</script>";
        exit;
    }
    }
    //menambahkan data baru ke dalam array
    $data_barang[] = [
            'kode'   => $kode,
            'nama'   => $nama,
            'harga'  => $harga,
            'stok'   => $stok
    ];
    /*konversi data array pada "$data_barang" ke JSON dengan perintah "json_encode"
    */
    file_put_contents(FILE_JSON, json_encode($data_barang, JSON_PRETTY_PRINT));
    //TAMPILKAN pesan data berhasil ditambah
    echo "<script>alert('Data berhasil ditambahkan');</script>";
    //setelah tombol ok diklik pada pesan,alihkan halaman ke frmbarang.html
    echo "<script>window.location.href = 'frmbarang.html';</script>";
}

?>