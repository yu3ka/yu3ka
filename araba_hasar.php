<?php
session_start();
include "baglanti.php";

// Kendi araç listesi dosyanın adını yaz
$liste_sayfasi = "araba_listesi.php";

if (!isset($_SESSION["uye_id"])) {
    header("Location: giris.php");
    exit();
}

$arac_id = isset($_GET["id"]) ? (int)$_GET["id"] : 0;
if ($arac_id <= 0) {
    header("Location: " . $liste_sayfasi);
    exit();
}

// Araç var mı ve bu üyeye ait mi? (yönetici hepsine erişir)
if ($_SESSION["uye_rol"] == "yonetici") {
    $sorgu = $db->prepare("SELECT * FROM araclar WHERE arac_no = ?");
    $sorgu->execute(array($arac_id));
} else {
    $sorgu = $db->prepare("SELECT * FROM araclar WHERE arac_no = ? AND uye_id = ?");
    $sorgu->execute(array($arac_id, $_SESSION["uye_id"]));
}
$arac = $sorgu->fetch(PDO::FETCH_OBJ);

if (!$arac) {
    die("Araç bulunamadı veya bu araca erişim yetkin yok.");
}

$hasar_var = !empty($arac->hasar_tarihi) || !empty($arac->hasar_aciklama);
$duzenle   = isset($_GET["duzenle"]) && $_GET["duzenle"] == "1";
$formu_goster = !$hasar_var || $duzenle;
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Hasar Kaydı</title>
    <link rel="stylesheet" type="text/css" href="bootstrap/css/bootstrap.min.css">
    <script src="bootstrap/js/bootstrap.min.js"></script>
</head>

<body>
<div class="container">
    <div class="row">
        <div class="col">
            <h4 class="mt-5">
                Hasar Kaydı - <?php echo htmlspecialchars($arac->arac_adi); ?>
                (<?php echo htmlspecialchars($arac->arac_plaka); ?>)
                - <a href="index.php?sayfa=cikis-yap"><b>ÇIKIŞ YAP</b></a>
            </h4>

            <?php if ($formu_goster) { ?>

                <!-- EKLEME / DÜZENLEME FORMU -->
                <h5 class="mt-4"><?php echo $hasar_var ? "Hasar Kaydını Düzenle" : "Yeni Hasar Kaydı"; ?></h5>
                <form method="post" action="hasar_kaydet.php">
                    <input type="hidden" name="arac_id" value="<?php echo (int)$arac->arac_no; ?>">

                    <div class="form-group">
                        <label for="hasar_tarihi">Hasar Tarihi</label>
                        <input type="date" class="form-control" id="hasar_tarihi" name="hasar_tarihi"
                               value="<?php echo htmlspecialchars($arac->hasar_tarihi ?? ''); ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="hasar_aciklama">Hasar Açıklama</label>
                        <textarea class="form-control" id="hasar_aciklama" name="hasar_aciklama" rows="4" required><?php echo htmlspecialchars($arac->hasar_aciklama ?? ''); ?></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">Kaydet</button>
                    <?php if ($hasar_var) { ?>
                        <a href="araba_hasar.php?id=<?php echo (int)$arac->arac_no; ?>" class="btn btn-secondary">Vazgeç</a>
                    <?php } else { ?>
                        <a href="<?php echo $liste_sayfasi; ?>" class="btn btn-secondary">Geri</a>
                    <?php } ?>
                </form>

            <?php } else { ?>

                <!-- MEVCUT HASAR KAYDI -->
                <div class="card mt-4">
                    <div class="card-body">
                        <h5 class="card-title">Kayıtlı Hasar</h5>
                        <p><b>Hasar Tarihi:</b> <?php echo htmlspecialchars($arac->hasar_tarihi); ?></p>
                        <p><b>Hasar Açıklama:</b><br><?php echo nl2br(htmlspecialchars($arac->hasar_aciklama)); ?></p>
                        <a href="araba_hasar.php?id=<?php echo (int)$arac->arac_no; ?>&duzenle=1" class="btn btn-warning">Düzenle</a>
                        <a href="<?php echo $liste_sayfasi; ?>" class="btn btn-secondary">Araç Listesi</a>
                    </div>
                </div>

            <?php } ?>
        </div>
    </div>
</div>
</body>
</html>