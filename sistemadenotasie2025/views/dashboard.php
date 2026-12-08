<?php

if(isset($_POST["salir"])){
    $salir = new Sesion();
    $salir->_cerrarSesion();
    $_SESSION["inicio_sesion"]=false;
    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Creativo 1 - Neo-Minimalista Glassmorphism</title>
    <link rel="stylesheet" href="./css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

</head>
<body>
    <style>
        /* Dashboard Creativo 1: Neo-Minimalista con Glassmorphism */

/* Variables CSS */
:root {
    --bg-main: linear-gradient(135deg, #A4C6FF 0%, #E0BBE4 100%);
    --glass-bg: rgba(255, 255, 255, 0.15);
    --glass-border: rgba(255, 255, 255, 0.3);
    --text-light: #F0F2F5;
    --text-dark: #333C4E;
    --accent-blue: #00BFFF;
    --accent-purple: #B620E0;
    --card-bg: #FFFFFF; 
    --shadow-soft: rgba(0, 0, 0, 0.1);

    --font-primary: 'Inter', sans-serif;
    --sidebar-width: 240px;
}

/* Base & Reset */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

html, body {
    height: 100%;
    width: 100%;
    overflow-x: hidden;
}

body {
    font-family: var(--font-primary);
    background: var(--bg-main);
    color: var(--text-dark);
    line-height: 1.6;
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 100vh;
}

a {
    text-decoration: none;
    color: inherit;
}

ul {
    list-style: none;
}

/* Dashboard Wrapper */
.dashboard-wrapper {
    display: flex;
    width: 95vw; /* Ocupa la mayor parte del ancho */
    max-width: 1600px; /* Ancho máximo para pantallas grandes */
    height: 90vh; /* Ocupa la mayor parte de la altura */
    max-height: 1000px;
    background: rgba(255, 255, 255, 0.2); /* Fondo principal semi-transparente */
    border-radius: 20px;
    backdrop-filter: blur(10px); /* Efecto Glassmorphism */
    border: 1px solid rgba(255, 255, 255, 0.4);
    box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.37);
    overflow: hidden; /* Importante para el scroll interno */
    position: relative; /* Para el sidebar flotante */
}

/* Sidebar Glassmorphism */
.sidebar-glass {
    width: var(--sidebar-width);
    flex-shrink: 0; 
    background: var(--glass-bg);
    backdrop-filter: blur(12px);
    border-right: 1px solid var(--glass-border);
    padding: 30px 20px;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    transition: width 0.3s ease-in-out;
    position: relative;
    z-index: 10;
}

.logo-area {
    display: flex;
    align-items: center;
    margin-bottom: 40px;
    color: var(--text-light);
    font-weight: 700;
    font-size: 1.8rem;
    padding-left: 10px;
}
.logo-area .logo-icon {
    font-size: 2.2rem;
    margin-right: 10px;
    color: var(--accent-blue);
    text-shadow: 0 0 5px rgba(0,0,0,0.2);
}
.logo-area .logo-text {
    opacity: 1;
    transition: opacity 0.3s ease-in-out;
}
/* Ocultar texto del logo cuando el sidebar se colapsa (para móvil) */
.sidebar-glass.collapsed .logo-text {
    opacity: 0;
}

.main-nav ul {
    display: flex;
    flex-direction: column;
    gap: 15px;
}

.nav-item {
    display: flex;
    align-items: center;
    padding: 12px 15px;
    border-radius: 10px;
    color: var(--text-light);
    font-weight: 500;
    transition: background-color 0.3s ease, color 0.3s ease;
    text-shadow: 0 1px 2px rgba(0,0,0,0.1);
}
.nav-item i {
    margin-right: 15px;
    font-size: 1.2rem;
    color: var(--accent-blue);
    transition: color 0.3s ease;
}
.nav-item span {
    opacity: 1;
    transition: opacity 0.3s ease-in-out;
}
/* Ocultar texto del nav-item cuando el sidebar se colapsa (para móvil) */
.sidebar-glass.collapsed .nav-item span {
    opacity: 0;
}


.nav-item:hover {
    background-color: rgba(255, 255, 255, 0.3);
    color: #fff;
}
.nav-item.active {
    background: linear-gradient(90deg, var(--accent-blue) 0%, var(--accent-purple) 100%);
    color: #fff;
    box-shadow: 0 4px 10px rgba(0,0,0,0.2);
}
.nav-item.active i {
    color: #fff;
}

.user-profile-glass {
    display: flex;
    align-items: center;
    padding: 15px;
    background: rgba(255, 255, 255, 0.1);
    border-radius: 10px;
    margin-top: 30px;
    color: var(--text-light);
    border: 1px solid rgba(255, 255, 255, 0.2);
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    opacity: 1;
    transition: opacity 0.3s ease-in-out;
}
.user-profile-glass img {
    width: 45px;
    height: 45px;
    border-radius: 50%;
    margin-right: 15px;
    border: 2px solid #fff;
}
.user-profile-glass .user-name {
    font-weight: 600;
    margin-bottom: 3px;
}
.user-profile-glass .user-role {
    font-size: 0.8rem;
    opacity: 0.8;
}
.sidebar-glass.collapsed .user-profile-glass {
    opacity: 0;
    pointer-events: none;
}


/* Main Content Area */
.main-area {
    flex-grow: 1;
    padding: 30px;
    overflow-y: auto; /* Scroll para el contenido principal */
    background-color: var(--bg-light); /* Fondo opaco para el contenido */
}

/* Main Header */
.main-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 40px;
    padding-bottom: 20px;
    border-bottom: 1px solid #E0E0E0;
}

