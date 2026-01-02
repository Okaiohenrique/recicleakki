<?php
include "../conexao.php";

// saldo da carteira do usuário
$stmt = $conexao->prepare(
    "SELECT saldo FROM carteira_reciclecoin WHERE usuario_id = ?",
);
$stmt->bind_param("i", $_SESSION["usuario_id"]);
$stmt->execute();
$dados = $stmt->get_result();

$saldo_reciclecoin = 0;
if ($dados->num_rows > 0) {
    $saldo_reciclecoin = $dados->fetch_assoc()["saldo"];
}

// Função para contar registros com tratamento de erro
function getCount($conexao, $table, $where = "")
{
    try {
        $sql = "SELECT COUNT(*) AS total FROM $table";
        if (!empty($where)) {
            $sql .= " WHERE $where";
        }
        $q = $conexao->query($sql);
        if ($q) {
            return $q->fetch_assoc()["total"];
        }
        return 0;
    } catch (Exception $e) {
        return 0;
    }
}

// Função para calcular crescimento percentual
function getGrowth(
    $conexao,
    $table,
    $dateField,
    $currentPeriod = "30 DAY",
    $previousPeriod = "60 DAY",
) {
    try {
        // Período atual
        $sqlCurrent = "SELECT COUNT(*) AS current_count FROM $table
                      WHERE $dateField >= DATE_SUB(NOW(), INTERVAL $currentPeriod)";
        $qCurrent = $conexao->query($sqlCurrent);
        $current = $qCurrent ? $qCurrent->fetch_assoc()["current_count"] : 0;

        // Período anterior
        $sqlPrevious = "SELECT COUNT(*) AS previous_count FROM $table
                       WHERE $dateField BETWEEN DATE_SUB(NOW(), INTERVAL $previousPeriod)
                       AND DATE_SUB(NOW(), INTERVAL $currentPeriod)";
        $qPrevious = $conexao->query($sqlPrevious);
        $previous = $qPrevious
            ? $qPrevious->fetch_assoc()["previous_count"]
            : 0;

        if ($previous > 0) {
            return round((($current - $previous) / $previous) * 100, 1);
        }
        return $current > 0 ? 100 : 0;
    } catch (Exception $e) {
        return 0;
    }
}

// Dados para gráficos
$last7Days = [];
$usersData = [];
$coletasData = [];
$pedidosData = [];

// Preparar dados dos últimos 7 dias
for ($i = 6; $i >= 0; $i--) {
    $date = date("Y-m-d", strtotime("-$i days"));
    $last7Days[] = date("d/m", strtotime("-$i days"));

    // Usuários por dia
    $usersDay = getCount($conexao, "usuarios", "DATE(criado_em) = '$date'");
    $usersData[] = $usersDay;

    // Coletas por dia
    $coletasDay = getCount($conexao, "coleta", "DATE(aviso_data) = '$date'");
    $coletasData[] = $coletasDay;

    // Pedidos por dia
    $pedidosDay = getCount($conexao, "pedidos", "DATE(criado_em) = '$date'");
    $pedidosData[] = $pedidosDay;
}

// Estatísticas principais
$totalUsuarios = getCount($conexao, "usuarios");
$totalProdutos = getCount($conexao, "produtos");
$totalColetas = getCount($conexao, "coleta");
$totalChats = getCount($conexao, "chat");
$totalPedidos = getCount($conexao, "pedidos");
$totalInteresse = getCount($conexao, "interesse");

// Usuários pendentes de aprovação
$usuariosPendentes = getCount($conexao, "usuarios", "status = 'pendente'");

// Coletas pendentes
$coletasPendentes = getCount($conexao, "coleta", "status = 'pendente'");

// Receita total (soma dos pedidos pagos, enviados e entregues)
$receitaTotal = 0;
try {
    $sqlReceita = "SELECT SUM(total) AS total_receita FROM pedidos
                  WHERE status IN ('pago', 'enviado', 'entregue')";
    $qReceita = $conexao->query($sqlReceita);
    if ($qReceita) {
        $receitaData = $qReceita->fetch_assoc();
        $receitaTotal = $receitaData["total_receita"] ?: 0;
    }
} catch (Exception $e) {
    $receitaTotal = 0;
}

// Crescimento percentual
$growthUsuarios = getGrowth($conexao, "usuarios", "criado_em");
$growthColetas = getGrowth($conexao, "coleta", "aviso_data");
$growthPedidos = getGrowth($conexao, "pedidos", "criado_em");

