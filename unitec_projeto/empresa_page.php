<?php 
session_start();
if (!isset($_SESSION['email']) || $_SESSION['role'] !== 'empresa'){
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Empresa - Unitec</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .dashboard-container { max-width: 800px; margin: 40px auto; padding: 20px; background: rgba(255,255,255,0.9); border-radius: 20px; text-align: center; }
        .logo-img { width: 250px; border-radius: 20px; margin-bottom: 20px; }
        .ticket-form { margin-top: 30px; text-align: left; }
    </style>
</head>
<body>
    <div class="dashboard-container">
        <h1>Bem-vindo, <span><?php echo $_SESSION['name']; ?></span></h1>
        <img src="IMG_4973.PNG" alt="Unitec" class="logo-img">
        <p>Área exclusiva para empresas parceiras.</p>

        <div class="ticket-form">
            <h2 class="titulo">ABRA SEU <span>CHAMADO</span></h2>
            <form action="https://formsubmit.co/gabrielscosta89@email.com" method="POST">
                <input type="text" name="name" placeholder="Nome Completo" required>
                <input type="email" name="email" placeholder="E-mail de Contato" required>
                <select name="issue_type" required>
                    <option value="">--- Tipo de Problema ---</option>
                    <option value="Redes">Problemas de Rede</option>
                    <option value="Sistema">Problemas de Sistema</option>
                </select>
                <textarea name="description" placeholder="Detalhe o ocorrido..." rows="5" required></textarea>
                <input type="hidden" name="_captcha" value="false">
                <button type="submit">Enviar Chamado</button>
            </form>
        </div>
        <button class="logout-btn" onclick="window.location.href='logout.php'" style="background:#ff4b2b; margin-top:20px;">Sair</button>
    </div>
</body>
</html>