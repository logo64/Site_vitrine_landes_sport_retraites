<?php
include "config/config.php";
include "config/bdd.php";

$pseudo = htmlentities($_POST['InputUsername']);
$mdp = htmlentities($_POST['InputPswrd']);

$sql = "SELECT * FROM `useradmin` WHERE Usernam = '" . $pseudo . "'";
$requete = $bdd->prepare($sql);
$requete->execute();

$data = $requete->fetchAll(PDO::FETCH_ASSOC);

if (count($data) > 0) {
    if (!password_verify($mdp, $data[0]['Password'])) {
        header("location: connection.php");
        die;
    }
    $_SESSION["connection"] = true;
    $_SESSION["user_name"] = $data[0]['Username'];
    header("location:Admin.php");
    die;
} else {
    header("location: connection.php");
    die;
}
