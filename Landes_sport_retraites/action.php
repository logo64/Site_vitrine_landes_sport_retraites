<?php
    include('config/bdd.php');

if (isset($_POST['btn_add'])) {


$Name = htmlentities($_POST['InputName']);
$Surname = htmlentities($_POST['InputSurname']);
$Mail = htmlentities($_POST['InputEmail']);
$Subject = htmlentities($_POST['InputSubject']);
$Message = htmlentities($_POST['InputMsg']);

var_dump($_POST);




$sql = "INSERT INTO Contact (Nom, Prenom, Mail, Sujet, Message)
VALUES ('". $Name ."', '". $Surname ."', '". $Mail ."', '". $Subject."', '". $Message."')";

var_dump($sql);

$requete = $bdd->prepare($sql);
if (!$requete->execute()) {
   die('error');
}
header('location:index.php');
die;
}