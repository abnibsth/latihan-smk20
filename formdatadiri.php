<!DOCTYPE html>
<html>

<head>
    <title>Masukkan Data</title>
    <meta charset="UTF-8">
</head>

<body style="margin:0; min-height:100vh; display:flex; flex-direction:column; align-items:center; justify-content:center; gap:12px; background:orange">
    <h1>Masukkan Identitas Anda</h1>
    <form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="post">
        <div style="display:grid; grid-template-columns: 180px 12px 1fr; gap:8px; align-items:center;">
         <div>Isikan Nama</div>
           <div>:</div>
            <input type="text" name="nama" />

            <div>Isikan No Telepon</div>
            <div>:</div>
            <input type="text" name="telp" />

            <div>Isikan Alamat</div>
            <div>:</div>
            <textarea name="alamat" rows="5" cols="40"></textarea>

            <div></div>
            <div></div>
            <div>
                <input type="submit" value="Tampil" />
                <input type="reset" value="Batal" />
            </div>
        </div>
    </form>
<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = $_POST['nama'] ?? '';
    $telp = $_POST['telp'] ?? '';
    $alamat = $_POST['alamat'] ?? '';
    if (!empty($nama)) {
        echo "Nama : $nama <br>";
    }
    if (!empty($telp)) {
        echo "No Telepon : $telp <br>";
    }
    if (!empty($alamat)) {
        echo "Alamat : $alamat";
    }
}
?>
</body>

</html>