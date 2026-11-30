<?php
$conn = new mysqli("localhost", "root", "", "ecoledb");
if ($conn->connect_error) {
    die("Erreur de connexion : " . $conn->connect_error);
}
$result = $conn->query("SELECT * FROM etudiant_age");
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Liste des étudiants</title>
  <link rel="stylesheet" href="t_style.css">
</head>
<body>
  <div class="container">
    <div class="table-wrapper">
      <table>
        <thead>
          <tr>
            <th>ID</th>
            <th>Nom</th>
            <th>Prenom</th>
            <th>Date de naissance</th>
            <th>Age</th>
            <th>Filiere</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
          <?php if ($result && $result->num_rows > 0): ?>
            <?php while ($row = $result->fetch_assoc()): ?>
              <tr>
                <td><?= htmlspecialchars($row['id']) ?></td>
                <td><?= htmlspecialchars($row['nom']) ?></td>
                <td><?= htmlspecialchars($row['prenom']) ?></td>
                <td><?= htmlspecialchars($row['dateNaissance']) ?></td>
                <td><?= htmlspecialchars($row['age']) ?></td>
                <td><?= htmlspecialchars($row['filiere']) ?></td>
                <td class="actions">
                  <a href="index.php?id=<?= $row['id'] ?>&mode=edit" class="btn-action edit">Modifier</a>
                  <a href="index.php?id=<?= $row['id'] ?>&mode=details" class="btn-action details">Details</a>
                  <a href="delete.php?id=<?= $row['id'] ?>" class="btn-action delete" onclick="return confirm('Supprimer cet étudiant ?');">Supprimer</a>
                </td>
              </tr>
            <?php endwhile; ?>
          <?php else: ?>
            <tr>
              <td colspan="7" style="text-align: center; color: #888;">Aucun étudiant enregistré.</td>
            </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>

    <div class="btn-container">
      <a href="index.php" class="ajout-btn">Ajouter</a>
    </div>
  </div>
</body>
</html>
<?php $conn->close(); ?>