<?php
 require "connexion.php";

 $sql= "SELECT * FROM etudiants
  JOIN filieres ON etudiants.idfiliere=filieres.id
  JOIN niveaux ON etudiants.idniveaux=niveaux.id;";
 $resultat=mysqli_query($connexion,$sql);
echo "<table>";
if (mysqli_num_rows($resultat)>0){
    while($etudiants=mysqli_fetch_assoc($resultat)){
        echo "<tr>";
        $nom =$etudiants["nom"];
        echo "<td>$nom</td>";
        $prenom =$etudiants["prenom"];
        echo "<td>$prenom</td>";
        $email =$etudiants["email"];
        echo "<td>$email</td>";
        $matricule =$etudiants["matricule"];
        echo "<td>$matricule</td>";
        $idfiliere =$etudiants["idfiliere"];
        echo "<td>$idfiliere</td>";
        $idniveaux =$etudiants["idniveaux"];
        echo "<td>$idniveaux</td>";
        echo "</tr>";
        
    }
    }
    echo "</table>";
?>