<?php
include 'config/db.php';
$sql = "ALTER TABLE lotes ADD COLUMN estado ENUM('Borrador', 'Activa', 'Completada', 'Liquidación') DEFAULT 'Activa'";
if (mysqli_query($conn, $sql)) {
    echo "Columna 'estado' añadida con éxito.";
} else {
    echo "Error o la columna ya existe: " . mysqli_error($conn);
}
?>