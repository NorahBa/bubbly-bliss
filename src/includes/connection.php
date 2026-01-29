<?php

    // connection data
    global $conn;
    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "bubbly_bliss";

    // Create connection
    try{
        $conn = new mysqli($servername, $username, $password, $dbname);
    }

    catch (Exception $e){
        echo $e;
        echo "$conn->connect_error";
        die("Connection Failed : " . $conn->connect_error);
    }
?>