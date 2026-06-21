<?php

$conn = mysqli_connect(
    "localhost",
    "root",
    "",
    "cms_db"
);

if (!$conn) {
    die("DB Connection Failed");
}

?>