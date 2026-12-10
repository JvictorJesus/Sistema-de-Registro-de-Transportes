<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Visualizar Empresa</title>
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

        //Pegando as informações da Empresa pelo id
        require_once('PHP/conexao.php');

        $id = $_GET['id'] ?? null;
        $sql = "SELECT * FROM Empresa WHERE idEmpresa = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(':id', $id);
        $stmt->execute();
        $empresa = $stmt->fetch(PDO::FETCH_ASSOC);
    ?>

    <header class="Cabecalho">
        <h1><a href="index.php">SRT</a></h1>
    </header>

    <nav class="Pagina">
        <form class="Registro">
            <h2>Registro Empresa</h2>
            
            <?php
            	echo '<input type="text" name="razaoSocial" value="' . $empresa['RazaoSocial'] . '" readonly>';
                echo '<input type="text" name="CNPJ" placeholder="CNPJ" value="' . $empresa['CNPJ'] . '" readonly>';
                echo '<input type="tel" name="telefone" value="' . $empresa['Telefone'] . '" readonly>';
                echo '<input type="text" name="email" value="' . $empresa['Email'] . '" readonly>';
            ?>
        </form>
    </nav>
</body>
</html>