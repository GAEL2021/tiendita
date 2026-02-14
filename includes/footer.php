</div><!-- /main-content-container -->
</div><!-- /page-content-wrapper -->
</div><!-- /wrapper -->

<!-- Bootstrap 5 JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<!-- DataTables JS -->
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.5.0/js/responsive.bootstrap5.min.js"></script>

<!-- Lightbox2 JS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.4/js/lightbox.min.js"></script>

<!-- Sidebar Toggle & DataTables Init -->
<script>
    $(document).ready(function () {
        // Sidebar Toggle logic
        $("#sidebarToggle").on("click", function (e) {
            e.preventDefault();
            $("#wrapper").toggleClass("toggled");
        });

        // Cerrar sidebar al hacer clic fuera en móviles
        $(document).on("click", function (e) {
            if ($(window).width() <= 768 &&
                $("#wrapper").hasClass("toggled") &&
                !$(e.target).closest("#sidebar-wrapper").length &&
                !$(e.target).closest("#sidebarToggle").length) {
                $("#wrapper").removeClass("toggled");
            }
        });

        // Initialize DataTables
        $('.datatable').DataTable({
            responsive: {
                details: {
                    type: 'inline'
                }
            },
            language: {
                url: 'https://cdn.datatables.net/plug-ins/1.13.6/i18n/es-ES.json'
            },
            pageLength: 10,
            order: [],
            dom: '<"d-flex justify-content-end mb-3"f>rt<"d-flex justify-content-between align-items-center mt-3"ilp>'
        });
    });
</script>
</body>

</html>