.page-title {
    font-size: 2.5rem;
    font-weight: 700;
    color: var(--text-dark);
    margin-bottom: 5px;
}
.page-subtitle {
    font-size: 1rem;
    color: #666;
}

.header-right {
    display: flex;
    align-items: center;
    gap: 20px;
}

.action-button {
    background: var(--accent-blue);
    color: #fff;
    border: none;
    padding: 12px 25px;
    border-radius: 8px;
    font-weight: 600;
    cursor: pointer;
    transition: background-color 0.3s ease, transform 0.2s ease;
    display: flex;
    align-items: center;
    gap: 8px;
    box-shadow: 0 4px 10px rgba(0, 191, 255, 0.2);
}
.action-button:hover {
    background-color: var(--accent-purple);
    transform: translateY(-2px);
    box-shadow: 0 6px 15px rgba(182, 32, 224, 0.3);
}

.search-box {
    position: relative;
}
.search-box input {
    padding: 10px 15px 10px 40px;
    border: 1px solid #ddd;
    border-radius: 8px;
    font-size: 1rem;
    color: var(--text-dark);
    outline: none;
    transition: border-color 0.3s ease, box-shadow 0.3s ease;
}
.search-box input:focus {
    border-color: var(--accent-blue);
    box-shadow: 0 0 0 3px rgba(0, 191, 255, 0.2);
}
.search-box i {
    position: absolute;
    left: 15px;
    top: 50%;
    transform: translateY(-50%);
    color: #999;
}


/* Metrics Grid */

.metrics-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 25px;
    margin-bottom: 40px;
}

.metric-card {
    background-color: var(--card-bg);
    padding: 25px;
    border-radius: 15px;
    box-shadow: 0 5px 20px var(--shadow-soft);
    display: flex;
    align-items: center;
    gap: 20px;
    transition: transform 0.2s ease, box-shadow 0.2s ease;
    border: 1px solid #f0f0f0;
}
.metric-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
}

.metric-card .icon-wrap {
    width: 60px;
    height: 60px;
    border-radius: 50%;
    display: flex;
    justify-content: center;
    align-items: center;
    font-size: 1.8rem;
    color: #fff;
    background: linear-gradient(45deg, var(--accent-blue), var(--accent-purple));
    box-shadow: 0 3px 10px rgba(0,0,0,0.1);
}

