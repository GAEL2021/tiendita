<?php
include '../config/db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST['id'];
    $lote_id = $_POST['lote_id'];
    $nombre = $_POST['nombre'];
    $marca = $_POST['marca'];
    $talla = $_POST['talla'];
    $precio_compra = $_POST['precio_compra'];
    $porcentaje_ganancia = $_POST['porcentaje_ganancia'];
    $precio_venta = $precio_compra + ($precio_compra * ($porcentaje_ganancia / 100));
    $estado = $_POST['estado'];
    $cliente_nombre = $_POST['cliente_nombre'];

    // Get current image path
    $query = "SELECT imagen_ruta FROM productos WHERE id = ?";
    $old_image_path = null;
    if ($stmt = mysqli_prepare($conn, $query)) {
        mysqli_stmt_bind_param($stmt, "i", $id);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_bind_result($stmt, $old_image_path);
        mysqli_stmt_fetch($stmt);
        mysqli_stmt_close($stmt);
    }

    $new_imagen_ruta = $old_image_path;
    $image_updated = false;

    // Handle Image Upload
    if (isset($_FILES["imagen"]) && $_FILES["imagen"]["error"] == 0) {
        $target_dir = "../uploads/";

        // Asegurar que el directorio existe
        if (!file_exists($target_dir)) {
            mkdir($target_dir, 0777, true);
        }

        $file_extension = strtolower(pathinfo($_FILES["imagen"]["name"], PATHINFO_EXTENSION));
        $allowed_extensions = array("jpg", "jpeg", "png", "gif", "webp");

        if (in_array($file_extension, $allowed_extensions)) {
            $new_filename = uniqid() . "." . $file_extension;
            $target_file = $target_dir . $new_filename;

            if (move_uploaded_file($_FILES["imagen"]["tmp_name"], $target_file)) {
                $new_imagen_ruta = "uploads/" . $new_filename;
                $image_updated = true;
            } else {
                header("Location: edit.php?id=$id&error=No se pudo mover la nueva imagen.");
                exit();
            }
        } else {
            header("Location: edit.php?id=$id&error=Formato de imagen no permitido.");
            exit();
        }
    }

    // Update database
    $sql = "UPDATE productos SET lote_id = ?, nombre = ?, marca = ?, talla = ?, precio_compra = ?, precio_venta = ?, porcentaje_ganancia = ?, estado = ?, cliente_nombre = ?, imagen_ruta = ? WHERE id = ?";

    if ($stmt = mysqli_prepare($conn, $sql)) {
        mysqli_stmt_bind_param($stmt, "isssdddsssi", $lote_id, $nombre, $marca, $talla, $precio_compra, $precio_venta, $porcentaje_ganancia, $estado, $cliente_nombre, $new_imagen_ruta, $id);

        if (mysqli_stmt_execute($stmt)) {
            // Delete old image if updated and exists
            if ($image_updated && $old_image_path && file_exists("../" . $old_image_path)) {
                unlink("../" . $old_image_path);
            }

            $redirect_url = "index.php?msg=Prenda actualizada exitosamente";
            if (isset($_POST['lote_id_filter'])) {
                $redirect_url .= "&lote_id=" . (int) $_POST['lote_id_filter'];
            }
            header("Location: $redirect_url");
            exit();
        } else {
            echo "Error al actualizar el producto: " . mysqli_error($conn);
        }
        mysqli_stmt_close($stmt);
    } else {
        echo "Error al preparar la consulta: " . mysqli_error($conn);
    }

    mysqli_close($conn);
}
?>