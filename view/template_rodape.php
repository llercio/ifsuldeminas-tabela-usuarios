<?php
if (!defined('CONTROLADOR')) {
    die('Não pode abrir o recurso');
}
?>
<footer class="text-center text-muted py-4 mt-5">
    <p class="mb-0">Atividade Prática - Semana 5</p>
</footer>

<script src="assets/vendor/jquery/jquery-3.7.1.min.js"></script>
<script src="assets/vendor/bootstrap/bootstrap.bundle.min.js"></script>
<script src="assets/vendor/datatables/jquery.dataTables.min.js"></script>
<script src="assets/vendor/datatables/dataTables.bootstrap5.min.js"></script>
<script src="assets/js/tema.js"></script>
<script>
    $(document).ready(function () {
        if ($('#tabela-usuarios').length) {
            $('#tabela-usuarios').DataTable({
                searching: false,
                language: {
                    url: 'assets/vendor/datatables/pt-BR.json'
                }
            });
        }
    });
</script>
</body>
</html>
