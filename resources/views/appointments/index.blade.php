<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MediTurnos - Sistema de Gestión de Turnos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #4361ee;
            --primary-dark: #3a56d4;
            --secondary: #4895ef;
            --accent: #f72585;
            --success: #4cc9f0;
            --light-bg: #f8f9fa;
            --sidebar-bg: #2b2d42;
            --text-dark: #2b2d42;
            --text-light: #8d99ae;
            --text-white: #edf2f4;
            --card-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            --transition: all 0.3s ease;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }
        
        body {
            background-color: #f5f7fb;
            color: var(--text-dark);
            min-height: 100vh;
            display: flex;
        }
        
        /* Layout Principal */
        .app-container {
            display: flex;
            width: 100%;
            min-height: 100vh;
        }
        
        /* Sidebar */
        .sidebar {
            width: 280px;
            background: var(--sidebar-bg);
            color: var(--text-white);
            padding: 25px 0;
            display: flex;
            flex-direction: column;
            box-shadow: var(--card-shadow);
            z-index: 10;
        }
        
        .logo {
            padding: 0 25px 20px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            margin-bottom: 20px;
        }
        
        .logo h1 {
            font-size: 1.5rem;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .logo i {
            color: var(--success);
            font-size: 1.8rem;
        }
        
        .user-info {
            padding: 0 25px 25px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            margin-bottom: 20px;
        }
        
        .user-profile {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 20px;
        }
        
        .user-avatar {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            font-size: 1.2rem;
        }
        
        .user-details h3 {
            font-size: 1rem;
            margin-bottom: 4px;
        }
        
        .user-details p {
            font-size: 0.85rem;
            color: var(--text-light);
        }
        
        .nav-menu {
            flex-grow: 1;
            padding: 0 15px;
        }
        
        .nav-item {
            margin-bottom: 8px;
        }
        
        .nav-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 15px;
            color: var(--text-white);
            border-radius: 8px;
            transition: var(--transition);
            text-decoration: none;
        }
        
        .nav-link:hover, 
        .nav-link.active {
            background: rgba(255, 255, 255, 0.1);
            color: white;
        }
        
        .nav-link i {
            font-size: 1.2rem;
            width: 24px;
        }
        
        /* Contenido Principal */
        .main-content {
            flex-grow: 1;
            padding: 30px;
            overflow-y: auto;
        }
        
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }
        
        .page-title {
            font-size: 1.8rem;
            font-weight: 600;
            color: var(--text-dark);
        }
        
        .date-display {
            color: var(--text-light);
            font-size: 0.9rem;
        }
        
        /* Tarjetas de Estadísticas */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .stat-card {
            background: white;
            border-radius: 12px;
            padding: 20px;
            box-shadow: var(--card-shadow);
            transition: var(--transition);
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
        }
        
        .stat-icon {
            width: 50px;
            height: 50px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 15px;
            font-size: 1.5rem;
        }
        
        .bg-primary-light {
            background: rgba(67, 97, 238, 0.1);
            color: var(--primary);
        }
        
        .bg-success-light {
            background: rgba(76, 201, 240, 0.1);
            color: var(--success);
        }
        
        .bg-warning-light {
            background: rgba(247, 37, 133, 0.1);
            color: var(--accent);
        }
        
        .stat-title {
            font-size: 0.9rem;
            color: var(--text-light);
            margin-bottom: 5px;
        }
        
        .stat-value {
            font-size: 1.8rem;
            font-weight: 600;
            color: var(--text-dark);
        }
        
        /* Secciones de Contenido */
        .content-section {
            background: white;
            border-radius: 12px;
            padding: 25px;
            box-shadow: var(--card-shadow);
            margin-bottom: 30px;
        }
        
        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }
        
        .section-title {
            font-size: 1.3rem;
            font-weight: 600;
            color: var(--text-dark);
        }
        
        /* Formulario de Reserva */
        .booking-form .row {
            margin-bottom: 15px;
        }
        
        .form-label {
            font-weight: 500;
            color: var(--text-dark);
            margin-bottom: 8px;
        }
        
        .form-control, .form-select {
            padding: 12px 15px;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            transition: var(--transition);
        }
        
        .form-control:focus, .form-select:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(67, 97, 238, 0.2);
        }
        
        .btn-primary {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            border: none;
            padding: 12px 25px;
            border-radius: 8px;
            font-weight: 500;
            transition: var(--transition);
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(67, 97, 238, 0.3);
        }
        
        /* Lista de Turnos */
        .appointment-list {
            margin-top: 20px;
        }
        
        .appointment-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px;
            border-radius: 10px;
            background: var(--light-bg);
            margin-bottom: 15px;
            transition: var(--transition);
        }
        
        .appointment-item:hover {
            background: #eef2f8;
        }
        
        .appointment-info {
            flex-grow: 1;
        }
        
        .appointment-title {
            font-weight: 600;
            margin-bottom: 5px;
            color: var(--text-dark);
        }
        
        .appointment-details {
            display: flex;
            gap: 20px;
            color: var(--text-light);
            font-size: 0.9rem;
        }
        
        .appointment-detail {
            display: flex;
            align-items: center;
            gap: 5px;
        }
        
        .appointment-actions {
            display: flex;
            gap: 10px;
        }
        
        .status-badge {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 500;
        }
        
        .status-active {
            background: rgba(76, 201, 240, 0.15);
            color: var(--success);
        }
        
        .btn-cancel {
            background: var(--accent);
            color: white;
            border: none;
            padding: 8px 16px;
            border-radius: 6px;
            font-size: 0.9rem;
            font-weight: 500;
            transition: var(--transition);
            display: flex;
            align-items: center;
            gap: 5px;
        }
        
        .btn-cancel:hover {
            background: #e5127a;
            transform: translateY(-2px);
        }
        
        /* Responsive */
        @media (max-width: 992px) {
            .app-container {
                flex-direction: column;
            }
            
            .sidebar {
                width: 100%;
                height: auto;
            }
            
            .nav-menu {
                display: flex;
                overflow-x: auto;
                padding-bottom: 10px;
            }
            
            .nav-item {
                flex-shrink: 0;
                margin-bottom: 0;
                margin-right: 10px;
            }
        }
        
        /* Animaciones */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .fade-in {
            animation: fadeIn 0.5s ease forwards;
        }
        
        .fade-out {
            animation: fadeOut 0.5s forwards;
        }
        
        @keyframes fadeOut {
            from { opacity: 1; transform: translateX(0); }
            to { opacity: 0; transform: translateX(100px); height: 0; padding: 0; margin: 0; }
        }
    </style>
