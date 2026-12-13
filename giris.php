
<?php
// UYE GIRISI YAPILMAMISSA GIRIS SAYFASINA YONLENDIR
session_start();
include "baglanti.php";

if (isset($_SESSION["uye_id"])) {
    header("Location: araba_listesi.php");
    exit();
}
?>
<!doctype html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title> Kullanıcı Girişi</title>
    <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css"/>
</head>
<body>

<div class="container">
    <div class="col">
        <?php
        if ($_POST) {
            $email = trim($_POST["uye_email"]);
            $sifre = trim($_POST["uye_sifre"]);
            if (!$email || !$sifre) {
                echo '
                <div class="alert alert-warning alert-dismissible fade show" role="alert">
                  <strong>Hata!</strong> E-posta veya şifre alanları boş bırakılamaz!
                  <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                  </button>
                </div>';
            } else {
                $uye_varmi = $db->prepare("SELECT * FROM uyeler WHERE uye_email = ? ");
                $uye_varmi->execute(array($email));
                $uye = $uye_varmi->fetch(PDO::FETCH_OBJ);
                if ($uye && password_verify($sifre, $uye->uye_sifre)) {
                    
                    $_SESSION["login"] = true;
                    $_SESSION["uye_id"] = $uye->uye_id;
                    $_SESSION["uye_rol"] = $uye->uye_rol;
                    header("Refresh: 1; url=araba_listesi.php");
                    echo '
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                      <strong>Giriş Başarılı.</strong> Araç yönetim sayfasına yönlendiriliyorsunuz...
                      <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                      </button>
                    </div>';
                } else {
                    echo '
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                  <strong>Hata!</strong> E-posta veya şifre hatalı! Lütfen tekrar deneyiniz.
                  <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                  </button>
                </div>
                    ';
                }
            }
        }
        ?>
        <h4 class="mt-5">Kullanıcı Girişi</h4>
        <form method="post" action="">
            <div class="form-group">
                <label>E-posta: (*)</label>
                <input type="email" class="form-control" placeholder="E-posta adresinizi giriniz" name="uye_email">
            </div>
            <div class="form-group">
                <label>Şifre: (*)</label>
                <input type="password" class="form-control" placeholder="Şifrenizi giriniz" name="uye_sifre">
            </div>
            <button type="submit" class="btn btn-primary">Giriş Yap</button>
			<a href="kayit_ol.php" class="btn btn-primary">Kayıt Yap</a>
        </form>
		
    </div>
</div>

</body>
</html>