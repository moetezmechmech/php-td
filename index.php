<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Gestion des Livres</title>
</head>
<body>

<h2>Gestion des Livres</h2>

<form action="actions.php" method="post">

    Code :
    <input type="text" name="code" required
           value="<?= isset($_POST['code']) ? $_POST['code'] : '' ?>">
    <br><br>

    Libellé :
    <input type="text" name="libelle"
           value="<?= isset($_POST['libelle']) ? $_POST['libelle'] : '' ?>">
    <br><br>

    Auteur :
    <input type="text" name="auteur"
           value="<?= isset($_POST['auteur']) ? $_POST['auteur'] : '' ?>">
    <br><br>

    Maison d’édition :
    <input type="text" name="maison_edit"
           value="<?= isset($_POST['maison_edit']) ? $_POST['maison_edit'] : '' ?>">
    <br><br>

    Nombre de tomes :
    <input type="number" name="nb_tomes"
           value="<?= isset($_POST['nb_tomes']) ? $_POST['nb_tomes'] : '' ?>">
    <br><br>

    Réservé :
    <select name="reserver">
        <option value="">--Choisir--</option>
        <option value="0" <?= (isset($_POST['reserver']) && $_POST['reserver']=="0") ? 'selected' : '' ?>>Non</option>
        <option value="1" <?= (isset($_POST['reserver']) && $_POST['reserver']=="1") ? 'selected' : '' ?>>Oui</option>
    </select>
    <br><br>

    
    <button type="submit" name="ajouter">Ajouter</button>
    <button type="submit" name="modifier">Modifier</button>
    <button type="submit" name="supprimer">Supprimer</button>

</form>

<br><br>

<table border="1" cellpadding="5">
    <tr>
        <th>Code</th>
        <th>Libellé</th>
        <th>Auteur</th>
        <th>Maison d’édition</th>
        <th>Nb tomes</th>
        <th>Réservé</th>
        <th>select</th>
    </tr>

<?php
try {
    $pdo = new PDO("mysql:host=localhost;dbname=gestion_livres;charset=utf8", "root", "");
    $stmt = $pdo->query("SELECT * FROM livres");

    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $res = ($row['reserver'] == 1) ? "Oui" : "Non";
        echo "<tr>
                <td>{$row['code']}</td>
                <td>{$row['libelle']}</td>
                <td>{$row['auteur']}</td>
                <td>{$row['maison_edit']}</td>
                <td>{$row['nb_tomes']}</td>
                <td>$res</td>
                
                <td>
                    <form action='actions.php' method='post' ;>
                        <input type='hidden' name='code' value='{$row['code']}'>
                        <button type='submit' name='rechercher'>Sélectionner</button>
                    </form> 
              </tr>";
    }

} catch (PDOException $e) {
    echo "<tr><td colspan='6'>Erreur connexion</td></tr>";
}
?>

</table>

</body>
</html>
