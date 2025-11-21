<?php
include_once('connection.php');

$query = "SELECT * FROM todolist";
$result = mysql_query($conn, $query);
print_r($result);

echo "<ul>";
while ($value = mysqli_fetch_array($result)) {
    echo "<li>" . $value['note']."</li>";
}
echo "<ul>";