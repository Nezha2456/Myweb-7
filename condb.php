<?php
    $servername = "localhost";
    $username = "root";
    $pasword = "";
    $dbname = "mydb7";
    
    $conn = mysqli_connect($servername, $username, $pasword, $dbname);

    if (!$conn) {
        die("connection failed:". mysqli_connect_error());
    }
        // echo "Connection successfully:";
?>