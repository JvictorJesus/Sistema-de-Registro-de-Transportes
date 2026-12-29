<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administrar Usuários</title>
    <link rel="stylesheet" href="CSS/style.css">
</head>
<body>
    <?php
        session_start();
        if (!isset($_SESSION['Logado']) || $_SESSION['Logado'] != true || $_SESSION['Nivel'] !== 'Administrador') {
            header('Location: index.php');
            exit;
        }

        require_once 'PHP/conexao.php';

        // Filtros
        $filtro   = $_GET['filtro'] ?? 0;
        $ativo    = $_GET['ativo'] ?? '';
        $pesquisa = trim($_GET['pesquisa'] ?? '');

        // Montando a query
        if ($filtro == 0) {
            $sql = "SELECT * FROM Motorista WHERE 1=1";
            $params = [];

            if ($pesquisa !== '') {
                $sql .= " AND NomeCompleto LIKE :pesquisa";
                $params[':pesquisa'] = "%$pesquisa%";
            }

            if ($ativo !== '') {
                $sql .= " AND Ativo = :ativo";
                $params[':ativo'] = $ativo;
            }

            $sql .= " ORDER BY NomeCompleto ASC";
        } 
        else {
            $sql = "SELECT * FROM Empresa WHERE 1=1";
            $params = [];

            if ($pesquisa !== '') {
                $sql .= " AND RazaoSocial LIKE :pesquisa";
                $params[':pesquisa'] = "%$pesquisa%";
            }

            if ($ativo !== '') {
                $sql .= " AND Ativo = :ativo";
                $params[':ativo'] = $ativo;
            }

            $sql .= " ORDER BY RazaoSocial ASC";
        }

        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        $usuarios = $stmt->fetchAll(PDO::FETCH_ASSOC);
    ?>

    <header class="Cabecalho">
        <a href="index.php"><img src="Imagens/seta-esquerda.png" alt="Voltar"></a>
        <a href="perfil.php"><img src="Imagens/sair.png" alt="Sair"></a>
    </header>

    <nav class="Pagina">
        <h3>Usuários</h3>
        
        <!-- Botões Motorista / Empresa -->
        <div class="Filtros">
            <a href="administrarUsuarios.php?filtro=0">
                <button class="<?= ($filtro == 0) ? 'active' : '' ?>">Motoristas</button>
            </a>
            <a href="administrarUsuarios.php?filtro=1">
                <button class="<?= ($filtro == 1) ? 'active' : '' ?>">Empresas</button>
            </a>
        </div>

        <!-- Formulário de pesquisa + status -->
        <form method="GET" class="Pesquisa">
            
            <!-- Mantém o filtro atual (motorista ou empresa) -->
            <input type="hidden" name="filtro" value="<?= $filtro ?>">
            <input type="text" name="pesquisa" placeholder="Pesquisar por nome" value="<?= htmlspecialchars($pesquisa) ?>">

            <select name="ativo">
                <option value=""  <?= $ativo === ''  ? 'selected' : '' ?>>Todos</option>
                <option value="1" <?= $ativo === '1' ? 'selected' : '' ?>>Ativo</option>
                <option value="0" <?= $ativo === '0' ? 'selected' : '' ?>>Inativo</option>
            </select>

            <button type="submit" class="Botao">Buscar</button>
        </form>
        
        <div class="Usuarios">
            <?php
                if ($usuarios) {
                    if ($filtro == 0) {
                        foreach ($usuarios as $usuario) {
                            echo "<a href='visualizarMotorista.php?id=" . $usuario['idMotorista'] . "'>";
                                echo "<div class='CardUsuario'>";
                                    echo "ID: " . $usuario['idMotorista'] . "<br>";
                                    echo "Nome: " . $usuario['NomeCompleto'] . "<br>";
                                    echo "Status: " . ($usuario['Ativo'] == 1 ? 'Ativo' : 'Inativo') . "<br>";
                                echo "</div>";
                            echo "</a>";
                        }
                    } 
                    else {
                        foreach ($usuarios as $usuario) {
                            echo "<a href='visualizarEmpresa.php?id=" . $usuario['idEmpresa'] . "'>";
                                echo "<div class='CardUsuario'>";
                                    echo "ID: " . $usuario['idEmpresa'] . "<br>";
                                    echo "Razão: " . $usuario['RazaoSocial'] . "<br>";
                                    echo "Status: " . ($usuario['Ativo'] == 1 ? 'Ativo' : 'Inativo') . "<br>";
                                echo "</div>";
                            echo "</a>";
                        }
                    }
                } 
                else {
                    echo "<p>Nenhum usuário localizado.</p>";
                }
            ?>
        </div>
    </nav>

	<footer class="Rodape">
        <p>© 2026 SRT</p>
	</footer>
</body>
</html>