<?php
session_start();

if (!isset($_SESSION["usuario"])) {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Portal do Usuário</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <div class="container">
        <h2>Bem-vindo, <?php echo htmlspecialchars($_SESSION["usuario"]); ?>!</h2>
        <p>Você acessou o portal com sucesso 🎉</p>
        
        <div class="linkedin">
            <a href="https://www.linkedin.com/in/felipe-dias-harms/" target="_blank">
               <img src="https://cdn.jsdelivr.net/gh/devicons/devicon/icons/linkedin/linkedin-original.svg" alt="LinkedIn" class="linkedin-icon">
                Conecte-se comigo no LinkedIn 
            </a>
        </div>
        <form action="logout.php" method="post">
            <button type="submit">Sair</button>
        </form>
    </div>
</body>
</html>
