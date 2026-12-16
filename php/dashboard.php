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
<?php
require_once "db.php";
$viimeisimmat_treenit = mysqli_query($yhteys, "
    SELECT
        treenit.id,
        treenit.treeni_nimi,
        treenit.paivamaara,
        COUNT(sarjat.id) AS sarjoja
    FROM treenit
    LEFT JOIN treenin_liikkeet
        ON treenit.id = treenin_liikkeet.treeni_id
    LEFT JOIN sarjat
        ON treenin_liikkeet.id = sarjat.treenin_liike_id
    GROUP BY treenit.id, treenit.treeni_nimi, treenit.paivamaara
    ORDER BY treenit.paivamaara DESC, treenit.id DESC
    LIMIT 3
");
if (!$viimeisimmat_treenit) {
    die("Tietokantakysely epäonnistui: " . mysqli_error($yhteys));
}
?>
<?php
require_once "db.php";
$kuukauden_alku = date('Y-m-01');
$ensi_kuukauden_alku = date('Y-m-01', strtotime('first day of next month'));

$lihasten_treenimaara = mysqli_query($yhteys, "
    SELECT
    lihasryhmat.nimi,
    COUNT(sarjat.id) AS sarjoja
    FROM liikkeet
    JOIN liike_lihasryhmat
        ON liikkeet.id = liike_lihasryhmat.liike_id
    JOIN lihasryhmat
        ON liike_lihasryhmat.lihasryhma_id = lihasryhmat.id
    JOIN treenin_liikkeet
        ON liikkeet.id = treenin_liikkeet.liike_id
    JOIN sarjat
        ON treenin_liikkeet.id = sarjat.treenin_liike_id
    JOIN treenit
        ON treenin_liikkeet.treeni_id = treenit.id
    WHERE treenit.paivamaara >= '$kuukauden_alku'
    AND treenit.paivamaara < '$ensi_kuukauden_alku'
    GROUP BY lihasryhmat.id, lihasryhmat.nimi;
");
if (!$lihasten_treenimaara) {
    die("Tietokantakysely epäonnistui: " . mysqli_error($yhteys));
}
$suurin_sarjamaara = 0;

while ($lihasryhma = mysqli_fetch_assoc($lihasten_treenimaara)) {
    if ($lihasryhma['sarjoja'] > $suurin_sarjamaara) {
        $suurin_sarjamaara = $lihasryhma['sarjoja'];
    }
}
mysqli_data_seek($lihasten_treenimaara, 0);
?>
<?php
require_once "db.php";
$liikkeet = mysqli_query($yhteys, "
    SELECT
        liikkeet.id,
        liikkeet.nimi,
        GROUP_CONCAT(lihasryhmat.nimi SEPARATOR ', ') AS lihasryhmat
    FROM liikkeet
    LEFT JOIN liike_lihasryhmat
        ON liikkeet.id = liike_lihasryhmat.liike_id
    LEFT JOIN lihasryhmat
        ON liike_lihasryhmat.lihasryhma_id = lihasryhmat.id
    GROUP BY liikkeet.id
");
if (!$liikkeet) {
    die("Tietokantakysely epäonnistui: " . mysqli_error($yhteys));
}
?>
<?php
require_once "db.php";
$treenien_liikkeet = mysqli_query($yhteys, "
    SELECT
        treenin_liikkeet.treeni_id,
        treenin_liikkeet.id AS treenin_liike_id,
        liikkeet.nimi,
        sarjat.sarjanumero,
        sarjat.paino_kg,
        sarjat.toistot
    FROM treenin_liikkeet
    JOIN liikkeet
        ON treenin_liikkeet.liike_id = liikkeet.id
    JOIN sarjat
        ON treenin_liikkeet.id = sarjat.treenin_liike_id
    ORDER BY
        treenin_liikkeet.treeni_id,
        treenin_liikkeet.jarjestys,
        sarjat.sarjanumero
");
if (!$treenien_liikkeet) {
    die("Tietokantakysely epäonnistui: " . mysqli_error($yhteys));
}
?>