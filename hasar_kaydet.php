<?php
session_start();
include "baglanti.php";

// Kendi araç listesi dosyanın adını buraya yaz
$liste_sayfasi = "araba_listesi.php";

if (!isset($_SESSION["uye_id"])) {
    header("Location: giris.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: " . $liste_sayfasi);
    exit();
}

$arac_id        = (int)($_POST["arac_id"] ?? 0);
$hasar_tarihi   = trim($_POST["hasar_tarihi"] ?? "");
$hasar_aciklama = trim($_POST["hasar_aciklama"] ?? "");

$mesaj = "";
$basarili = false;

$tarih = DateTime::createFromFormat("Y-m-d", $hasar_tarihi);

if ($arac_id <= 0 || $hasar_tarihi == "" || $hasar_aciklama == "") {
    $mesaj = "Tarih ve hasar açıklaması boş bırakılamaz.";
} elseif (!$tarih || $tarih->format("Y-m-d") !== $hasar_tarihi) {
    $mesaj = "Geçersiz tarih.";
} else {
    if ($_SESSION["uye_rol"] == "yonetici") {
        $guncelle = $db->prepare("UPDATE araclar SET hasar_tarihi = ?, hasar_aciklama = ? WHERE arac_no = ?");
        $sonuc = $guncelle->execute(array($hasar_tarihi, $hasar_aciklama, $arac_id));
    } else {
        $guncelle = $db->prepare("UPDATE araclar SET hasar_tarihi = ?, hasar_aciklama = ? WHERE arac_no = ? AND uye_id = ?");
        $sonuc = $guncelle->execute(array($hasar_tarihi, $hasar_aciklama, $arac_id, $_SESSION["uye_id"]));
    }

    if ($sonuc) {
        $basarili = true;
        $mesaj = "Hasar kaydı başarıyla kaydedildi. Araç listesine yönlendiriliyorsunuz...";
    } else {
        $mesaj = "Araç kaydı başarısız. Bir sorun oluştu.";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Hasar Kaydı</title>
    <link rel="stylesheet" type="text/css" href="bootstrap/css/bootstrap.min.css">
    <?php if ($basarili) { ?>
        <meta http-equiv="refresh" content="2;url=<?php echo $liste_sayfasi; ?>">
    <?php } ?>
</head>
<body>
<div class="container">
    <div class="row">
        <div class="col">
            <div class="alert <?php echo $basarili ? 'alert-success' : 'alert-danger'; ?> mt-5" role="alert">
                <?php echo htmlspecialchars($mesaj); ?>
            </div>
            <?php if (!$basarili) { ?>
                <a href="javascript:history.back()" class="btn btn-secondary">Geri dön</a>
            <?php } ?>
        </div>
    </div>
</div>
</body>
</html>