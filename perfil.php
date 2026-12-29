<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perfil</title>
    <link rel="stylesheet" href="CSS/style.css">
</head>
<body>
    <?php
        //Verificando se está logado
        session_start();
        if (!isset($_SESSION['Logado']) || $_SESSION['Logado'] != true) {
            header('Location: index.php');
            exit;
        }
    ?>

    <header class="Cabecalho">
        <a href="index.php"><img src="Imagens/seta-esquerda.png" alt="Voltar"></a>
    </header>

    <nav class="Pagina">
        <div class="DadosUsuario">
            <?php
                echo "<p>Registro: " . htmlspecialchars($_SESSION['id']) . "</p>";
                echo "<h3>" . htmlspecialchars($_SESSION['NomeCompleto']) . "</h3>";
                echo "<p>" . htmlspecialchars($_SESSION['Nivel']) . "</p>";
            ?>
        </div>
        
        <hr class="Linha">

        <div class="Opcoes">
            <a href="PHP/logout.php"><button class="Botao">Sair da conta</button></a>
        </div>
    </nav>

	<footer class="Rodape">
        <p>© 2026 SRT</p>
	</footer>
</body>
</html>