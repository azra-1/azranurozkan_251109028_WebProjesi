<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cv Formu</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    
    
    <?php
if(isset($_GET["durum"])){
    echo "<div class='a-basarili'>CV başarıyla oluşturuldu ✓</div>";
}
// Hocam burayı CV Oluştur butonuna basınca başarılı mesajı çıkması için kullandım.
?>


<div class="a-cv-formu">
<form action="kayit.php" method="POST">

    <h1>CV FORMU</h1>

<input type="text" name="ad" placeholder="Adınız" class="a-txt">
<input type="text" name="soyad" placeholder="Soyadınız" class="a-txt">
<input type="email" name="email" placeholder="E-mail" class="a-txt">
<input type="text" name="adres" placeholder="Adres" class="a-txt">
<input type="text" name="telefon" placeholder="Telefon Numarası" class="a-txt">

    <div class="a-paket-sec">
    
   <select name="paket" class="a-secim">

<option>Paket Seçiniz</option>
<option>Starter Paket | 1.500 TL</option>
<option>Vip Paket | 3.000 TL</option>
<option>Premium Paket | 4.500 TL</option>

</select>

</div>

    <div class="a-deneyimleriniz">
    <textarea name="deneyim" placeholder="Deneyimleriniz"></textarea>
    
</div>
<!--deneyimleri yazmaları için textarea kullanarak yer açtım-->

    <div class="a-cvolustur">
        <input type="submit" value="Cv Oluştur">
    </div>

    </form>

</div>
</div>

</body>
</html>