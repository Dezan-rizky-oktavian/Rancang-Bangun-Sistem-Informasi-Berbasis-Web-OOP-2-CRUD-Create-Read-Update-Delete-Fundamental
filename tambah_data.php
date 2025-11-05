<?php
include('koneksi.php');

$db = new Database();

// Logika untuk membuat Kode Barang Otomatis
$kode_barang = $db->kode_barang();

foreach($kode_barang as $row){
    $kode_max = $row['kd_barang']; // Mendapatkan kode maksimum saat ini (misal 'B001')
}

// Memisahkan kode dan angka. Contoh: jika $kode_max = 'B001'
$pecahdata = explode('0', $kode_max); 
$pecahdata[0]; // Hasil: 'B'
$pecahdata[1]; // Hasil: '1'

// Menambahkan 1 ke angka (misal 1 + 1 = 2) dan menggabungkannya kembali (misal 'B002')
$kode_barangbaru = $pecahdata[0] . '00' . ($pecahdata[1] + 1);

?>
<!DOCTYPE html>
<html>
<head>
    <title></title>
</head>
<body>

<h3>Form Tambah Data Barang</h3>
<hr>

<form method="post" action="proses_barang.php?action=add">
    <table>
        <tr>
            <td>Kode Barang</td>
            <td>:</td>
            <td>
                <input type="text" name="kd_barang" value="<?php echo $kode_barangbaru; ?>" readonly>
            </td>
        </tr>
        <tr>
            <td>Nama Barang</td>
            <td>:</td>
            <td>
                <input type="text" name="nama_barang">
            </td>
        </tr>
        <tr>
            <td>Stok</td>
            <td>:</td>
            <td>
                <input type="text" name="stok">
            </td>
        </tr>
        <tr>
            <td>Harga Beli</td>
            <td>:</td>
            <td>
                <input type="text" name="harga_beli">
            </td>
        </tr>
        <tr>
            <td>Harga Jual</td>
            <td>:</td>
            <td>
                <input type="text" name="harga_jual">
            </td>
        </tr>
        <tr>
            <td></td>
            <td></td>
            <td>
                <input type="submit" name="tombol" value="Simpan">
                <a href="index.php"><input type="button" name="tombol" value="Kembali"></a>
            </td>
        </tr>
    </table>
</form>

</body>
</html>