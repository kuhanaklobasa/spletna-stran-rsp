<?php
require_once "db_ponudba.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $sql = "INSERT INTO Produkt (Naziv, Cena, Kalorije, Sestavine)
            VALUES (?, ?, ?, ?)";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        $_POST["naziv"],
        $_POST["cena"],
        $_POST["kalorije"] === "" ? null : $_POST["kalorije"],
        $_POST["sestavine"]
    ]);

    header("Location: ponudba.php?added=1");
    exit;
}

header("Location: ponudba.php");
exit;