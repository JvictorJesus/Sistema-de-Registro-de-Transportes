<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Index</title>
    <link rel="stylesheet" href="CSS/style.css">
    <link rel="manifest" href="manifest.json" crossorigin="use-credentials">
</head>
<body>
    <?php
        //Verificando se está logado e se é motorista
        session_start();
        if (isset($_SESSION['Logado']) && $_SESSION['Logado'] === true) {
            if($_SESSION['Nivel'] === 'Motorista') {
                header('Location: areaMotorista.php');
                exit;
            } elseif ($_SESSION['Nivel'] === 'Empresa') {
                header('Location: areaEmpresa.php');
                exit;
            } elseif ($_SESSION['Nivel'] === 'Administrador') {
                header('Location: areaAdministrador.php');
                exit;
            }
        }
    ?>

    <header class="Cabecalho">
        <h1><a href="index.php">SRT</a></h1>
    </header>

    <nav class="Pagina">
        <h3>Acessar como:</h3>
        
        <div class="Row">
            <a href="loginMotorista.php"><button class="Card"><img src="Imagens/login-motorista.png" alt="Login motorista">Motorista</button></a>
            <a href="loginEmpresa.php"><button class="Card"><img src="Imagens/login-empresa.png" alt="Login empresa">Empresa</button></a>
            <a href="loginAdministrador.php"><button class="Card"><img src="Imagens/login-administrador.png" alt="Login administrador">Admin.</button></a>
        </div>
    </nav>

	<footer class="Rodape">
        <p>© 2026 SRT</p>
	</footer>
</body>
</html>