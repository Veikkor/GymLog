<?php
require_once "db.php";
$tulos = mysqli_query($yhteys, "SELECT COUNT(*) AS maara FROM treenit");
if (!$tulos) {
    die("Tietokantakysely epäonnistui: " . mysqli_error($yhteys));
}
$rivi = mysqli_fetch_assoc($tulos);
$treenit_yhteensa = $rivi['maara'];
?>
<?php
require_once "db.php";
$tulos = mysqli_query($yhteys, "SELECT COUNT(*) AS maara FROM sarjat");
if (!$tulos) {
    die("Tietokantakysely epäonnistui: " . mysqli_error($yhteys));
}
$rivi = mysqli_fetch_assoc($tulos);
$sarjat_yhteensa = $rivi['maara'];
?>
<?php
require_once "db.php";

$viikon_alku = date('Y-m-d', strtotime('monday this week'));
$ensi_viikon_alku = date('Y-m-d', strtotime('monday next week'));

$tulos = mysqli_query($yhteys, "select count(*) as maara from treenit where paivamaara >= '$viikon_alku' and paivamaara < '$ensi_viikon_alku'");
if (!$tulos) {
    die("Tietokantakysely epäonnistui: " . mysqli_error($yhteys));
}
$rivi = mysqli_fetch_assoc($tulos);
$treenit_viikko = $rivi['maara'];
?>