</head>
<body>
    <div class="app-container">
        <!-- Sidebar -->
        <aside class="sidebar">
            <div class="logo">
                <h1><i class="bi bi-calendar2-check"></i> MediTurnos</h1>
            </div>
            
            <div class="user-info">
                <div class="user-profile">
                    <div class="user-avatar">JM</div>
                    <div class="user-details">
                        <h3>joaquin matias sosa bustos</h3>
                        <p>jaquin804@gmail.com</p>
                    </div>
                </div>
            </div>
            
            <div class="nav-menu">
                <div class="nav-item">
                    <a href="#" class="nav-link active">
                        <i class="bi bi-house"></i>
                        <span>Dashboard</span>
                    </a>
                </div>
                <div class="nav-item">
                    <a href="#" class="nav-link">
                        <i class="bi bi-calendar-plus"></i>
                        <span>Reservar Turno</span>
                    </a>
                </div>
                <div class="nav-item">
                    <a href="#" class="nav-link">
                        <i class="bi bi-list-check"></i>
                        <span>Mis Turnos</span>
                    </a>
                </div>
                <div class="nav-item">
                    <a href="#" class="nav-link">
                        <i class="bi bi-heart-pulse"></i>
                        <span>Doctores</span>
                    </a>
                </div>
                <div class="nav-item">
                    <a href="#" class="nav-link">
                        <i class="bi bi-person"></i>
                        <span>Perfil</span>
                    </a>
                </div>
                <div class="nav-item">
                    <a href="#" class="nav-link">
                        <i class="bi bi-box-arrow-right"></i>
                        <span>Cerrar Sesión</span>
                    </a>
                </div>
            </div>
        </aside>

        <!-- Contenido Principal -->
        <main class="main-content">
            <!-- Header -->
            <div class="header">
                <h1 class="page-title">Dashboard</h1>
                <div class="date-display" id="current-date">15 de Septiembre, 2025</div>
            </div>
            
            <!-- Estadísticas -->
            <div class="stats-grid">
                <div class="stat-card fade-in">
                    <div class="stat-icon bg-primary-light">
                        <i class="bi bi-calendar-check"></i>
                    </div>
                    <div class="stat-title">Turnos Activos</div>
                    <div class="stat-value">2</div>
                </div>
                
                <div class="stat-card fade-in">
                    <div class="stat-icon bg-success-light">
                        <i class="bi bi-clock-history"></i>
                    </div>
                    <div class="stat-title">Próximo Turno</div>
                    <div class="stat-value">16 Sept</div>
                </div>
                
                <div class="stat-card fade-in">
                    <div class="stat-icon bg-warning-light">
                        <i class="bi bi-person"></i>
                    </div>
                    <div class="stat-title">Doctores Disponibles</div>
                    <div class="stat-value">8</div>
                </div>
            </div>
            
            <!-- Formulario de Reserva -->
            <div class="content-section fade-in">
                <div class="section-header">
                    <h2 class="section-title">Reservar un nuevo turno</h2>
                </div>
                
                <form class="booking-form">
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label for="patient" class="form-label">Paciente</label>
                            <input type="text" class="form-control" id="patient" placeholder="Nombre completo del paciente" value="Joaquin Matias Sosa Bustos">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="doctor" class="form-label">Doctor</label>
                            <select class="form-select" id="doctor">
                                <option selected disabled>Seleccione un doctor</option>
                                <option value="1" selected>Dra. Ana Rodríguez - Cardiología</option>
                                <option value="2">Dr. Pedro Martinez - Pediatría</option>
                                <option value="3">Dr. Carlos López - Dermatología</option>
                                <option value="4">Dra. María González - Ginecología</option>
                                <option value="5">Dr. Javier Ruiz - Traumatología</option>
                            </select>
                        </div>
                        <div class="col-md-2 mb-3">
                            <label for="date" class="form-label">Fecha</label>
                            <input type="date" class="form-control" id="date" required>
                        </div>
                        <div class="col-md-2 mb-3">
                            <label for="time" class="form-label">Hora</label>
                            <input type="time" class="form-control" id="time" required>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-12 text-end">
                            <button type="button" class="btn btn-primary" onclick="scheduleAppointment()">
                                <i class="bi bi-calendar-plus"></i> Reservar Turno
                            </button>
                        </div>
                    </div>
                </form>
            </div>
            
            <!-- Lista de Turnos -->
            <div class="content-section fade-in">
                <div class="section-header">
                    <h2 class="section-title">Mis turnos reservados</h2>
                </div>
                
                <div class="appointment-list">
                    <div class="appointment-item">
                        <div class="appointment-info">
                            <div class="appointment-title">Dra. Ana Rodríguez - Cardiología</div>
                            <div class="appointment-details">
                                <div class="appointment-detail">
                                    <i class="bi bi-person"></i>
                                    <span>Joaquin Matias Sosa Bustos</span>
                                </div>
                                <div class="appointment-detail">
                                    <i class="bi bi-calendar"></i>
                                    <span>2025-09-16</span>
                                </div>
                                <div class="appointment-detail">
                                    <i class="bi bi-clock"></i>
                                    <span>20:30:00</span>
                                </div>
                            </div>
                        </div>
                        <div class="appointment-actions">
                            <span class="status-badge status-active">Activo</span>
                            <button class="btn-cancel" onclick="cancelAppointment(this)">
                                <i class="bi bi-x-circle"></i> Cancelar
                            </button>
                        </div>
                    </div>
                    
                    <div class="appointment-item">
                        <div class="appointment-info">
                            <div class="appointment-title">Dr. Pedro Martinez - Pediatría</div>
                            <div class="appointment-details">
                                <div class="appointment-detail">
                                    <i class="bi bi-person"></i>
                                    <span>Joaquin Matias Sosa Bustos</span>
                                </div>
                                <div class="appointment-detail">
                                    <i class="bi bi-calendar"></i>
                                    <span>2025-09-09</span>
                                </div>
                                <div class="appointment-detail">
                                    <i class="bi bi-clock"></i>
                                    <span>20:40:00</span>
                                </div>
                            </div>
                        </div>
                        <div class="appointment-actions">
                            <span class="status-badge status-active">Activo</span>
                            <button class="btn-cancel" onclick="cancelAppointment(this)">
                                <i class="bi bi-x-circle"></i> Cancelar
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Establecer fecha actual
        document.addEventListener('DOMContentLoaded', function() {
            const today = new Date();
            const options = { day: 'numeric', month: 'long', year: 'numeric' };
            document.getElementById('current-date').textContent = today.toLocaleDateString('es-ES', options);
            
            // Establecer fecha mínima como hoy en el formulario
            const todayISO = today.toISOString().split('T')[0];
            document.getElementById('date').min = todayISO;
        });
        
        // Función para cancelar turno
        function cancelAppointment(button) {
            if (!confirm('¿Estás seguro de que deseas cancelar este turno?')) {
                return;
            }
            
            const appointmentItem = button.closest('.appointment-item');
            
            // Añadir animación de desvanecimiento
            appointmentItem.classList.add('fade-out');
            
            // Simular envío al servidor
            setTimeout(() => {
                // Eliminar el elemento después de la animación
                appointmentItem.remove();
                
                // Mostrar notificación de éxito
                alert('Turno cancelado exitosamente');
                
                // Actualizar estadísticas
                updateStats();
            }, 500);
        }
        
        // Función para agendar nuevo turno
        function scheduleAppointment() {
            const patientInput = document.getElementById('patient');
            const doctorSelect = document.getElementById('doctor');
            const dateInput = document.getElementById('date');
            const timeInput = document.getElementById('time');
            
            if (!patientInput.value || !doctorSelect.value || !dateInput.value || !timeInput.value) {
                alert('Por favor, complete todos los campos');
                return;
            }
            
            // Obtener texto del doctor seleccionado
            const doctorText = doctorSelect.options[doctorSelect.selectedIndex].text;
            
            // Simular envío al servidor
            alert(`Turno agendado con éxito para ${patientInput.value} con ${doctorText} para el ${dateInput.value} a las ${timeInput.value}`);
            
            // Aquí normalmente se enviarían los datos al servidor
            // Por ahora, recargamos la página para simular el efecto
            setTimeout(() => {
                location.reload();
            }, 1500);
        }
        
        // Función para actualizar estadísticas (simulada)
        function updateStats() {
            // En una aplicación real, esto se conectaría con el backend
            const activeAppointments = document.querySelectorAll('.appointment-item').length;
            document.querySelector('.stat-value:first-child').textContent = activeAppointments;
            
            if (activeAppointments === 0) {
                document.querySelectorAll('.stat-value')[1].textContent = 'Ninguno';
            }
        }
    </script>
</body>
</html>