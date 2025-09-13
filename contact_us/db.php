<?php

$conn = mysqli_connect("localhost", "root", "", "db_contact_us");
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

?>