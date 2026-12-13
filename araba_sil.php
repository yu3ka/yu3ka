<?php
// UYE GIRISI YAPILMAMISSA GIRIS SAYFASINA YONLENDIR
session_start();
include "baglanti.php";
if (!isset($_SESSION["uye_id"])) {
    header("Location: giris.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Araç Sil</title>
    <!-- BOOTSTRAP 4.3.1 FRAMEWORK PROJEMİZE DAHİL EDİYORUZ -->
    <link rel="stylesheet" type="text/css" href="bootstrap/css/bootstrap.min.css">
    <script src="bootstrap/js/bootstrap.min.js"></script>
    <!-- BOOTSTRAP 4.3.1 FRAMEWORK PROJEMİZE DAHİL EDİYORUZ -->
</head>

<body>
<div class="container">
    <div class="row">
        <div class="col">
            <h4 class="mt-5">AYNEN KANKA SİLDİN BAK</h4>
            <?php
            $id = $_GET["id"];
            $arac_getir = $db->prepare("SELECT * FROM araclar WHERE arac_no = ?");
            $arac_getir->execute(array($id));
            if ($arac_getir->rowCount()) {
                if ($_SESSION["uye_rol"] == "yonetici"){
                    $arac_sil = $db->prepare("DELETE FROM araclar WHERE arac_no = ?");
                    $arac_sil->execute(array($id));
                }
                else{
                    $arac_sil = $db->prepare("DELETE FROM araclar WHERE arac_no = ? AND uye_id = ?");
                    $arac_sil->execute(array($id, $_SESSION["uye_id"]));
                }
                
                if ($arac_sil->rowCount()) {
                    echo '
                    <div class="alert alert-success" role="alert">
                    Araç silindi.
                    </div>';
                    header("Location:araba_listesi.php");
                } else {
                    echo '    
                    <div class="alert alert-danger" role="alert">
                    Araç silme başarısız. Bir sorun oluştu.
                    </div>';
                }

            } else {
                header("Location:araba_listesi.php");
            }

            ?>
        </div>
    </div>
</div>
</body>
</html>