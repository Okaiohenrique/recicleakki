<?php
include "../../conexao.php";
session_start();

// CONSULTA COLETAS + USUÁRIOS
$sql = "SELECT c.*, u.nome, u.sobrenome
        FROM coleta c
        JOIN usuarios u ON c.usuario_id = u.id
        ORDER BY c.id DESC";

$resultado = $conexao->query($sql);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Gerenciar Coletas</title>
<link rel="stylesheet" href="../css/dashboard.css">
<link rel="stylesheet" href="../css/coletas.css">
<link rel="stylesheet" href="../css/sidebar.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

<!-- SIDEBAR -->
<?php include "../sidebar.php"; ?>

<!-- CONTEÚDO PRINCIPAL -->
<div class="content">
    <!-- CABEÇALHO -->
    <div class="content-header">
        <h2 class="titulo">Gerenciar Coletas</h2>
        <div class="controles">
            <button class="botao-filtro" id="btnFiltrar">
                <i class="fas fa-filter"></i> Filtrar
            </button>
            <button class="botao-filtro" id="btnExportar">
                <i class="fas fa-download"></i> Exportar
            </button>
        </div>
    </div>

    <!-- MODAL DE FILTRO -->
    <div class="modal-filtro" id="modalFiltro">
        <div class="modal-conteudo">
            <div class="modal-cabecalho">
                <h3><i class="fas fa-filter"></i> Filtrar Coletas</h3>
                <button class="fechar-modal" id="fecharFiltro">&times;</button>
            </div>
            <div class="modal-corpo">
                <div class="filtro-grupo">
                    <label for="filtroStatus"><i class="fas fa-tag"></i> Status</label>
                    <select id="filtroStatus" class="filtro-select">
                        <option value="todos">Todos os Status</option>
                        <option value="pendente">Pendente</option>
                        <option value="aprovado">Aprovado</option>
                        <option value="agendado">Agendado</option>
                        <option value="a_caminho">A caminho</option>
                        <option value="realizado">Realizado</option>
                    </select>
                </div>
                
                <div class="filtro-grupo">
                    <label for="filtroNivel"><i class="fas fa-chart-line"></i> Nível de Lixo</label>
                    <select id="filtroNivel" class="filtro-select">
                        <option value="todos">Todos os Níveis</option>
                        <option value="baixo">Baixo</option>
                        <option value="medio">Médio</option>
                        <option value="alto">Alto</option>
                    </select>
                </div>
                
                <div class="filtro-grupo">
                    <label for="filtroData"><i class="fas fa-calendar"></i> Período</label>
                    <select id="filtroData" class="filtro-select">
                        <option value="todos">Todos os períodos</option>
                        <option value="hoje">Hoje</option>
                        <option value="semana">Esta semana</option>
                        <option value="mes">Este mês</option>
                        <option value="30dias">Últimos 30 dias</option>
                    </select>
                </div>
            </div>
            <div class="modal-rodape">
                <button class="botao-secundario" id="limparFiltros">Limpar Filtros</button>
                <button class="botao-principal" id="aplicarFiltros">Aplicar Filtros</button>
            </div>
        </div>
    </div>

    <!-- MODAL DE EXPORTAÇÃO -->
    <div class="modal-exportar" id="modalExportar">
        <div class="modal-conteudo">
            <div class="modal-cabecalho">
                <h3><i class="fas fa-download"></i> Exportar Dados</h3>
                <button class="fechar-modal" id="fecharExportar">&times;</button>
            </div>
            <div class="modal-corpo">
                <p>Escolha o formato para exportar os dados das coletas:</p>
                
                <div class="formato-opcoes">
                    <label class="formato-option">
                        <input type="radio" name="formato" value="csv" checked>
                        <div class="formato-card">
                            <i class="fas fa-file-csv"></i>
                            <span>CSV</span>
                            <small>Excel, Google Sheets</small>
                        </div>
                    </label>
                    
                    <label class="formato-option">
                        <input type="radio" name="formato" value="pdf">
                        <div class="formato-card">
                            <i class="fas fa-file-pdf"></i>
                            <span>PDF</span>
                            <small>Para impressão</small>
                        </div>
                    </label>
                    
                    <label class="formato-option">
                        <input type="radio" name="formato" value="json">
                        <div class="formato-card">
                            <i class="fas fa-code"></i>
                            <span>JSON</span>
                            <small>Para sistemas</small>
                        </div>
                    </label>
                </div>
                
                <div class="exportar-opcoes">
                    <label class="checkbox-container">
                        <input type="checkbox" id="incluirTodos" checked>
                        <span class="checkmark"></span>
                        Incluir todas as coletas
                    </label>
                    
                    <label class="checkbox-container">
                        <input type="checkbox" id="apenasAtivas">
                        <span class="checkmark"></span>
                        Apenas coletas ativas
                    </label>
                </div>
            </div>
            <div class="modal-rodape">
                <button class="botao-secundario" id="cancelarExportar">Cancelar</button>
                <button class="botao-principal" id="confirmarExportar">
                    <i class="fas fa-download"></i> Baixar
                </button>
            </div>
        </div>
    </div>

    <!-- ESTATÍSTICAS -->
    <div class="estatisticas">
        <div class="card-estatistica">
            <h3>Total de Coletas</h3>
            <p class="valor">156</p>
        </div>
        <div class="card-estatistica">
            <h3>Pendentes</h3>
            <p class="valor">23</p>
        </div>
        <div class="card-estatistica">
            <h3>Em Andamento</h3>
            <p class="valor">12</p>
        </div>
        <div class="card-estatistica">
            <h3>Concluídas</h3>
            <p class="valor">121</p>
        </div>
    </div>

    <!-- TABELA -->
    <div class="tabela-coletas-container">
        <table class="tabela-coletas" id="tabelaColetas">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Usuário</th>
                    <th>Localização</th>
                    <th>Nível</th>
                    <th>Observação</th>
                    <th>Status</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody id="tabelaCorpo">
                <!-- As linhas serão geradas pelo JavaScript -->
            </tbody>
        </table>
    </div>

    <!-- MENSAGEM DE FILTRO -->
    <div class="mensagem-filtro" id="mensagemFiltro" style="display: none;">
        <p><i class="fas fa-info-circle"></i> Exibindo <span id="quantidadeFiltrada">0</span> coletas com filtro aplicado.</p>
        <button class="botao-remover-filtro" id="removerFiltro">
            <i class="fas fa-times"></i> Remover filtro
        </button>
    </div>

