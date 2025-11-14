<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Gestión de Celulares</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        /* Reset y configuración base */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 0;
            background: #ffffffff;
            color: #2d3436;
            min-height: 100vh;
            line-height: 1.6;
        }
        /* Sidebar principal */
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            width: 280px;
            background: linear-gradient(180deg, #2d3436 0%, #636e72 100%);
            color: #ecf0f1;
            padding: 0;
            z-index: 1000;
            box-shadow: 4px 0 20px rgba(0, 0, 0, 0.15);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            overflow: hidden;
        }
        /* Efectos de fondo animado */
        .sidebar::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background:
                radial-gradient(circle at 20% 20%, rgba(255, 255, 255, 0.1) 0%, transparent 50%),
                radial-gradient(circle at 80% 80%, rgba(255, 255, 255, 0.1) 0%, transparent 50%),
                radial-gradient(circle at 40% 60%, rgba(116, 185, 255, 0.1) 0%, transparent 50%);
            pointer-events: none;
            animation: backgroundFloat 6s ease-in-out infinite;
        }
        @keyframes backgroundFloat {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-10px) rotate(1deg); }
        }
        /* Header del sidebar */
        .sidebar-header {
            padding: 30px 25px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            margin-bottom: 20px;
            background: linear-gradient(135deg, rgba(108, 92, 231, 0.2), rgba(116, 185, 255, 0.1));
            position: relative;
            overflow: hidden;
        }
        .sidebar-header::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: linear-gradient(45deg, transparent, rgba(255, 255, 255, 0.05), transparent);
            transform: rotate(45deg);
            animation: shimmer 3s ease-in-out infinite;
        }
        @keyframes shimmer {
            0% { transform: translateX(-100%) translateY(-100%) rotate(45deg); }
            50% { transform: translateX(0%) translateY(0%) rotate(45deg); }
            100% { transform: translateX(100%) translateY(100%) rotate(45deg); }
        }
        .sidebar-header h1 {
            font-size: 22px;
            margin: 0;
            color: #ecf0f1;
            font-weight: 700;
            display: flex;
            align-items: center;
            text-shadow: 0 2px 10px rgba(0, 0, 0, 0.3);
            position: relative;
            z-index: 2;
        }
        .sidebar-header h1 i {
            margin-right: 12px;
            font-size: 24px;
            color: #74b9ff;
            animation: pulse 2s infinite;
        }
        /* Menú del sidebar */
        .sidebar-menu {
            list-style: none;
            padding: 0;
            margin: 0;
        }
        .sidebar-menu li {
            position: relative;
            margin-bottom: 5px;
            overflow: hidden;
        }
        .sidebar-menu li::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(116, 185, 255, 0.2), transparent);
            transition: left 0.5s ease;
        }
        .sidebar-menu li:hover::before {
            left: 100%;
        }
        .sidebar-menu li a {
            color: #bdc3c7;
            text-decoration: none;
            display: flex;
            align-items: center;
            padding: 18px 25px;
            font-weight: 500;
            font-size: 15px;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            z-index: 2;
            border-left: 4px solid transparent;
        }
        .sidebar-menu li a:hover {
            color: #ecf0f1;
            background: linear-gradient(135deg, rgba(116, 185, 255, 0.2), rgba(108, 92, 231, 0.1));
            border-left-color: #74b9ff;
            transform: translateX(5px);
            box-shadow: inset 0 0 20px rgba(116, 185, 255, 0.1);
        }
        .sidebar-menu li a i {
            margin-right: 15px;
            font-size: 18px;
            width: 20px;
            text-align: center;
            transition: all 0.3s ease;
        }
        .sidebar-menu li a:hover i {
            transform: scale(1.2);
            color: #74b9ff;
        }
        /* Contenido principal */
        .main-content {
            margin-left: 280px;
            min-height: 100vh;
            position: relative;
            transition: margin-left 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        /* Botón de toggle para móvil */
        .sidebar-toggle {
            display: none;
            position: fixed;
            top: 20px;
            left: 20px;
            z-index: 1001;
            background: linear-gradient(135deg, #74b9ff, #6c5ce7);
            color: white;
            border: none;
            padding: 12px;
            border-radius: 10px;
            font-size: 18px;
            box-shadow: 0 5px 15px rgba(116, 185, 255, 0.4);
            transition: all 0.3s ease;
        }
        .sidebar-toggle:hover {
            transform: scale(1.05);
            box-shadow: 0 8px 25px rgba(116, 185, 255, 0.5);
        }
        /* Overlay para móvil */
        .sidebar-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            z-index: 999;
            opacity: 0;
            transition: opacity 0.3s ease;
        }
        .sidebar-overlay.active {
            opacity: 1;
        }
        /* Responsive Design */
        @media (max-width: 768px) {
            .sidebar-toggle {
                display: block;
            }
            .sidebar {
                transform: translateX(-100%);
                width: 280px;
            }
            .sidebar.active {
                transform: translateX(0);
            }
            .main-content {
                margin-left: 0;
                padding-top: 80px;
            }
            .sidebar-overlay {
                display: block;
            }
            body.sidebar-open {
                overflow: hidden;
            }
        }
        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.1); }
            100% { transform: scale(1); }
        }
    </style>
</head>
<body>
    <button class="sidebar-toggle"><i class="fas fa-bars"></i></button>
    <div class="sidebar-overlay"></div>
    <div class="sidebar">
        <div class="sidebar-header">
            <h1><i class="fas fa-mobile-alt"></i> Gestión de Celulares</h1>
        </div>
        <ul class="sidebar-menu">
            <li><a href="<?php echo BASE_URL; ?>views/dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
            <li><a href="<?php echo BASE_URL; ?>views/tokens_list.php"><i class="fas fa-key"></i> Mis Tokens</a></li>
            <li><a href="<?php echo BASE_URL; ?>api_cliente/"><i class="fas fa-external-link-alt"></i>  Ir al API Cliente</a></li>
            <li><a href="<?php echo BASE_URL; ?>public/index.php?action=logout"><i class="fas fa-sign-out-alt"></i> Cerrar Sesión</a></li>
        </ul>
    </div>
    <div class="main-content">
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const sidebar = document.querySelector('.sidebar');
                const overlay = document.querySelector('.sidebar-overlay');
                const toggleBtn = document.querySelector('.sidebar-toggle');

                toggleBtn.addEventListener('click', () => {
                    sidebar.classList.toggle('active');
                    overlay.classList.toggle('active');
                    document.body.classList.toggle('sidebar-open');
                });

                overlay.addEventListener('click', () => {
                    sidebar.classList.remove('active');
                    overlay.classList.remove('active');
                    document.body.classList.remove('sidebar-open');
                });
            });
        </script>
