<?php
include 'config/db.php';
$res = mysqli_query($conn, "DESCRIBE productos");
while ($row = mysqli_fetch_assoc($res)) {
    print_r($row);
}
?>