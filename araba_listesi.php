<?php
// UYE GIRISI YAPILMAMISSA GIRIS SAYFASINA YONLENDIR

session_start();
include "baglanti.php";

if (!isset($_SESSION["uye_id"])) {
    header("Location: giris.php");
    exit();
}
$uyeSorgu = $db->prepare("SELECT uye_adi FROM uyeler WHERE uye_id = ?");
                $uyeSorgu->execute(array($_SESSION["uye_id"]));
                $adi = $uyeSorgu->fetch(PDO::FETCH_OBJ);
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Araç Listesi</title>
    <!-- BOOTSTRAP 4.3.1 FRAMEWORK PROJEMİZE DAHİL EDİYORUZ -->
    <link rel="stylesheet" type="text/css" href="bootstrap/css/bootstrap.min.css">
    <script src="bootstrap/js/bootstrap.min.js"></script>
    <!-- BOOTSTRAP 4.3.1 FRAMEWORK PROJEMİZE DAHİL EDİYORUZ -->
</head>

<body>
<div class="container">
    <div class="row">
        <div class="col">
            <h4 class="mt-5">Araç Listesi - <a href="index.php?sayfa=cikis-yap"><b>ÇIKIŞ YAP</b></a> </h4><h2>Hoşgeldiniz, 
            <?php echo htmlspecialchars($adi->uye_adi); ?>       <a >[<?php echo htmlspecialchars($_SESSION["uye_rol"]); ?>]</a></h2>

            <table class="table">
                <thead class="thead-light">
                <tr>
                    <th scope="col">ID</th>
                    <th scope="col">Araç Adı</th>
                    <th scope="col">Araç Plaka</th>
                    <th scope="col">Kilometre</th>
                    <th scope="col">Araç Yönetimi</th>
                </tr>
                </thead>
                <tbody>
                <?php
                
                if($_SESSION["uye_rol"] == "yonetici") {
                    $sorgu = $db->prepare("SELECT * FROM araclar ORDER BY arac_no ASC");
                    $sorgu->execute();
                } else {
                    $sorgu = $db->prepare("SELECT * FROM araclar WHERE uye_id = ? ORDER BY arac_no ASC");
                    $sorgu->execute(array($_SESSION["uye_id"]));
                }
                $araclar = $sorgu->fetchAll(PDO::FETCH_OBJ);
                foreach ($araclar as $arac) { ?>
                    <tr>
                        <th scope="row"><?php echo $arac->arac_no;?></th>
                        <td><?php echo $arac->arac_adi;?></td>
                        <td><?php echo $arac->arac_plaka;?></td>
                        <td><?php echo $arac->arac_km;?></td>
                        <td>
                            <a href="araba_hasar.php?id=<?php echo $arac->arac_no;?>">    [ Hasar Kaydı<?php echo !empty($arac->hasar_tarihi) ? " ✔" : ""; ?> ]</a>
                            <a href="araba_duzenle.php?id=<?php echo $arac->arac_no;?>">[ Düzenle ]</a>
                            <a href="araba_sil.php?id=<?php echo $arac->arac_no;?>">[ Sil ]</a>
                        </td>
                    </tr>
                <?php } ?>
                </tbody>
            </table>
            <a href="araba_ekle.php" class="btn btn-primary">Yeni Araç Ekle</a>
        </div>
    </div>
</div>
</body>
</html>