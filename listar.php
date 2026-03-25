<!doctype html>
<html lang="es">
<head>
    <title>Sistema de Gestión de Personas | Listado de Registros</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="Listado completo de personas registradas en el sistema">
    <meta name="author" content="Sistema Empresarial">
    
    <!-- Favicon -->
    <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='%234f46e5'><path d='M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 4c1.1 0 2 .9 2 2s-.9 2-2 2-2-.9-2-2 .9-2 2-2zm0 13c-2.33 0-4.31-1.46-5.11-3.5h10.22c-.8 2.04-2.78 3.5-5.11 3.5z'/></svg>">
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- DataTables CSS -->
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/responsive/2.4.1/css/responsive.bootstrap5.min.css">
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/buttons/2.3.6/css/buttons.bootstrap5.min.css">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Animate.css -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    
    <!-- SweetAlert2 -->
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            background-attachment: fixed;
        }
        
        /* Navbar Moderno */
        .navbar-modern {
            background: rgba(255, 255, 255, 0.98);
            backdrop-filter: blur(10px);
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            padding: 1rem 0;
            position: sticky;
            top: 0;
            z-index: 1000;
        }
        
        .navbar-brand {
            font-weight: 800;
            font-size: 1.5rem;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            text-decoration: none;
        }
        
        .nav-link-custom {
            font-weight: 500;
            color: #4a5568 !important;
            transition: all 0.3s ease;
            position: relative;
            margin: 0 0.5rem;
            text-decoration: none;
        }
        
        .nav-link-custom:hover {
            color: #667eea !important;
        }
        
        .nav-link-custom.active {
            color: #667eea !important;
        }
        
        .nav-link-custom.active::after {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 0;
            right: 0;
            height: 3px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 3px;
        }
        
        /* Hero Section */
        .hero-section {
            text-align: center;
            padding: 3rem 0 2rem 0;
            color: white;
        }
        
        .hero-section h1 {
            font-weight: 800;
            font-size: 3rem;
            margin-bottom: 1rem;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.1);
        }
        
        .hero-section p {
            font-size: 1.2rem;
            opacity: 0.95;
        }
        
        /* Card Principal */
        .main-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            margin-bottom: 2rem;
        }
        
        .card-header-custom {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 1.5rem;
            color: white;
        }
        
        .card-header-custom h3 {
            margin: 0;
            font-weight: 600;
            font-size: 1.5rem;
        }
        
        .card-header-custom p {
            margin: 0.5rem 0 0 0;
            opacity: 0.9;
            font-size: 0.9rem;
        }
        
        .card-body-custom {
            padding: 2rem;
        }
        
        /* Tabla Estilos */
        .dataTables_wrapper .dataTables_length,
        .dataTables_wrapper .dataTables_filter {
            margin-bottom: 1.5rem;
        }
        
        .dataTables_wrapper .dataTables_filter input {
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            padding: 0.5rem 1rem;
            margin-left: 0.5rem;
            font-family: 'Inter', sans-serif;
        }
        
        .dataTables_wrapper .dataTables_filter input:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }
        
        .dataTables_wrapper select {
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            padding: 0.5rem;
            font-family: 'Inter', sans-serif;
        }
        
        table.dataTable {
            border-collapse: separate;
            border-spacing: 0;
            width: 100%;
        }
        
        table.dataTable thead th {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 1rem;
            font-weight: 600;
            border: none;
        }
        
        table.dataTable tbody tr {
            transition: all 0.3s ease;
        }
        
        table.dataTable tbody tr:hover {
            background-color: #f7fafc;
            transform: scale(1.01);
        }
        
        table.dataTable tbody td {
            padding: 1rem;
            vertical-align: middle;
            border-bottom: 1px solid #e2e8f0;
        }
        
        /* Botones de acción */
        .btn-action {
            margin: 0 3px;
            padding: 0.5rem 0.75rem;
            border-radius: 10px;
            transition: all 0.3s ease;
        }
        
        .btn-action:hover {
            transform: translateY(-2px);
        }
        
        .btn-view {
            background: linear-gradient(135deg, #4299e1 0%, #3182ce 100%);
            border: none;
            color: white;
        }
        
        .btn-edit {
            background: linear-gradient(135deg, #ed8936 0%, #dd6b20 100%);
            border: none;
            color: white;
        }
        
        .btn-delete {
            background: linear-gradient(135deg, #fc8181 0%, #e53e3e 100%);
            border: none;
            color: white;
        }
        
        /* Estadísticas */
        .stats-section {
            margin-bottom: 2rem;
        }
        
        .stat-card {
            background: white;
            border-radius: 16px;
            padding: 1.5rem;
            text-align: center;
            transition: all 0.3s ease;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
            cursor: pointer;
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.1);
        }
        
        .stat-icon {
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1rem auto;
        }
        
        .stat-icon i {
            font-size: 2rem;
            color: white;
        }
        
        .stat-number {
            font-size: 2rem;
            font-weight: 800;
            color: #2d3748;
            margin-bottom: 0.5rem;
        }
        
        .stat-label {
            color: #718096;
            font-size: 0.9rem;
            font-weight: 500;
        }
        
        /* Modal Personalizado */
        .modal-modern .modal-content {
            border-radius: 20px;
            border: none;
            overflow: hidden;
        }
        
        .modal-modern .modal-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            padding: 1.5rem;
        }
        
        .modal-modern .modal-body {
            padding: 2rem;
        }
        
        .detail-item {
            padding: 1rem;
            border-bottom: 1px solid #e2e8f0;
            transition: all 0.3s ease;
        }
        
        .detail-item:hover {
            background-color: #f7fafc;
            transform: translateX(5px);
        }
        
        .detail-label {
            font-weight: 700;
            color: #4a5568;
            display: flex;
            align-items: center;
        }
        
        .detail-label i {
            margin-right: 0.75rem;
            color: #667eea;
            font-size: 1.2rem;
        }
        
        .detail-value {
            color: #2d3748;
            font-weight: 500;
        }
        
        /* Footer */
        .footer-modern {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 20px 20px 0 0;
            padding: 2rem;
            margin-top: 3rem;
            text-align: center;
        }
        
        /* Badges */
        .badge-custom {
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-weight: 500;
            font-size: 0.8rem;
        }
        
        /* Animaciones */
        @keyframes slideInDown {
            from {
                transform: translateY(-100%);
                opacity: 0;
            }
            to {
                transform: translateY(0);
                opacity: 1;
            }
        }
        
        @keyframes pulse {
            0%, 100% {
                transform: scale(1);
            }
            50% {
                transform: scale(1.05);
            }
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .hero-section h1 {
                font-size: 2rem;
            }
            
            .hero-section p {
                font-size: 1rem;
            }
            
            .card-body-custom {
                padding: 1rem;
            }
            
            .btn-action {
                padding: 0.35rem 0.5rem;
                font-size: 0.8rem;
            }
        }
        
        /* Loading Spinner */
        .loading-spinner {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.7);
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 9999;
            display: none;
        }
        
        .spinner-custom {
            width: 60px;
            height: 60px;
            border: 4px solid rgba(255, 255, 255, 0.3);
            border-top-color: #667eea;
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }
        
        @keyframes spin {
            to {
                transform: rotate(360deg);
            }
        }
        
        /* Tooltip personalizado */
        [data-tooltip] {
            position: relative;
            cursor: help;
        }
        
        [data-tooltip]:before {
            content: attr(data-tooltip);
            position: absolute;
            bottom: 100%;
            left: 50%;
            transform: translateX(-50%);
            padding: 0.5rem 1rem;
            background: #2d3748;
            color: white;
            border-radius: 8px;
            font-size: 0.8rem;
            white-space: nowrap;
            display: none;
            z-index: 1000;
        }
        
        [data-tooltip]:hover:before {
            display: block;
        }
        
        /* Scrollbar personalizada */
        ::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }
        
        ::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 10px;
        }
        
        ::-webkit-scrollbar-thumb {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 10px;
        }
        
        ::-webkit-scrollbar-thumb:hover {
            background: #764ba2;
        }
    </style>
