const formulario = document.getElementById('formRegistro');
const mensagem = document.getElementById('mensagem');

// Função genérica para buscar CEP
async function buscarCep(cepInput, prefixo) {
    const cep = cepInput.value.replace(/\D/g, ''); // remove tudo que não for número

    if (cep.length !== 8) {
        return; // só busca quando tiver 8 dígitos
    }

    try {
        const response = await fetch('https://viacep.com.br/ws/' + cep + '/json/');
        const data = await response.json();

        if (data.erro) {
            mensagem.textContent = 'CEP de' + prefixo + ' não encontrado.';
            limparCampos(prefixo);
            return;
        }

        // Preenche os campos automaticamente
        document.getElementById('logradouro'+prefixo).value = data.logradouro || '';
        document.getElementById('bairro'+prefixo).value = data.bairro || '';
        document.getElementById('cidade'+prefixo).value = data.localidade || '';
        document.getElementById('estado'+prefixo).value = data.uf || '';

        mensagem.textContent = ''; // limpa mensagem de erro
    } catch (error) {
        mensagem.textContent = 'Erro ao consultar o CEP. Tente novamente.';
        console.error(error);
    }
}

// Limpa os campos caso o CEP seja inválido
function limparCampos(prefixo) {
    document.getElementById('logradouro'+prefixo).value = '';
    document.getElementById('bairro'+prefixo).value = '';
    document.getElementById('cidade'+prefixo).value = '';
    document.getElementById('estado'+prefixo).value = '';
}

// Eventos nos campos de CEP
document.getElementById('cepColeta').addEventListener('blur', function () {
    buscarCep(this, 'Coleta');
});

document.getElementById('cepEntrega').addEventListener('blur', function () {
    buscarCep(this, 'Entrega');
});

// Também permite buscar ao digitar (quando completar 8 dígitos)
document.getElementById('cepColeta').addEventListener('input', function () {
    if (this.value.replace(/\D/g, '').length === 8) {
        buscarCep(this, 'Coleta');
    }
});

document.getElementById('cepEntrega').addEventListener('input', function () {
    if (this.value.replace(/\D/g, '').length === 8) {
        buscarCep(this, 'Entrega');
    }
});

// Validação e envio do formulário
formulario.addEventListener('submit', async (event) => {
    event.preventDefault();
    mensagem.textContent = '';

    const telefone = formulario.telefone.value.trim();
    const data = formulario.data.value.trim();

    // Validação do telefone
    const telefoneRegex = /^\d{10,11}$/;
    if (!telefoneRegex.test(telefone)) {
        mensagem.textContent = 'O telefone deve ter 10 ou 11 dígitos.';
        return;
    }

    // Validação da data
    const hoje = new Date();
    hoje.setHours(0, 0, 0, 0);
    const dataSelecionada = new Date(data + 'T00:00:00');

    if (dataSelecionada < hoje) {
        mensagem.textContent = 'A data de coleta não pode ser anterior à data atual.';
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