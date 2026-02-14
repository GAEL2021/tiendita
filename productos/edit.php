<?php
include '../config/db.php';
include '../includes/header.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $sql = "SELECT * FROM productos WHERE id = ?";
    if ($stmt = mysqli_prepare($conn, $sql)) {
        mysqli_stmt_bind_param($stmt, "i", $id);
        if (mysqli_stmt_execute($stmt)) {
            $result = mysqli_stmt_get_result($stmt);
            if (mysqli_num_rows($result) == 1) {
                $row = mysqli_fetch_assoc($result);
            } else {
                echo "Producto no encontrado.";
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

// Obtener lotes para el select
$lotes_query = "SELECT id, nombre_lote FROM lotes ORDER BY fecha_compra DESC";
$lotes_result = mysqli_query($conn, $lotes_query);
?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2"><i class="fas fa-edit text-warning me-2"></i>Editar Prenda</h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <a href="index.php<?php echo isset($_GET['lote_id_filter']) ? '?lote_id=' . (int) $_GET['lote_id_filter'] : ''; ?>"
            class="btn btn-sm btn-outline-secondary shadow-sm">
            <i class="fas fa-arrow-left me-1"></i> Volver
        </a>
    </div>
</div>

<div class="card shadow border-0">
    <div class="card-body p-4 p-md-5">
        <form action="update.php" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
            <?php if (isset($_GET['lote_id_filter'])): ?>
                <input type="hidden" name="lote_id_filter" value="<?php echo (int) $_GET['lote_id_filter']; ?>">
            <?php endif; ?>
            <div class="row g-4">
                <div class="col-lg-8">
                    <div class="row g-3">
                        <div class="col-md-6 mb-3">
                            <label for="lote_id" class="form-label"><i class="fas fa-layer-group me-2"></i>Lote
                                Origen</label>
                            <select class="form-select shadow-sm" id="lote_id" name="lote_id" required>
                                <option value="">Seleccione un lote...</option>
                                <?php while ($lote = mysqli_fetch_assoc($lotes_result)): ?>
                                    <option value="<?php echo $lote['id']; ?>" <?php if ($row['lote_id'] == $lote['id'])
                                           echo 'selected'; ?>><?php echo htmlspecialchars($lote['nombre_lote']); ?></option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="nombre" class="form-label"><i class="fas fa-tag me-2"></i>Nombre del
                                Prenda / Referencia</label>
                            <input type="text" class="form-control shadow-sm" id="nombre" name="nombre"
                                value="<?php echo htmlspecialchars($row['nombre']); ?>" required>
                        </div>
                    </div>

                    <div class="row g-3">
                        <div class="col-md-6 mb-3">
                            <label for="marca" class="form-label"><i class="fas fa-copyright me-2"></i>Marca</label>
                            <input type="text" class="form-control shadow-sm" id="marca" name="marca"
                                value="<?php echo htmlspecialchars($row['marca']); ?>"
                                placeholder="Ej: Zara, Gucci, Levi's..." required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="talla" class="form-label"><i class="fas fa-compress me-2"></i>Talla</label>
                            <input type="text" class="form-control shadow-sm" id="talla" name="talla"
                                value="<?php echo htmlspecialchars($row['talla']); ?>"
                                placeholder="Ej: S, M, L, XL, 32, 34..." required>
                        </div>
                    </div>

                    <div class="row g-3">
                        <div class="col-md-4 mb-3">
                            <label for="precio_compra" class="form-label"><i
                                    class="fas fa-hand-holding-dollar me-2"></i>Costo ($)</label>
                            <div class="input-group shadow-sm">
                                <span class="input-group-text">$</span>
                                <input type="number" step="0.01" class="form-control" id="precio_compra"
                                    name="precio_compra" value="<?php echo $row['precio_compra']; ?>" required>
                            </div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="porcentaje_ganancia" class="form-label"><i
                                    class="fas fa-chart-line me-2"></i>Ganancia (%)</label>
                            <div class="input-group shadow-sm">
                                <input type="number" step="0.01" class="form-control" id="porcentaje_ganancia"
                                    name="porcentaje_ganancia" value="<?php echo $row['porcentaje_ganancia']; ?>"
                                    required>
                                <span class="input-group-text">%</span>
                            </div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="precio_venta" class="form-label"><i
                                    class="fas fa-money-bill-trend-up me-2"></i>Venta ($)</label>
                            <div class="input-group shadow-sm">
                                <span class="input-group-text bg-light">$</span>
                                <input type="number" step="0.01" class="form-control bg-light" id="precio_venta"
                                    name="precio_venta" value="<?php echo $row['precio_venta']; ?>" readonly>
                            </div>
                        </div>
                    </div>

                    <div class="row g-3">
                        <div class="col-md-6 mb-3">
                            <label for="estado" class="form-label"><i class="fas fa-info-circle me-2"></i>Estado</label>
                            <select class="form-select shadow-sm" id="estado" name="estado">
                                <option value="En venta" <?php if ($row['estado'] == 'En venta')
                                    echo 'selected'; ?>>En
                                    venta</option>
                                <option value="Reservado" <?php if ($row['estado'] == 'Reservado')
                                    echo 'selected'; ?>>
                                    Reservado</option>
                                <option value="Vendido" <?php if ($row['estado'] == 'Vendido')
                                    echo 'selected'; ?>>Vendido
                                </option>
                                <option value="Devuelto" <?php if ($row['estado'] == 'Devuelto')
                                    echo 'selected'; ?>>
                                    Devuelto</option>
                                <option value="En oferta" <?php if ($row['estado'] == 'En oferta')
                                    echo 'selected'; ?>>En
                                    oferta</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="cliente_nombre" class="form-label"><i class="fas fa-user-tag me-2"></i>Nombre
                                Cliente</label>
                            <input type="text" class="form-control shadow-sm" id="cliente_nombre" name="cliente_nombre"
                                value="<?php echo htmlspecialchars($row['cliente_nombre']); ?>">
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 border-start-md ps-lg-4 text-center">
                    <label class="form-label d-block text-start"><i class="fas fa-camera me-2"></i>Imagen del
                        Producto</label>
                    <div id="image-preview-container" class="mb-3 mx-auto shadow-sm">
                        <?php if ($row['imagen_ruta']): ?>
                            <img id="image-preview" src="../<?php echo $row['imagen_ruta']; ?>" alt="Imagen actual">
                            <div id="preview-text" class="text-muted text-center p-3" style="display: none;">
                                <i class="fas fa-cloud-upload-alt fa-3x mb-2 text-primary"></i><br>
                                <span class="small fw-bold">Click para cambiar</span>
                            </div>
                        <?php else: ?>
                            <img id="image-preview" src="#" alt="Vista previa" style="display: none;">
                            <div id="preview-text" class="text-muted text-center p-3">
                                <i class="fas fa-cloud-upload-alt fa-3x mb-2 text-primary"></i><br>
                                <span class="small fw-bold">Click para subir foto</span>
                            </div>
                        <?php endif; ?>
                    </div>
                    <input type="file" class="form-control d-none" id="imagen" name="imagen" accept="image/*">
                    <div class="form-text mt-2">Formatos aceptados: JPG, PNG, WEBP.</div>
                </div>
            </div>

            <hr class="my-5 opacity-25">

            <div class="d-grid gap-3 d-md-flex justify-content-md-end">
                <a href="index.php<?php echo isset($_GET['lote_id_filter']) ? '?lote_id=' . (int) $_GET['lote_id_filter'] : ''; ?>"
                    class="btn btn-light btn-lg px-5">Cancelar</a>
                <button type="submit" class="btn btn-primary btn-lg px-5 shadow">
                    <i class="fas fa-sync-alt me-2"></i>Actualizar FASHION
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    const precioCompraInput = document.getElementById('precio_compra');
    const porcentajeGananciaInput = document.getElementById('porcentaje_ganancia');
    const precioVentaInput = document.getElementById('precio_venta');
    const estadoSelect = document.getElementById('estado');
    const clienteNombreInput = document.getElementById('cliente_nombre');
    const imagenInput = document.getElementById('imagen');
    const imagePreview = document.getElementById('image-preview');
    const previewText = document.getElementById('preview-text');
    const previewContainer = document.getElementById('image-preview-container');

    function calculateSalePrice() {
        const purchasePrice = parseFloat(precioCompraInput.value) || 0;
        const profitMargin = parseFloat(porcentajeGananciaInput.value) || 0;
        const salePrice = purchasePrice + (purchasePrice * (profitMargin / 100));
        precioVentaInput.value = salePrice.toFixed(2);
    }

    precioCompraInput.addEventListener('input', calculateSalePrice);
    porcentajeGananciaInput.addEventListener('input', calculateSalePrice);

    // Initial calculation
    calculateSalePrice();

    // Toggle client name field based on status
    function toggleClientField() {
        const status = estadoSelect.value;
        clienteNombreInput.closest('.col-md-6').style.opacity = (status === 'Vendido' || status === 'Reservado') ? '1' : '0.5';
    }

    estadoSelect.addEventListener('change', toggleClientField);
    toggleClientField();

    // Image preview
    imagenInput.addEventListener('change', function () {
        const file = this.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function (e) {
                imagePreview.src = e.target.result;
                imagePreview.style.display = 'block';
                previewText.style.display = 'none';
            }
            reader.readAsDataURL(file);
        }
    });

    // Make container clickable
    previewContainer.addEventListener('click', () => imagenInput.click());
</script>

<?php
include '../includes/footer.php';
?>