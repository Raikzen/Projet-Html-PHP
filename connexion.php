<?php
  $server="localhost";
  $user="root";
  $mdp="";
  $bd="gestion_etudiants";
$connexion=mysqli_connect($server,$user,$mdp,$bd);
if ($connexion){
echo "Erreur de connexion";
}else {
echo "connexion reussi";
}
?>
