// Chart.js для отображения статистики заявок абитуриентов
document.addEventListener('DOMContentLoaded', function() {
    // Получаем данные из data-атрибутов
    const ctx = document.getElementById('applicationsChart').getContext('2d');
    const submitted = parseInt(document.getElementById('applicationsChart').getAttribute('data-submitted'));
    const underReview = parseInt(document.getElementById('applicationsChart').getAttribute('data-under-review'));
    const accepted = parseInt(document.getElementById('applicationsChart').getAttribute('data-accepted'));
    const rejected = parseInt(document.getElementById('applicationsChart').getAttribute('data-rejected'));

    // Создаем круговую диаграмму
    const applicationsChart = new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: ['Подано', 'На рассмотрении', 'Принято', 'Отклонено'],
            datasets: [{
                data: [submitted, underReview, accepted, rejected],
                backgroundColor: [
                    '#67e8f9', // нежно-голубой - подано
                    '#a5b4fc', // нежно-фиолетовый - на рассмотрении
                    '#86efac', // нежно-зеленый - принято
                    '#fca5a5'  // нежно-красный - отклонено
                ],
                borderWidth: 2,
                borderColor: '#ffffff',
                hoverBorderWidth: 3,
                hoverBorderColor: '#f8f7ff'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '50%', // Более тонкое кольцо
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        padding: 15,
                        usePointStyle: true,
                        font: {
                            size: 12, // Уменьшили размер шрифта
                            family: "'Segoe UI', sans-serif"
                        },
                        color: '#5d5d7a'
                    }
                },
                tooltip: {
                    backgroundColor: 'rgba(255, 255, 255, 0.95)',
                    titleColor: '#5d5d7a',
                    bodyColor: '#5d5d7a',
                    borderColor: '#e1e1f0',
                    borderWidth: 1,
                    cornerRadius: 10,
                    padding: 10,
                    displayColors: true,
                    callbacks: {
                        label: function(context) {
                            const label = context.label || '';
                            const value = context.raw || 0;
                            const total = context.dataset.data.reduce((a, b) => a + b, 0);
                            const percentage = Math.round((value / total) * 100);
                            return `${label}: ${value} (${percentage}%)`;
                        }
                    }
                }
            },
            animation: {
                animateScale: true,
                animateRotate: true
            }
        }
    });
});