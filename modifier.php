<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="" method="post">
    <input type="text" name="nom">
    <input type="text" name="prenom">
    <input type="text" name="matricule">
    <input type="text" name="email">
    <input type="text" name="filiere">
    <input type="text" name="niveaux">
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
    $filiere=$_POST["filiere"];
    $niveaux=$_POST["niveaux"];

$sql= "UPDATE etudiants
 SET nom='$nom' , prenom='$prenom' , matricule='$matricule' , email='$email' , filiere='$filiere' , niveaux='$niveaux'
 WHERE matricule= $matricule;";
 if (mysqli_query($connexion,$sql)){
    echo " User updated with sucess";
 }else{
    echo " User not updated ";
 }
}


?>