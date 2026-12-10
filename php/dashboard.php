<?php

require_once "db.php";

$tulos = mysqli_query($yhteys, "SELECT COUNT(*) AS maara FROM treenit");

if (!$tulos) {
    die("Tietokantakysely epäonnistui: " . mysqli_error($yhteys));
}

$rivi = mysqli_fetch_assoc($tulos);

$treenit_yhteensa = $rivi['maara'];

?>