</head>
<body>

<!-- Loading Spinner -->
<div class="loading-spinner" id="loadingSpinner">
    <div class="spinner-custom"></div>
</div>

<!-- Navbar Moderno -->
<nav class="navbar-modern">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <a class="navbar-brand" href="index.php">
                    <i class="fas fa-users"></i> GestiónPersonas
                </a>
            </div>
            <div>
                <a href="index.php" class="nav-link-custom">
                    <i class="fas fa-plus-circle"></i> Registrar
                </a>
                <a href="listar.php" class="nav-link-custom active">
                    <i class="fas fa-list"></i> Listar
                </a>
            </div>
        </div>
    </div>
</nav>

<!-- Hero Section -->
<div class="hero-section">
    <div class="container">
        <h1 class="animate__animated animate__fadeInDown">
            <i class="fas fa-table-list"></i> Listado de Personas
        </h1>
        <p class="animate__animated animate__fadeInUp">
            Gestión completa de todos los registros almacenados en el sistema
        </p>
    </div>
</div>

<div class="container">
    <?php
    // Conectar a la base de datos para obtener estadísticas
    include("conexion.php");
    $con = conexion();
    
    // Obtener estadísticas
    $stats_sql = "SELECT 
                    COUNT(*) as total,
                    COUNT(CASE WHEN EXTRACT(YEAR FROM CURRENT_TIMESTAMP) = EXTRACT(YEAR FROM CURRENT_TIMESTAMP) THEN 1 END) as registros_ano
                  FROM persona";
    $stats_result = pg_query($con, $stats_sql);
    $stats_row = pg_fetch_assoc($stats_result);
    $total_registros = $stats_row['total'];
    ?>
    
    <!-- Estadísticas en tiempo real -->
    <div class="stats-section">
        <div class="row g-4">
            <div class="col-md-3">
                <div class="stat-card animate__animated animate__fadeInUp" onclick="window.location.href='#tabla'">
                    <div class="stat-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <div class="stat-number" id="totalRegistros"><?php echo $total_registros; ?></div>
                    <div class="stat-label">Total de Personas</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card animate__animated animate__fadeInUp" style="animation-delay: 0.1s">
                    <div class="stat-icon">
                        <i class="fas fa-clock"></i>
                    </div>
                    <div class="stat-number" id="liveTime">--:--:--</div>
                    <div class="stat-label">Hora Actual</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card animate__animated animate__fadeInUp" style="animation-delay: 0.2s">
                    <div class="stat-icon">
                        <i class="fas fa-calendar-alt"></i>
                    </div>
                    <div class="stat-number" id="liveDate">--/--/----</div>
                    <div class="stat-label">Fecha Actual</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card animate__animated animate__fadeInUp" style="animation-delay: 0.3s">
                    <div class="stat-icon">
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <div class="stat-number" id="registrosMostrados">0</div>
                    <div class="stat-label">Registros Mostrados</div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Tabla Principal -->
    <div class="main-card animate__animated animate__fadeInUp" style="animation-delay: 0.4s" id="tabla">
        <div class="card-header-custom">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h3><i class="fas fa-database"></i> Registros Almacenados</h3>
                    <p>Todos los registros de personas en la base de datos</p>
                </div>
                <div>
                    <button class="btn btn-light" onclick="exportarDatos()" data-tooltip="Exportar a Excel">
                        <i class="fas fa-file-excel"></i> Exportar
                    </button>
                    <button class="btn btn-light ms-2" onclick="imprimirTabla()" data-tooltip="Imprimir lista">
                        <i class="fas fa-print"></i> Imprimir
                    </button>
                </div>
            </div>
        </div>
        <div class="card-body-custom">
            <div class="table-responsive">
                <table id="tablaPersonas" class="table table-striped table-hover" style="width:100%">
                    <thead>
                        <tr>
                            <th><i class="fas fa-hashtag"></i> ID</th>
                            <th><i class="fas fa-id-card"></i> Nro Documento</th>
                            <th><i class="fas fa-user"></i> Nombre</th>
                            <th><i class="fas fa-user-tag"></i> Apellidos</th>
                            <th><i class="fas fa-home"></i> Dirección</th>
                            <th><i class="fas fa-phone"></i> Celular</th>
                            <th><i class="fas fa-cogs"></i> Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $sql = "SELECT * FROM persona ORDER BY id DESC";
                        $result = pg_query($con, $sql);
                        
                        if(pg_num_rows($result) > 0) {
                            while($row = pg_fetch_assoc($result)) {
                                echo "<tr>";
                                echo "<td>" . $row['id'] . "</td>";
                                echo "<td>" . htmlspecialchars($row['documento']) . "</td>";
                                echo "<td>" . htmlspecialchars($row['nombre']) . "</td>";
                                echo "<td>" . htmlspecialchars($row['apellidos']) . "</td>";
                                echo "<td>" . htmlspecialchars($row['direccion']) . "</td>";
                                echo "<td>" . htmlspecialchars($row['celular']) . "</td>";
                                echo "<td class='text-center'>
                                        <button class='btn btn-action btn-view' onclick='verDetalle(" . $row['id'] . ")' data-tooltip='Ver detalles completos'>
                                            <i class='fas fa-eye'></i>
                                        </button>
                                        <button class='btn btn-action btn-edit' onclick='editarRegistro(" . $row['id'] . ")' data-tooltip='Editar registro'>
                                            <i class='fas fa-edit'></i>
                                        </button>
                                        <button class='btn btn-action btn-delete' onclick='eliminarRegistro(" . $row['id'] . ")' data-tooltip='Eliminar registro'>
                                            <i class='fas fa-trash-alt'></i>
                                        </button>
                                      </td>";
                                echo "</tr>";
                            }
                        } else {
                            echo "<tr><td colspan='7' class='text-center py-5'>
                                    <i class='fas fa-inbox fa-3x text-muted'></i>
                                    <p class='mt-2'>No hay registros en la base de datos</p>
                                  </td></tr>";
                        }
                        
                        pg_close($con);
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    
    <!-- Footer -->
    <div class="footer-modern">
        <div class="row">
            <div class="col-12">
                <i class="fas fa-database text-primary"></i>
                <p class="mb-0 mt-2">
                    <strong>Sistema de Gestión de Personas</strong><br>
                    PostgreSQL + PHP | Desarrollo Profesional
                </p>
                <small class="text-muted">
                    &copy; <?php echo date('Y'); ?> - Todos los derechos reservados
                </small>
            </div>
        </div>
    </div>
