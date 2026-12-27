document.addEventListener('DOMContentLoaded', function () {
    const formNoticia = document.getElementById('formNoticia');

    async function registrarLogNoServidor(nivel, mensagem) {
        try {
            await fetch('Functions/salvar_log.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ nivel: nivel, mensagem: mensagem })
            });
        } catch (e) {
            console.error("Falha ao salvar log no servidor:", e);
        }
    }

    registrarLogNoServidor('info', 'Usuário abriu a tela de cadastro.');

    if (formNoticia) {
        formNoticia.addEventListener('submit', async function (event) {
            event.preventDefault();

            registrarLogNoServidor('info', "Inicializando o Processamento do Formulário...");

            
            const id = document.getElementById('noticia_id') ? document.getElementById('noticia_id').value : '';

            
            const dadosNoticia = {
                id: id ? parseInt(id) : null,
                titulo: document.getElementById('titulo').value,
                subtitulo: document.getElementById('subtitulo').value,
                conteudo: document.getElementById('conteudo').value,
                foto_capa: document.getElementById('foto_capa').value,
                link_amigavel: document.getElementById('link_amigavel').value,
                destaque: document.getElementById('destaque').checked ,
                categoria: document.getElementById('categoria').value
            };

           
            const urlEndpoint = id ? 'Functions/editarnoticia.php' : 'Functions/salvardados.php';

            try {
                const resposta = await fetch(urlEndpoint, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify(dadosNoticia)
                });

                const resultado = await resposta.json();

                if (resposta.ok) {
                    alert(resultado.mensagem || 'Operação realizada com sucesso!');
                    registrarLogNoServidor('info', 'Operação realizada com sucesso.');
                    formNoticia.reset(); 
                    location.reload();
                } else {
                    alert('Erro: ' + (resultado.erro || 'Erro desconhecido'));
                }

            } catch (erro) {
                console.error('Erro na requisição:', erro);
                alert('Não foi possível conectar ao servidor.');
            }
        });
    }
});

function preencherEdicao(noticia) {
    document.getElementById('noticia_id').value = noticia.id;
    document.getElementById('titulo').value = noticia.titulo;
    document.getElementById('subtitulo').value = noticia.subtitulo || '';
    document.getElementById('conteudo').value = noticia.conteudo || '';
    document.getElementById('foto_capa').value = noticia.foto_capa || '';
    document.getElementById('link_amigavel').value = noticia.link_amigavel || '';
    document.getElementById('destaque').checked = (noticia.destaque == 1 || noticia.destaque === true);
    document.getElementById('categoria').value = noticia.categoria || '';
    const formTitulo = document.getElementById('form-titulo');
    const btnSubmit = document.getElementById('btn-submit');
    const btnCancelar = document.getElementById('btn-cancelar');

    if (formTitulo) formTitulo.textContent = 'Editar Notícia #' + noticia.id;
    if (btnSubmit) btnSubmit.textContent = 'Salvar Alterações';
    if (btnCancelar) btnCancelar.style.display = 'block';

    window.scrollTo({ top: 0, behavior: 'smooth' });
}
async function editarNoticia(idNoticia, dadosAtualizados) {
    try {
        const resposta = await fetch('Functions/editarnoticia.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ id: idNoticia, ...dadosAtualizados })
        });
        
        const resultado = await resposta.json();
        if (resposta.ok) {
            alert(resultado.mensagem);
            location.reload();
        } else {
            alert('Erro: ' + resultado.erro);
        }
    } catch (erro) {
        console.error('Erro na requisição de edição:', erro);
    }
}

async function deletarNoticia(idNoticia) {
    if (!confirm("Tem certeza que deseja excluir esta notícia?")) return;

    try {
        const resposta = await fetch('Functions/deletarnoticia.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ id: idNoticia })
        });
        
        const resultado = await resposta.json();
        if (resposta.ok) {
            alert(resultado.mensagem);
            location.reload();
        } else {
            alert('Erro: ' + resultado.erro);
        }
    } catch (erro) {
        console.error('Erro na requisição de exclusão:', erro);
    }
}

function limparFormulario() {
    const formNoticia = document.getElementById('formNoticia');
    if (formNoticia) formNoticia.reset();
    const idField = document.getElementById('noticia_id');
    if (idField) idField.value = '';
    
    const formTitulo = document.getElementById('form-titulo');
    const btnSubmit = document.getElementById('btn-submit');
    const btnCancelar = document.getElementById('btn-cancelar');

    if (formTitulo) formTitulo.textContent = 'Nova Notícia';
    if (btnSubmit) btnSubmit.textContent = 'Cadastrar Notícia';
    if (btnCancelar) btnCancelar.style.display = 'none';
}