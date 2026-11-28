<?php
    require_once 'conexao.php';
    
    session_unset(); // Remove todas as variáveis de sessão

    // Recebe os dados do formulário
    $email = $_POST['email'] ?? '';
    $senha = $_POST['senha'] ?? '';

    if (empty($email) || empty($senha)) {
        echo json_encode(['sucesso' => false, 'mensagem' => 'Preencha todos os campos.']);
        exit;
    }

    // Busca o admin no banco (ajuste o nome da tabela e colunas se necessário)
    $sql = "SELECT idAdministrador, NomeCompleto, Email, Senha FROM administrador WHERE Email = :email AND Ativo = 1";
    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(':email', $email);
    $stmt->execute();

    $admin = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($admin && password_verify($senha, $admin['Senha'])) {
        // Login válido → inicia a sessão com os dados do admin
        session_start();
        $_SESSION['idAdministrador']     = $admin['idAdministrador'];
        $_SESSION['NomeCompleto']   = $admin['NomeCompleto'];
        $_SESSION['Logado']       = true;
        $_SESSION['Nivel']       = 'Administrador';

        // Redireciona para a área administrativa
        echo json_encode(['sucesso' => true, 'redirect' => './areaAdministrador.php']);
        exit;
    } else {
        // Credenciais inválidas
        echo json_encode(['sucesso' => false, 'mensagem' => 'Email ou senha incorretos.']);
        exit;
    }
?>