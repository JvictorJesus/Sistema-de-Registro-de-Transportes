
<?php
    require_once 'conexao.php';
    session_start();

    // Verifica se o usuário é administrador
    if (!isset($_SESSION['Logado']) || $_SESSION['Logado'] !== true || $_SESSION['Nivel'] != 'Administrador') {
        http_response_code(403);
        echo json_encode(['sucesso' => false, 'mensagem' => 'Acesso não autorizado.']);
        exit;
    }

    // Recebe os dados
    $nome = $_POST['nome'] ?? '';
    $CNH = $_POST['CNH'] ?? '';
    $telefone = $_POST['telefone'] ?? '';
    $placa = $_POST['placa'] ?? '';
    $modelo = $_POST['modelo'] ?? '';
    $senha = $_POST['senha'] ?? '';
    $confirmarSenha = $_POST['confirmarSenha'] ?? '';

    // Verifica campos vazios
    if ($nome == '' || $CNH == '' || $telefone == '' || $placa == '' || $modelo == '' || $senha == '' || $confirmarSenha == '') {
        echo json_encode(['sucesso' => false, 'mensagem' => 'Preencha todos os campos.']);
        exit;
    }

    // Gera o hash da senha
    $hashSenha = password_hash($senha, PASSWORD_DEFAULT);

    try {
        // Inicia a transação
        $pdo->beginTransaction();

        // 1. Insere o veículo
        $sqlVeiculo = "INSERT INTO veiculo (Placa, Modelo, Ativo) VALUES (:placa, :modelo, 1)";
        $stmtVeiculo = $pdo->prepare($sqlVeiculo);
        $stmtVeiculo->execute([':placa' => $placa, ':modelo' => $modelo]);

        // Recupera o ID do veículo criado
        $idVeiculo = $pdo->lastInsertId();

        // 2. Insere o motorista vinculando o veículo
        $sqlMotorista = "INSERT INTO motorista (NomeCompleto, CNH, Telefone, Ativo, Senha, idVeiculo) VALUES (:nome, :cnh, :telefone, 1, :senha, :idVeiculo)";
        $stmtMotorista = $pdo->prepare($sqlMotorista);
        $stmtMotorista->execute([':nome' => $nome, ':cnh' => $CNH, ':telefone' => $telefone, ':senha' => $hashSenha, ':idVeiculo' => $idVeiculo]);

        // Confirma as duas inserções
        $pdo->commit();

        echo json_encode(['sucesso' => true, 'mensagem' => 'Motorista cadastrado com sucesso!']);

    } catch (PDOException $e) {

        // Desfaz as inserções caso alguma falhe
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }

        // Verifica possíveis duplicidades
        if ($e->getCode() === '23000') {
            echo json_encode(['sucesso' => false, 'mensagem' => 'CNH, placa ou Telefone já cadastrados.']);
        } else {
            http_response_code(500);
            echo json_encode(['sucesso' => false, 'mensagem' => 'Erro ao cadastrar motorista.']);
        }
    }
?>
