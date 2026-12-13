<?php
// UYE GIRISI YAPILMAMISSA GIRIS SAYFASINA YONLENDIR
session_start();
include "baglanti.php";

if (!isset($_SESSION["uye_id"])) {
    header("Location: giris.php");
    exit();
}
?>

<?php
$id = $_GET["id"];
if($_SESSION["uye_rol"] == "yonetici"){
    $arac_getir = $db->prepare("SELECT * FROM araclar WHERE arac_no = ?");
    $arac_getir->execute(array($id));
} else {
    $arac_getir = $db->prepare("SELECT * FROM araclar WHERE arac_no = ? AND uye_id = ?");
    $arac_getir->execute(array($id, $_SESSION["uye_id"]));
}
if ($arac_getir->rowCount()) {
    $arac = $arac_getir->fetch(PDO::FETCH_OBJ);
}
else{
    header("Location: araba_listesi.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Araç Düzenle</title>
    <!-- BOOTSTRAP 4.3.1 FRAMEWORK PROJEMİZE DAHİL EDİYORUZ -->
    <link rel="stylesheet" type="text/css" href="bootstrap/css/bootstrap.min.css">
    <script src="bootstrap/js/bootstrap.min.js"></script>
    <!-- BOOTSTRAP 4.3.1 FRAMEWORK PROJEMİZE DAHİL EDİYORUZ -->
</head>
<body>
<div class="container">
    <div class="row">
        <div class="col">
            <h4 class="mt-5">Araç Düzenle - <a href="index.php?sayfa=cikis-yap"><b>ÇIKIŞ YAP</b></a></h4>
            <?php
            if (isset($_POST["arac_adi"])) {
                $arac_adi = trim($_POST["arac_adi"]);
                $arac_plaka = trim($_POST["arac_plaka"]);
                $arac_km = trim($_POST["arac_km"]);
                $arac_no = trim($_POST["arac_no"]);
                if (empty($arac_adi) || empty($arac_plaka) || empty($arac_km) || empty($arac_no)) {
                    echo '
                       <div class="alert alert-danger" role="alert">
                       Yıldızlı alanlar boş bırakılamaz.
                      </div>';
                } else {
                    $ayni_arac_varmi = $db->prepare("SELECT * FROM araclar WHERE arac_adi = ? AND arac_no != ?");
                    $ayni_arac_varmi->execute(array($arac_adi, $id));
                    if ($ayni_arac_varmi->rowCount()) {
                        echo '
                           <div class="alert alert-danger" role="alert">
                           Bu araç ID zaten kayıtlı. Farklı bir ID adı deneyin.
                          </div>';
                    } else {
                        if($_SESSION["uye_rol"] == "yonetici"){
                            $arac_guncelle = $db->prepare("UPDATE araclar SET arac_no=?, arac_adi = ?, arac_plaka = ?, arac_km = ? WHERE arac_no = ?");
                            $sonuc = $arac_guncelle->execute(array($arac_no, $arac_adi, $arac_plaka, $arac_km, $id));
                        }
                        else{
                            $arac_guncelle = $db->prepare("UPDATE araclar SET arac_no=?, arac_adi = ?, arac_plaka = ?, arac_km = ? WHERE arac_no = ? AND uye_id = ?");
                            $sonuc = $arac_guncelle->execute(array($arac_no, $arac_adi, $arac_plaka, $arac_km, $id, $_SESSION["uye_id"]));
                        }

                        if ($sonuc){
                            echo '
                           <div class="alert alert-success" role="alert">
                           Değişiklikler kayıt edildi. Listeye yönlendirilecek.
                           </div>';
                            header("Location:araba_listesi.php");
                        }else{
                            echo '
                           <div class="alert alert-danger" role="alert">
                           Araç güncelleme başarısız. Bir sorun oluştu.
                           </div>';
                        }
                    }
                }
            }
            ?>
            <form method="post" action="">
                <div class="form-group">
                    <label>Araç ID: (*)</label>
                    <input type="text" class="form-control" placeholder="Araç ID giriniz" name="arac_no"
                           value="<?php echo $arac->arac_no; ?>">
                </div>
                <div class="form-group">
                    <label>Araç Adı: (*)</label>
                    <input type="text" class="form-control" placeholder="Araç adı giriniz" name="arac_adi"
                           value="<?php echo $arac->arac_adi; ?>">
                </div>
                <div class="form-group">
                    <label>Araç Plaka: (*)</label>
                    <input type="text" class="form-control" placeholder="Araç plaka giriniz" name="arac_plaka"
                           value="<?php echo $arac->arac_plaka; ?>">
                </div>
                <div class="form-group">
                    <label>Araç Km: (*)</label>
                    <input type="number" class="form-control" placeholder="Araç km giriniz" name="arac_km"
                           value="<?php echo $arac->arac_km; ?>">
                </div>

                <button type="submit" class="btn btn-primary">Düzenlemeyi Kaydet</button>
                <a href="araba_listesi.php" class="btn btn-primary">Araç Listesi</a>
            </form>
        </div>
    </div>
</div>
</body>
</html>