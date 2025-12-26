<template>
  <div class="admin-progress-dashboard">
    <div class="dashboard-header">
        <div class="header-content">
            <button @click="goBack" class="btn-back">
                <i class="fas fa-arrow-left"></i> Retour au tableau de bord
            </button>
            <h1>Tableau de Bord des Progressions</h1>
        </div>
        <div class="filters">
            <select v-model="filters.course_id" @change="loadProgressData">
                <option value="">Tous les cours</option>
                <option v-for="course in courses" :key="course.id" :value="course.id">
                    {{ course.titre }}
                </option>
            </select>
            <select v-model="filters.category_id" @change="loadProgressData">
                <option value="">Toutes les catégories</option>
                <option v-for="category in categories" :key="category.id" :value="category.id">
                    {{ category.nom }}
                </option>
            </select>
            <input type="text" v-model="filters.user_search" placeholder="Rechercher un utilisateur..." @input="debouncedSearch">
        </div>
    </div>

    <!-- Statistiques globales -->
    <div class="stats-overview">
        <div class="stat-card">
            <div class="stat-icon">
                <i class="fas fa-users"></i>
            </div>
            <div class="stat-content">
                <h3>{{ stats.total_students }}</h3>
                <p>Apprenants actifs</p>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon">
                <i class="fas fa-book"></i>
            </div>
            <div class="stat-content">
                <h3>{{ stats.total_courses }}</h3>
                <p>Cours suivis</p>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon">
                <i class="fas fa-chart-line"></i>
            </div>
            <div class="stat-content">
                <h3>{{ stats.avg_progress }}%</h3>
                <p>Progression moyenne</p>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon">
                <i class="fas fa-trophy"></i>
            </div>
            <div class="stat-content">
                <h3>{{ stats.completed_courses }}</h3>
                <p>Formations terminées</p>
            </div>
        </div>
    </div>

    <!-- Table des progressions -->
    <div class="progress-table-container">
        <table class="progress-table">
            <thead>
                <tr>
                    <th>Apprenant</th>
                    <th>Cours</th>
                    <th>Catégorie</th>
                    <th>Progression</th>
                    <th>Quiz (Tentatives/Moyenne)</th>
                    <th>Dernière activité</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <tr v-for="progress in progressData" :key="progress.user_id + '-' + progress.course_id">
                    <td>
                        <div class="user-info">
                            <strong>{{ progress.user_name }}</strong>
                            <small>{{ progress.user_email }}</small>
                        </div>
                    </td>
                    <td>{{ progress.course_title }}</td>
                    <td>{{ progress.category }}</td>
                    <td>
                        <div class="progress-cell">
                            <div class="progress-bar">
                                <div class="progress-fill" :style="{ width: progress.progress_percentage + '%' }"></div>
                            </div>
                            <span class="progress-text">{{ progress.progress_percentage }}%</span>
                        </div>
                    </td>
                    <td>
                        <div class="quiz-info">
                            <span>{{ progress.quiz_attempts }} tentative(s)</span>
                            <span v-if="progress.quiz_avg_score > 0">• {{ progress.quiz_avg_score }}% moy.</span>
                        </div>
                    </td>
                    <td>
                        <span v-if="progress.last_activity">
                            {{ formatDate(progress.last_activity) }}
                        </span>
                        <span v-else class="no-activity">Aucune activité</span>
                    </td>
                    <td>
                        <div class="actions">
                            <button @click="viewUserDetails(progress.user_id)" class="btn-sm btn-primary">
                                <i class="fas fa-eye"></i> Détails
                            </button>
                            <button @click="exportUserProgress(progress)" class="btn-sm btn-secondary">
                                <i class="fas fa-download"></i> Exporter
                            </button>
                        </div>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

    <!-- Graphiques -->
    <div class="charts-section">
        <div class="chart-container">
            <h3>Progression par cours</h3>
            <canvas ref="courseProgressChart"></canvas>
        </div>
        <div class="chart-container">
            <h3>Répartition des progressions</h3>
            <canvas ref="progressDistributionChart"></canvas>
        </div>
    </div>
  </div>
</template>

<script>
import axios from 'axios';
import Chart from 'chart.js/auto';

