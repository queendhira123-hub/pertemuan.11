<?php
    $server="localhost";
    $user="root";
    $pass="";
    $database="Database_Baru";
    $conn =mysqli_connect ($server, $user, $pass, $database);
    IF  (!$conn) {
        die("<script>alert('gagal koneksi')</script.");}
?>