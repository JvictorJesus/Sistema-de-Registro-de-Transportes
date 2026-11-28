<?php
    require_once 'conexao.php';
    
    session_unset(); // Remove todas as variáveis de sessão

    // Recebe os dados do formulário
    $telefone = $_POST['telefone'] ?? '';
    $senha = $_POST['senha'] ?? '';

    if (empty($telefone) || empty($senha)) {
        echo json_encode(['sucesso' => false, 'mensagem' => 'Preencha todos os campos.']);
        exit;
    }

    // Busca o motorista no banco (ajuste o nome da tabela e colunas se necessário)
    $sql = "SELECT idMotorista, NomeCompleto, Telefone, Senha FROM motorista WHERE Telefone = :telefone AND Ativo = 1";
    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(':telefone', $telefone);
    $stmt->execute();

    $motorista = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($motorista && password_verify($senha, $motorista['Senha'])) {
        // Login válido → inicia a sessão com os dados do motorista
        session_start();
        $_SESSION['idMotorista']     = $motorista['idMotorista'];
        $_SESSION['NomeCompleto']   = $motorista['NomeCompleto'];
        $_SESSION['Logado']       = true;
        $_SESSION['Nivel']       = 'Motorista';

        // Redireciona para a área motoristaistrativa
        echo json_encode(['sucesso' => true, 'redirect' => './areaMotorista.php']);
        exit;
    } else {
        // Credenciais inválidas
        echo json_encode(['sucesso' => false, 'mensagem' => 'Telefone ou senha incorretos.']);
        exit;
    }
?>