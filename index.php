<?php
include('koneksi.php');

$db = new Database();
$data_barang = $db->tampil_data();

// Baris ini terlihat seperti percobaan untuk koneksi MySQLi yang terpisah. 
// Dalam struktur OOP Anda, ini seharusnya tidak diperlukan jika $db sudah berfungsi.
// Jika Anda ingin menggunakannya untuk testing, Anda mungkin perlu menghapus baris $db = new Database();
// $koneksi = mysqli_connect("localhost", "root", "", "belajar_oop");

?>
<!DOCTYPE html>
<html>
<head>
    <title></title>
    <style type="text/css">
        .background_border{
            margin: 0px 0px;
            color:white;
        }
    </style>
</head>
<body>

<form id="background_border" method="get">
    <input type="text" name="cari" placeholder="Cari Nama Barang">
    <input type="submit" value="Cari">
</form>

<a href="tambah_data.php"><button>Tambah Data</button></a>&nbsp;&nbsp;&nbsp;
<a href="cetak.php" target="_BLANK"><button>Print Data Barang</button></a>

<table border="1">
    <tr>
        <th>No</th>
        <th>Kode Barang</th>
        <th>Barang</th>
        <th>Stok</th>
        <th>Harga Beli</th>
        <th>Harga Jual</th>
        <th>Action</th>
    </tr>
    <?php
    $no = 1;
    // Melakukan perulangan untuk menampilkan setiap baris data barang
    foreach($data_barang as $row){
    ?>
    <tr>
        <td><?php echo $no++; ?></td>
        <td><?php echo $row['kd_barang']; ?></td>
        <td><?php echo $row['nama_barang']; ?></td>
        <td><?php echo $row['stok']; ?></td>
        <td><?php echo $row['harga_beli']; ?></td>
        <td><?php echo $row['harga_jual']; ?></td>
        <td>
            <a href="edit_data.php?id_barang=<?php echo $row['id_barang']; ?>&action=Edit">Edit</a>
            <a href="proses_barang.php?id_barang=<?php echo $row['id_barang']; ?>&action=delete">Hapus</a>
        </td>
    </tr>
    <?php
    }
    ?>
</table>

</body>
</html>