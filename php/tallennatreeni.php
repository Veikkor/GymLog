<?php require_once "db.php"; ?>
<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $treeni_nimi = trim($_POST['treeni_nimi'] ?? '');
    $paivamaara = $_POST['paivamaara'] ?? '';
    if ($treeni_nimi === '' || $paivamaara === '') {
        die("Please fill in all required fields.");
    }
    $kysely = $yhteys->prepare("
        INSERT INTO treenit (treeni_nimi, paivamaara)
        VALUES (?, ?)
    ");
    $kysely->bind_param("ss", $treeni_nimi, $paivamaara);
    $kysely->execute();

    $treeni_id = $yhteys->insert_id;
    $liike_kysely = $yhteys->prepare("
    INSERT INTO treenin_liikkeet (treeni_id, liike_id)
    VALUES (?, ?)
    ");
    $sarja_kysely = $yhteys->prepare("
    INSERT INTO sarjat (treenin_liike_id, sarjanumero, paino_kg, toistot)
    VALUES (?, ?, ?, ?)
    ");
    foreach ($_POST['liikkeet'] as $liike) {
        $liike_id = (int)$liike['liike_id'];
        $liike_kysely->bind_param("ii", $treeni_id, $liike_id);
        $liike_kysely->execute();
        $treenin_liike_id = $yhteys->insert_id;
        foreach ($liike['sarjat'] as $sarjanumero => $sarja) {
            $paino = (float)$sarja['paino_kg'];
            $toistot = (int)$sarja['toistot'];
            $sarja_kysely->bind_param(
                "iidi",
                $treenin_liike_id,
                $sarjanumero,
                $paino,
                $toistot
            );
            $sarja_kysely->execute();
        }
    }
    header("Location: ../index.php");
    exit;
}
?>