// Status das coletas
$coletasStatus = [];
try {
    $sqlStatus = "SELECT status, COUNT(*) as count FROM coleta GROUP BY status";
    $qStatus = $conexao->query($sqlStatus);
    if ($qStatus) {
        while ($row = $qStatus->fetch_assoc()) {
            $coletasStatus[$row["status"]] = $row["count"];
        }
    }
} catch (Exception $e) {
    $coletasStatus = [];
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Recicleakki</title>
    <link rel="stylesheet" href="../admin/css/dashboard.css">
    <link rel="stylesheet" href="../admin/css/sidebar.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

<?php include "sidebar.php"; ?>


<section class="dashboard">
    <div class="dashboard-header">
        <h1> <i class="fas fa-chart-bar"></i> Dashboard</h1>
        <div class="date-filter">
            <select id="periodo">
                <option value="7d">Últimos 7 dias</option>
                <option value="30d" selected>Últimos 30 dias</option>
                <option value="90d">Últimos 90 dias</option>
            </select>
        </div>
    </div>

    <div class="cards">
        <div class="card card-users">
            <div class="card-icon">
                <i class="fas fa-users"></i>
            </div>
            <div class="card-content">
                <h3>Usuários</h3>
                <p class="card-number"><?php echo $totalUsuarios; ?></p>
                <div class="card-details">
                    <span class="card-trend <?php echo $growthUsuarios >= 0
                        ? "positive"
                        : "negative"; ?>">
                        <i class="fas fa-arrow-<?php echo $growthUsuarios >= 0
                            ? "up"
                            : "down"; ?>"></i>
                        <?php echo abs($growthUsuarios); ?>%
                    </span>
                    <span class="card-subtext"><?php echo $usuariosPendentes; ?> pendentes</span>
                </div>
            </div>
        </div>

        <div class="card card-products">
            <div class="card-icon">
                <i class="fas fa-recycle"></i>
            </div>
            <div class="card-content">
                <h3>Coletas</h3>
                <p class="card-number"><?php echo $totalColetas; ?></p>
                <div class="card-details">
                    <span class="card-trend <?php echo $growthColetas >= 0
                        ? "positive"
                        : "negative"; ?>">
                        <i class="fas fa-arrow-<?php echo $growthColetas >= 0
                            ? "up"
                            : "down"; ?>"></i>
                        <?php echo abs($growthColetas); ?>%
                    </span>
                    <span class="card-subtext"><?php echo $coletasPendentes; ?> pendentes</span>
                </div>
            </div>
        </div>

                    <!-- CARD RECICLECOIN -->
            <div class="card card-wallet" style="border-left: 5px solid var(--primary);">
                <div class="card-icon" style="background: var(--primary);">
                    <i class="fas fa-coins"></i>
                </div>

                <div class="card-content">
                    <h3>RecicleCoin</h3>

                    <div class="card-details">
                        <span class="card-number"><?= number_format(
                            $saldo_reciclecoin,
                            2,
                            ",",
                            ".",
                        ) ?> RC</span>
                        <span class="card-subtext">≈ R$ <?= number_format(
                            $saldo_reciclecoin,
                            2,
                            ",",
                            ".",
                        ) ?></span>
                    </div>

                    <a href="coletas/carteira.php"
                        style="
margin-top: .5rem;
display: inline-block;
padding: .4rem .7rem;
background: var(--primary);
color: white;
font-size: .8rem;
font-weight: 600;
border-radius: .5rem;
text-decoration: none;
">
                        Ver Carteira
                    </a>
                </div>
            </div>

        <div class="card card-orders">
            <div class="card-icon">
                <i class="fas fa-shopping-cart"></i>
            </div>
            <div class="card-content">
                <h3>Pedidos</h3>
                <p class="card-number"><?php echo $totalPedidos; ?></p>
                <div class="card-details">
                    <span class="card-trend <?php echo $growthPedidos >= 0
                        ? "positive"
                        : "negative"; ?>">
                        <i class="fas fa-arrow-<?php echo $growthPedidos >= 0
                            ? "up"
                            : "down"; ?>"></i>
                        <?php echo abs($growthPedidos); ?>%
                    </span>
                    <span class="card-subtext">R$ <?php echo number_format(
                        $receitaTotal,
                        2,
                        ",",
                        ".",
                    ); ?></span>
                </div>
            </div>
        </div>

        <div class="card card-chats">
            <div class="card-icon">
                <i class="fas fa-comments"></i>
            </div>
            <div class="card-content">
                <h3>Interesses</h3>
                <p class="card-number"><?php echo $totalInteresse; ?></p>
                <div class="card-details">
                    <span class="card-subtext"><?php echo getCount(
                        $conexao,
                        "interesse",
                        "status = 'pendente'",
                    ); ?> pendentes</span>
                </div>
            </div>
        </div>
    </div>

    <!-- GRÁFICOS PRINCIPAIS -->
    <div class="charts">
        <div class="chart-box">
            <div class="chart-header">
                <h2>Atividade dos Últimos 7 Dias</h2>
                <div class="chart-actions">
                    <button class="chart-btn active" data-period="7d">7 Dias</button>
                    <button class="chart-btn" data-period="30d">30 Dias</button>
                </div>
            </div>
            <canvas id="activityChart"></canvas>
        </div>

        <div class="chart-box">
            <div class="chart-header">
                <h2>Status das Coletas</h2>
            </div>
            <canvas id="coletasChart"></canvas>
        </div>
    </div>

    <!-- ESTATÍSTICAS DETALHADAS -->
    <div class="stats-grid">
        <div class="stat-card">
            <h3>Produtos</h3>
            <div class="stat-number"><?php echo $totalProdutos; ?></div>
            <div class="stat-detail">
                <span class="stat-label">Em estoque</span>
                <span class="stat-value"><?php echo getCount(
                    $conexao,
                    "produtos",
                    "estoque > 0",
                ); ?></span>
            </div>
        </div>

        <div class="stat-card">
            <h3>Chats</h3>
            <div class="stat-number"><?php echo $totalChats; ?></div>
            <div class="stat-detail">
                <span class="stat-label">Não lidas</span>
                <span class="stat-value"><?php echo getCount(
                    $conexao,
                    "chat",
                    "visualizado = 0",
                ); ?></span>
            </div>
        </div>

        <div class="stat-card">
            <h3>Nível de Lixo</h3>
            <div class="stat-number"><?php echo getCount(
                $conexao,
                "nivel_lixo",
            ); ?></div>
            <div class="stat-detail">
                <span class="stat-label">Monitoramentos</span>
                <span class="stat-value">Ativos</span>
            </div>
        </div>

        <div class="stat-card">
            <h3>Receita</h3>
            <div class="stat-number">R$ <?php echo number_format(
                $receitaTotal,
                2,
                ",",
                ".",
            ); ?></div>
            <div class="stat-detail">
                <span class="stat-label">Total</span>
                <span class="stat-value">Pedidos finalizados</span>
            </div>
        </div>
    </div>

    <!-- ATIVIDADE RECENTE -->
    <div class="recent-activity">
        <div class="activity-header">
            <h2>Atividade Recente</h2>
            <a href="#" class="view-all">Ver tudo</a>
        </div>
        <div class="activity-list">
            <?php // Últimos usuários cadastrados

try {
                $sqlRecent = "SELECT u.nome, u.email, u.criado_em, u.status
                             FROM usuarios u
                             ORDER BY u.criado_em DESC
                             LIMIT 5";
                $qRecent = $conexao->query($sqlRecent);
                if ($qRecent && $qRecent->num_rows > 0) {
                    while ($user = $qRecent->fetch_assoc()) {

                        $timeAgo = time_elapsed_string($user["criado_em"]);
                        $statusClass =
                            $user["status"] == "pendente"
                                ? "warning"
                                : "success";
                        ?>
                        <div class="activity-item">
                            <div class="activity-icon <?php echo $statusClass; ?>">
                                <i class="fas fa-user-<?php echo $statusClass ==
                                "warning"
                                    ? "clock"
                                    : "plus"; ?>"></i>
                            </div>
                            <div class="activity-details">
                                <p><?php echo $user[
                                    "nome"
                                ]; ?> - <?php echo $user["email"]; ?></p>
                                <span>Cadastrado <?php echo $timeAgo; ?> - Status: <?php echo $user[
     "status"
 ]; ?></span>
                            </div>
                        </div>
                        <?php
                    }
                }
            } catch (Exception $e) {
                echo '<div class="activity-item">Erro ao carregar atividades</div>';
            } ?>
        </div>
    </div>
</section>
<script src="js/sidebar.js"></script>
<script>
    // Gráfico de Atividade
    const activityCtx = document.getElementById('activityChart').getContext('2d');
    const activityChart = new Chart(activityCtx, {
        type: 'line',
        data: {
            labels: <?php echo json_encode($last7Days); ?>,
            datasets: [
                {
                    label: 'Novos Usuários',
                    data: <?php echo json_encode($usersData); ?>,
                    borderColor: '#2ebf85',
                    backgroundColor: 'rgba(46, 191, 133, 0.1)',
                    borderWidth: 2,
                    tension: 0.4,
                    fill: true
                },
                {
                    label: 'Coletas',
                    data: <?php echo json_encode($coletasData); ?>,
                    borderColor: '#3498db',
                    backgroundColor: 'rgba(52, 152, 219, 0.1)',
                    borderWidth: 2,
                    tension: 0.4,
                    fill: true
                },
                {
                    label: 'Pedidos',
                    data: <?php echo json_encode($pedidosData); ?>,
                    borderColor: '#9b59b6',
                    backgroundColor: 'rgba(155, 89, 182, 0.1)',
                    borderWidth: 2,
                    tension: 0.4,
                    fill: true
                }
            ]
        },
        options: {
            responsive: true,
            interaction: {
                mode: 'index',
                intersect: false,
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        stepSize: 1
                    }
                }
            }
        }
    });

    // Gráfico de Status das Coletas
    const coletasCtx = document.getElementById('coletasChart').getContext('2d');
    const coletasChart = new Chart(coletasCtx, {
        type: 'doughnut',
        data: {
            labels: ['Pendentes', 'Aprovadas', 'Agendadas', 'A Caminho', 'Realizadas'],
            datasets: [{
                data: [
                    <?php echo $coletasStatus["pendente"] ?? 0; ?>,
                    <?php echo $coletasStatus["aprovado"] ?? 0; ?>,
                    <?php echo $coletasStatus["agendado"] ?? 0; ?>,
                    <?php echo $coletasStatus["a_caminho"] ?? 0; ?>,
                    <?php echo $coletasStatus["realizado"] ?? 0; ?>
                ],
                backgroundColor: [
                    '#f39c12',
                    '#3498db',
                    '#9b59b6',
                    '#e74c3c',
                    '#2ebf85'
                ],
                borderWidth: 2,
                borderColor: '#fff'
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: 'bottom'
                }
            }
        }
    });

    // Função para tempo decorrido
    function time_elapsed_string(datetime) {
        const now = new Date();
        const date = new Date(datetime);
        const seconds = Math.floor((now - date) / 1000);

        let interval = seconds / 31536000;
        if (interval > 1) return Math.floor(interval) + " anos atrás";
        interval = seconds / 2592000;
        if (interval > 1) return Math.floor(interval) + " meses atrás";
        interval = seconds / 86400;
        if (interval > 1) return Math.floor(interval) + " dias atrás";
        interval = seconds / 3600;
        if (interval > 1) return Math.floor(interval) + " horas atrás";
        interval = seconds / 60;
        if (interval > 1) return Math.floor(interval) + " minutos atrás";
        return "agora";
    }

    // Interatividade nos botões
    document.querySelectorAll('.chart-btn').forEach(button => {
        button.addEventListener('click', function() {
            document.querySelectorAll('.chart-btn').forEach(btn => {
                btn.classList.remove('active');
            });
            this.classList.add('active');
            // Aqui você implementaria a lógica para alterar os dados do gráfico
        });
    });
</script>

</body>
</html>

<?php // Função auxiliar para calcular tempo decorrido

function time_elapsed_string($datetime, $full = false)
{
    $now = new DateTime();
    $ago = new DateTime($datetime);
    $diff = $now->diff($ago);
    $diff->w = floor($diff->d / 7);
    $diff->d -= $diff->w * 7;
    $string = [
        "y" => "ano",
        "m" => "mês",
        "w" => "semana",
        "d" => "dia",
        "h" => "hora",
        "i" => "minuto",
        "s" => "segundo",
    ];
    foreach ($string as $k => &$v) {
        if ($diff->$k) {
            $v = $diff->$k . " " . $v . ($diff->$k > 1 ? "s" : "");
        } else {
            unset($string[$k]);
        }
    }
    if (!$full) {
        $string = array_slice($string, 0, 1);
    }
    return $string ? implode(", ", $string) . " atrás" : "agora";
} ?>