.metric-card .metric-value {
    font-size: 2rem;
    font-weight: 700;
    color: var(--text-dark);
    margin-bottom: 5px;
}
.metric-card .metric-label {
    font-size: 0.95rem;
    color: #777;
}

/* Charts Area */

.charts-area {
    display: grid;
    grid-template-columns: 2fr 1fr; 
    gap: 25px;
    margin-bottom: 40px;
}

.chart-card {
    background-color: var(--card-bg);
    padding: 25px;
    border-radius: 15px;
    box-shadow: 0 5px 20px var(--shadow-soft);
    display: flex;
    flex-direction: column; 
    align-items: flex-start;
    border: 1px solid #f0f0f0;
}
.chart-card h2 {
    font-size: 1.8rem;
    font-weight: 600;
    color: var(--text-dark);
    margin-bottom: 20px;
}

.large-chart {
    height: 400px;
}
.small-chart {
    height: 400px;
}

#mainChart, #trafficChart {
    flex-grow: 1; 
    max-height: 100%; 
    width: 100%; 
    object-fit: contain;
}


/* Recent Activity */
.recent-activity-card {
    background-color: var(--card-bg);
    padding: 25px;
    border-radius: 15px;
    box-shadow: 0 5px 20px var(--shadow-soft);
    border: 1px solid #f0f0f0;
}
.recent-activity-card h2 {
    font-size: 1.8rem;
    font-weight: 600;
    color: var(--text-dark);
    margin-bottom: 25px;
}
.recent-activity-card ul {
    display: flex;
    flex-direction: column;
    gap: 15px;
}
.recent-activity-card li {
    display: flex;
    align-items: center;
    font-size: 1rem;
    color: #555;
    padding-bottom: 10px;
    border-bottom: 1px dashed #eee;
}
.recent-activity-card li:last-child {
    border-bottom: none;
    padding-bottom: 0;
}
.activity-icon {
    width: 35px;
    height: 35px;
    min-width: 35px;
    border-radius: 50%;
    background-color: #E6F7FF;
    color: var(--accent-blue);
    display: flex;
    justify-content: center;
    align-items: center;
    font-size: 0.9rem;
    margin-right: 15px;
}
.activity-time {
    margin-left: auto;
    font-size: 0.85rem;
    color: #999;
}

@media (max-width: 1200px) {
    .charts-area {
        grid-template-columns: 1fr; 
    }
    .large-chart, .small-chart {
        height: 350px;
    }
}

@media (max-width: 900px) {
    .dashboard-wrapper {
        width: 100vw;
        height: 100vh;
        border-radius: 0; 
    }

    .sidebar-glass {
        position: fixed; 
        left: -250px; 
        height: 100%;
        box-shadow: 5px 0 15px rgba(0,0,0,0.3);
        z-index: 1001; 
        transition: left 0.3s ease-in-out; 
    }
    .sidebar-glass.active {
        left: 0;
    }

    .main-area {
        padding: 20px;
    }

    .main-header {
        flex-direction: column;
        align-items: flex-start;
        gap: 20px;
        margin-bottom: 30px;
    }
    .header-right {
        width: 100%;
        flex-direction: column;
        align-items: stretch;
        gap: 15px;
    }
    .action-button, .search-box input {
        width: 100%;
    }
    .page-title {
        font-size: 2rem;
    }

    .metrics-grid {
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 15px;
        margin-bottom: 30px;
    }
    .metric-card {
        flex-direction: column; 
        text-align: center;
        gap: 10px;
        padding: 20px;
    }
    .metric-card .icon-wrap {
        width: 50px;
        height: 50px;
        font-size: 1.5rem;
    }
    .metric-card .metric-value {
        font-size: 1.8rem;
    }

    .charts-area {
        gap: 20px;
        margin-bottom: 30px;
    }
    .chart-card h2 {
        font-size: 1.5rem;
    }
    .large-chart, .small-chart {
        height: 300px;
    }


    .recent-activity-card {
        padding: 20px;
    }
    .recent-activity-card h2 {
        font-size: 1.5rem;
    }
    .recent-activity-card li {
        font-size: 0.9rem;
    }
    .activity-icon {
        width: 30px;
        height: 30px;
        min-width: 30px;
        font-size: 0.8rem;
        margin-right: 10px;
    }
    .activity-time {
        font-size: 0.75rem;
    }
}