</div>

<!-- CSS ADICIONAL PARA OS MODAIS -->
<style>
/* MODAL */
.modal-filtro,
.modal-exportar {
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.5);
    z-index: 1000;
    justify-content: center;
    align-items: center;
    animation: fadeIn 0.3s ease-out;
}

.modal-filtro.ativo,
.modal-exportar.ativo {
    display: flex;
}

.modal-conteudo {
    background: white;
    border-radius: 12px;
    width: 90%;
    max-width: 500px;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
    animation: slideUp 0.3s ease-out;
}

@keyframes slideUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.modal-cabecalho {
    padding: 1.5rem;
    border-bottom: 1px solid #e9ecef;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.modal-cabecalho h3 {
    margin: 0;
    color: #2ebf85;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.fechar-modal {
    background: none;
    border: none;
    font-size: 1.8rem;
    color: #6c757d;
    cursor: pointer;
    padding: 0;
    line-height: 1;
    transition: color 0.2s;
}

.fechar-modal:hover {
    color: #2ebf85;
}

.modal-corpo {
    padding: 1.5rem;
}

.modal-rodape {
    padding: 1.5rem;
    border-top: 1px solid #e9ecef;
    display: flex;
    justify-content: flex-end;
    gap: 0.75rem;
}

/* FORMULÁRIOS DE FILTRO */
.filtro-grupo {
    margin-bottom: 1.5rem;
}

.filtro-grupo label {
    display: block;
    margin-bottom: 0.5rem;
    font-weight: 600;
    color: #333;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.filtro-select {
    width: 100%;
    padding: 0.75rem;
    border: 1px solid #ced4da;
    border-radius: 6px;
    font-size: 1rem;
    transition: border-color 0.2s;
    background: white;
}

.filtro-select:focus {
    outline: none;
    border-color: #2ebf85;
    box-shadow: 0 0 0 0.2rem rgba(46, 191, 133, 0.25);
}

/* OPÇÕES DE EXPORTAÇÃO */
.formato-opcoes {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 1rem;
    margin: 1.5rem 0;
}

.formato-option input {
    display: none;
}

.formato-card {
    padding: 1rem;
    border: 2px solid #e9ecef;
    border-radius: 8px;
    text-align: center;
    cursor: pointer;
    transition: all 0.2s;
}

.formato-card i {
    font-size: 2rem;
    color: #6c757d;
    margin-bottom: 0.5rem;
    display: block;
}

