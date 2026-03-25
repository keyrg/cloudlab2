<!doctype html>
<html lang="es">
<head>
    <title>Sistema de Gestión de Personas | Dashboard</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="Sistema de gestión de personas con PostgreSQL">
    <meta name="author" content="Sistema Empresarial">
    
    <!-- Favicon -->
    <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='%234f46e5'><path d='M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 4c1.1 0 2 .9 2 2s-.9 2-2 2-2-.9-2-2 .9-2 2-2zm0 13c-2.33 0-4.31-1.46-5.11-3.5h10.22c-.8 2.04-2.78 3.5-5.11 3.5z'/></svg>">
    
    <!-- Bootstrap 5 CSS (más moderno) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Animate.css -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    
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
        }
        
        .navbar-brand {
            font-weight: 800;
            font-size: 1.5rem;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .nav-link-custom {
            font-weight: 500;
            color: #4a5568 !important;
            transition: all 0.3s ease;
            position: relative;
            margin: 0 0.5rem;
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
        
        /* Card Formulario */
        .form-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            margin-bottom: 2rem;
        }
        
        .form-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.15);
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
        
        .form-body {
            padding: 2rem;
        }
        
        .form-group-modern {
            margin-bottom: 1.5rem;
        }
        
        .form-group-modern label {
            font-weight: 600;
            color: #2d3748;
            margin-bottom: 0.5rem;
            display: block;
            font-size: 0.9rem;
        }
        
        .form-group-modern label i {
            margin-right: 0.5rem;
            color: #667eea;
        }
        
        .form-control-modern {
            width: 100%;
            padding: 0.75rem 1rem;
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            font-size: 1rem;
            transition: all 0.3s ease;
            font-family: 'Inter', sans-serif;
        }
        
        .form-control-modern:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }
        
        .btn-primary-modern {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            padding: 0.875rem 2rem;
            border-radius: 12px;
            font-weight: 600;
            font-size: 1rem;
            color: white;
            transition: all 0.3s ease;
            width: 100%;
        }
        
        .btn-primary-modern:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(102, 126, 234, 0.3);
        }
        
        .btn-primary-modern:active {
            transform: translateY(0);
        }
        
        /* Alertas Personalizadas */
        .alert-custom {
            border-radius: 12px;
            padding: 1rem 1.5rem;
            margin-bottom: 1.5rem;
            border: none;
            animation: slideInDown 0.5s ease;
        }
        
        .alert-success-custom {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            color: white;
        }
        
        .alert-error-custom {
            background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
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
        
        /* Footer */
        .footer-modern {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 20px 20px 0 0;
            padding: 2rem;
            margin-top: 3rem;
            text-align: center;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .hero-section h1 {
                font-size: 2rem;
            }
            
            .hero-section p {
                font-size: 1rem;
            }
            
            .form-body {
                padding: 1.5rem;
            }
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
        
        /* Spinner */
        .spinner-border-sm {
            width: 1rem;
            height: 1rem;
            border-width: 0.2em;
        }
    </style>
</head>
<body>

<?php
// Conectar a la base de datos para obtener estadísticas
include("conexion.php");
$con = conexion();
$stats_sql = "SELECT COUNT(*) as total FROM persona";
$stats_result = pg_query($con, $stats_sql);
$stats_row = pg_fetch_assoc($stats_result);
$total_registros = $stats_row['total'];
pg_close($con);
?>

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
                <a href="index.php" class="nav-link-custom active">
                    <i class="fas fa-plus-circle"></i> Registrar
                </a>
                <a href="listar.php" class="nav-link-custom">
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
            <i class="fas fa-user-plus"></i> Registrar Nueva Persona
        </h1>
        <p class="animate__animated animate__fadeInUp">
            Complete el formulario para agregar un nuevo registro al sistema
        </p>
    </div>
</div>

<div class="container">
    <!-- Mensajes de éxito/error -->
    <?php if(isset($_GET['success'])): ?>
        <?php if($_GET['success'] == 'registrado'): ?>
            <div class="alert-custom alert-success-custom animate__animated animate__fadeInDown">
                <div class="d-flex align-items-center">
                    <i class="fas fa-check-circle fa-2x me-3"></i>
                    <div>
                        <strong>¡Éxito!</strong> El registro se ha guardado correctamente en la base de datos.
                    </div>
                </div>
            </div>
        <?php endif; ?>
    <?php endif; ?>
    
    <?php if(isset($_GET['error'])): ?>
        <?php if($_GET['error'] == 'campos_vacios'): ?>
            <div class="alert-custom alert-error-custom animate__animated animate__fadeInDown">
                <div class="d-flex align-items-center">
                    <i class="fas fa-exclamation-triangle fa-2x me-3"></i>
                    <div>
                        <strong>Error de validación</strong> Todos los campos son obligatorios.
                    </div>
                </div>
            </div>
        <?php elseif($_GET['error'] == 'doc_invalido'): ?>
            <div class="alert-custom alert-error-custom animate__animated animate__fadeInDown">
                <div class="d-flex align-items-center">
                    <i class="fas fa-id-card fa-2x me-3"></i>
                    <div>
                        <strong>Error de validación</strong> El documento debe ser numérico y tener 8 dígitos.
                    </div>
                </div>
            </div>
        <?php elseif($_GET['error'] == 'cel_invalido'): ?>
            <div class="alert-custom alert-error-custom animate__animated animate__fadeInDown">
                <div class="d-flex align-items-center">
                    <i class="fas fa-phone fa-2x me-3"></i>
                    <div>
                        <strong>Error de validación</strong> El celular debe ser numérico y tener al menos 9 dígitos.
                    </div>
                </div>
            </div>
        <?php elseif($_GET['error'] == 'doc_existe'): ?>
            <div class="alert-custom alert-error-custom animate__animated animate__fadeInDown">
                <div class="d-flex align-items-center">
                    <i class="fas fa-exclamation-circle fa-2x me-3"></i>
                    <div>
                        <strong>Error de duplicidad</strong> El número de documento ya está registrado en el sistema.
                    </div>
                </div>
            </div>
        <?php elseif($_GET['error'] == 'db_error'): ?>
            <div class="alert-custom alert-error-custom animate__animated animate__fadeInDown">
                <div class="d-flex align-items-center">
                    <i class="fas fa-database fa-2x me-3"></i>
                    <div>
                        <strong>Error de base de datos</strong> Ocurrió un problema al guardar el registro. Intente nuevamente.
                    </div>
                </div>
            </div>
        <?php endif; ?>
    <?php endif; ?>
    
    <!-- Estadísticas -->
    <div class="stats-section">
        <div class="row g-4">
            <div class="col-md-4">
                <div class="stat-card animate__animated animate__fadeInUp">
                    <div class="stat-icon">
                        <i class="fas fa-database"></i>
                    </div>
                    <div class="stat-number"><?php echo $total_registros; ?></div>
                    <div class="stat-label">Total de Personas Registradas</div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stat-card animate__animated animate__fadeInUp" style="animation-delay: 0.1s">
                    <div class="stat-icon">
                        <i class="fas fa-clock"></i>
                    </div>
                    <div class="stat-number" id="liveTime">--:--:--</div>
                    <div class="stat-label">Hora Actual</div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stat-card animate__animated animate__fadeInUp" style="animation-delay: 0.2s">
                    <div class="stat-icon">
                        <i class="fas fa-calendar-alt"></i>
                    </div>
                    <div class="stat-number" id="liveDate">--/--/----</div>
                    <div class="stat-label">Fecha Actual</div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Formulario Principal -->
    <div class="form-card animate__animated animate__fadeInUp" style="animation-delay: 0.3s">
        <div class="card-header-custom">
            <h3><i class="fas fa-pen-alt"></i> Formulario de Registro</h3>
            <p>Ingrese los datos personales del nuevo usuario</p>
        </div>
        <div class="form-body">
            <form autocomplete="off" action="index-post.php" method="post" id="registroForm">
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group-modern">
                            <label data-tooltip="Número de documento de identidad (8 dígitos)">
                                <i class="fas fa-id-card"></i> Nro Documento *
                            </label>
                            <input type="text" name="doc" maxlength="8" class="form-control-modern" 
                                   placeholder="Ej: 12345678" required pattern="\d{8}" 
                                   title="Debe ser un número de 8 dígitos" id="docInput">
                            <small class="text-muted" id="docFeedback"></small>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group-modern">
                            <label data-tooltip="Nombre completo">
                                <i class="fas fa-user"></i> Nombre *
                            </label>
                            <input type="text" name="nom" class="form-control-modern" 
                                   placeholder="Ej: Juan" required id="nomInput">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group-modern">
                            <label data-tooltip="Apellidos completos">
                                <i class="fas fa-user-tag"></i> Apellidos *
                            </label>
                            <input type="text" name="ape" class="form-control-modern" 
                                   placeholder="Ej: Pérez García" required id="apeInput">
                        </div>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group-modern">
                            <label data-tooltip="Dirección de residencia">
                                <i class="fas fa-home"></i> Dirección *
                            </label>
                            <input type="text" name="dir" class="form-control-modern" 
                                   placeholder="Ej: Av. Principal 123" required id="dirInput">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group-modern">
                            <label data-tooltip="Número de teléfono celular (9 dígitos)">
                                <i class="fas fa-phone"></i> Celular *
                            </label>
                            <input type="tel" name="cel" class="form-control-modern" 
                                   placeholder="Ej: 987654321" required pattern="\d{9,}" 
                                   title="Debe ser un número de al menos 9 dígitos" id="celInput">
                            <small class="text-muted" id="celFeedback"></small>
                        </div>
                    </div>
                </div>
                
                <div class="form-group-modern">
                    <button type="submit" class="btn-primary-modern" id="submitBtn">
                        <i class="fas fa-save"></i> Registrar Persona
                    </button>
                </div>
                
                <div class="text-center mt-3">
                    <small class="text-muted">
                        <i class="fas fa-shield-alt"></i> Los datos serán almacenados de forma segura
                    </small>
                </div>
            </form>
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

<!-- Scripts -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
    // Actualizar fecha y hora en tiempo real
    function updateDateTime() {
        const now = new Date();
        
        // Formato de hora
        const hours = String(now.getHours()).padStart(2, '0');
        const minutes = String(now.getMinutes()).padStart(2, '0');
        const seconds = String(now.getSeconds()).padStart(2, '0');
        const timeString = `${hours}:${minutes}:${seconds}`;
        
        // Formato de fecha
        const day = String(now.getDate()).padStart(2, '0');
        const month = String(now.getMonth() + 1).padStart(2, '0');
        const year = now.getFullYear();
        const dateString = `${day}/${month}/${year}`;
        
        document.getElementById('liveTime').textContent = timeString;
        document.getElementById('liveDate').textContent = dateString;
    }
    
    // Actualizar cada segundo
    updateDateTime();
    setInterval(updateDateTime, 1000);
    
    // Validación en tiempo real del documento
    document.getElementById('docInput').addEventListener('input', function(e) {
        const doc = e.target.value;
        const feedback = document.getElementById('docFeedback');
        
        if(doc.length === 8 && /^\d+$/.test(doc)) {
            feedback.innerHTML = '<i class="fas fa-check-circle text-success"></i> Documento válido';
            feedback.style.color = '#10b981';
        } else if(doc.length > 0) {
            if(doc.length !== 8) {
                feedback.innerHTML = '<i class="fas fa-exclamation-circle text-warning"></i> El documento debe tener 8 dígitos';
                feedback.style.color = '#f59e0b';
            } else if(!/^\d+$/.test(doc)) {
                feedback.innerHTML = '<i class="fas fa-exclamation-circle text-warning"></i> Solo números permitidos';
                feedback.style.color = '#f59e0b';
            }
        } else {
            feedback.innerHTML = '';
        }
    });
    
    // Validación en tiempo real del celular
    document.getElementById('celInput').addEventListener('input', function(e) {
        const cel = e.target.value;
        const feedback = document.getElementById('celFeedback');
        
        if(cel.length >= 9 && /^\d+$/.test(cel)) {
            feedback.innerHTML = '<i class="fas fa-check-circle text-success"></i> Celular válido';
            feedback.style.color = '#10b981';
        } else if(cel.length > 0) {
            if(cel.length < 9) {
                feedback.innerHTML = '<i class="fas fa-exclamation-circle text-warning"></i> El celular debe tener al menos 9 dígitos';
                feedback.style.color = '#f59e0b';
            } else if(!/^\d+$/.test(cel)) {
                feedback.innerHTML = '<i class="fas fa-exclamation-circle text-warning"></i> Solo números permitidos';
                feedback.style.color = '#f59e0b';
            }
        } else {
            feedback.innerHTML = '';
        }
    });
    
    // Prevenir envío duplicado
    document.getElementById('registroForm').addEventListener('submit', function(e) {
        const submitBtn = document.getElementById('submitBtn');
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Registrando...';
        
        // Habilitar nuevamente después de 3 segundos por si hay error
        setTimeout(() => {
            if(submitBtn.disabled) {
                submitBtn.disabled = false;
                submitBtn.innerHTML = '<i class="fas fa-save"></i> Registrar Persona';
            }
        }, 3000);
    });
    
    // Efecto de fade out para alertas después de 5 segundos
    setTimeout(() => {
        const alerts = document.querySelectorAll('.alert-custom');
        alerts.forEach(alert => {
            alert.style.transition = 'opacity 0.5s ease';
            alert.style.opacity = '0';
            setTimeout(() => {
                if(alert.parentNode) alert.remove();
            }, 500);
        });
    }, 5000);
    
    // Animación de entrada para las cards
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
    
    document.querySelectorAll('.stat-card, .form-card').forEach(el => {
        el.style.opacity = '0';
        el.style.transform = 'translateY(20px)';
        el.style.transition = 'all 0.6s ease';
        observer.observe(el);
    });
</script>

</body>
</html>