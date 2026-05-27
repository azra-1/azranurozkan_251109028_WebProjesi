<?php

$baglanti = mysqli_connect("localhost","root","","cvdo");

if(!$baglanti){
    die("Bağlantı hatası");
}

$ad = $_POST["ad"];
$soyad = $_POST["soyad"];
$email = $_POST["email"];
$adres = $_POST["adres"];
$telefon = $_POST["telefon"];
$paket = $_POST["paket"];
$deneyim = $_POST["deneyim"];

$sql = "INSERT INTO kullanicilar
(ad,soyad,email,adres,telefon,paket,deneyim)

VALUES

('$ad','$soyad','$email','$adres','$telefon','$paket','$deneyim')";

$ekle = mysqli_query($baglanti,$sql);

if($ekle){
    header("Location: cvolustur.php?durum=1");
}
else{
    echo "Hata oluştu";
}
?>