@media (max-width: 500px) {
    .sidebar-glass {
        width: 80vw;
        left: -80vw;
    }

    .main-area {
        padding: 15px;
    }
    .page-title {
        font-size: 1.8rem;
    }
    .page-subtitle {
        font-size: 0.9rem;
    }
    .metric-card .metric-value {
        font-size: 1.5rem;
    }
}

.menu-toggle-button {
    position: fixed;
    top: 20px;
    left: 20px;
    background: var(--accent-blue);
    color: #fff;
    border: none;
    border-radius: 50%;
    width: 50px;
    height: 50px;
    font-size: 1.8rem;
    display: flex;
    justify-content: center;
    align-items: center;
    cursor: pointer;
    box-shadow: 0 4px 10px rgba(0, 191, 255, 0.3);
    z-index: 1002;
    display: none;
    transition: background-color 0.3s ease;
}
.menu-toggle-button:hover {
    background-color: var(--accent-purple);
}

.sidebar-overlay {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0, 0, 0, 0.5);
    z-index: 1000;
    display: block;
}


@media (max-width: 900px) {
    .menu-toggle-button {
        display: flex;
    }
    .dashboard-wrapper {
        padding-left: 0;
    }
}

.main-nav ul .submenu {
    display: none;
    list-style: none;
    padding-left: 20px;
    margin-top: 5px;
}

.main-nav ul li.open > .submenu {
    display: block;
}

.main-nav ul .submenu li a {
    font-size: 0.9em;
    color: #000000ff;
    display: block;
    padding: 5px 0;
    text-decoration: none;
}

.main-nav ul .submenu li a:hover {
    color: #fff;
    background-color: #05caa92c;
    padding: 5px;
    border-radius: 5px;
}

.btn_salir{
    background-color: #34ccd1ff;
    color: white;
    padding: 10px;
    border-radius: 15px;
    width: 100%;
    font-size: 18px;
    border: none;
}

