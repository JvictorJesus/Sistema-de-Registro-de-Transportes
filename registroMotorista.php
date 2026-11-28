<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro Motorista</title>
    <link rel="stylesheet" href="CSS/style.css">
</head>
<body>
    <?php
        //Verificando se está logado e se é administrador
        session_start();
        if (!isset($_SESSION['Logado']) || $_SESSION['Logado'] != true || $_SESSION['Nivel'] != 'Administrador') {
            header('Location: index.php');
            exit;
        }
    ?>

    <header class="Cabecalho">
        <h1><a href="index.php">SRT</a></h1>
    </header>

    <nav class="Pagina">
        <form class="Registro" id="formRegistro" action="PHP/registroMotorista.php" method="POST">
            <input type="text" name="nome" placeholder="Nome Completo" required>
            <input type="text" name="CNH" placeholder="CNH" maxlength="11" minlength="11" required>
            <input type="tel" name="telefone" placeholder="Telefone" maxlength="11" required>
            <input type="text" name="placa" placeholder="Placa do veículo" required>
            <input type="text" name="modelo" placeholder="Modelo Caminhão" required>

            <input type="password" name="senha" placeholder="Senha" minlength="8" required>
            <input type="password" name="confirmarSenha" placeholder="Confirmar Senha" minlength="8" required>

            <button type="submit">Registrar</button>
        </form>
    </nav>

    <span id="mensagem" name="mensagem"></span>
    <script src="JS/registroMotorista.js"></script>

    <a href="areaAdministrador.php"><button>Voltar</button></a>
</body>
</html>