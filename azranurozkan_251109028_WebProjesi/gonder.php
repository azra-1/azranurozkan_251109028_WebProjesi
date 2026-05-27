<?php

$baglanti = mysqli_connect("localhost","root","","cvdo");

$ad = $_POST["ad"];
$soyad = $_POST["soyad"];
$email = $_POST["email"];
$telefon = $_POST["telefon"];
$mesaj = $_POST["mesaj"];

$sql = "INSERT INTO iletisim(ad,soyad,email,telefon,mesaj)
VALUES ('$ad','$soyad','$email','$telefon','$mesaj')";

mysqli_query($baglanti,$sql);

header("Location: iletisim.php?durum=ok");

exit();

?>