.formato-card span {
    display: block;
    font-weight: 600;
    margin-bottom: 0.25rem;
}

.formato-card small {
    color: #6c757d;
    font-size: 0.8rem;
}

.formato-option input:checked + .formato-card {
    border-color: #2ebf85;
    background: #f0f9f5;
}

.formato-option input:checked + .formato-card i {
    color: #2ebf85;
}

/* CHECKBOXES */
.checkbox-container {
    display: block;
    position: relative;
    padding-left: 2rem;
    margin-bottom: 1rem;
    cursor: pointer;
    user-select: none;
}

.checkbox-container input {
    position: absolute;
    opacity: 0;
    cursor: pointer;
}

.checkmark {
    position: absolute;
    top: 0;
    left: 0;
    height: 1.25rem;
    width: 1.25rem;
    background-color: #eee;
    border-radius: 4px;
    transition: all 0.2s;
}

.checkbox-container:hover input ~ .checkmark {
    background-color: #ccc;
}

.checkbox-container input:checked ~ .checkmark {
    background-color: #2ebf85;
}

.checkmark:after {
    content: "";
    position: absolute;
    display: none;
}

.checkbox-container input:checked ~ .checkmark:after {
    display: block;
}

.checkbox-container .checkmark:after {
    left: 7px;
    top: 3px;
    width: 5px;
    height: 10px;
    border: solid white;
    border-width: 0 2px 2px 0;
    transform: rotate(45deg);
}