export default {
    name: 'AdminProgressDashboard',
    data() {
        return {
            progressData: [],
            stats: {
                total_students: 0,
                total_courses: 0,
                avg_progress: 0,
                completed_courses: 0
            },
            filters: {
                course_id: '',
                category_id: '',
                user_search: ''
            },
            courses: [],
            categories: [],
            searchTimeout: null,
            courseProgressChart: null,
            progressDistributionChart: null
        };
    },
    mounted() {
        this.loadCourses();
        this.loadCategories();
        this.loadProgressData();
    },
    methods: {
        goBack() {
            this.$inertia.visit('/dashboard-admin');
        },
        loadCourses() {
            axios.get('/api/courses')
                .then(response => {
                    this.courses = response.data;
                })
                .catch(error => {
                    console.error('Erreur chargement cours:', error);
                });
        },
        loadCategories() {
            axios.get('/api/categories')
                .then(response => {
                    this.categories = response.data;
                })
                .catch(error => {
                    console.error('Erreur chargement catégories:', error);
                });
        },
        loadProgressData() {
            axios.get('/api/admin/progress/overview', { params: this.filters })
                .then(response => {
                    this.progressData = response.data.data;
                    this.stats = response.data.stats;
                    this.updateCharts();
                })
                .catch(error => {
                    console.error('Erreur chargement données progression:', error);
                });
        },
        debouncedSearch() {
            clearTimeout(this.searchTimeout);
            this.searchTimeout = setTimeout(() => {
                this.loadProgressData();
            }, 500);
        },
        formatDate(date) {
            return new Date(date).toLocaleDateString('fr-FR');
        },
        viewUserDetails(userId) {
            // Ouvrir une modal ou rediriger vers la page de détails utilisateur
            console.log('Voir détails utilisateur:', userId);
        },
        exportUserProgress(progress) {
            // Logique d'exportation
            console.log('Exporter progression:', progress);
        },
        updateCharts() {
            this.updateCourseProgressChart();
            this.updateProgressDistributionChart();
        },
        updateCourseProgressChart() {
            if (this.courseProgressChart) {
                this.courseProgressChart.destroy();
            }
            const ctx = this.$refs.courseProgressChart;
            const courseData = {};
            this.progressData.forEach(p => {
                if (!courseData[p.course_title]) {
                    courseData[p.course_title] = { total: 0, count: 0 };
                }
                courseData[p.course_title].total += p.progress_percentage;
                courseData[p.course_title].count += 1;
            });
            const labels = Object.keys(courseData);
            const data = labels.map(label => courseData[label].total / courseData[label].count);

            this.courseProgressChart = new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'Progression moyenne (%)',
                        data: data,
                        backgroundColor: 'rgba(54, 162, 235, 0.5)',
                        borderColor: 'rgba(54, 162, 235, 1)',
                        borderWidth: 1
                    }]
                },
                options: {
                    scales: {
                        y: {
                            beginAtZero: true,
                            max: 100
                        }
                    }
                }
            });
        },
        updateProgressDistributionChart() {
            if (this.progressDistributionChart) {
                this.progressDistributionChart.destroy();
            }
            const ctx = this.$refs.progressDistributionChart;
            const distribution = {
                '0-25%': 0,
                '26-50%': 0,
                '51-75%': 0,
                '76-100%': 0
            };
            this.progressData.forEach(p => {
                if (p.progress_percentage <= 25) distribution['0-25%']++;
                else if (p.progress_percentage <= 50) distribution['26-50%']++;
                else if (p.progress_percentage <= 75) distribution['51-75%']++;
                else distribution['76-100%']++;
            });

            this.progressDistributionChart = new Chart(ctx, {
                type: 'pie',
                data: {
                    labels: Object.keys(distribution),
                    datasets: [{
                        data: Object.values(distribution),
                        backgroundColor: [
                            'rgba(255, 99, 132, 0.5)',
                            'rgba(255, 205, 86, 0.5)',
                            'rgba(54, 162, 235, 0.5)',
                            'rgba(75, 192, 192, 0.5)'
                        ],
                        borderColor: [
                            'rgba(255, 99, 132, 1)',
                            'rgba(255, 205, 86, 1)',
                            'rgba(54, 162, 235, 1)',
                            'rgba(75, 192, 192, 1)'
                        ],
                        borderWidth: 1
                    }]
                }
            });
        }
    }
};
</script>

