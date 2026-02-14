<?php
include '../config/db.php';
include '../includes/header.php';

// Obtener lotes para el select
$lotes_query = "SELECT id, nombre_lote FROM lotes ORDER BY fecha_compra DESC";
$lotes_result = mysqli_query($conn, $lotes_query);
?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2"><i class="fas fa-plus-circle text-primary me-2"></i>Agregar Nueva Prenda</h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <a href="index.php" class="btn btn-sm btn-outline-secondary shadow-sm">
            <i class="fas fa-arrow-left me-1"></i> Volver
        </a>
    </div>
</div>

<div class="card shadow border-0">
    <div class="card-body p-4 p-md-5">
        <?php if (isset($_GET['error'])): ?>
            <div class="alert alert-danger alert-dismissible fade show shadow-sm mb-4" role="alert">
                <i class="fas fa-exclamation-circle me-2"></i>
                <?php echo htmlspecialchars($_GET['error']); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <form action="store.php" method="POST" enctype="multipart/form-data">
            <?php if (isset($_GET['lote_id'])): ?>
                <input type="hidden" name="lote_id_filter" value="<?php echo (int) $_GET['lote_id']; ?>">
            <?php endif; ?>
            <div class="row g-4">
                <div class="col-lg-8">
                    <div class="row g-3">
                        <div class="col-md-6 mb-3">
                            <label for="lote_id" class="form-label"><i class="fas fa-layer-group me-2"></i>Lote
                                Destino</label>
                            <select class="form-select shadow-sm" id="lote_id" name="lote_id" required>
                                <option value="">Seleccione un lote...</option>
                                <?php
                                $pre_selected_lote = isset($_GET['lote_id']) ? (int) $_GET['lote_id'] : null;
                                while ($lote = mysqli_fetch_assoc($lotes_result)):
                                    ?>
                                    <option value="<?php echo $lote['id']; ?>" <?php echo ($pre_selected_lote == $lote['id']) ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($lote['nombre_lote']); ?>
                                    </option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="nombre" class="form-label"><i class="fas fa-tag me-2"></i>Nombre del
                                Prenda / Referencia</label>
                            <input type="text" class="form-control shadow-sm" id="nombre" name="nombre"
                                placeholder="Ej: Vestido Elegante Noche" required>
                        </div>
                    </div>

                    <div class="row g-3">
                        <div class="col-md-6 mb-3">
                            <label for="marca" class="form-label"><i class="fas fa-copyright me-2"></i>Marca</label>
                            <input type="text" class="form-control shadow-sm" id="marca" name="marca"
                                placeholder="Ej: Zara, Gucci, Levi's..." required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="talla" class="form-label"><i class="fas fa-compress me-2"></i>Talla</label>
                            <input type="text" class="form-control shadow-sm" id="talla" name="talla"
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
                                    name="precio_compra" required>
                            </div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="porcentaje_ganancia" class="form-label"><i
                                    class="fas fa-chart-line me-2"></i>Ganancia (%)</label>
                            <div class="input-group shadow-sm">
                                <input type="number" step="0.01" class="form-control" id="porcentaje_ganancia"
                                    name="porcentaje_ganancia" value="30" required>
                                <span class="input-group-text">%</span>
                            </div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="precio_venta" class="form-label"><i
                                    class="fas fa-money-bill-trend-up me-2"></i>Venta ($)</label>
                            <div class="input-group shadow-sm">
                                <span class="input-group-text bg-light">$</span>
                                <input type="number" step="0.01" class="form-control bg-light" id="precio_venta"
                                    name="precio_venta" readonly>
                            </div>
                        </div>
                    </div>

                    <div class="row g-3">
                        <div class="col-md-6 mb-3">
                            <label for="estado" class="form-label"><i class="fas fa-info-circle me-2"></i>Estado
                                Inicial</label>
                            <select class="form-select shadow-sm" id="estado" name="estado">
                                <option value="En venta">En venta</option>
                                <option value="Reservado">Reservado</option>
                                <option value="Vendido">Vendido</option>
                                <option value="Devuelto">Devuelto</option>
                                <option value="En oferta">En oferta</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="cliente_nombre" class="form-label"><i class="fas fa-user-tag me-2"></i>Nombre
                                Cliente</label>
                            <input type="text" class="form-control shadow-sm" id="cliente_nombre" name="cliente_nombre"
                                placeholder="Opcional">
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 border-start-md ps-lg-4">
                    <label class="form-label"><i class="fas fa-camera me-2"></i>Imagen Fotográfica <span
                            class="text-danger">*</span></label>
                    <div id="image-preview-container" class="mb-3 shadow-sm">
                        <img id="image-preview" src="#" alt="Vista previa" style="display: none;">
                        <div id="preview-text" class="text-muted text-center p-3">
                            <i class="fas fa-cloud-upload-alt fa-3x mb-2 text-primary"></i><br>
                            <span class="small fw-bold">Click para subir foto</span>
                        </div>
                    </div>
                    <input type="file" class="form-control d-none" id="imagen" name="imagen" accept="image/*" required>
                    <div class="form-text mt-2 text-center">Formatos sugeridos: JPG, PNG, WEBP.</div>
                </div>
            </div>

            <hr class="my-5 opacity-25">

            <div class="d-grid gap-3 d-md-flex justify-content-md-end">
                <a href="index.php<?php echo isset($_GET['lote_id']) ? '?lote_id=' . (int) $_GET['lote_id'] : ''; ?>"
                    class="btn btn-light btn-lg px-5">Cancelar</a>
                <button type="submit" class="btn btn-primary btn-lg px-5 shadow">
                    <i class="fas fa-save me-2"></i>Guardar en FASHION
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
        } else {
            imagePreview.src = '#';
            imagePreview.style.display = 'none';
            previewText.style.display = 'block';
        }
    });

    // Make container clickable
    previewContainer.addEventListener('click', () => imagenInput.click());
</script>

<?php
include '../includes/footer.php';
?>