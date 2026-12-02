<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="" method="post">
        <label for="matricule">
            <input type="text"  name="matricule" required>
        </label>
        <label for="email">
            <input type="text"  name="email" required>
        </label>
        <label for="idfiliere">
           <select name="idfiliere" required>
            <option value="1">Informatique</option>
            <option value="2">Mathématique</option>
            <option value="3">Physique</option>
            <option value="4">Chimie</option>
        </label>
        <label for="idniveaux">
          <select name="idniveaux" required>
            <option value="1">Licence 1</option>
            <option value="2">Licence 2</option>
            <option value="3">Licence 3</option>
            <option value="4">Master 1</option>
            <option value="5">Master 2</option>
            </select>
        </label>
        <label for="nom">
            <input type="text"  name="nom" required>
        </label>
        <label for="prenom">
            <input type="text"  name="prenom" required>
        </label>
        <input type="submit" name="submit">
    </form>
</body>
</html>
<?php
 require "connexion.php";
 if ($_SERVER["REQUEST_METHOD"]==="POST"){
    $nom=$_POST["nom"];
    $prenom=$_POST["prenom"];
    $matricule=$_POST["matricule"];
    $email=$_POST["email"];
    $idfiliere=$_POST["idfiliere"];
    $idniveaux=$_POST["idniveaux"];



    $sql= "INSERT INTO etudiants (nom,prenom,matricule,email,idfiliere,idniveaux)
     VALUES ('$nom','$prenom','$matricule','$email','$idfiliere','$idniveaux');";
     if (mysqli_query($connexion, $sql)){
        echo "utilisateur ajouter avec sucess";
     }else echo "utilisateur non ajouter";
 }
?>