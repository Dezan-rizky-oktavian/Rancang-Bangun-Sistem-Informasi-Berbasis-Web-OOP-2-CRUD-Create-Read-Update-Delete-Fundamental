<?php
include('koneksi.php');
$db = new database();
$id_barang = $_GET['id_barang'];
$data_edit_barang = $db->tampil_edit_data($id_barang);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Data Barang</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #607d8b;
            color: white;
            text-align: center;
        }
        table {
            margin: auto;
            background: white;
            color: black;
            border-collapse: collapse;
            width: 50%;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.3);
        }
        td {
            padding: 8px;
        }
        input[type="text"] {
            width: 90%;
            padding: 6px;
        }
        input[type="submit"] {
            padding: 8px 15px;
            background: #3f51b5;
            color: white;
            border: none;
            cursor: pointer;
            border-radius: 5px;
        }
        input[type="submit"]:hover {
            background: #283593;
        }
        a {
            color: #ffeb3b;
            text-decoration: none;
        }
    </style>
</head>
<body>

    <h3>Form Edit Data Barang</h3>
    <hr>

    <?php foreach ($data_edit_barang as $d) { ?>
    <form method="post" action="proses_barang.php?action=edit&id_barang=<?php echo $id_barang; ?>">
        <table>
            <tr>
                <td>Nama Barang</td>
                <td>:</td>
                <td>
                    <input type="hidden" name="id_barang" value="<?php echo $d['id_barang']; ?>">
                    <input type="text" name="nama_barang" value="<?php echo $d['nama_barang']; ?>" required>
                </td>
            </tr>
            <tr>
                <td>Stok</td>
                <td>:</td>
                <td><input type="text" name="stok" value="<?php echo $d['stok']; ?>" required></td>
            </tr>
            <tr>
                <td>Harga Beli</td>
                <td>:</td>
                <td><input type="text" name="harga_beli" value="<?php echo $d['harga_beli']; ?>" required></td>
            </tr>
            <tr>
                <td>Harga Jual</td>
                <td>:</td>
                <td><input type="text" name="harga_jual" value="<?php echo $d['harga_jual']; ?>" required></td>
            </tr>
            <tr>
                <td colspan="3" align="center">
                    <input type="submit" name="tombol" value="Ubah">
                    <a href="index.php">← Kembali</a>
                </td>
            </tr>
        </table>
    </form>
    <?php } ?>

</body>
</html>
