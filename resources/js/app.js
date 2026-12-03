
import Alpine from 'alpinejs';
import Chart from 'chart.js/auto';

window.Alpine = Alpine;

Alpine.start();


// =====================================================
// FORMAT ANGKA
// =====================================================

const formatRupiah = new Intl.NumberFormat('id-ID');

const formatRupiahRingkas = (nilai) => {
    if (nilai === 0) {
        return 'Rp0';
    }

    return 'Rp' + new Intl.NumberFormat('id-ID', {
        notation: 'compact',
        maximumFractionDigits: 1,
    }).format(nilai);
};


// =====================================================
// GRAFIK KEUANGAN RESPAWN
// =====================================================

const buatGrafikKeuangan = () => {
    const canvas = document.getElementById('grafikKeuangan');

    if (!canvas) {
        return;
    }

    let data;

    try {
        data = JSON.parse(canvas.dataset.grafik || '[]');
    } catch (error) {
        console.error('Data grafik keuangan tidak valid:', error);
        return;
    }

    new Chart(canvas, {
        type: 'bar',

        data: {
            labels: data.map(item => item.tanggal),

            datasets: [
                {
                    label: 'Pendapatan',
                    data: data.map(item => item.pendapatan),
                    backgroundColor: '#2563eb',
                    borderRadius: 3,
                    maxBarThickness: 45,
                    categoryPercentage: 0.7,
                    barPercentage: 0.8,
                },
                {
                    label: 'Pengeluaran',
                    data: data.map(item => item.pengeluaran),
                    backgroundColor: '#ef4444',
                    borderRadius: 3,
                    maxBarThickness: 45,
                    categoryPercentage: 0.7,
                    barPercentage: 0.8,
                },
            ],
        },

        options: {
            responsive: true,
            maintainAspectRatio: false,

            interaction: {
                mode: 'index',
                intersect: false,
            },

            layout: {
                padding: {
                    left: 10,
                    right: 10,
                    top: 5,
                },
            },

            plugins: {
                legend: {
                    display: true,
                    position: 'top',
                    align: 'center',

                    labels: {
                        usePointStyle: true,
                        pointStyle: 'circle',
                        boxWidth: 10,
                        padding: 20,
                        color: '#666666',
                        font: {
                            size: 13,
                        },
                    },
                },

                tooltip: {
                    callbacks: {
                        label: function (context) {
                            return context.dataset.label + ': Rp' +
                                formatRupiah.format(context.parsed.y || 0);
                        },
                    },
                },
            },

            scales: {
                y: {
                    beginAtZero: true,

                    ticks: {
                        color: '#666666',
                        padding: 8,

                        callback: function (value) {
                            return formatRupiahRingkas(value);
                        },
                    },

                    grid: {
                        color: '#e5e5e5',
                    },

                    border: {
                        display: false,
                    },
                },

                x: {
                    ticks: {
                        color: '#666666',
                        autoSkip: true,
                        maxTicksLimit: 10,
                        maxRotation: 0,
                    },

                    grid: {
                        display: false,
                    },

                    border: {
                        color: '#d1d5db',
                    },
                },
            },
        },
    });
};


// =====================================================
// GRAFIK PENYEWAAN DASHBOARD
// =====================================================

const buatGrafikPenyewaanDashboard = () => {
    const canvas = document.getElementById('grafikPenyewaanDashboard');

    if (!canvas) {
        return;
    }

    let data;

    try {
        data = JSON.parse(canvas.dataset.grafik || '{}');
    } catch (error) {
        console.error('Data grafik penyewaan tidak valid:', error);
        return;
    }

    new Chart(canvas, {
        type: 'bar',

        data: {
            labels: data.labels || [],

            datasets: [
                {
                    label: 'Di Tempat',
                    data: data.di_tempat || [],
                    backgroundColor: '#2563eb',
                    borderRadius: 3,
                    maxBarThickness: 40,
                    categoryPercentage: 0.7,
                    barPercentage: 0.8,
                },

                {
                    label: 'Dibawa Pulang',
                    data: data.dibawa_pulang || [],
                    backgroundColor: '#16a34a',
                    borderRadius: 3,
                    maxBarThickness: 40,
                    categoryPercentage: 0.7,
                    barPercentage: 0.8,
                },
            ],
        },

        options: {
            responsive: true,
            maintainAspectRatio: false,

            interaction: {
                mode: 'index',
                intersect: false,
            },

            layout: {
                padding: {
                    left: 10,
                    right: 10,
                    top: 5,
                },
            },

            plugins: {
                legend: {
                    display: true,
                    position: 'top',
                    align: 'center',

                    labels: {
                        usePointStyle: true,
                        pointStyle: 'circle',
                        boxWidth: 10,
                        padding: 20,
                        color: '#666666',
                        font: {
                            size: 13,
                        },
                    },
                },

                tooltip: {
                    callbacks: {
                        label: function (context) {
                            return context.dataset.label + ': ' +
                                (context.parsed.y || 0) + ' transaksi';
                        },
                    },
                },
            },

            scales: {
                y: {
                    beginAtZero: true,

                    ticks: {
                        precision: 0,
                        stepSize: 1,
                        color: '#666666',
                        padding: 8,
                    },

                    grid: {
                        color: '#e5e5e5',
                    },

                    border: {
                        display: false,
                    },
                },

                x: {
                    ticks: {
                        color: '#666666',
                        maxRotation: 0,
                    },

                    grid: {
                        display: false,
                    },

                    border: {
                        color: '#d1d5db',
                    },
                },
            },
        },
    });
};


// =====================================================
// MENJALANKAN SEMUA GRAFIK SETELAH HALAMAN SIAP
// =====================================================

const jalankanSemuaGrafik = () => {
    buatGrafikKeuangan();
    buatGrafikPenyewaanDashboard();
};

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', jalankanSemuaGrafik, {
        once: true,
    });
} else {
    jalankanSemuaGrafik();
}
