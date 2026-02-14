<?php
include '../config/db.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Logical Delete (set activo = 0)
    $sql = "UPDATE productos SET activo = 0 WHERE id = ?";

    if ($stmt = mysqli_prepare($conn, $sql)) {
        mysqli_stmt_bind_param($stmt, "i", $id);

        if (mysqli_stmt_execute($stmt)) {
            $redirect_url = "index.php?msg=Producto eliminado exitosamente";
            if (isset($_GET['lote_id'])) {
                $redirect_url .= "&lote_id=" . (int) $_GET['lote_id'];
            }
            header("Location: $redirect_url");
            exit();
        } else {
            echo "Error al eliminar el producto: " . mysqli_error($conn);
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