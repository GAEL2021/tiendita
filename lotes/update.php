<?php
include '../config/db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST['id'];
    $nombre_lote = $_POST['nombre_lote'];
    $fecha_compra = $_POST['fecha_compra'];
    $inversion_total = $_POST['inversion_total'];
    $descripcion = $_POST['descripcion'];

    // Handle Multiple Invoices Upload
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
                        // Insert into lotes_facturas
                        $sql_factura = "INSERT INTO lotes_facturas (lote_id, factura_ruta) VALUES (?, ?)";
                        if ($stmt_f = mysqli_prepare($conn, $sql_factura)) {
                            mysqli_stmt_bind_param($stmt_f, "is", $id, $factura_ruta);
                            mysqli_stmt_execute($stmt_f);
                            mysqli_stmt_close($stmt_f);
                        }
                    }
                }
            }
        }
    }

    $estado = $_POST['estado'] ?? 'Activa';

    $sql = "UPDATE lotes SET nombre_lote = ?, fecha_compra = ?, inversion_total = ?, descripcion = ?, estado = ? WHERE id = ?";

    if ($stmt = mysqli_prepare($conn, $sql)) {
        mysqli_stmt_bind_param($stmt, "ssdssi", $nombre_lote, $fecha_compra, $inversion_total, $descripcion, $estado, $id);

        if (mysqli_stmt_execute($stmt)) {
            header("Location: index.php?msg=Compra actualizada con éxito");
            exit();
        } else {
            echo "Error al actualizar la compra: " . mysqli_error($conn);
        }
        mysqli_stmt_close($stmt);
    } else {
        echo "Error al preparar la consulta: " . mysqli_error($conn);
    }

    mysqli_close($conn);
}
?>