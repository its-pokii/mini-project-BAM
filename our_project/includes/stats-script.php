<script>
document.addEventListener('DOMContentLoaded', function () {
    // 1. User Breakdown (Donut)
    const userCtx = document.getElementById('userChart');
    if (userCtx) {
        new Chart(userCtx, {
            type: 'doughnut',
            data: {
                labels: ['Students', 'Alumni'],
                datasets: [{
                    data: [<?= (int)$userData['student'] ?>, <?= (int)$userData['alumni'] ?>],
                    backgroundColor: ['#10b981', '#3b82f6'],
                    borderWidth: 0,
                    cutout: '70%'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { position: 'bottom' } }
            }
        });
    }

    // 2. Trend Chart (Line)
    const trendCtx = document.getElementById('trendChart');
    if (trendCtx) {
        new Chart(trendCtx, {
            type: 'line',
            data: {
                labels: <?= json_encode($trendLabels) ?>,
                datasets: [{
                    label: 'New Users',
                    data: <?= json_encode($trendData) ?>,
                    borderColor: '#334155',
                    tension: 0.4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false
            }
        });
    }
});
</script>