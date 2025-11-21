<?php
include_once('connection.php');

$query = "INSERT INTO todolist (task) VALUES ('Ngoding')";
$result = mysql_query($conn, $query);
print_r($result);