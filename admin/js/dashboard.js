// Gráfico de usuários
var ctx1 = document.getElementById('usuariosChart').getContext('2d');
new Chart(ctx1, {
    type: 'bar',
    data: {
        labels: ['Jan', 'Fev', 'Mar', 'Abr', 'Mai', 'Jun'],
        datasets: [{
            label: 'Usuários',
            data: [5, 12, 8, 20, 15, 30],
            backgroundColor: '#2EBF85'
        }]
    }
});

// Gráfico de coletas
var ctx2 = document.getElementById('coletasChart').getContext('2d');
new Chart(ctx2, {
    type: 'pie',
    data: {
        labels: ['Realizadas', 'Pendentes'],
        datasets: [{
            data: [65, 35],
            backgroundColor: ['#2EBF85', '#25aa75']
        }]
    }
});
