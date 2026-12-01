
const formulario = document.getElementById('formLogin');
const mensagem = document.getElementById('mensagem');

formulario.addEventListener('submit', async (event) => {
    event.preventDefault();

    mensagem.textContent = '';

    const email = formulario.email.value.trim();
    const senha = formulario.senha.value;

    // Validação do email
    const emailValido = /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);

    if (!emailValido) {
        mensagem.textContent = 'Informe um email válido.';
        return;
    }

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

    // Envio para o PHP
    try {
        const resposta = await fetch(formulario.action, {
            method: 'POST',
            body: new FormData(formulario)
        });

        const dados = await resposta.json();

        if (dados.sucesso) {
            window.location.href = dados.redirect;
        } else {
            mensagem.textContent = dados.mensagem;
        }

    } catch (erro) {
        mensagem.textContent = 'Erro ao conectar com o servidor.';
    }
});
