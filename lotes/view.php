<?php
include '../config/db.php';
include '../includes/header.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Obtener datos de la compra
    $sql = "SELECT * FROM lotes WHERE id = ?";
    if ($stmt = mysqli_prepare($conn, $sql)) {
        mysqli_stmt_bind_param($stmt, "i", $id);
        if (mysqli_stmt_execute($stmt)) {
            $result = mysqli_stmt_get_result($stmt);
            if (mysqli_num_rows($result) == 1) {
                $row = mysqli_fetch_assoc($result);
            } else {
                echo "<div class='alert alert-danger'>Compra no encontrada.</div>";
                exit();
            }
        }
        mysqli_stmt_close($stmt);
    }

    // Obtener facturas
    $facturas_query = "SELECT * FROM lotes_facturas WHERE lote_id = ?";
    $facturas = [];
    if ($stmt_f = mysqli_prepare($conn, $facturas_query)) {
        mysqli_stmt_bind_param($stmt_f, "i", $id);
        mysqli_stmt_execute($stmt_f);
        $res_f = mysqli_stmt_get_result($stmt_f);
        while ($f_row = mysqli_fetch_assoc($res_f)) {
            $facturas[] = $f_row;
        }
        mysqli_stmt_close($stmt_f);
    }

    // Obtener prendas asociadas
    $prendas_query = "SELECT * FROM productos WHERE lote_id = ? AND activo = 1";
    $prendas = [];
    if ($stmt_p = mysqli_prepare($conn, $prendas_query)) {
        mysqli_stmt_bind_param($stmt_p, "i", $id);
        mysqli_stmt_execute($stmt_p);
        $res_p = mysqli_stmt_get_result($stmt_p);
        while ($p_row = mysqli_fetch_assoc($res_p)) {
            $prendas[] = $p_row;
        }
        mysqli_stmt_close($stmt_p);
    }
} else {
    header("Location: index.php");
    exit();
}
?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2"><i class="fas fa-eye text-info me-2"></i>Detalle de Compra</h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <a href="edit.php?id=<?php echo $id; ?>" class="btn btn-sm btn-outline-warning me-2">
            <i class="fas fa-edit"></i> Editar Compra
        </a>
        <a href="index.php" class="btn btn-sm btn-outline-secondary">
            <i class="fas fa-arrow-left"></i> Volver al Listado
        </a>
    </div>
</div>

<div class="row g-4">
    <!-- Información de la Compra -->
    <div class="col-md-4">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-header bg-primary text-white py-3">
                <h5 class="card-title mb-0"><i class="fas fa-info-circle me-2"></i>Información General</h5>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <label class="small text-muted d-block text-uppercase fw-bold">Identificador</label>
                    <div class="fs-5 fw-bold">
                        <?php echo htmlspecialchars($row['nombre_lote']); ?>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="small text-muted d-block text-uppercase fw-bold">Fecha de Adquisición</label>
                    <div class="fs-5">
                        <?php echo date('d/m/Y', strtotime($row['fecha_compra'])); ?>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="small text-muted d-block text-uppercase fw-bold">Inversión Total</label>
                    <div class="fs-4 fw-bold text-success">$
                        <?php echo number_format($row['inversion_total'], 2); ?>
                    </div>
                </div>
                <?php if ($row['descripcion']): ?>
                    <div class="mb-0">
                        <label class="small text-muted d-block text-uppercase fw-bold">Descripción / Notas</label>
                        <p class="mb-0 italic">
                            <?php echo nl2br(htmlspecialchars($row['descripcion'])); ?>
                        </p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Documentos / Facturas -->
    <div class="col-md-8">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-header bg-dark text-white py-3 d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0"><i class="fas fa-file-invoice me-2"></i>Facturas y Documentos (
                    <?php echo count($facturas); ?>)
                </h5>
            </div>
            <div class="card-body">
                <?php if (!empty($facturas)): ?>
                    <div class="row g-3">
                        <?php foreach ($facturas as $f): ?>
                            <div class="col-sm-6 col-lg-4">
                                <div class="card border-0 bg-light h-100">
                                    <div class="card-body text-center p-3">
                                        <i class="fas fa-file-pdf fa-3x text-danger mb-2 opacity-75"></i>
                                        <div class="text-truncate small mb-2"
                                            title="<?php echo basename($f['factura_ruta']); ?>">
                                            <?php echo basename($f['factura_ruta']); ?>
                                        </div>
                                        <a href="../<?php echo $f['factura_ruta']; ?>" target="_blank"
                                            class="btn btn-sm btn-primary w-100 rounded-pill shadow-sm">
                                            <i class="fas fa-external-link-alt me-1"></i> Abrir
                                        </a>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="text-center py-5">
                        <i class="fas fa-file-excel fa-3x text-muted mb-3 opacity-25"></i>
                        <p class="text-muted">No hay documentos adjuntos a esta compra.</p>
                        <a href="edit.php?id=<?php echo $id; ?>" class="btn btn-sm btn-outline-primary">Adjuntar
                            Facturas</a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Listado de Prendas en esta Compra -->
    <div class="col-12 mt-4">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-light py-3">
                <h5 class="card-title mb-0"><i class="fas fa-tshirt me-2"></i>Prendas en esta Colección / Lote (
                    <?php echo count($prendas); ?>)
                </h5>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="ps-4">Prenda / Referencia</th>
                            <th>Marca / Talla</th>
                            <th>Precio Venta</th>
                            <th>Estado</th>
                            <th class="text-end pe-4">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($prendas)): ?>
                            <?php foreach ($prendas as $p): ?>
                                <tr>
                                    <td class="ps-4">
                                        <div class="d-flex align-items-center">
                                            <div class="me-3">
                                                <?php if ($p['imagen_ruta']): ?>
                                                    <img src="../<?php echo htmlspecialchars($p['imagen_ruta']); ?>"
                                                        class="rounded shadow-sm"
                                                        style="width: 40px; height: 40px; object-fit: cover;">
                                                <?php else: ?>
                                                    <div class="rounded bg-light d-flex align-items-center justify-content-center"
                                                        style="width: 40px; height: 40px;">
                                                        <i class="fas fa-image text-muted"></i>
                                                    </div>
                                                <?php endif; ?>
                                            </div>
                                            <div class="fw-bold">
                                                <?php echo htmlspecialchars($p['nombre']); ?>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="fw-bold text-primary small">
                                            <?php echo htmlspecialchars($p['marca'] ?: '-'); ?>
                                        </span> /
                                        <span class="text-muted small">
                                            <?php echo htmlspecialchars($p['talla'] ?: '-'); ?>
                                        </span>
                                    </td>
                                    <td class="fw-bold text-dark">$
                                        <?php echo number_format($p['precio_venta'], 2); ?>
                                    </td>
                                    <td>
                                        <span class="badge rounded-pill bg-light text-dark border px-3 small">
                                            <?php echo $p['estado']; ?>
                                        </span>
                                    </td>
                                    <td class="text-end pe-4">
                                        <a href="../productos/edit.php?id=<?php echo $p['id']; ?>"
                                            class="btn btn-sm btn-outline-warning border-0" title="Editar Prenda">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" class="text-center py-4 text-muted small">No hay prendas registradas aún
                                    para este lote.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>