<?php
class User {
    public $nama;
    public $alamat;

    public function __construct($nama, $alamat) {
        $this->nama = $nama;
        $this->alamat = $alamat;
    }
}

class Pembeli extends User {
    public function lacakPaket() {
        return $this->nama . " sedang melacak paket dengan nomor resi";
    }
}

class Kurir extends User {
    public function namaKurir() {
        return $this->nama . " sedang mengantarkan paket ke alamat";
    }
}

class Paket {
    private $nomorResi;
    public $berat;
    public $status;

    public function __construct($nomorResi) {
        $this->setNomorResi($nomorResi);
    }


    private function validasiResi($noresi) {
        return (strlen($noresi) === 5 && ctype_digit($noresi));
    }

    public function setNomorResi($noresi) {
        if ($this->validasiResi($noresi)) {
            $this->nomorResi = $noresi;
            $this->status = "paket sedang di lacak";
        } else {
            $this->nomorResi = ""; // ksong kan kalo tidak valid
            $this->status = "resi tidak valid";
        }
    }

    public function getNomorResi() {
        return $this->nomorResi;
    }

    public function konfirmasiPenerimaan($penerima) {
        if ($this->status !== "paket sedang di lacak") {
            return "Nomor resi tidak valid, tidak bisa penerimaan.";
        }
        return "Paket dengan resi {$this->nomorResi} telah diterima oleh {$penerima}.";
    }
}

class Gudang {
    public $lokasi;
    public $kapasitas;
}

$daftarKurir = ["Pak Andi","Pak Aji","Pak Budi","Pak Aloy"];
$gudang = new Gudang();
$gudang->lokasi = "Bogor";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama   = $_POST['nama'];
    $alamat = $_POST['alamat'];
    $noresi = $_POST['nomorResi'];
    $berat  = $_POST['beratPaket'];

    // objek paket
    $paket = new Paket($noresi);
    $paket->berat = $berat;

    // Pilihan kurirs
    $kurirNama = $daftarKurir[array_rand($daftarKurir)];
    $kurir = new Kurir($kurirNama, "");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Sistem Pengiriman Paket</title>
    <style>
        body{
    font-family: Arial, sans-serif;
    background-color: #eef5ff;
}

h2{
    text-align: center;
    color: #4a90e2;
}

form{
    width: 350px;
    background-color: white;
    padding: 20px;
    border-radius: 10px;
}

label{
    display: inline-block;
    width: 140px;
    margin-top: 10px;
}

input[type="text"],
input[type="number"]{
    width: 170px;
    padding: 6px;
    margin-top: 10px;
    border: 1px solid #b8d8ff;
    border-radius: 5px;
}

input[type="submit"]{
    margin-top: 15px;
    padding: 8px 15px;
    background-color: #6aa9ff;
    color: white;
    border: none;
    border-radius: 5px;
    cursor: pointer;
}

input[type="submit"]:hover{
    background-color: #5598f5;
}

#riwayatPengiriman,
#statusPaket{
    width: 500px;
    background-color: white;
    padding: 20px;
    margin: 20px auto;
    border-radius: 10px;
}

h3{
    color: #4a90e2;
}

li{
    margin-bottom: 8px;
}
        </style>
</head>
<body>
    <h2><center>Sistem Pengiriman Paket</center></h2>
    <center>
        <form method="POST" action="">
            <label>Nama:</label>
            <input type="text" name="nama" required><br>
            <label>Alamat:</label>
            <input type="text" name="alamat" required><br>
            <label>Nomor Resi (5angka):</label>
            <input type="text" name="nomorResi"><br>
            <label>Berat Paket (Kg):</label>
            <input type="number" name="beratPaket" required><br>
            <input type="submit" value="Cek Pengiriman">
        </form>
    </center>

    <?php if ($_SERVER["REQUEST_METHOD"] == "POST"): ?>
    <div id="riwayatPengiriman">
        <h3>Riwayat Pengiriman Paket</h3>
        <p>Nama Pembeli : <?php echo $nama; ?></p>
        <p>Alamat : <?php echo $alamat; ?></p>
        <p>Nomor Resi : <?php echo $paket->getNomorResi(); ?></p>
        <p>Status Resi : <?php echo $paket->status; ?></p>
        <p>Berat Paket : <?php echo $berat; ?> Kg</p>
        <p>Kurir : <?php echo $kurir->nama; ?></p>
        <p>Gudang : <?php echo $gudang->lokasi; ?></p>
    </div>

    <div id="statusPaket">
        <h3>Status Paket</h3>
        <ul>
            <li><?php echo $paket->status; ?></li>
            <li><?php echo $kurir->namaKurir(); ?></li>
            <li><?php echo "Dalam pengiriman"; ?></li>
            <li><?php echo $paket->konfirmasiPenerimaan($nama); ?></li>
        </ul>
    </div>
    <?php endif; ?>
</body>
</html>
