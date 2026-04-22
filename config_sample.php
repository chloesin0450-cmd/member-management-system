<?php

$host = "sql213.infinityfree.com";
$user = "if0_41722283";
$password = "ZmXAyiOQxVGXeY";
$db_name = "if0_41722283_chapter4";

// create connection
$conn = new mysqli($host, $user, $password, $db_name);

if ($conn->connect_error) {
    die("DB connection error : " . $conn->connect_error);
}
?>