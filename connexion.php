<?php
  $server="localhost";
  $user="root";
  $mdp="";
  $bd="exercice";
$connexion=mysqli_connect($server,$user,$mdp,$bd);
if ($connexion){
echo "Erreur de connexion";
}else {
echo "connexion reussi";
}
?>