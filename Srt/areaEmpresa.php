<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Area Empresa</title>
    <link rel="stylesheet" href="CSS/style.css">
</head>
<body>
    <?php
        //Verificando se está logado e se é Empresa
        session_start();
        if (!isset($_SESSION['Logado']) || $_SESSION['Logado'] != true || $_SESSION['Nivel'] !== 'Empresa') {
            header('Location: index.php');
            exit;
        }

        //Pegando as solicitações do banco de dados
        require_once 'PHP/conexao.php';
		
		$filtro = $_GET['filtro'] ?? -1;
        $id = $_SESSION['id'];
			
		if($filtro != -1){
            $sql = "SELECT * FROM Solicitacao WHERE Status = :filtro AND idEmpresa = :id";
            $stmt = $pdo->prepare($sql);
            $stmt->bindparam(':filtro',$filtro);
            $stmt->bindparam(':id',$id);
            $stmt->execute();
        }
		else {
            $sql = "SELECT * FROM Solicitacao WHERE idEmpresa = :id";
            $stmt = $pdo->prepare($sql);
            $stmt->bindValue(':id', $id);
            $stmt->execute();
        }

        $solicitacoes = $stmt->fetchAll(PDO::FETCH_ASSOC);
    ?>

    <header class="Cabecalho">
        <h1><a href="index.php">SRT</a></h1>
        <a href="perfil.php"><img src="https://img.icons8.com/?size=100&id=9110&format=png&color=FFFFFF" alt="Opções"></a>
    </header>

    <nav class="Pagina">
        <div class="Opcoes">
            <a href="registroSolicitacao.php"><button class="Card">Solicitar Transporte</button></a>
        </div>
        
        <h4>Solicitações</h4>
        
        <div class="Filtros">
            <a href="areaEmpresa.php?filtro=-1">
                <button class="<?= ($filtro == -1) ? 'active' : '' ?>">Todos</button>
            </a>
            <a href="areaEmpresa.php?filtro=2">
                <button class="<?= ($filtro == 2) ? 'active' : '' ?>">Disponível</button>
            </a>
            <a href="areaEmpresa.php?filtro=1">
                <button class="<?= ($filtro == 1) ? 'active' : '' ?>">Pendente</button>
            </a>
            <a href="areaEmpresa.php?filtro=3">
                <button class="<?= ($filtro == 3) ? 'active' : '' ?>">Aceitas</button>
            </a>
            <a href="areaEmpresa.php?filtro=4">
                <button class="<?= ($filtro == 4) ? 'active' : '' ?>">Concluídas</button>
            </a>
            <a href="areaEmpresa.php?filtro=0">
                <button class="<?= ($filtro == 0) ? 'active' : '' ?>">Canceladas</button>
            </a>
        </div>

        <div class="Solicitacoes">
            <?php
                if($solicitacoes) {
                    for($i = 0; $i < count($solicitacoes); $i++){
                        $solicitacao = $solicitacoes[$i];

                        echo "<a href='visualizarSolicitacaoEmpresa.php?id=" . $solicitacao['idSolicitacao'] . "'>";
                            echo "<div class='CardSolicitacao'>";
                                echo "ID: " . $solicitacao['idSolicitacao'] . "<br>";
                                echo "Data: " . $solicitacao['DataColeta'] . "<br>";
                                
                                if($solicitacao["Status"] == 0){
                                    echo "Status: Cancelado";
                                } else if($solicitacao["Status"] == 1){
                                    echo "Status: Em análise <br>";
                                } else if($solicitacao["Status"] == 2){
                                    echo "Status: Pendente <br>";
                                } else {
                                    echo "Status: Aceito";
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
</body>
</html>