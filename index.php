<?php
class User {

    protected $nama;
    protected $alamat;

    public function __construct($nama, $alamat = "") {
        $this->nama = $nama;
        $this->alamat = $alamat;
    }

    public function getNama() {
        return $this->nama;
    }

    public function getAlamat() {
        return $this->alamat;
    }
}

class Pembeli extends User {

    public function __construct($nama, $alamat) {
        parent::__construct($nama, $alamat);
    }
}

class Kurir extends User {

    public function __construct($nama) {
        parent::__construct($nama);
    }
}

class Paket {

    private $nomorResi;
    private $berat;

    const STATUS = "Dalam Pengiriman";

    public static $jumlahPaket = 0;

    public function __construct($nomorResi, $berat) {
        $this->nomorResi = $nomorResi;
        $this->berat = $berat;

        self::$jumlahPaket++;
    }

    public function cekResi() {

        if(strlen($this->nomorResi) == 10) {
            return "Valid";
        }

        return "Tidak Valid";
    }

    public function getResi() {
        return $this->nomorResi;
    }

    public function getBerat() {
        return $this->berat;
    }
}

class Gudang {

    private $lokasi;

    public function __construct($lokasi) {
        $this->lokasi = $lokasi;
    }

    public function getLokasi() {
        return $this->lokasi;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Sistem Pengiriman Paket</title>

    <style>

body{
    font-family: Arial, sans-serif;
    background: #111;
    color: white;
    margin: 0;
    padding: 40px;
}

.container{
    width: 700px;
    margin: auto;
}

h2{
    text-align: center;
    color: #d4af37;
    margin-bottom: 30px;
}

form{
    background: #1c1c1c;
    padding: 25px;
    border-radius: 15px;
    border: 2px solid #d4af37;
    box-shadow: 0 0 20px rgba(212,175,55,0.3);
}

form{
    color: #fff;
}

input{
    width: 100%;
    padding: 12px;
    margin-top: 8px;
    margin-bottom: 18px;
    border: 1px solid #d4af37;
    border-radius: 8px;
    background: #2a2a2a;
    color: white;
    box-sizing: border-box;
}

input::placeholder{
    color: #aaa;
}

button{
    width: 100%;
    padding: 12px;
    background: #d4af37;
    color: #111;
    border: none;
    border-radius: 8px;
    font-weight: bold;
    cursor: pointer;
}

button:hover{
    background: #c29b2c;
}

.hasil{
    margin-top: 20px;
    background: #1c1c1c;
    color: white;
    padding: 20px;
    border-radius: 15px;
    border-left: 5px solid #d4af37;
}

.hasil h2,
.hasil h3{
    color: #d4af37;
}

.hasil b{
    color: #d4af37;
}

ul{
    background: #2a2a2a;
    padding: 15px 30px;
    border-radius: 10px;
}

li{
    color: #ddd;
}

    </style>

</head>
<body>

<div class="container">

    <h2>Sistem Pengiriman Paket</h2>

    <form method="POST">

        Nama Pembeli :
        <input type="text" name="nama" required>

        Alamat :
        <input type="text" name="alamat" required>

        Nomor Resi :
        <input type="text" name="resi">

        Berat Paket (Kg) :
        <input type="number" name="berat" required>

        <button type="submit">
            Cek Pengiriman
        </button>

    </form>

<?php

if($_SERVER["REQUEST_METHOD"] == "POST") {

    $resi = trim($_POST['resi']);

    if(empty($resi) || strlen($resi) != 10) {

?>

<div class="hasil">
    <h2>Data Pengiriman</h2>
    <p><b>Data pengiriman tidak valid.</b></p>
</div>

<?php

    } else {

        $pembeli = new Pembeli(
            $_POST['nama'],
            $_POST['alamat']
        );

        $kurir = new Kurir("Budi");

        $paket = new Paket(
            $resi,
            $_POST['berat']
        );

        $gudang = new Gudang("Jakarta Timur");

        $tanggalPengiriman = date("d-m-Y H:i:s");

?>

<div class="hasil">

    <h2>Data Pengiriman</h2>

    <p>
        <b>Nama Pembeli :</b>
        <?php echo $pembeli->getNama(); ?>
    </p>

    <p>
        <b>Alamat :</b>
        <?php echo $pembeli->getAlamat(); ?>
    </p>

    <p>
        <b>Nomor Resi :</b>
        <?php echo $paket->getResi(); ?>
    </p>

    <p>
        <b>Validasi Resi :</b>
        <?php echo $paket->cekResi(); ?>
    </p>

    <p>
        <b>Berat Paket :</b>
        <?php echo $paket->getBerat(); ?> Kg
    </p>

    <p>
        <b>Status :</b>
        <?php echo Paket::STATUS; ?>
    </p>

    <p>
        <b>Kurir :</b>
        <?php echo $kurir->getNama(); ?>
    </p>

    <p>
        <b>Gudang :</b>
        <?php echo $gudang->getLokasi(); ?>
    </p>

    <p>
        <b>Total Paket :</b>
        <?php echo Paket::$jumlahPaket; ?>
    </p>

    <p>
        <b>Tanggal Pengiriman :</b>
        <?php echo $tanggalPengiriman; ?>
    </p>

    <h3>Riwayat Pengiriman</h3>

    <ul>
        <li>Paket sedang diproses</li>
        <li>Kurir mengambil paket</li>
        <li>Paket dalam perjalanan</li>
        <li>Paket telah diterima</li>
    </ul>

</div>

<?php
    }
}
?>

</div>

</body>
</html>

