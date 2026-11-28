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

    // Busca a empresa no banco (ajuste o nome da tabela e colunas se necessário)
    $sql = "SELECT idEmpresa, RazaoSocial, Email, Senha FROM empresa WHERE Email = :email AND Ativo = 1";
    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(':email', $email);
    $stmt->execute();

    $empresa = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($empresa && password_verify($senha, $empresa['Senha'])) {
        // Login válido → inicia a sessão com os dados da empresa
        session_start();
        $_SESSION['idEmpresa']     = $empresa['idEmpresa'];
        $_SESSION['RazaoSocial']   = $empresa['RazaoSocial'];
        $_SESSION['Logado']       = true;
        $_SESSION['Nivel']       = 'Empresa';

        // Redireciona para a área empresarial
        echo json_encode(['sucesso' => true, 'redirect' => './areaEmpresa.php']);
        exit;
    } else {
        // Credenciais inválidas
        echo json_encode(['sucesso' => false, 'mensagem' => 'email ou senha incorretos.']);
        exit;
    }
?>