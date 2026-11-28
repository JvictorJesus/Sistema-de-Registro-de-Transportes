<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Index</title>
    <link rel="stylesheet" href="CSS/style.css">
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
        <div class="Opcoes">
            <a href="LoginMotorista.php"><button class="Botao">Sou Motorista</button></a>
            <a href="LoginEmpresa.php"><button class="Botao">Sou Empresa</button></a>
            <a href="LoginAdministrador.php"><button class="Botao">Sou Administrador</button></a>
        </div>
    </nav>
</body>
</html>