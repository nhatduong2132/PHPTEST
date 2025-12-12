<?php
$conn = new mysqli("localhost", "root", "root", "v_store", 3306);
$conn->set_charset("utf8mb4");

if ($conn->connect_error) {
    die("DB Connection failed");
}
