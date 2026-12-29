<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro Solicitacao</title>
    <link rel="stylesheet" href="CSS/style.css">
</head>
<body>
    <?php
        session_start();
        if (!isset($_SESSION['Logado']) || $_SESSION['Logado'] != true || $_SESSION['Nivel'] != 'Empresa') {
            header('Location: index.php');
            exit;
        }
    ?>

    <header class="Cabecalho">
        <a href="index.php"><img src="Imagens/seta-esquerda.png" alt="Voltar"></a>
        <a href="perfil.php"><img src="Imagens/sair.png" alt="Sair"></a>
    </header>

    <nav class="Pagina">
        <form class="Registro" id="formRegistro" action="PHP/registroSolicitacao.php" method="POST">
            <h3>Nova Solicitação</h3>

            <p>Coleta</p>
            <input type="date" name="data" placeholder="Data da Coleta" required>
            <div class="Row">
                <input type="text" name="material" placeholder="Material" required>
            	<input type="number" name="peso" placeholder="Peso" required>
            </div>

            <p>Endereço de Coleta</p>
            <input type="text" name="cepColeta" id="cepColeta" placeholder="CEP" maxlength="8" minlength="8" required>
            <input type="text" name="logradouroColeta" id="logradouroColeta" placeholder="Logradouro" required readonly>
            <input type="text" name="bairroColeta" id="bairroColeta" placeholder="Bairro" required readonly>
            <input type="text" name="cidadeColeta" id="cidadeColeta" placeholder="Cidade" required readonly>
            <div class="Row">
                <input type="text" name="estadoColeta" id="estadoColeta" placeholder="Estado" maxlength="2" minlength="2" required readonly>
                <input type="text" name="numeroColeta" placeholder="Número" required>
           	</div>
            <input type="text" name="complementoColeta" placeholder="Complemento">

            <p>Endereço de Entrega</p>
            <input type="text" name="cepEntrega" id="cepEntrega" placeholder="CEP" maxlength="8" minlength="8" required>
            <input type="text" name="logradouroEntrega" id="logradouroEntrega" placeholder="Logradouro" required readonly>
            <input type="text" name="bairroEntrega" id="bairroEntrega" placeholder="Bairro" required readonly>
            <input type="text" name="cidadeEntrega" id="cidadeEntrega" placeholder="Cidade" required readonly>
            <div class="Row">    
            	<input type="text" name="estadoEntrega" id="estadoEntrega" placeholder="Estado" maxlength="2" minlength="2" required readonly>
                <input type="text" name="numeroEntrega" placeholder="Número" required>    
            </div>
            <input type="text" name="complementoEntrega" placeholder="Complemento">

            <p>Informações Adicionais</p>
            <div class="Row">
                <input type="tel" name="telefone" placeholder="Telefone" maxlength="11" required>
            	<input type="number" name="valor" placeholder="Valor" required>
            </div>
			
            <span id="mensagem"></span>
            <button type="submit">Registrar</button>
        </form>
    
        <script src="JS/registroSolicitacao.js"></script>
    </nav>

	<footer class="Rodape">
        <p>© 2026 SRT</p>
	</footer>
</body>
</html>