
const formulario = document.getElementById('formRegistro');
const mensagem = document.getElementById('mensagem');

formulario.addEventListener('submit', async (event) => {
    event.preventDefault();

    mensagem.textContent = '';

    const senha = formulario.senha.value;
    const confirmarSenha = formulario.confirmarSenha.value;

    // Validação da senha
    const senhaValida =
        senha.length >= 8 &&
        /[A-Z]/.test(senha) &&
        /[a-z]/.test(senha) &&
        /[0-9]/.test(senha) &&
        /[^A-Za-z0-9]/.test(senha);

    if (!senhaValida) {
        mensagem.textContent = 'A senha deve ter 8 caracteres, letras maiúsculas e minúsculas, números e símbolos.';
        return;
    }

    if (senha !== confirmarSenha) {
        mensagem.textContent = 'As senhas não coincidem.';
        return;
    }

    // Envio para o PHP
    try {
        const resposta = await fetch(formulario.action, {
            method: 'POST',
            body: new FormData(formulario)
        });

        const dados = await resposta.json();

        if (dados.sucesso) {
            mensagem.textContent = dados.mensagem;
            formulario.reset();
        } else {
            mensagem.textContent = dados.mensagem;
        }

    } catch (erro) {
        mensagem.textContent = 'Erro ao conectar com o servidor.';
    }
});
