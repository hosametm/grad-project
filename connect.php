<?php
$db='climate';
$pass="";
$user='root';
$server='localhost';
try{
    $con=new mysqli($server, $user, $pass, $db);
    echo "SUCCESS CONNECTION";
}
catch(Exception $e){
 die("Database connection failed: " . $e->getMessage());
}
?>