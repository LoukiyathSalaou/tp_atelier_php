<form method="POST">

    <label>Votre prénom :</label>

    <input type="text" name="prenom">

    <label>Nombre de places :</label>

    <input type="number" name="quantite">

    <button type="submit">
        Envoyer$prenom = trim($_POST['prenom'] ?? '');

$quantite = $_POST['quantite'] ?? '';

    </button>

</form>
