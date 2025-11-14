<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
require_once __DIR__ . '/../config/database.php';

// Verificar si ya hay sesión activa
session_start();
if (isset($_SESSION['user_id'])) {
    header('Location: ' . BASE_URL . 'views/dashboard.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login - API</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  
<style>
    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        margin: 0;
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100vh;
    }
    .auth-card {
        background: #fff;
        width: 100%;
        max-width: 380px;
        padding: 2rem;
        border-radius: 8px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        text-align: center;
    }
    .auth-title {
        margin-bottom: 1.5rem;
        font-size: 1.5rem;
        font-weight: bold;
        color: #222;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .auth-title i {
        margin-right: 10px;
        color: #6c5ce7;
    }
    .form-group {
        margin-bottom: 1.2rem;
        position: relative;
    }
    .form-input {
        width: 80%;
        padding: 0.8rem 0.8rem 0.8rem 3rem;
        border: 1px solid #ddd;
        border-radius: 5px;
        font-size: 1rem;
        transition: border 0.3s;
    }
    .form-input:focus {
        outline: none;
        border-color: #6c5ce7;
        box-shadow: 0 0 0 3px rgba(108, 92, 231, 0.2);
    }
    .form-group i {
        position: absolute;
        left: 1rem;
        top: 50%;
        transform: translateY(-50%);
        color: #6c5ce7;
    }
    .btn-submit {
        width: 100%;
        padding: 0.9rem;
        background: linear-gradient(135deg, #6c5ce7, #a29bfe);
        color: #fff;
        border: none;
        border-radius: 5px;
        font-size: 1rem;
        font-weight: bold;
        cursor: pointer;
        transition: background 0.3s;
    }
    .btn-submit:hover {
        background: linear-gradient(135deg, #a29bfe, #6c5ce7);
    }
    .alert {
        padding: 12px;
        border-radius: 5px;
        margin-bottom: 1rem;
        font-size: 0.95rem;
        display: flex;
        align-items: center;
    }
    .alert i {
        margin-right: 10px;
    }
    .alert-success {
        background: #d4edda;
        color: #155724;
        border: 1px solid #c3e6cb;
    }
    .alert-error {
        background: #f8d7da;
        color: #721c24;
        border: 1px solid #f5c6cb;
    }
</style>

<div class="auth-card">
    <h2 class="auth-title"><i class="fas fa-mobile-alt"></i> Iniciar Sesión</h2>
    <?php if (isset($_GET['logout']) && $_GET['logout'] == 1): ?>
        <div class="alert alert-success"><i class="fas fa-check-circle"></i> Sesión cerrada exitosamente</div>
    <?php endif; ?>
    <?php if (isset($_GET['error']) && $_GET['error'] == 1): ?>
        <div class="alert alert-error"><i class="fas fa-exclamation-circle"></i> Usuario o contraseña incorrectos</div>
    <?php endif; ?>
    <form action="<?php echo BASE_URL; ?>public/index.php?action=login" method="POST">
        <div class="form-group">
            <i class="fas fa-user"></i>
            <input type="text" name="username" class="form-input" placeholder="Usuario" required>
        </div>
        <div class="form-group">
            <i class="fas fa-lock"></i>
            <input type="password" name="password" class="form-input" placeholder="Contraseña" required>
        </div>
        <button type="submit" class="btn-submit"><i class="fas fa-sign-in-alt"></i> Ingresar</button>
    </form>
</div>
