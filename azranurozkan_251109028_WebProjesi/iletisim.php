<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>İletişim</title>

    <link rel="stylesheet" href="style.css">
</head>

<body>
<form class="a-iletisim" action="gonder.php" method="POST">

    <h1>İLETİŞİM FORMU</h1>
    <?php
if(isset($_GET["durum"])){
    echo "<div class='a-basarili'>Mesaj başarıyla gönderildi ✓</div>";
}
?>


    <div class="a-input">

      <input type="text" name="ad" placeholder="Adınız">
        <input type="text" name="soyad" placeholder="Soyadınız">
       <input type="email" name="email" placeholder="E-mail">
        <input type="text" name="telefon" placeholder="Telefon Numarası">
         

    </div>

    <div class="a-cinsiyet">

       <input type="radio" name="cinsiyet"> Kadın
      <input type="radio" name="cinsiyet"> Erkek
     

    </div>
 <!--cinsiyet seçimleri için radio butonu kullandım.-->
    <div class="a-talep">

      <textarea name="mesaj" placeholder="Mesajınızı buraya yazınız..." cols="50" rows="10"></textarea>
   
    </div>
  <!--kullanıcı mesaj yazabilsin diye textarea kullandım.-->
    <div class="a-iletisim-kutusu">

        <input type="reset" value="Temizle">
        <input type="submit" value="Gönder">

        <h6>
            Hizmetlerimizle ilgili detaylı bilgi almak ve
            her türlü talep veya sorununuz için bizimle
            iletişime geçebilirsiniz.
        </h6>

        <p><strong>E-posta:</strong> cvdo@icloud.com</p>

    </div>
</form>

<div class="a-harita">
    <iframe src="https://maps.app.goo.gl/poJmRVJagyFbGQx36" frameborder="0"></iframe> 
      <!--maps bağlantısını göstermek için iframe kullandım.--> 
    
</div>

</body>
</html>