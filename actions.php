<?php

try {
    $pdo = new PDO("mysql:host=localhost;dbname=gestion_livres;charset=utf8", "root", "");
} catch (PDOException $e) {
    die("Erreur connexion : " . $e->getMessage());
}


if (isset($_POST['rechercher'])) {

    $sql = "SELECT * FROM livres WHERE code=?";
    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(1, $_POST['code']);
    $stmt->execute();

    $livre = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($livre) {
       
        foreach ($livre as $cle => $valeur) {
            $_POST[$cle] = $valeur;
        }
    }

    include "index.php";
    exit;
}


if (isset($_POST['ajouter'])) {

    $sql = "INSERT INTO livres(code, libelle, auteur, maison_edit, nb_tomes, reserver)
            VALUES (?, ?, ?, ?, ?, ?)";
    $stmt = $pdo->prepare($sql);

    $stmt->bindValue(1, $_POST['code']);
    $stmt->bindValue(2, $_POST['libelle']);
    $stmt->bindValue(3, $_POST['auteur']);
    $stmt->bindValue(4, $_POST['maison_edit']);
    $stmt->bindValue(5, $_POST['nb_tomes']);
    $stmt->bindValue(6, $_POST['reserver']);

    $stmt->execute();

    header("Location: index.php");
    exit;
}


if (isset($_POST['modifier'])) {

    $sql = "UPDATE livres SET libelle=?, auteur=?, maison_edit=?, nb_tomes=?, reserver=?
            WHERE code=?";

    $stmt = $pdo->prepare($sql);

    $stmt->bindValue(1, $_POST['libelle']);
    $stmt->bindValue(2, $_POST['auteur']);
    $stmt->bindValue(3, $_POST['maison_edit']);
    $stmt->bindValue(4, $_POST['nb_tomes']);
    $stmt->bindValue(5, $_POST['reserver']);
    $stmt->bindValue(6, $_POST['code']);

    $stmt->execute();

    header("Location: index.php");
    exit;
}


if (isset($_POST['supprimer'])) {

    $sql = "DELETE FROM livres WHERE code=?";
    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(1, $_POST['code']);
    $stmt->execute();

    header("Location: index.php");
    exit;
}