.btn_salir:hover{
    background-color: #44bfc4ff;
    cursor: pointer;
}

    </style>
    <div class="dashboard-wrapper">
        <aside class="sidebar-glass">
            <div class="logo-area">
                <span class="logo-icon"><i class="fas fa-cube"></i></span>
                <span class="logo-text">AuraPanel</span>
            </div>
            <nav class="main-nav" style="overflow-y: scroll;">
    <ul>
        <li><a href="?view=dataDashboard" class="nav-item active"><i class="fas fa-home"></i><span>Inicio</span></a></li>
        <li>
            <a href="#" class="nav-item"><i class="fas fa-chart-bar"></i> <span>Acudientes</span></a>
            <ul class="submenu">
                <li><a href="?view=crearAcudientes">Crear acudiente</a></li>
                <li><a href="?view=tablaAcudientes">Tabla acudientes</a></li>
            </ul>
        </li>
        <li>
            <a href="#" class="nav-item"><i class="fas fa-chart-bar"></i> <span>Estudiantes</span></a>
            <ul class="submenu">
                <li><a href="?view=crearEstudiantes">Crear estudiante</a></li>
                <li><a href="?view=tablaEstudiantes">Tabla estudiantes</a></li>
            </ul>
        </li>
        <li>
            <a href="#" class="nav-item"><i class="fas fa-chart-bar"></i> <span>Grupos</span></a>
            <ul class="submenu">
                <li><a href="?view=crearGrupos">Crear grupo</a></li>
                <li><a href="?view=tablaGrupos">Tabla Grupos</a></li>
            </ul>
        </li>
        <li>
            <a href="#" class="nav-item"><i class="fas fa-users"></i> <span>Materias</span></a>
            <ul class="submenu">
                <li><a href="?view=crearMaterias">Crear materia</a></li>
                <li><a href="?view=tablaMaterias">Tabla materias</a></li>
            </ul>
        </li>
        <li>
            <a href="#" class="nav-item"><i class="fas fa-users"></i> <span>Jornadas</span></a>
            <ul class="submenu">
                <li><a href="?view=crearJornadas">Crear jornadaa</a></li>
                <li><a href="?view=tablaJornadas">Tabla Jornadas</a></li>
            </ul>
        </li>
        <li>
            <a href="#" class="nav-item"><i class="fas fa-box-open"></i> <span>Notas</span></a>
            <ul class="submenu">
                <li><a href="?view=crearNotas">Crear Nota</a></li>
                <li><a href="?view=tablaNotas">Tabla notas</a></li>
            </ul>
        </li>
        <li>
            <a href="#" class="nav-item"><i class="fas fa-box-open"></i> <span>Periodos</span></a>
            <ul class="submenu">
                <li><a href="?view=crearPeriodos">Crear periodo</a></li>
                <li><a href="?view=tablaPeriodos">Tablas periodos</a></li>
            </ul>
        </li>
        <li>
            <a href="#" class="nav-item"><i class="fas fa-box-open"></i> <span>Usuarios</span></a>
            <ul class="submenu">
                <li><a href="?view=crearUsuarios">Crear usuario</a></li>
                <li><a href="?view=tablaUsuarios">Tabla usuarios</a></li>
            </ul>
        </li>
        <li>
            <a href="#" class="nav-item"><i class="fas fa-cog"></i> <span>Ajustes</span></a>
        </li>
    </ul><br>
    <form method="post">
        <button type="submit" name="salir" class="btn_salir">Salir</button>
    </form>
</nav>

            <!-- <nav class="main-nav">
                <ul>
                    <li><a href="#" class="nav-item active"><i class="fas fa-home"></i> <span>Inicio</span></a></li>
                    <li><a href="#" class="nav-item"><i class="fas fa-chart-bar"></i> <span>Analíticas</span></a></li>
                    <li><a href="#" class="nav-item"><i class="fas fa-users"></i> <span>Clientes</span></a></li>
                    <li><a href="#" class="nav-item"><i class="fas fa-box-open"></i> <span>Productos</span></a></li>
                    <li><a href="#" class="nav-item"><i class="fas fa-cog"></i> <span>Ajustes</span></a></li>
                </ul>
                <form method="post">
                    <button type="submin" name="salir" >Salir</button>
                </form>
            </nav> -->
            <div class="user-profile-glass">
                <img src="https://via.placeholder.com/40" alt="User Avatar">
                <div class="user-info">
                    <p class="user-name">Jane Doe</p>
                    <span class="user-role">Administrador</span>
                </div>
            </div>
        </aside>

        <main class="main-area">
            <?php
                require_once "config/enrutador.php";
                $enrutador = new Enrutador();
                if (!isset($_GET["view"]))
                {
                    $_GET["view"] = "dataDashboard";
                    $enrutador->cargarVista($_GET["view"]);
                }
                else{
                    $enrutador->cargarVista($_GET["view"]);
                }
            ?>

        </main>
    </div>
    <script>
    document.querySelectorAll('.main-nav > ul > li > a.nav-item').forEach(item => {
        item.addEventListener('click', (e) => {
            e.preventDefault();

            const parent = item.parentElement;

            // Cerrar otros submenús abiertos
            document.querySelectorAll('.main-nav ul li').forEach(li => {
                if (li !== parent) li.classList.remove('open');
            });

            // Alternar el submenú del ítem clicado
            parent.classList.toggle('open');
        });
    });
    </script>


    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@2.0.0"></script>
    <script src="./js/script.js"></script>
</body>
</html>