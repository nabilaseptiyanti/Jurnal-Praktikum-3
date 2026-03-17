<!DOCTYPE html>
<html>
<head>
<title>Dashboard PASCER</title>
</head>

<body>

<h2>Dashboard PASCER (Pasar Cerdas)</h2>

<h3>Tambah Produk Pasar</h3>

<form method="POST">

Nama Produk :
<input type="text" name="produk">
<br><br>

Harga Produk :
<input type="text" name="harga">
<br><br>

<input type="submit" value="Simpan Produk">

</form>

<hr>

<h3>Data Produk</h3>

<?php

if(isset($_POST['produk']) && isset($_POST['harga'])){

$produk = $_POST['produk'];
$harga = $_POST['harga'];

echo "Nama Produk : ".$produk;
echo "<br>";
echo "Harga Produk : ".$harga;

}

?>

</body>
</html>