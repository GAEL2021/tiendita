<?php
include '../config/db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $lote_id = $_POST['lote_id'];
    $nombre = $_POST['nombre'];
    $marca = $_POST['marca'];
    $talla = $_POST['talla'];
    $precio_compra = $_POST['precio_compra'];
    $porcentaje_ganancia = $_POST['porcentaje_ganancia'];
    // Recalculate server-side to ensure consistency
    $precio_venta = $precio_compra + ($precio_compra * ($porcentaje_ganancia / 100));

    $estado = $_POST['estado'];
    $cliente_nombre = $_POST['cliente_nombre'];

    $imagen_ruta = null;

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
                $imagen_ruta = "uploads/" . $new_filename;
            } else {
                header("Location: create.php?error=No se pudo mover la imagen al servidor.");
                exit();
            }
        } else {
            header("Location: create.php?error=Formato de imagen no permitido.");
            exit();
        }
    } else {
        // Obtenemos los parametros de filtro para no perderlos en el redirect con error
        $filter_params = isset($_POST['lote_id_filter']) ? "&lote_id=" . (int) $_POST['lote_id_filter'] : "";
        header("Location: create.php?error=La foto del producto es obligatoria." . $filter_params);
        exit();
    }

    // Insert into database
    $sql = "INSERT INTO productos (lote_id, nombre, marca, talla, precio_compra, precio_venta, porcentaje_ganancia, estado, cliente_nombre, imagen_ruta) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

    if ($stmt = mysqli_prepare($conn, $sql)) {
        mysqli_stmt_bind_param($stmt, "isssdddsss", $lote_id, $nombre, $marca, $talla, $precio_compra, $precio_venta, $porcentaje_ganancia, $estado, $cliente_nombre, $imagen_ruta);

        if (mysqli_stmt_execute($stmt)) {
            $redirect_url = "index.php?msg=Prenda agregada exitosamente";
            if (isset($_POST['lote_id_filter'])) {
                $redirect_url .= "&lote_id=" . (int) $_POST['lote_id_filter'];
            }
            header("Location: $redirect_url");
            exit();
        } else {
            echo "Error al guardar el producto: " . mysqli_error($conn);
        }
        mysqli_stmt_close($stmt);
    } else {
        echo "Error al preparar la consulta: " . mysqli_error($conn);
    }

    mysqli_close($conn);
}
?>