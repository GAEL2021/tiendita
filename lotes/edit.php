<?php
include '../config/db.php';
include '../includes/header.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $sql = "SELECT * FROM lotes WHERE id = ?";
    if ($stmt = mysqli_prepare($conn, $sql)) {
        mysqli_stmt_bind_param($stmt, "i", $id);
        if (mysqli_stmt_execute($stmt)) {
            $result = mysqli_stmt_get_result($stmt);
            if (mysqli_num_rows($result) == 1) {
                $row = mysqli_fetch_assoc($result);
            } else {
                echo "Lote no encontrado.";
                exit();
            }
        } else {
            echo "Error al ejecutar la consulta.";
            exit();
        }
        mysqli_stmt_close($stmt);
    } else {
        echo "Error al preparar la consulta.";
        exit();
    }
} else {
    echo "ID no especificado.";
    exit();
}

// Obtener facturas adjuntas
$facturas_query = "SELECT * FROM lotes_facturas WHERE lote_id = ?";
$facturas_list = [];
if ($stmt_f = mysqli_prepare($conn, $facturas_query)) {
    mysqli_stmt_bind_param($stmt_f, "i", $id);
    mysqli_stmt_execute($stmt_f);
    $res_f = mysqli_stmt_get_result($stmt_f);
    while ($f_row = mysqli_fetch_assoc($res_f)) {
        $facturas_list[] = $f_row;
    }
    mysqli_stmt_close($stmt_f);
}
?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2"><i class="fas fa-edit text-warning me-2"></i>Editar Compra Realizada</h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <a href="index.php" class="btn btn-sm btn-outline-secondary shadow-sm">
            <i class="fas fa-arrow-left"></i> Volver
        </a>
    </div>
</div>

<div class="card shadow border-0">
    <div class="card-body p-4 p-md-5">
        <form action="update.php" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
            <div class="row g-4">
                <div class="col-md-4 mb-3">
                    <label for="nombre_lote" class="form-label"><i class="fas fa-file-signature me-2"></i>Identificador
                        de Compra</label>
                    <input type="text" class="form-control shadow-sm" id="nombre_lote" name="nombre_lote"
                        value="<?php echo htmlspecialchars($row['nombre_lote']); ?>" required>
                </div>
                <div class="col-md-4 mb-3">
                    <label for="fecha_compra" class="form-label"><i class="fas fa-calendar-alt me-2"></i>Fecha de
                        Adquisición</label>
                    <input type="date" class="form-control shadow-sm" id="fecha_compra" name="fecha_compra"
                        value="<?php echo $row['fecha_compra']; ?>" required>
                </div>
                <div class="col-md-4 mb-3">
                    <label for="estado" class="form-label"><i class="fas fa-info-circle me-2"></i>Estado</label>
                    <select class="form-select shadow-sm" id="estado" name="estado">
                        <option value="Borrador" <?php echo ($row['estado'] == 'Borrador') ? 'selected' : ''; ?>>Borrador
                        </option>
                        <option value="Activa" <?php echo ($row['estado'] == 'Activa' || !$row['estado']) ? 'selected' : ''; ?>>Activa</option>
                        <option value="Completada" <?php echo ($row['estado'] == 'Completada') ? 'selected' : ''; ?>>
                            Completada</option>
                        <option value="Liquidación" <?php echo ($row['estado'] == 'Liquidación') ? 'selected' : ''; ?>>
                            Liquidación</option>
                    </select>
                </div>
            </div>

            <div class="row g-4">
                <div class="col-md-6 mb-3">
                    <label for="inversion_total" class="form-label"><i class="fas fa-coins me-2"></i>Monto de Inversión
                        Total ($)</label>
                    <div class="input-group shadow-sm">
                        <span class="input-group-text">$</span>
                        <input type="number" step="0.01" class="form-control" id="inversion_total"
                            name="inversion_total" value="<?php echo $row['inversion_total']; ?>" required>
                    </div>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="factura" class="form-label"><i class="fas fa-file-invoice me-2"></i>Adjuntar Más
                        Facturas (PDF/Imagen)</label>
                    <input type="file" class="form-control shadow-sm" id="factura" name="facturas[]"
                        accept="image/*,.pdf" multiple>
                    <?php if (!empty($facturas_list)): ?>
                        <div class="mt-3">
                            <label class="small fw-bold text-muted d-block mb-2">Documentos Adjuntos:</label>
                            <div class="list-group shadow-sm">
                                <?php foreach ($facturas_list as $factura): ?>
                                    <div class="list-group-item d-flex justify-content-between align-items-center py-2">
                                        <div class="text-truncate" style="max-width: 80%;">
                                            <i class="fas fa-file-pdf text-primary me-2"></i>
                                            <a href="../<?php echo $factura['factura_ruta']; ?>" target="_blank"
                                                class="text-decoration-none small">
                                                <?php echo basename($factura['factura_ruta']); ?>
                                            </a>
                                        </div>
                                        <a href="delete_factura.php?id=<?php echo $factura['id']; ?>&lote_id=<?php echo $id; ?>"
                                            class="btn btn-sm btn-outline-danger border-0 py-0"
                                            onclick="return confirm('¿Eliminar este documento?')">
                                            <i class="fas fa-times"></i>
                                        </a>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php else: ?>
                        <small class="text-muted d-block mt-1">No hay comprobantes adjuntos aún.</small>
                    <?php endif; ?>
                </div>
            </div>

            <div class="mb-4">
                <label for="descripcion" class="form-label"><i class="fas fa-align-left me-2"></i>Notas
                    Adicionales</label>
                <textarea class="form-control shadow-sm" id="descripcion" name="descripcion"
                    rows="4"><?php echo htmlspecialchars($row['descripcion']); ?></textarea>
            </div>

            <hr class="my-4 opacity-25">

            <div class="d-grid gap-3 d-md-flex justify-content-md-end">
                <a href="index.php" class="btn btn-light btn-lg px-5">Cancelar</a>
                <button type="submit" class="btn btn-primary btn-lg px-5 shadow">
                    <i class="fas fa-sync-alt me-2"></i>Actualizar Compra en FASHION
                </button>
            </div>
        </form>
    </div>
</div>

<?php
include '../includes/footer.php';
?>