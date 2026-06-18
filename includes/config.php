<?php
session_start();

function db_connect() {
    $host     = "fdb1032.awardspace.net";     
    $user     = "4762043_recipe";  
    $password = "jPUTGcYW5hSi!K!n";  
    $database = "4762043_recipe";  

    $conn = mysqli_connect($host, $user, $password, $database);

    if(!$conn) {
        die("Connection Failed");
    }

    return $conn;
}
?>