<style scoped>
.admin-progress-dashboard {
    padding: 2rem;
    background-color: #f8f9fa;
    min-height: 100vh;
}

.dashboard-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 2rem;
    background: white;
    padding: 2rem;
    border-radius: 12px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.header-content {
    display: flex;
    align-items: center;
    gap: 1rem;
}

.btn-back {
    padding: 0.5rem 1rem;
    background-color: #6c757d;
    color: white;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    font-size: 0.9rem;
    display: flex;
    align-items: center;
    gap: 0.5rem;
    transition: background-color 0.2s ease;
}

.btn-back:hover {
    background-color: #5a6268;
}

.dashboard-header h1 {
    color: #2c3e50;
    margin: 0;
}

.filters {
    display: flex;
    gap: 1rem;
}

.filters select,
.filters input {
    padding: 0.5rem 1rem;
    border: 1px solid #ddd;
    border-radius: 6px;
    font-size: 0.9rem;
}

.stats-overview {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 1.5rem;
    margin-bottom: 2rem;
}

.stat-card {
    background: white;
    padding: 1.5rem;
    border-radius: 12px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    display: flex;
    align-items: center;
    gap: 1rem;
}

.stat-icon {
    width: 50px;
    height: 50px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 1.5rem;
}

.stat-content h3 {
    margin: 0;
    font-size: 2rem;
    color: #2c3e50;
}

.stat-content p {
    margin: 0.5rem 0 0 0;
    color: #7f8c8d;
    font-size: 0.9rem;
}

.progress-table-container {
    background: white;
    border-radius: 12px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    overflow: hidden;
    margin-bottom: 2rem;
}

.progress-table {
    width: 100%;
    border-collapse: collapse;
}

.progress-table th,
.progress-table td {
    padding: 1rem;
    text-align: left;
    border-bottom: 1px solid #eee;
}

.progress-table th {
    background-color: #f8f9fa;
    font-weight: 600;
    color: #2c3e50;
}

.user-info strong {
    display: block;
    color: #2c3e50;
}

.user-info small {
    color: #7f8c8d;
}

.progress-cell {
    display: flex;
    align-items: center;
    gap: 1rem;
}

.progress-bar {
    flex: 1;
    height: 8px;
    background-color: #ecf0f1;
    border-radius: 4px;
    overflow: hidden;
}

.progress-fill {
    height: 100%;
    background: linear-gradient(90deg, #27ae60 0%, #2ecc71 100%);
    transition: width 0.3s ease;
}

.progress-text {
    font-weight: 600;
    color: #2c3e50;
    min-width: 45px;
}

.quiz-info {
    display: flex;
    flex-direction: column;
    gap: 0.25rem;
}

.quiz-info span {
    font-size: 0.85rem;
    color: #7f8c8d;
}

.no-activity {
    color: #e74c3c;
    font-style: italic;
}

.actions {
    display: flex;
    gap: 0.5rem;
}

.btn-sm {
    padding: 0.375rem 0.75rem;
    border: none;
    border-radius: 4px;
    cursor: pointer;
    font-size: 0.8rem;
    font-weight: 500;
    transition: all 0.2s ease;
}

.btn-primary {
    background-color: #3498db;
    color: white;
}

.btn-primary:hover {
    background-color: #2980b9;
}

.btn-secondary {
    background-color: #95a5a6;
    color: white;
}

.btn-secondary:hover {
    background-color: #7f8c8d;
}

.charts-section {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
    gap: 2rem;
}

.chart-container {
    background: white;
    padding: 2rem;
    border-radius: 12px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.chart-container h3 {
    margin-top: 0;
    color: #2c3e50;
    margin-bottom: 1rem;
}

/* Responsive */
@media (max-width: 768px) {
    .dashboard-header {
        flex-direction: column;
        gap: 1rem;
        text-align: center;
    }

    .header-content {
        justify-content: center;
    }

    .filters {
        flex-direction: column;
        width: 100%;
    }

    .stats-overview {
        grid-template-columns: 1fr;
    }

    .progress-table-container {
        overflow-x: auto;
    }

    .progress-table {
        min-width: 800px;
    }

    .charts-section {
        grid-template-columns: 1fr;
    }
}
</style>
