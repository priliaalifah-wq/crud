<?php

//host
$databaseHost = 'localhost';

//Nama Database
$databaseName ='simrs';

//Username
$databaseUsername = 'root';

//password mysql
$databasePassword = '';

$mysqli = mysqli_connect($databaseHost,$databaseUsername,$databasePassword,$databaseName);

$mysqli = mysqli_connect("localhost", "root", "", "simrs");

if (!$mysqli) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>