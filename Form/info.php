<?php
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $host = "localhost";
    $user = "root";
    $pass = "";
    $db   = "ecoledb";

    $conn = new mysqli($host, $user, $pass, $db);

    if ($conn->connect_error) {
        die("Erreur de connexion : " . $conn->connect_error);
    }

    $nom           = $_POST["nom"] ?? "";
    $prenom        = $_POST["prenom"] ?? "";
    $dateNaissance = $_POST["dateNaissance"] ?? "";
    $filiere       = $_POST["filiere"] ?? "";

    $stmt = $conn->prepare(
        "INSERT INTO etudiant (nom, prenom, dateNaissance, filiere) VALUES (?, ?, ?, ?)"
    );
    $stmt->bind_param("ssss", $nom, $prenom, $dateNaissance, $filiere);

    if ($stmt->execute()) {
        echo "Étudiant enregistré avec succès !";
    } else {
        echo "Erreur : " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
}
?>