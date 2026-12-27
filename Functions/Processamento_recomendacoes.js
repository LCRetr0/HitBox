const formRecomendacao = document.getElementById('formRecomendacao');
const btnSubmit = document.getElementById('btn-submit');
const btnCancelar = document.getElementById('btn-cancelar');
const formTitulo = document.getElementById('form-titulo');

formRecomendacao.addEventListener('submit', async (e) => {
    e.preventDefault();

    const id = document.getElementById('recomendacao_id').value;
    const dados = {
        id: id ? parseInt(id) : null,
        titulo: document.getElementById('titulo').value,
        descricao: document.getElementById('descricao').value,
        imagem_url: document.getElementById('imagem_url').value,
        link_afiliado: document.getElementById('link_afiliado').value
    };

    const url = id ? './api/atualizar_recomendacao.php' : './api/salvar_recomendacao.php';

    try {
        const resposta = await fetch(url, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(dados)
        });

        const resultado = await resposta.json();
        if (resultado.sucesso) {
            alert('Salvo com sucesso!');
            location.reload();
        } else {
            alert('Erro: ' + resultado.mensagem);
        }
    } catch (erro) {
        console.error('Erro na requisição:', erro);
    }
});

function preencherEdicaoRecomendacao(r) {
    document.getElementById('recomendacao_id').value = r.id;
    document.getElementById('titulo').value = r.titulo;
    document.getElementById('descricao').value = r.descricao;
    document.getElementById('imagem_url').value = r.imagem_url;
    document.getElementById('link_afiliado').value = r.link_afiliado;

    formTitulo.textContent = 'Editar Recomendação';
    btnSubmit.textContent = 'Salvar Alterações';
    btnCancelar.style.display = 'block';
}

function limparFormularioRecomendacao() {
    formRecomendacao.reset();
    document.getElementById('recomendacao_id').value = '';
    formTitulo.textContent = 'Nova Recomendação';
    btnSubmit.textContent = 'Cadastrar Recomendação';
    btnCancelar.style.display = 'none';
}

async function deletarRecomendacao(id) {
    if (!confirm('Deseja realmente deletar esta recomendação?')) return;

    try {
        const resposta = await fetch('./api/deletar_recomendacao.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ id })
        });

        const resultado = await resposta.json();
        if (resultado.sucesso) {
            location.reload();
        } else {
            alert('Erro ao deletar: ' + resultado.mensagem);
        }
    } catch (erro) {
        console.error('Erro ao deletar:', erro);
    }
}