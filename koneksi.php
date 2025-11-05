<?php
class Database
{
    // Mengubah var menjadi public (atau private/protected) disarankan di OOP modern
    // Tapi untuk menjaga kemiripan dengan kode asli, kita biarkan dulu.
    public $host = "localhost";
    public $username = "root";
    public $password = "";
    public $database = "belajar_oop";
    // Mengganti $koneksi menjadi objek koneksi MySQLi
    public $koneksi;

    function __construct()
    {
        // Menggunakan koneksi Object-Oriented MySQLi
        $this->koneksi = new mysqli($this->host, $this->username, $this->password, $this->database);

        // Cek koneksi
        if ($this->koneksi->connect_error) {
            // Menggunakan properti connect_error dari objek koneksi
            die("Koneksi database gagal : " . $this->koneksi->connect_error);
        }
        // Pemilihan database (mysql_select_db) tidak diperlukan lagi 
        // karena sudah disertakan di konstruktor mysqli
    }

    // --- Fungsi CRUD ---

    function tampil_data()
    {
        // Menggunakan metode query() dari objek koneksi
        $data = $this->koneksi->query("select * from tb_barang");
        $hasil1 = [];
        
        // Menggunakan metode fetch_array() dari objek hasil (mysqli_result)
        while ($row = $data->fetch_array(MYSQLI_ASSOC)) { 
            // MYSQLI_ASSOC agar hasil array-nya hanya asosiatif (nama kolom)
            $hasil1[] = $row;
        }
        return $hasil1;
    }

    function tambah_data($id_barang, $nama_barang, $stok, $harga_beli, $harga_jual)
    {
        // PENTING: Untuk keamanan, Anda HARUS menggunakan Prepared Statements 
        // (lihat catatan di bawah). Kode ini masih RENTAN terhadap SQL Injection.
        $sql = "insert into tb_barang (id_barang, nama_barang, stok, harga_beli, harga_jual) 
                values ('$id_barang', '$nama_barang', '$stok', '$harga_beli', '$harga_jual')";
        $this->koneksi->query($sql);
    }

    function tampil_edit_data($id_barang)
    {
        // Menggunakan metode query()
        $data = $this->koneksi->query("select * from tb_barang where id_barang='$id_barang'");
        $hasil1 = [];
        
        // Menggunakan metode fetch_array()
        while ($row = $data->fetch_array(MYSQLI_ASSOC)) {
            $hasil1[] = $row;
        }
        return $hasil1;
    }

    function edit_data($id_barang, $nama_barang, $stok, $harga_beli, $harga_jual)
    {
        $sql = "update tb_barang set nama_barang='$nama_barang', stok='$stok', 
                harga_beli='$harga_beli', harga_jual='$harga_jual' where id_barang='$id_barang'";
        $this->koneksi->query($sql);
    }

    function delete_data($id_barang)
    {
        $this->koneksi->query("delete from tb_barang where id_barang='$id_barang'");
    }

    function kode_barang()
    {
        // Menggunakan metode query()
        $data = $this->koneksi->query("SELECT MAX(id_barang) as kd_barang FROM tb_barang");
        $hasil1 = [];
        
        // Menggunakan metode fetch_array()
        while ($row = $data->fetch_array(MYSQLI_ASSOC)) {
            $hasil1[] = $row;
        }
        return $hasil1;
    }

    // Menutup koneksi database (disarankan)
    function __destruct()
    {
        if ($this->koneksi) {
            $this->koneksi->close();
        }
    }
}
?>