<?php 
include "db.php";

$nom = $_POST['nom'];
$email = $_POST['email'];
$message = $_POST['message'];

$sql = "INSERT INTO messages(nom, email, message) VALUES(?, ?, ?)";

$stmt = $conn->prepare($sql);
$stmt->bind_param("sss", $nom, $email, $message);

if($stmt->execute()){
    echo "<h2> Merci, Votre message à été envoyé avec succès !</h2>";
    echo "<a href='index.html'>Retour</a>";
}
?>