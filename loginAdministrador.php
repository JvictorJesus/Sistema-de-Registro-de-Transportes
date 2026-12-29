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
        <a href="index.php"><img src="Imagens/seta-esquerda.png" alt="Voltar"></a>
    </header>

    <nav class="Pagina">
        <form class="Login" id="formLogin" action="PHP/loginAdministrador.php" method="POST">
			<h3>Login Administrador</h3>
            
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="senha" placeholder="Senha" required minlength="8">
            
            <span id="mensagem"></span>
            <button type="submit">Entrar</button>
        </form>
    
        <script src="JS/loginAdministrador.js"></script>
    </nav>

	<footer class="Rodape">
        <p>© 2026 SRT</p>
	</footer>
</body>
</html>