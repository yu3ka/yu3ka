
<?php
// ARAÇ GIRISI YAPILMAMISSA GIRIS SAYFASINA YONLENDIR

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
    <title>Yeni Araç Ekle</title>
    <!-- BOOTSTRAP 4.3.1 FRAMEWORK PROJEMİZE DAHİL EDİYORUZ -->
    <link rel="stylesheet" type="text/css" href="bootstrap/css/bootstrap.min.css">
    <script src="bootstrap/js/bootstrap.min.js"></script>
    <!-- BOOTSTRAP 4.3.1 FRAMEWORK PROJEMİZE DAHİL EDİYORUZ -->
</head>

<body>
<div class="container">
    <div class="row">
        <div class="col">
            <h4 class="mt-5">Yeni Araç Ekle - <a href="index.php?sayfa=cikis-yap"><b>ÇIKIŞ YAP</b></a></h4>
            <?php
if (isset($_POST["arac_adi"])) {

   $arac_no = trim($_POST["arac_no"]);
   $arac_adi = trim($_POST["arac_adi"]);
   $arac_plaka = trim($_POST["arac_plaka"]);
   $arac_km = trim($_POST["arac_km"]);

   
    if (empty($arac_adi) || empty($arac_plaka) || empty($arac_km)  || empty($arac_no)) { 
      echo '
       <div class="alert alert-danger" role="alert">
       Yıldızlı alanları lütfen boş bırakmayınız.
      </div>';
     } else {
      
         $ayni_arac_varmi = $db -> prepare("SELECT * FROM araclar WHERE arac_adi = ? AND uye_id = ?");
         $ayni_arac_varmi -> execute(array($arac_adi, $_SESSION["uye_id"]));

          if($ayni_arac_varmi -> rowCount()){
            echo '
            <div class="alert alert-danger" role="alert">
            Bu Araç ID adı zaten kullanılıyor. Farklı bir Araç ID adı deneyin.
            </div>';
          }else{
             $arac_ekle = $db->prepare("INSERT INTO araclar (arac_no, arac_adi, arac_plaka, arac_km, uye_id) VALUES (?,?,?,?,?)");
             $sonuc = $arac_ekle-> execute(array( $arac_no, $arac_adi, $arac_plaka, $arac_km, $_SESSION["uye_id"]));

             if ($sonuc){
            
               echo '
               <div class="alert alert-success" role="alert">
               Kayıt işlemi tamamlandı.
               </div>';
             }else{
               echo '
               <div class="alert alert-danger" role="alert">
               Araç kaydı başarısız. Bir sorun oluştu.
               </div>';
              }
          }
       }
    }

?>
            <form method="post" action="">
                <div class="form-group">
                    <label>Araç ID: (*)</label>
                    <input type="text" class="form-control" placeholder="Araç ID giriniz" name="arac_no">
                </div>
                <div class="form-group">
                    <label>Araç Adı: (*)</label>
                    <input type="text" class="form-control" placeholder="Araç adı giriniz" name="arac_adi">
                </div>
                <div class="form-group">
                    <label>Araç Plaka: (*)</label>
                    <input type="text" class="form-control" placeholder="Araç plaka giriniz" name="arac_plaka">
                </div>
                <div class="form-group">
                    <label>Araç Km: (*)</label>
                    <input type="text" class="form-control" placeholder="Araç km giriniz" name="arac_km">
                </div>
                
                <button type="submit" class="btn btn-primary">Yeni Araç Ekle</button>
                <a href="araba_listesi.php" class="btn btn-primary">Araç Listesi</a>
            </form>
        </div>
    </div>
</div>
</body>
</html>