/* BOTÕES */
.botao-principal {
    background: #2ebf85;
    color: white;
    border: none;
    padding: 0.75rem 1.5rem;
    border-radius: 6px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.2s;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.botao-principal:hover {
    background: #249664;
    transform: translateY(-1px);
}

.botao-secundario {
    background: #6c757d;
    color: white;
    border: none;
    padding: 0.75rem 1.5rem;
    border-radius: 6px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.2s;
}

.botao-secundario:hover {
    background: #5a6268;
}

/* MENSAGEM DE FILTRO */
.mensagem-filtro {
    background: #e8f7f1;
    border: 1px solid #2ebf85;
    border-radius: 8px;
    padding: 1rem 1.5rem;
    margin: 1rem auto;
    max-width: 1200px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    animation: slideIn 0.3s ease-out;
}

@keyframes slideIn {
    from {
        opacity: 0;
        transform: translateY(-10px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.mensagem-filtro p {
    margin: 0;
    color: #155724;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.botao-remover-filtro {
    background: transparent;
    border: 1px solid #2ebf85;
    color: #2ebf85;
    padding: 0.5rem 1rem;
    border-radius: 4px;
    font-size: 0.9rem;
    cursor: pointer;
    transition: all 0.2s;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.botao-remover-filtro:hover {
    background: #2ebf85;
    color: white;
}
</style>

<script>
// DADOS DAS COLETAS
const coletas = [
    {
        id: 102,
        usuario: "Maria Silva",
        localizacao: "Rua das Flores, 123 - Centro",
        nivel: "Alto",
        observacao: "Lixo acumulado há mais de 2 semanas",
        status: "pendente",
        data: "2024-01-15"
    },
    {
        id: 101,
        usuario: "João Santos",
        localizacao: "Av. Paulista, 1000 - Bela Vista",
        nivel: "Médio",
        observacao: "Container de recicláveis cheio",
        status: "aprovado",
        data: "2024-01-14"
    },
    {
        id: 100,
        usuario: "Ana Oliveira",
        localizacao: "Rua Vergueiro, 1500 - Liberdade",
        nivel: "Baixo",
        observacao: "Ponto de coleta de eletrônicos",
        status: "agendado",
        data: "2024-01-13"
    },
    {
        id: 99,
        usuario: "Carlos Mendes",
        localizacao: "Rua Augusta, 500 - Consolação",
        nivel: "Alto",
        observacao: "Lixo orgânico com odor forte",
        status: "a_caminho",
        data: "2024-01-12"
    },
    {
        id: 98,
        usuario: "Fernanda Costa",
        localizacao: "Rua da Consolação, 2000 - Jardins",
        nivel: "Médio",
        observacao: "Coleta seletiva - plástico e papel",
        status: "realizado",
        data: "2024-01-11"
    },
    {
        id: 97,
        usuario: "Roberto Alves",
        localizacao: "Av. Rebouças, 800 - Pinheiros",
        nivel: "Baixo",
        observacao: "Pilhas e baterias para descarte",
        status: "pendente",
        data: "2024-01-10"
    },
    {
        id: 96,
        usuario: "Patrícia Lima",
        localizacao: "Rua Oscar Freire, 900 - Cerqueira César",
        nivel: "Médio",
        observacao: "Entulho de construção",
        status: "aprovado",
        data: "2024-01-09"
    },
    {
        id: 95,
        usuario: "Marcos Santos",
        localizacao: "Alameda Santos, 700 - Jardim Paulista",
        nivel: "Alto",
        observacao: "Móveis velhos para descarte",
        status: "agendado",
        data: "2024-01-08"
    }
];

// FILTROS ATIVOS
let filtrosAtivos = {
    status: 'todos',
    nivel: 'todos',
    data: 'todos'
};

// FUNÇÃO PARA RENDERIZAR A TABELA
function renderizarTabela(coletasParaExibir = coletas) {
    const tabelaCorpo = document.getElementById('tabelaCorpo');
    tabelaCorpo.innerHTML = '';
    
    coletasParaExibir.forEach(coleta => {
        const statusText = {
            'pendente': 'Pendente',
            'aprovado': 'Aprovado',
            'agendado': 'Agendado',
            'a_caminho': 'A caminho',
            'realizado': 'Realizado'
        };
        
        const row = document.createElement('tr');
        row.innerHTML = `
            <td data-label="ID">${coleta.id}</td>
            <td data-label="Usuário">${coleta.usuario}</td>
            <td data-label="Localização">${coleta.localizacao}</td>
            <td data-label="Nível">${coleta.nivel}</td>
            <td data-label="Observação">${coleta.observacao}</td>
            <td data-label="Status"><span class="status ${coleta.status}">${statusText[coleta.status]}</span></td>
            <td data-label="Ações" class="acoes">
                <a href="#" onclick="atualizarStatus(${coleta.id}, 'aprovado')"><i class="fas fa-check"></i> Aprovar</a>
                <a href="#" onclick="atualizarStatus(${coleta.id}, 'agendado')"><i class="fas fa-calendar"></i> Agendar</a>
                <a href="#" onclick="atualizarStatus(${coleta.id}, 'a_caminho')"><i class="fas fa-truck"></i> A caminho</a>
                <a href="#" onclick="atualizarStatus(${coleta.id}, 'realizado')"><i class="fas fa-flag-checkered"></i> Finalizar</a>
            </td>
        `;
        tabelaCorpo.appendChild(row);
    });
    
    // Atualizar contador
    document.getElementById('quantidadeFiltrada').textContent = coletasParaExibir.length;
    
    // Atualizar estatísticas
    atualizarEstatisticas(coletasParaExibir);
}

// FUNÇÃO PARA ATUALIZAR ESTATÍSTICAS
function atualizarEstatisticas(coletasParaExibir) {
    const total = coletasParaExibir.length;
    const pendentes = coletasParaExibir.filter(c => c.status === 'pendente').length;
    const emAndamento = coletasParaExibir.filter(c => c.status === 'aprovado' || c.status === 'agendado' || c.status === 'a_caminho').length;
    const concluidas = coletasParaExibir.filter(c => c.status === 'realizado').length;
    
    document.querySelectorAll('.card-estatistica .valor')[0].textContent = total;
    document.querySelectorAll('.card-estatistica .valor')[1].textContent = pendentes;
    document.querySelectorAll('.card-estatistica .valor')[2].textContent = emAndamento;
    document.querySelectorAll('.card-estatistica .valor')[3].textContent = concluidas;
}

// FUNÇÃO PARA APLICAR FILTROS
function aplicarFiltros() {
    let coletasFiltradas = [...coletas];
    
    // Filtrar por status
    if (filtrosAtivos.status !== 'todos') {
        coletasFiltradas = coletasFiltradas.filter(coleta => 
            coleta.status === filtrosAtivos.status
        );
    }
    
    // Filtrar por nível
    if (filtrosAtivos.nivel !== 'todos') {
        const nivelMap = {
            'baixo': 'Baixo',
            'medio': 'Médio',
            'alto': 'Alto'
        };
        coletasFiltradas = coletasFiltradas.filter(coleta => 
            coleta.nivel === nivelMap[filtrosAtivos.nivel]
        );
    }
    
    // Filtrar por data
    if (filtrosAtivos.data !== 'todos') {
        const hoje = new Date();
        coletasFiltradas = coletasFiltradas.filter(coleta => {
            const dataColeta = new Date(coleta.data);
            
            switch(filtrosAtivos.data) {
                case 'hoje':
                    return dataColeta.toDateString() === hoje.toDateString();
                case 'semana':
                    const semanaAtras = new Date();
                    semanaAtras.setDate(semanaAtras.getDate() - 7);
                    return dataColeta >= semanaAtras;
                case 'mes':
                    const mesAtras = new Date();
                    mesAtras.setMonth(mesAtras.getMonth() - 1);
                    return dataColeta >= mesAtras;
                case '30dias':
                    const trintaDiasAtras = new Date();
                    trintaDiasAtras.setDate(trintaDiasAtras.getDate() - 30);
                    return dataColeta >= trintaDiasAtras;
                default:
                    return true;
            }
        });
    }
    
    renderizarTabela(coletasFiltradas);
    
    // Mostrar mensagem de filtro se algum filtro estiver ativo
    const algumFiltroAtivo = Object.values(filtrosAtivos).some(valor => valor !== 'todos');
    const mensagemFiltro = document.getElementById('mensagemFiltro');
    
    if (algumFiltroAtivo) {
        mensagemFiltro.style.display = 'flex';
    } else {
        mensagemFiltro.style.display = 'none';
    }
}

// FUNÇÃO PARA ATUALIZAR STATUS (SIMULAÇÃO)
function atualizarStatus(id, novoStatus) {
    event.preventDefault();
    
    const statusText = {
        'pendente': 'Pendente',
        'aprovado': 'Aprovado',
        'agendado': 'Agendado',
        'a_caminho': 'A caminho',
        'realizado': 'Realizado'
    };
    
    // Encontrar e atualizar a coleta
    const index = coletas.findIndex(c => c.id === id);
    if (index !== -1) {
        coletas[index].status = novoStatus;
    }
    
    // Reaplicar filtros
    aplicarFiltros();
    
    // Mostrar mensagem
    alert(`Coleta #${id} atualizada para status: ${statusText[novoStatus]}`);
    
    return false;
}

// FUNÇÃO PARA EXPORTAR DADOS
function exportarDados() {
    const formato = document.querySelector('input[name="formato"]:checked').value;
    const incluirTodos = document.getElementById('incluirTodos').checked;
    const apenasAtivas = document.getElementById('apenasAtivas').checked;
    
    let dadosParaExportar = [...coletas];
    
    if (apenasAtivas && !incluirTodos) {
        dadosParaExportar = dadosParaExportar.filter(c => 
            c.status !== 'realizado'
        );
    }
    
    // Aplicar filtros atuais se não for "incluir todos"
    if (!incluirTodos) {
        dadosParaExportar = dadosParaExportar.filter(coleta => {
            let passaFiltro = true;
            
            if (filtrosAtivos.status !== 'todos') {
                passaFiltro = passaFiltro && coleta.status === filtrosAtivos.status;
            }
            
            if (filtrosAtivos.nivel !== 'todos') {
                const nivelMap = {
                    'baixo': 'Baixo',
                    'medio': 'Médio',
                    'alto': 'Alto'
                };
                passaFiltro = passaFiltro && coleta.nivel === nivelMap[filtrosAtivos.nivel];
            }
            
            return passaFiltro;
        });
    }
    
    // Criar conteúdo para exportação
    let conteudo = '';
    let nomeArquivo = 'coletas_';
    
    switch(formato) {
        case 'csv':
            // Cabeçalho CSV
            conteudo = 'ID,Usuário,Localização,Nível,Observação,Status,Data\n';
            
            // Dados CSV
            dadosParaExportar.forEach(coleta => {
                conteudo += `${coleta.id},"${coleta.usuario}","${coleta.localizacao}","${coleta.nivel}","${coleta.observacao}","${coleta.status}","${coleta.data}"\n`;
            });
            
            nomeArquivo += `${new Date().toISOString().split('T')[0]}.csv`;
            break;
            
        case 'pdf':
            // Simular download de PDF (em produção, geraria um PDF real)
            alert('PDF gerado com sucesso! Em produção, isso baixaria um arquivo PDF.');
            nomeArquivo += `${new Date().toISOString().split('T')[0]}.pdf`;
            return;
            
        case 'json':
            conteudo = JSON.stringify(dadosParaExportar, null, 2);
            nomeArquivo += `${new Date().toISOString().split('T')[0]}.json`;
            break;
    }
    
    // Criar e disparar download
    const blob = new Blob([conteudo], { type: formato === 'csv' ? 'text/csv' : formato === 'json' ? 'application/json' : 'application/octet-stream' });
    const url = window.URL.createObjectURL(blob);
    const a = document.createElement('a');
    a.href = url;
    a.download = nomeArquivo;
    document.body.appendChild(a);
    a.click();
    document.body.removeChild(a);
    window.URL.revokeObjectURL(url);
    
    // Fechar modal e mostrar mensagem
    fecharModalExportar();
    mostrarMensagemSucesso(`Arquivo ${formato.toUpperCase()} baixado com sucesso!`);
}

// FUNÇÃO PARA MOSTRAR MENSAGEM DE SUCESSO
function mostrarMensagemSucesso(mensagem) {
    // Criar elemento de mensagem
    const mensagemDiv = document.createElement('div');
    mensagemDiv.className = 'mensagem-sucesso';
    mensagemDiv.innerHTML = `
        <i class="fas fa-check-circle"></i>
        <span>${mensagem}</span>
        <button onclick="this.parentElement.remove()">&times;</button>
    `;
    
    // Estilos para a mensagem
    mensagemDiv.style.cssText = `
        position: fixed;
        top: 20px;
        right: 20px;
        background: #28a745;
        color: white;
        padding: 1rem 1.5rem;
        border-radius: 8px;
        display: flex;
        align-items: center;
        gap: 0.75rem;
        z-index: 9999;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        animation: slideInRight 0.3s ease-out;
    `;
    
    document.body.appendChild(mensagemDiv);
    
    // Remover automaticamente após 5 segundos
    setTimeout(() => {
        if (mensagemDiv.parentElement) {
            mensagemDiv.remove();
        }
    }, 5000);
}

// FUNÇÕES PARA ABRIR/FECHAR MODAIS
function abrirModalFiltro() {
    document.getElementById('modalFiltro').classList.add('ativo');
    // Preencher valores atuais
    document.getElementById('filtroStatus').value = filtrosAtivos.status;
    document.getElementById('filtroNivel').value = filtrosAtivos.nivel;
    document.getElementById('filtroData').value = filtrosAtivos.data;
}

function fecharModalFiltro() {
    document.getElementById('modalFiltro').classList.remove('ativo');
}

function abrirModalExportar() {
    document.getElementById('modalExportar').classList.add('ativo');
}

function fecharModalExportar() {
    document.getElementById('modalExportar').classList.remove('ativo');
}

// EVENT LISTENERS
document.addEventListener('DOMContentLoaded', function() {
    // Renderizar tabela inicial
    renderizarTabela();
    
    // Botão Filtrar
    document.getElementById('btnFiltrar').addEventListener('click', abrirModalFiltro);
    document.getElementById('fecharFiltro').addEventListener('click', fecharModalFiltro);
    
    // Botão Exportar
    document.getElementById('btnExportar').addEventListener('click', abrirModalExportar);
    document.getElementById('fecharExportar').addEventListener('click', fecharModalExportar);
    document.getElementById('cancelarExportar').addEventListener('click', fecharModalExportar);
    
    // Aplicar filtros
    document.getElementById('aplicarFiltros').addEventListener('click', function() {
        filtrosAtivos.status = document.getElementById('filtroStatus').value;
        filtrosAtivos.nivel = document.getElementById('filtroNivel').value;
        filtrosAtivos.data = document.getElementById('filtroData').value;
        aplicarFiltros();
        fecharModalFiltro();
    });
    
    // Limpar filtros
    document.getElementById('limparFiltros').addEventListener('click', function() {
        filtrosAtivos = {
            status: 'todos',
            nivel: 'todos',
            data: 'todos'
        };
        aplicarFiltros();
        fecharModalFiltro();
    });
    
    // Remover filtro
    document.getElementById('removerFiltro').addEventListener('click', function() {
        filtrosAtivos = {
            status: 'todos',
            nivel: 'todos',
            data: 'todos'
        };
        aplicarFiltros();
    });
    
    // Confirmar exportação
    document.getElementById('confirmarExportar').addEventListener('click', exportarDados);
    
    // Fechar modais ao clicar fora
    window.addEventListener('click', function(event) {
        const modalFiltro = document.getElementById('modalFiltro');
        const modalExportar = document.getElementById('modalExportar');
        
        if (event.target === modalFiltro) {
            fecharModalFiltro();
        }
        
        if (event.target === modalExportar) {
            fecharModalExportar();
        }
    });
});
</script>

<script src="../js/sidebar.js"></script>
</body>
</html>