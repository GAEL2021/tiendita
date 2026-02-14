<?php
include '../config/db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre_lote = $_POST['nombre_lote'];
    $fecha_compra = $_POST['fecha_compra'];
    $inversion_total = $_POST['inversion_total'];
    $descripcion = $_POST['descripcion'];
    $estado = $_POST['estado'] ?? 'Activa';

    // 1. Crear el registro del Lote primero
    $sql = "INSERT INTO lotes (nombre_lote, fecha_compra, inversion_total, descripcion, estado) VALUES (?, ?, ?, ?, ?)";

    if ($stmt = mysqli_prepare($conn, $sql)) {
        mysqli_stmt_bind_param($stmt, "ssdss", $nombre_lote, $fecha_compra, $inversion_total, $descripcion, $estado);

        if (mysqli_stmt_execute($stmt)) {
            $lote_id = mysqli_insert_id($conn);

            // 2. Manejar la subida de múltiples facturas
            if (isset($_FILES["facturas"]) && !empty($_FILES["facturas"]["name"][0])) {
                $target_dir = "../uploads/facturas/";
                if (!file_exists($target_dir)) {
                    mkdir($target_dir, 0777, true);
                }

                $allowed_extensions = array("jpg", "jpeg", "png", "pdf");
                $files = $_FILES['facturas'];

                for ($i = 0; $i < count($files['name']); $i++) {
                    if ($files['error'][$i] === 0) {
                        $file_extension = strtolower(pathinfo($files["name"][$i], PATHINFO_EXTENSION));
                        if (in_array($file_extension, $allowed_extensions)) {
                            $new_filename = "factura_" . uniqid() . "." . $file_extension;
                            $target_file = $target_dir . $new_filename;

                            if (move_uploaded_file($files["tmp_name"][$i], $target_file)) {
                                $factura_ruta = "uploads/facturas/" . $new_filename;
                                $sql_f = "INSERT INTO lotes_facturas (lote_id, factura_ruta) VALUES (?, ?)";
                                if ($stmt_f = mysqli_prepare($conn, $sql_f)) {
                                    mysqli_stmt_bind_param($stmt_f, "is", $lote_id, $factura_ruta);
                                    mysqli_stmt_execute($stmt_f);
                                    mysqli_stmt_close($stmt_f);
                                }
                            }
                        }
                    }
                }
            }

            header("Location: index.php?msg=Compra registrada exitosamente");
            exit();
        } else {
            echo "Error al ejecutar la consulta: " . mysqli_error($conn);
        }
        mysqli_stmt_close($stmt);
    } else {
        echo "Error al preparar la consulta: " . mysqli_error($conn);
    }
    mysqli_close($conn);
}
?>