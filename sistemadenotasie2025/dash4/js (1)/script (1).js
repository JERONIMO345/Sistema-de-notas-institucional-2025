document.addEventListener('DOMContentLoaded', () => {
    const sidebar = document.querySelector('.sidebar-glass');
    const body = document.body; // Para añadir/quitar el botón de toggle

    // Crear un botón de toggle dinámicamente para móvil
    const menuToggleButton = document.createElement('button');
    menuToggleButton.classList.add('menu-toggle-button');
    menuToggleButton.innerHTML = '<i class="fas fa-bars"></i>';
    body.appendChild(menuToggleButton);

    menuToggleButton.addEventListener('click', () => {
        sidebar.classList.toggle('active');
        // Opcional: añadir una capa de overlay oscuro cuando el sidebar está abierto
        if (sidebar.classList.contains('active')) {
            const overlay = document.createElement('div');
            overlay.classList.add('sidebar-overlay');
            body.appendChild(overlay);
            overlay.addEventListener('click', () => {
                sidebar.classList.remove('active');
                overlay.remove();
            });
        } else {
            document.querySelector('.sidebar-overlay')?.remove();
        }
    });

    // Ocultar overlay al redimensionar a escritorio
    window.addEventListener('resize', () => {
        if (window.innerWidth > 900) {
            sidebar.classList.remove('active');
            document.querySelector('.sidebar-overlay')?.remove();
        }
    });


    // --- Chart.js Configuration ---
    // Register the datalabels plugin globally
    // Asegúrate de que este script esté cargado en tu HTML:
    // <script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@2.0.0"></script>
    Chart.register(ChartDataLabels);

    const mainCtx = document.getElementById('mainChart');
    if (mainCtx) {
        new Chart(mainCtx, {
            type: 'line',
            data: {
                labels: ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul'],
                datasets: [{
                    label: 'Ventas ($)',
                    data: [12000, 19000, 15000, 22000, 18000, 25000, 21000],
                    backgroundColor: 'rgba(0, 191, 255, 0.1)', // Accent Blue transparent
                    borderColor: '#00BFFF', // Accent Blue
                    borderWidth: 3,
                    tension: 0.4, // Smooth curve
                    fill: true,
                    pointBackgroundColor: '#00BFFF',
                    pointBorderColor: '#fff',
                    pointHoverBackgroundColor: '#B620E0',
                    pointHoverBorderColor: '#fff',
                }, {
                    label: 'Costos ($)',
                    data: [8000, 10000, 9000, 12000, 11000, 14000, 13000],
                    backgroundColor: 'rgba(182, 32, 224, 0.1)', // Accent Purple transparent
                    borderColor: '#B620E0', // Accent Purple
                    borderWidth: 3,
                    tension: 0.4,
                    fill: true,
                    pointBackgroundColor: '#B620E0',
                    pointBorderColor: '#fff',
                    pointHoverBackgroundColor: '#00BFFF',
                    pointHoverBorderColor: '#fff',
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'top',      // Ajuste: Posición superior
                        align: 'start',       // Ajuste: Alineación al inicio
                        labels: {
                            font: {
                                family: 'Inter',
                                size: 14,
                                weight: '500'
                            },
                            color: '#555',
                            boxWidth: 20,
                            boxHeight: 10,
                            padding: 10,       // Ajuste: Menor padding para la leyenda
                            usePointStyle: true // Opcional: usar estilo de punto para la leyenda
                        }
                    },
                    tooltip: {
                        backgroundColor: 'rgba(0,0,0,0.8)',
                        titleFont: { family: 'Inter', size: 14, weight: '600' },
                        bodyFont: { family: 'Inter', size: 12 },
                        padding: 10,
                        cornerRadius: 5,
                        displayColors: true,
                    },
                    datalabels: { // Desactivar datalabels por defecto para líneas, se satura
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: {
                            color: '#E0E0E0',
                            drawBorder: false,
                        },
                        ticks: {
                            color: '#777',
                            font: { family: 'Inter', size: 12 }
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        },
                        ticks: {
                            color: '#777',
                            font: { family: 'Inter', size: 12 },
                            autoSkip: true,       // CLAVE: Activa el auto-salto de etiquetas
                            maxRotation: 0,      // CLAVE: Evita la rotación de las etiquetas X
                            minRotation: 0,      // CLAVE: Asegura que no haya rotación
                            padding: 10          // Ajuste: Padding entre la etiqueta y el eje
                        }
                    }
                }
            }
        });
    }

    const trafficCtx = document.getElementById('trafficChart');
    if (trafficCtx) {
        new Chart(trafficCtx, {
            type: 'doughnut',
            data: {
                labels: ['Directo', 'Referencia', 'Redes Sociales', 'Búsqueda'],
                datasets: [{
                    data: [30, 20, 25, 25],
                    backgroundColor: ['#00BFFF', '#B620E0', '#FFD700', '#4CAF50'], // Accent colors
                    hoverOffset: 10, // Efecto al pasar el mouse
                    borderColor: 'white',
                    borderWidth: 2
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        align: 'center',      // Ajuste: Asegura que esté centrado
                        labels: {
                            font: {
                                family: 'Inter',
                                size: 12,
                                weight: '500'
                            },
                            color: '#555',
                            boxWidth: 15,
                            boxHeight: 15,
                            padding: 10,        // Ajuste: Menor padding para la leyenda
                            usePointStyle: true // Opcional: usar estilo de punto
                        }
                    },
                    tooltip: {
                        backgroundColor: 'rgba(0,0,0,0.8)',
                        titleFont: { family: 'Inter', size: 14, weight: '600' },
                        bodyFont: { family: 'Inter', size: 12 },
                        padding: 10,
                        cornerRadius: 5,
                    },
                    datalabels: { // Show datalabels for doughnut chart
                        color: '#fff',
                        font: {
                            family: 'Inter',
                            size: 14,
                            weight: 'bold'
                        },
                        formatter: (value, context) => {
                            return value + '%';
                        }
                    }
                },
                cutout: '70%', // Tamaño del "agujero" para doughnut
            }
        });
    }
});