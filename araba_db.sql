-- phpMyAdmin SQL Dump
-- version 5.0.2
-- https://www.phpmyadmin.net/
--
-- Anamakine: 127.0.0.1
-- Üretim Zamanı: 26 May 2020, 02:43:51
-- Sunucu sürümü: 10.4.11-MariaDB
-- PHP Sürümü: 7.4.6

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Veritabanı: `araba_db`
--

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `araclar`
--

CREATE TABLE `araclar` (
  `arac_no` int(11) NOT NULL primary key,
  `arac_adi` varchar(50) NOT NULL,
  `arac_plaka` varchar(20) NOT NULL,
  `arac_km` varchar(50) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

ALTER TABLE araclar
    ADD COLUMN hasar_tarihi DATE NULL,
    ADD COLUMN hasar_aciklama TEXT NULL;
CREATE TABLE uyeler (
  
  `uye_id` int(11) NOT NULL auto_increment primary key ,
  `uye_adi` varchar(50) NOT NULL,
  `uye_soyadi` varchar(50) NOT NULL,
  `uye_email` varchar(50) NOT NULL,
  `uye_sifre` varchar(50) NOT NULL,
  `uye_rol` varchar(50) NOT NULL DEFAULT 'personel'
) ENGINE=MyISAM DEFAULT CHARSET=utf8;
 ALTER TABLE araclar ADD COLUMN uye_id int(11) NULL;
--
-- Tablo döküm verisi `araclar`
--

INSERT INTO `araclar` (`arac_no`, `arac_adi`, `arac_plaka`, `arac_km`) VALUES
(7, 'Mercedes AMG', '16SFK025', '50.000');

--
-- Tablo için indeksler `araclar`
--
ALTER TABLE `araclar`
  ADD PRIMARY KEY (`arac_no`);

--
-- Dökümü yapılmış tablolar için AUTO_INCREMENT değeri
--

--
-- Tablo için AUTO_INCREMENT değeri `araclar`
--
ALTER TABLE `araclar`
  MODIFY `arac_no` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;
COMMIT;



/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
