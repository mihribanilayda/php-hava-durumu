<?php


if (isset($_GET['sehir'])) {
    $asilSehir = $_GET['sehir'];
    $arananSehir = urlencode($asilSehir);

    $apiKey = "7aacf91872bee658fbd9e1270fdab84e";
    $apiadresi = "https://api.openweathermap.org/data/2.5/weather?q={$arananSehir}&appid={$apiKey}&units=metric&lang=tr";

   $ch = curl_init();
   curl_setopt($ch, CURLOPT_URL, $apiadresi);
   curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
   curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
   $hamVeri = curl_exec($ch);
   curl_close($ch);

    if($hamVeri) { 
    $havaDurumu = json_decode($hamVeri, true);

    if ($havaDurumu['cod'] == 200) {
    $sicaklik = $havaDurumu['main']['temp'];
    $hissedilenSicaklik = $havaDurumu['main']['feels_like'];
    echo "Aratılan şehir: " . $asilSehir . "<br>";
        echo $asilSehir . " için şu anki sıcaklık: " . $sicaklik . " derece. <br>";
        echo "Hissedilen sıcaklık ise: " . $hissedilenSicaklik . " derece.";


    } else {

        echo "Lütfen şehir adını kontrol et.";
    }

    }}


?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hava Durumu</title>
</head>
<body>
    
</body>
</html>

<form action="" method="GET">
   <input name="sehir" type="text"  /><br/>
   <button type="submit">Gönder</button>
</form>

