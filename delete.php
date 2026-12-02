<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="" method="post">
        <input type="text" name="matricule">
        <input type="submit" name="submit"> 
    </form>
</body>
</html>
<?php 
 require "connexion.php";
if ($_SERVER["REQUEST_METHOD"]==="POST"){
    $matricule = $_POST["matricule"];

    $sql= "DELETE FROM etudiants WHERE matricule =$matricule;";
    if (mysqli_query($connexion,$sql)){
        echo "User deleted with sucess";
    }else{
        echo "user not deleted";
    }
}
?>