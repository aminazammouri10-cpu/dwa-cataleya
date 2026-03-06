<?php

if($_SERVER['SERVER_NAME'] == "localhost"){
    $host = "localhost";
    $user = "root";
    $password = "";
    $dbname = "urfcudwheb_dwa";
}else{
    $host = "node141-eu.n0c.com";
    $user = "urfcudwheb";
    $password = "6K5exsg1rdCyuBQpMJ4zXTAE";
    $dbname = "urfcudwheb_dwa";
}

$conn = new mysqli($host, $user, $password, $dbname);

if ($conn->connect_error) {
    die("Erreur connexion : " . $conn->connect_error);
}

$conn->set_charset("utf8");

?>