</div>

<!-- Modal para ver detalles -->
<div class="modal fade modal-modern" id="detalleModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-info-circle"></i> Detalles del Registro
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="detalleModalBody">
                <div class="text-center py-5">
                    <i class="fas fa-spinner fa-spin fa-3x text-primary"></i>
                    <p class="mt-3">Cargando información...</p>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="fas fa-times"></i> Cerrar
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Scripts -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.4.1/js/dataTables.responsive.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.4.1/js/responsive.bootstrap5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.3.6/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.3.6/js/buttons.bootstrap5.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.3.6/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.3.6/js/buttons.print.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    let table;
    
    $(document).ready(function() {
        // Inicializar DataTable con todas las funcionalidades
        table = $('#tablaPersonas').DataTable({
            language: {
                sProcessing:     "Procesando...",
                sLengthMenu:     "Mostrar _MENU_ registros",
                sZeroRecords:    "No se encontraron resultados",
                sEmptyTable:     "Ningún dato disponible en esta tabla",
                sInfo:           "Mostrando registros del _START_ al _END_ de un total de _TOTAL_ registros",
                sInfoEmpty:      "Mostrando registros del 0 al 0 de un total de 0 registros",
                sInfoFiltered:   "(filtrado de un total de _MAX_ registros)",
                sInfoPostFix:    "",
                sSearch:         "Buscar:",
                sUrl:            "",
                sInfoThousands:  ",",
                sLoadingRecords: "Cargando...",
                oPaginate: {
                    sFirst:    "Primero",
                    sLast:     "Último",
                    sNext:     "Siguiente",
                    sPrevious: "Anterior"
                },
                oAria: {
                    sSortAscending:  ": Activar para ordenar la columna de manera ascendente",
                    sSortDescending: ": Activar para ordenar la columna de manera descendente"
                }
            },
            pageLength: 10,
            order: [[0, 'desc']],
            responsive: true,
            dom: 'Bfrtip',
            buttons: [
                {
                    extend: 'excel',
                    text: '<i class="fas fa-file-excel"></i> Excel',
                    className: 'btn btn-success btn-sm',
                    title: 'Listado_Personas'
                },
                {
                    extend: 'pdf',
                    text: '<i class="fas fa-file-pdf"></i> PDF',
                    className: 'btn btn-danger btn-sm',
                    title: 'Listado_Personas'
                },
                {
                    extend: 'print',
                    text: '<i class="fas fa-print"></i> Imprimir',
                    className: 'btn btn-info btn-sm'
                }
            ],
            drawCallback: function() {
                // Actualizar contador de registros mostrados
                var info = this.api().page.info();
                $('#registrosMostrados').text(info.recordsDisplay);
            }
        });
        
        // Actualizar fecha y hora en tiempo real
        function updateDateTime() {
            const now = new Date();
            const hours = String(now.getHours()).padStart(2, '0');
            const minutes = String(now.getMinutes()).padStart(2, '0');
            const seconds = String(now.getSeconds()).padStart(2, '0');
            const timeString = `${hours}:${minutes}:${seconds}`;
            
            const day = String(now.getDate()).padStart(2, '0');
            const month = String(now.getMonth() + 1).padStart(2, '0');
            const year = now.getFullYear();
            const dateString = `${day}/${month}/${year}`;
            
            document.getElementById('liveTime').textContent = timeString;
            document.getElementById('liveDate').textContent = dateString;
        }
        
        updateDateTime();
        setInterval(updateDateTime, 1000);
        
        // Animación para las cards
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };
        
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if(entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                }
            });
        }, observerOptions);
        
        document.querySelectorAll('.stat-card, .main-card').forEach(el => {
            el.style.opacity = '0';
            el.style.transform = 'translateY(20px)';
            el.style.transition = 'all 0.6s ease';
            observer.observe(el);
        });
    });
    
    // Función para ver detalles con AJAX
    function verDetalle(id) {
        const modal = new bootstrap.Modal(document.getElementById('detalleModal'));
        modal.show();
        
        $.ajax({
            url: 'detalle.php',
            type: 'GET',
            data: { id: id },
            success: function(response) {
                $('#detalleModalBody').html(response);
            },
            error: function() {
                $('#detalleModalBody').html(`
                    <div class="alert alert-danger">
                        <i class="fas fa-exclamation-triangle"></i>
                        Error al cargar los detalles. Por favor, intente nuevamente.
                    </div>
                `);
            }
        });
    }
    
    // Función para editar registro
    function editarRegistro(id) {
        Swal.fire({
            title: '¿Editar registro?',
            text: "Podrás modificar todos los datos del registro",
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#ed8936',
            cancelButtonColor: '#718096',
            confirmButtonText: '<i class="fas fa-edit"></i> Sí, editar',
            cancelButtonText: '<i class="fas fa-times"></i> Cancelar'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = 'editar.php?id=' + id;
            }
        });
    }
    
    // Función para eliminar registro con confirmación mejorada
    function eliminarRegistro(id) {
        Swal.fire({
            title: '¿Eliminar registro?',
            text: "Esta acción no se puede deshacer. El registro será eliminado permanentemente.",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#e53e3e',
            cancelButtonColor: '#718096',
            confirmButtonText: '<i class="fas fa-trash-alt"></i> Sí, eliminar',
            cancelButtonText: '<i class="fas fa-times"></i> Cancelar',
            reverseButtons: true
        }).then((result) => {
            if (result.isConfirmed) {
                // Mostrar loading
                Swal.fire({
                    title: 'Eliminando...',
                    text: 'Por favor espere',
                    icon: 'info',
                    allowOutsideClick: false,
                    showConfirmButton: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });
                
                // Redirigir para eliminar
                window.location.href = 'eliminar.php?id=' + id;
            }
        });
    }
    
    // Función para exportar datos
    function exportarDatos() {
        table.button('.buttons-excel').trigger();
        Swal.fire({
            title: 'Exportando...',
            text: 'El archivo se está generando',
            icon: 'success',
            timer: 2000,
            showConfirmButton: false
        });
    }
    
    // Función para imprimir tabla
    function imprimirTabla() {
        table.button('.buttons-print').trigger();
    }
    
    // Mostrar mensajes de éxito/error desde URL
    const urlParams = new URLSearchParams(window.location.search);
    const mensaje = urlParams.get('mensaje');
    
    if(mensaje === 'actualizado') {
        Swal.fire({
            title: '¡Actualizado!',
            text: 'El registro se ha actualizado correctamente',
            icon: 'success',
            timer: 3000,
            showConfirmButton: false,
            toast: true,
            position: 'top-end'
        });
        // Limpiar URL
        window.history.replaceState({}, document.title, window.location.pathname);
    } else if(mensaje === 'eliminado') {
        Swal.fire({
            title: '¡Eliminado!',
            text: 'El registro se ha eliminado correctamente',
            icon: 'success',
            timer: 3000,
            showConfirmButton: false,
            toast: true,
            position: 'top-end'
        });
        window.history.replaceState({}, document.title, window.location.pathname);
    } else if(mensaje === 'no_encontrado') {
        Swal.fire({
            title: 'No encontrado',
            text: 'El registro que busca no existe',
            icon: 'error',
            timer: 3000,
            showConfirmButton: false
        });
        window.history.replaceState({}, document.title, window.location.pathname);
    }
</script>

</body>
</html>