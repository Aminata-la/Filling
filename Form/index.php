<?php
$conn = new mysqli("localhost", "root", "", "ecoledb");
if ($conn->connect_error) {
    die("Erreur de connexion : " . $conn->connect_error);
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$mode = $_GET['mode'] ?? 'add'; // 'add', 'edit', or 'details'
$readonly = ($mode === 'details');

$etudiant = [
    'nom' => '',
    'prenom' => '',
    'dateNaissance' => '',
    'filiere' => 'AP'
];

if ($id > 0) {
    $stmt = $conn->prepare("SELECT nom, prenom, dateNaissance, filiere FROM etudiant WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $res = $stmt->get_result();
    if ($row = $res->fetch_assoc()) {
        $etudiant = $row;
    }
    $stmt->close();
}
$conn->close();

$titre = "Formulaire d'inscription";
if ($mode === 'edit') $titre = "Modifier l'étudiant";
if ($mode === 'details') $titre = "Détails de l'étudiant";
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= $titre ?></title>
  <link rel="stylesheet" href="Style.css">
</head>
<body>
  <form action="info.php" method="post">
    <legend><?= $titre ?></legend>
    <div class="box">
      <?php if ($mode === 'edit'): ?>
        <input type="hidden" name="id" value="<?= $id ?>">
      <?php endif; ?>

      <div>
        <label>Nom:</label>
        <input name="nom" type="text" class="name" placeholder="Entrez votre Nom"
               value="<?= htmlspecialchars($etudiant['nom']) ?>"
               <?= $readonly ? 'disabled' : 'required' ?>>
      </div>
      

      <div>
        <label>Prenom:</label>
        <input name="prenom" type="text" placeholder="Entrez votre prénom"
               value="<?= htmlspecialchars($etudiant['prenom']) ?>"
               <?= $readonly ? 'disabled' : 'required' ?>>
      </div>
      

      <div>
        <label>Date de naissance:</label>
        <input type="date" name="dateNaissance"
               value="<?= htmlspecialchars($etudiant['dateNaissance']) ?>"
               <?= $readonly ? 'disabled' : 'required' ?>>
      </div>
    

      <div>
        <label>Filiere:</label>
        <select name="filiere" <?= $readonly ? 'disabled' : 'required' ?>>
          <option value="AP" <?= $etudiant['filiere'] === 'AP' ? 'selected' : '' ?>>AP</option>
          <option value="IG" <?= $etudiant['filiere'] === 'IG' ? 'selected' : '' ?>>IG</option>
          <option value="Telecom" <?= $etudiant['filiere'] === 'Telecom' ? 'selected' : '' ?>>Telecom</option>
        </select>
      </div>
      
      
      <?php if (!$readonly): ?>
        <button type="submit"><?= $mode === 'edit' ? 'Mettre à jour' : 'Enregistrer' ?></button>
      <?php endif; ?>
      
    </div>
  </form>
</body>
</html>