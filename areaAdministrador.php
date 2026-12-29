<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Area Administrador</title>
    <link rel="stylesheet" href="CSS/style.css">
</head>
<body>
    <?php
        //Verificando se está logado e se é administrador
        session_start();
        if (!isset($_SESSION['Logado']) || $_SESSION['Logado'] != true || $_SESSION['Nivel'] !== 'Administrador') {
            header('Location: index.php');
            exit;
        }

        //Pegando as solicitações do banco de dados
        require_once 'PHP/conexao.php';

		$filtro = $_GET['filtro'] ?? -1;
			
		if($filtro != -1){
            $sql = "SELECT * FROM Solicitacao WHERE Status = :filtro";
            $stmt = $pdo->prepare($sql);
            $stmt->bindparam(':filtro',$filtro);
            $stmt->execute();
        }
		else {
            $sql = "SELECT * FROM Solicitacao";
            $stmt = $pdo->prepare($sql);
            $stmt->execute();
        }

        $solicitacoes = $stmt->fetchAll(PDO::FETCH_ASSOC);
    ?>

    <header class="Cabecalho">
        <h1><a href="index.php">SRT</a></h1>
        <a href="perfil.php"><img src="Imagens/sair.png" alt="Sair"></a>
    </header>

    <nav class="Pagina">
        <div class="Row">
            <a href="registroMotorista.php"><button class="Card"><img src="Imagens/registro-motorista.png" alt="Registrar motorista">Registrar Motorista</button></a>
            <a href="registroEmpresa.php"><button class="Card"><img src="Imagens/registro-empresa.png" alt="Registrar empresa">Registrar Empresa</button></a>
            <a href="administrarUsuarios.php"><button class="Card"><img src="Imagens/administrar-usuarios.png" alt="Administrar usuarios">Administrar Usuários</button></a>
        </div>
        
        <h4>Solicitações</h4>
        
        <div class="Filtros">
            <a href="areaAdministrador.php?filtro=-1">
                <button class="<?= ($filtro == -1) ? 'active' : '' ?>">Todos</button>
            </a>
            <a href="areaAdministrador.php?filtro=2">
                <button class="<?= ($filtro == 2) ? 'active' : '' ?>">Disponível</button>
            </a>
            <a href="areaAdministrador.php?filtro=1">
                <button class="<?= ($filtro == 1) ? 'active' : '' ?>">Pendente</button>
            </a>
            <a href="areaAdministrador.php?filtro=3">
                <button class="<?= ($filtro == 3) ? 'active' : '' ?>">Aceitas</button>
            </a>
            <a href="areaAdministrador.php?filtro=4">
                <button class="<?= ($filtro == 4) ? 'active' : '' ?>">Concluídas</button>
            </a>
            <a href="areaAdministrador.php?filtro=0">
                <button class="<?= ($filtro == 0) ? 'active' : '' ?>">Canceladas</button>
            </a>
        </div>

        <div class="Solicitacoes">
            <?php
                if($solicitacoes) {
                    for($i = 0; $i < count($solicitacoes); $i++){
                        $solicitacao = $solicitacoes[$i];

                        echo "<a href='visualizarSolicitacaoAdministrador.php?id=" . $solicitacao['idSolicitacao'] . "'>";
                            echo "<div class='CardSolicitacao'>";
                                echo "Valor: R$" . $solicitacao['ValorInicial'] . "<br>";
                                echo "Data: " . $solicitacao['DataColeta'] . "<br>";
                                
                                if($solicitacao["Status"] == 0){
                                    echo "<p style='color:red'>Status: Cancelado </p>";
                                } else if($solicitacao["Status"] == 1){
                                    echo "<p style='color:orange'>Status: Em análise </p>";
                                } else if($solicitacao["Status"] == 2){
                                    echo "<p>Status: Pendente </p>";
                                } else if($solicitacao["Status"] == 3){
                                    echo "<p style='color:red'>Status: Aceito </p>";
                                }
                        		else {
                                    echo "<p style='color:green'>Status: Concluido </p>";
                                }
                            echo "</div>";
                        echo "</a>";
                    }
                }
            	else {
                    echo "<p>Nenhuma solicitação localizada.</p>";
                }
            ?>
        </div>
    </nav>

	<footer class="Rodape">
        <p>© 2026 SRT</p>
	</footer>
</body>
</html>