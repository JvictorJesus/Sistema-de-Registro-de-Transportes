<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Administrador</title>
    <link rel="stylesheet" href="CSS/style.css">
</head>
<body>
    <?php
        //Verificando se está logado e se é administrador
        session_start();
        if (isset($_SESSION['Logado']) && $_SESSION['Logado'] === true && $_SESSION['Nivel'] === 'Administrador') {
            header('Location: areaAdministrador.php');
            exit;
        }
    ?>

    <header class="Cabecalho">
        <h1><a href="index.php">SRT</a></h1>
    </header>

    <nav class="Pagina">
        <form class="Login" id="formLogin" action="PHP/loginAdministrador.php" method="POST">
			<h2>Login Administrador</h2>
            
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="senha" placeholder="Senha" required minlength="8">
            
            <span id="mensagem"></span>
            <button type="submit">Entrar</button>
        </form>
    
        <script src="JS/loginAdministrador.js"></script>
    </nav>
</body>
</html>