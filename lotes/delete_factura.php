<?php
include '../config/db.php';

if (isset($_GET['id']) && isset($_GET['lote_id'])) {
    $id = $_GET['id'];
    $lote_id = $_GET['lote_id'];

    // Get file path to delete
    $query = "SELECT factura_ruta FROM lotes_facturas WHERE id = ?";
    if ($stmt = mysqli_prepare($conn, $query)) {
        mysqli_stmt_bind_param($stmt, "i", $id);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_bind_result($stmt, $ruta);
        mysqli_stmt_fetch($stmt);
        mysqli_stmt_close($stmt);

        if ($ruta) {
            // Delete from database
            $delete_query = "DELETE FROM lotes_facturas WHERE id = ?";
            if ($stmt_d = mysqli_prepare($conn, $delete_query)) {
                mysqli_stmt_bind_param($stmt_d, "i", $id);
                if (mysqli_stmt_execute($stmt_d)) {
                    // Delete physical file
                    if (file_exists("../" . $ruta)) {
                        unlink("../" . $ruta);
                    }
                    header("Location: edit.php?id=$lote_id&msg=Documento eliminado");
                    exit();
                }
            }
        }
    }
}

header("Location: index.php");
exit();
?>