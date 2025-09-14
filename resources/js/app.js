import './bootstrap';
import Chart from 'chart.js/auto';

// Initialize charts when DOM is loaded
document.addEventListener('DOMContentLoaded', function() {
    // Project Status Chart
    const statusCtx = document.getElementById('projectStatusChart');
    if (statusCtx) {
        new Chart(statusCtx, {
            type: 'doughnut',
            data: {
                labels: ['نشط', 'قيد التخطيط', 'مكتمل', 'متوقف', 'ملغي'],
                datasets: [{
                    data: window.projectStatusData || [0, 0, 0, 0, 0],
                    backgroundColor: [
                        '#10b981', // green
                        '#3b82f6', // blue
                        '#6b7280', // gray
                        '#f59e0b', // yellow
                        '#ef4444'  // red
                    ],
                    borderWidth: 2,
                    borderColor: '#fff'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                }
            }
        });
    }

    // Budget vs Actual Chart
    const budgetCtx = document.getElementById('budgetChart');
    if (budgetCtx) {
        new Chart(budgetCtx, {
            type: 'bar',
            data: {
                labels: window.categoryLabels || [],
                datasets: [{
                    label: 'الميزانية المخططة',
                    data: window.budgetData || [],
                    backgroundColor: '#3b82f6',
                    borderColor: '#1d4ed8',
                    borderWidth: 1
                }, {
                    label: 'التكلفة الفعلية',
                    data: window.actualCostData || [],
                    backgroundColor: '#ef4444',
                    borderColor: '#dc2626',
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                return value.toLocaleString() + ' د.ل';
                            }
                        }
                    }
                },
                plugins: {
                    legend: {
                        position: 'top'
                    }
                }
            }
        });
    }

    // Progress Chart
    const progressCtx = document.getElementById('progressChart');
    if (progressCtx) {
        new Chart(progressCtx, {
            type: 'line',
            data: {
                labels: window.projectNames || [],
                datasets: [{
                    label: 'نسبة التقدم',
                    data: window.progressData || [],
                    borderColor: '#8b5cf6',
                    backgroundColor: 'rgba(139, 92, 246, 0.1)',
                    borderWidth: 2,
                    fill: true,
                    tension: 0.4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true,
                        max: 100,
                        ticks: {
                            callback: function(value) {
                                return value + '%';
                            }
                        }
                    }
                },
                plugins: {
                    legend: {
                        position: 'top'
                    }
                }
            }
        });
    }

    // Monthly Spending Chart
    const monthlyCtx = document.getElementById('monthlySpendingChart');
    if (monthlyCtx && window.monthlyData) {
        new Chart(monthlyCtx, {
            type: 'line',
            data: {
                labels: window.monthlyData.months || [],
                datasets: [{
                    label: 'الميزانية الشهرية',
                    data: window.monthlyData.budgets || [],
                    borderColor: '#3b82f6',
                    backgroundColor: 'rgba(59, 130, 246, 0.1)',
                    borderWidth: 2,
                    fill: true,
                    tension: 0.4
                }, {
                    label: 'الإنفاق الفعلي',
                    data: window.monthlyData.actuals || [],
                    borderColor: '#ef4444',
                    backgroundColor: 'rgba(239, 68, 68, 0.1)',
                    borderWidth: 2,
                    fill: true,
                    tension: 0.4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                return value.toLocaleString() + ' د.ل';
                            }
                        }
                    }
                },
                plugins: {
                    legend: {
                        position: 'top'
                    }
                }
            }
        });
    }

    // Regional Distribution Chart
    const regionalCtx = document.getElementById('regionalChart');
    if (regionalCtx && window.regionalData) {
        new Chart(regionalCtx, {
            type: 'bar',
            data: {
                labels: window.regionalData.map(item => item.region) || [],
                datasets: [{
                    label: 'عدد المشاريع',
                    data: window.regionalData.map(item => item.count) || [],
                    backgroundColor: '#8b5cf6',
                    borderColor: '#7c3aed',
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            stepSize: 1
                        }
                    }
                },
                plugins: {
                    legend: {
                        position: 'top'
                    }
                }
            }
        });
    }

    // Performance Metrics Chart
    const performanceCtx = document.getElementById('performanceChart');
    if (performanceCtx && window.performanceData) {
        new Chart(performanceCtx, {
            type: 'radar',
            data: {
                labels: ['معدل الإنجاز', 'الالتزام بالوقت', 'الالتزام بالميزانية'],
                datasets: [{
                    label: 'مؤشرات الأداء',
                    data: [
                        window.performanceData.completionRate || 0,
                        window.performanceData.onTimeRate || 0,
                        window.performanceData.onBudgetRate || 0
                    ],
                    backgroundColor: 'rgba(16, 185, 129, 0.2)',
                    borderColor: '#10b981',
                    borderWidth: 2,
                    pointBackgroundColor: '#10b981',
                    pointBorderColor: '#fff',
                    pointHoverBackgroundColor: '#fff',
                    pointHoverBorderColor: '#10b981'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    r: {
                        beginAtZero: true,
                        max: 100,
                        ticks: {
                            callback: function(value) {
                                return value + '%';
                            }
                        }
                    }
                },
                plugins: {
                    legend: {
                        position: 'top'
                    }
                }
            }
        });
    }
});
