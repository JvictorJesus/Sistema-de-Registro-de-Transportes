<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Motorista</title>
    <link rel="stylesheet" href="CSS/style.css">
</head>
<body>
    <?php
        //Verificando se está logado e se é motorista
        session_start();
        if (isset($_SESSION['Logado']) && $_SESSION['Logado'] === true && $_SESSION['Nivel'] === 'Motorista') {
            header('Location: areaMotorista.php');
            exit;
        }
    ?>

    <header class="Cabecalho">
        <a href="index.php"><img src="Imagens/seta-esquerda.png" alt="Voltar"></a>
    </header>

    <nav class="Pagina">
        <form class="Login" id="formLogin" action="PHP/loginMotorista.php" method="POST">
            <h3>Login Motorista</h3>

            <input type="tel" name="telefone" placeholder="11111111111" maxlength="11" required>
            <input type="password" name="senha" placeholder="Senha" required minlength="8">
            
            <span id="mensagem"></span>
            <button type="submit">Entrar</button>
        </form>
    
        <script src="JS/loginMotorista.js"></script>
    </nav>

	<footer class="Rodape">
        <p>© 2026 SRT</p>
	</footer>
</body>
</html>