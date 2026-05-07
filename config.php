<?php
$conn = mysqli_connect("localhost", "root", "", "landour");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>