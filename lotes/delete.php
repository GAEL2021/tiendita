<?php
include '../config/db.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    
    // Prepared Statement for Delete
    $sql = "DELETE FROM lotes WHERE id = ?";
    
    if ($stmt = mysqli_prepare($conn, $sql)) {
        mysqli_stmt_bind_param($stmt, "i", $id);
        
        if (mysqli_stmt_execute($stmt)) {
            header("Location: index.php?msg=Lote eliminado exitosamente");
            exit();
        } else {
            echo "Error al eliminar el lote: " . mysqli_error($conn);
        }
        mysqli_stmt_close($stmt);
    } else {
        echo "Error al preparar la consulta: " . mysqli_error($conn);
    }
    
    mysqli_close($conn);
} else {
    header("Location: index.php");
    exit();
}
?>
