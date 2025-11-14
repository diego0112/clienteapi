<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
require_once __DIR__ . '/../config/database.php';
if (!isset($_SESSION['user_id'])) {
    header('Location: ' . BASE_URL . 'views/login.php');
    exit();
}
require_once __DIR__ . '/include/header.php';
?>
<style>
    /* Contenedor del dashboard */
    .dashboard-container {
        
         margin: 20px;
        padding: 20px;
        background: #ffffffff;
        min-height: 100vh;
        border-radius: 20px;
        box-shadow: 0 30px 50px rgba(0, 0, 0, 0.1);
    }
    /* Nombre de bienvenida */
    .nombre {
        color: white;
        font-size: 32px;
        font-weight: 700;
        text-align: center;
        margin-bottom: 35px;
        text-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        display: flex;
        align-items: center;
        justify-content: center;
        animation: fadeInDown 0.8s ease-out;
    }
    .nombre i {
        margin-right: 15px;
        color: #ffeaa7;
        font-size: 36px;
        animation: bounce 2s infinite;
    }
    /* Cards del dashboard */
    .card {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(15px);
        border-radius: 20px;
        padding: 30px;
        margin-bottom: 25px;
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
        transition: all 0.3s ease;
        border: 1px solid rgba(255, 255, 255, 0.2);
        animation: fadeInUp 0.8s ease-out;
    }
    .card:hover {
        transform: translateY(-5px);
        box-shadow: 0 20px 45px rgba(0, 0, 0, 0.15);
    }
    .card h3 {
        color: #2d3436;
        font-size: 20px;
        font-weight: 600;
        margin-bottom: 20px;
        display: flex;
        align-items: center;
        border-bottom: 2px solid #f1f3f4;
        padding-bottom: 15px;
    }
    .card h3 i {
        margin-right: 12px;
       
        font-size: 22px;
       
        background: linear-gradient(135deg, #a29bfe, #6c5ce7);
        color: white;
        border-radius: 50%;
        width: 30px;
        height: 30px;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    /* Acciones rápidas */
    .quick-actions {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 15px;
        margin-top: 20px;
        width: 50px;
    }
    .quick-actions a {
        display: flex;
        align-items: center;
        padding: 18px 25px;
        background:  #0984e3;
        color: white;
        text-decoration: none;
        border-radius: 15px;
        font-weight: 500;
        transition: all 0.3s ease;
        box-shadow: 0 8px 25px rgba(116, 185, 255, 0.3);
    }
    .quick-actions a i {
        margin-right: 12px;
        font-size: 18px;
    }
    .quick-actions a:hover {
        transform: translateY(-3px);
        box-shadow: 0 12px 35px rgba(116, 185, 255, 0.4);
    }
    /* Animaciones */
    @keyframes fadeInDown {
        from { opacity: 0; transform: translateY(-30px); }
        to { opacity: 1; transform: translateY(0); }
    }
    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(30px); }
        to { opacity: 1; transform: translateY(0); }
    }
    @keyframes bounce {
        0%, 20%, 50%, 80%, 100% { transform: translateY(0); }
        40% { transform: translateY(-10px); }
        60% { transform: translateY(-5px); }
    }
    /* Responsive */
    @media (max-width: 768px) {
        .dashboard-container { padding: 15px; }
        .quick-actions { grid-template-columns: 1fr; }
    }
</style>


<div class="container fade-in">
    <div class="dashboard-container">
        <!-- Bienvenida -->
        <div class="dashboard-welcome">
            <h2>¡Hola, <?php echo htmlspecialchars($_SESSION['nombre_completo'] ?? $_SESSION['username']); ?>!</h2>
            <p>Bienvenido a tu panel de cliente.</p>
        </div>

         <div class="card">
        <h3><i class="fas fa-rocket"></i> Acciones Rápidas</h3>
        <div class="quick-actions">
             <a href="<?php echo BASE_URL; ?>views/tokens_list.php" class="btn btn-primary">
                    <i class="fas fa-key"></i> Mis Tokens API
                </a>
                <a href="<?php echo BASE_URL; ?>api_cliente/" class="btn btn-success" target="">
            <i class="fas fa-external-link-alt"></i> Ir al API Cliente
        </a>
            </div>
    </div>
        <!-- Acciones rápidas -->
        

      
    </div>
</div>

<?php require_once __DIR__ . '/include/footer.php'; ?>
