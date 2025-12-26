<template>
  <div class="user-history-extended-container">
    <NavBar /> <br><br>

    <!-- Section Profil Étendue -->
    <div class="profile-section-extended">
      <div class="profile-header">
        <div class="avatar-upload">
          <div v-if="user.photoUrl" class="profile-avatar-container">
            <img :src="user.photoUrl" class="profile-avatar" alt="Photo de profil">
          </div>
          <div v-else class="default-avatar">
            <font-awesome-icon :icon="faUser" />
          </div>
        </div>
        <label for="avatar-upload" class="upload-btn">
          <font-awesome-icon :icon="faCamera" />
          <input
            id="avatar-upload"
            type="file"
            accept="image/*"
            @change="handleAvatarUpload"
            style="display: none;"
          >
        </label>
      </div>

      <div class="profile-info">
        <h1>{{ user?.nom }} {{ user?.prenom }}</h1>
        <p class="user-email">{{ user?.email }}</p>
        <div class="profile-stats">
          <span><i class="fas fa-graduation-cap"></i> 🎓 {{ stats.totalCourses || 0 }} formations suivies</span>
          <span><i class="fas fa-medal"></i> 🏆 {{ stats.certificates || 0 }} certificats</span>
          <span><i class="fas fa-clock"></i> ⏰ {{ stats.totalHours || 0 }}h d'apprentissage</span>
          <span><i class="fas fa-star"></i> ⭐ Niveau {{ getUserLevel() }}</span>
        </div>
      </div>
    </div>

    <!-- En-tête avec Filtres Étendus -->
    <div class="history-header-extended">
      <h2>📚 Mon Historique d'Apprentissage Étendu</h2>
      <div class="filter-controls-extended">
        <select v-model="selectedFilter" class="filter-select">
          <option value="all">🌟 Toutes les formations</option>
          <option value="completed">✅ Terminées</option>
          <option value="in-progress">🚀 En cours</option>
          <option value="bookmarked">❤️ Favoris</option>
        </select>
        <select v-model="selectedPeriod" @change="loadHistory" class="period-select">
          <option value="all">📅 Tout le temps</option>
          <option value="7days">📆 7 derniers jours</option>
          <option value="30days">📆 30 derniers jours</option>
          <option value="3months">📆 3 derniers mois</option>
          <option value="6months">📆 6 derniers mois</option>
          <option value="1year">📆 Dernière année</option>
        </select>
        <select v-model="selectedActivityType" @change="loadHistory" class="activity-select">
          <option value="all">🎯 Tous les types</option>
          <option value="learning">📖 Apprentissage</option>
          <option value="assessment">🧠 Évaluation</option>
          <option value="completion">🏆 Achèvement</option>
          <option value="enrollment">📝 Inscription</option>
        </select>
        <select v-model="sortBy" @change="loadHistory" class="sort-select">
          <option value="created_at">📅 Trier par date</option>
          <option value="action">🎯 Trier par action</option>
          <option value="cour.titre">📚 Trier par cours</option>
        </select>
        <select v-model="sortOrder" @change="loadHistory" class="order-select">
          <option value="desc">⬇️ Décroissant</option>
          <option value="asc">⬆️ Croissant</option>
        </select>
        <input
          type="text"
          v-model="searchQuery"
          @input="debouncedSearch"
          placeholder="🔍 Rechercher dans l'historique..."
          class="search-input"
        >
        <button @click="exportHistory" class="export-btn">📊 Exporter</button>
      </div>
    </div>

    <!-- Statistiques Avancées -->
    <div class="advanced-stats">
      <div class="stat-card-large">
        <div class="stat-header">
          <div class="stat-icon">📊</div>
          <div class="stat-title">Progression Globale</div>
        </div>
        <div class="stat-value">{{ Math.round(stats.completionRate || 0) }}%</div>
        <div class="stat-subtitle">Taux de completion</div>
        <div class="progress-bar-container">
          <div class="progress-bar-fill" :style="{ width: (stats.completionRate || 0) + '%' }"></div>
        </div>
      </div>

      <div class="stat-card-large">
        <div class="stat-header">
          <div class="stat-icon">🎥</div>
          <div class="stat-title">Contenus Consultés</div>
        </div>
        <div class="stat-value">{{ stats.videosViewed || 0 }}</div>
        <div class="stat-subtitle">Vidéos visionnées</div>
        <div class="stat-detail">{{ stats.documentsDownloaded || 0 }} documents téléchargés</div>
      </div>

      <div class="stat-card-large">
        <div class="stat-header">
          <div class="stat-icon">🧠</div>
          <div class="stat-title">Évaluations</div>
        </div>
        <div class="stat-value">{{ stats.quizzesCompleted || 0 }}</div>
        <div class="stat-subtitle">Quiz complétés</div>
        <div class="stat-detail">Score moyen: {{ Math.round(stats.averageScore || 0) }}%</div>
      </div>

      <div class="stat-card-large">
        <div class="stat-header">
          <div class="stat-icon">⏰</div>
          <div class="stat-title">Temps d'Apprentissage</div>
        </div>
        <div class="stat-value">{{ stats.totalHours || 0 }}</div>
        <div class="stat-subtitle">Heures totales</div>
        <div class="stat-detail">Moyenne: {{ Math.round((stats.totalHours || 0) / Math.max(stats.totalCourses || 1, 1)) }}h/cours</div>
      </div>
    </div>

    <!-- Timeline Interactive -->
    <div class="timeline-container">
      <div class="timeline-header">
        <h3>🕐 Timeline d'Apprentissage</h3>
        <div class="timeline-controls">
          <button @click="timelineView = 'chronological'" :class="{ active: timelineView === 'chronological' }">📅 Chronologique</button>
          <button @click="timelineView = 'by-course'" :class="{ active: timelineView === 'by-course' }">📚 Par Cours</button>
          <button @click="timelineView = 'by-activity'" :class="{ active: timelineView === 'by-activity' }">🎯 Par Activité</button>
        </div>
      </div>

      <div class="timeline-content">
        <div v-if="timelineView === 'chronological'" class="chronological-timeline">
          <!-- Timeline chronologique existante -->
          <div v-for="(group, period) in groupedHistory" :key="period" class="timeline-period">
            <div class="period-header">
              <h4>{{ getPeriodLabel(period) }}</h4>
              <span class="period-count">{{ group.length }} activité{{ group.length > 1 ? 's' : '' }}</span>
            </div>
            <div class="timeline-items">
              <div v-for="item in group" :key="item.id" class="timeline-item" :class="getActivityClass(item.action)">
                <div class="timeline-marker">
                  <div class="activity-icon">{{ getActivityIcon(item.action) }}</div>
                </div>
                <div class="timeline-content">
                  <div class="activity-title">{{ getActivityLabel(item.action) }}</div>
                  <div class="activity-course">{{ item.cour?.titre }}</div>
                  <div class="activity-time">{{ formatDateTime(item.created_at) }}</div>
                  <div v-if="item.score" class="activity-score">Score: {{ item.score }}/100</div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div v-else-if="timelineView === 'by-course'" class="course-timeline">
          <!-- Grouper par cours -->
          <div v-for="courseGroup in groupByCourse" :key="courseGroup.courseId" class="course-timeline-item">
            <div class="course-header">
              <img :src="courseGroup.thumbnail" :alt="courseGroup.title" class="course-thumbnail">
              <div class="course-info">
                <h4>{{ courseGroup.title }}</h4>
                <div class="course-progress">
                  <div class="progress-bar">
                    <div class="progress-fill" :style="{ width: courseGroup.progress + '%' }"></div>
                  </div>
                  <span>{{ courseGroup.progress }}% complété</span>
                </div>
              </div>
            </div>
            <div class="course-activities">
              <div v-for="activity in courseGroup.activities" :key="activity.id" class="activity-item">
                <span class="activity-icon-small">{{ getActivityIcon(activity.action) }}</span>
                <span class="activity-label">{{ getActivityLabel(activity.action) }}</span>
                <span class="activity-time">{{ formatDateTime(activity.created_at) }}</span>
              </div>
            </div>
          </div>
        </div>

        <div v-else-if="timelineView === 'by-activity'" class="activity-timeline">
          <!-- Grouper par type d'activité -->
          <div v-for="activityGroup in groupByActivity" :key="activityGroup.type" class="activity-group">
            <h4>{{ activityGroup.label }}</h4>
            <div class="activity-count">{{ activityGroup.count }} activité{{ activityGroup.count > 1 ? 's' : '' }}</div>
            <div class="activity-list">
              <div v-for="item in activityGroup.items" :key="item.id" class="activity-item">
                <div class="activity-course">{{ item.cour?.titre }}</div>
                <div class="activity-time">{{ formatDateTime(item.created_at) }}</div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Graphiques et Analyses -->
    <div class="analytics-section">
      <h3>📈 Analyses Détaillées</h3>
      <div class="charts-container">
        <div class="chart-card">
          <h4>Activité par Jour</h4>
          <div class="chart-placeholder">
            <div v-for="day in activityByDay" :key="day.day" class="chart-bar">
              <div class="bar-fill" :style="{ height: (day.count / maxActivityPerDay * 100) + '%' }"></div>
              <div class="bar-label">{{ day.day }}</div>
              <div class="bar-value">{{ day.count }}</div>
            </div>
          </div>
        </div>

        <div class="chart-card">
          <h4>Répartition des Activités</h4>
          <div class="pie-chart-placeholder">
            <div v-for="activity in activityDistribution" :key="activity.type" class="pie-segment">
              <span class="activity-label">{{ activity.label }}</span>
              <span class="activity-percentage">{{ activity.percentage }}%</span>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Actions Rapides -->
    <div class="quick-actions">
      <h3>⚡ Actions Rapides</h3>
      <div class="action-buttons">
        <button @click="continueLastCourse" class="action-btn primary">▶️ Continuer le dernier cours</button>
        <button @click="viewCertificates" class="action-btn secondary">🏆 Voir mes certificats</button>
        <button @click="downloadReport" class="action-btn secondary">📊 Télécharger mon rapport</button>
        <button @click="shareProgress" class="action-btn secondary">📤 Partager mes progrès</button>
      </div>
    </div>

    <Footer />
  </div>
</template>

<script>
import NavBar from '/resources/js/Pages/NavBar.vue';
import Footer from '/resources/js/Pages/Footer.vue';
import { FontAwesomeIcon } from '@fortawesome/vue-fontawesome'
import { faBookmark as fasBookmark } from '@fortawesome/free-solid-svg-icons';
import { faBookmark as farBookmark } from '@fortawesome/free-regular-svg-icons';
import { faEllipsisV } from '@fortawesome/free-solid-svg-icons';
import { faCheck } from '@fortawesome/free-solid-svg-icons';
import { faCamera } from '@fortawesome/free-solid-svg-icons';
import { faUser } from '@fortawesome/free-solid-svg-icons';
import axios from 'axios';
import { usePage } from '@inertiajs/vue3';
import { computed } from 'vue';

export default {
  name: 'UserHistoryExtended',
  components: {
    NavBar,
    Footer,
    FontAwesomeIcon,
  },
  setup() {
    const user = computed(() => usePage().props.auth?.user);
    return { user };
  },
  data() {
    return {
      selectedFilter: 'all',
      selectedPeriod: 'all',
      selectedActivityType: 'all',
      sortBy: 'created_at',
      sortOrder: 'desc',
      searchQuery: '',
      timelineView: 'chronological',
      historyItems: [],
      groupedHistory: {},
      stats: {},
      loading: true,
      debouncedSearchTimeout: null
    }
  },
  mounted() {
    this.loadHistory();
  },
  computed: {
    groupByCourse() {
      const grouped = {};
      this.historyItems.forEach(item => {
        const courseId = item.cour_id;
        if (!grouped[courseId]) {
          grouped[courseId] = {
            courseId,
            title: item.cour?.titre || 'Cours inconnu',
            thumbnail: item.cour?.image ? `/storage/${item.cour.image}` : '/images/default.jpg',
            progress: item.progress || 0,
            activities: []
          };
        }
        grouped[courseId].activities.push(item);
      });
      return Object.values(grouped);
    },
    groupByActivity() {
      const activityTypes = {
        learning: { label: 'Apprentissage', items: [], count: 0 },
        assessment: { label: 'Évaluation', items: [], count: 0 },
        completion: { label: 'Achèvement', items: [], count: 0 },
        enrollment: { label: 'Inscription', items: [], count: 0 }
      };

      this.historyItems.forEach(item => {
        let type = 'learning';
        if (['quiz_completed', 'quiz_started'].includes(item.action)) {
          type = 'assessment';
        } else if (['completed', 'certificate_obtained'].includes(item.action)) {
          type = 'completion';
        } else if (item.action === 'course_enrolled') {
          type = 'enrollment';
        }

        activityTypes[type].items.push(item);
        activityTypes[type].count++;
      });

      return Object.values(activityTypes).filter(group => group.count > 0);
    },
    activityByDay() {
      const days = ['Lun', 'Mar', 'Mer', 'Jeu', 'Ven', 'Sam', 'Dim'];
      const activityCount = new Array(7).fill(0);

      this.historyItems.forEach(item => {
        const dayIndex = new Date(item.created_at).getDay();
        activityCount[dayIndex === 0 ? 6 : dayIndex - 1]++;
      });

      return days.map((day, index) => ({
        day,
        count: activityCount[index]
      }));
    },
    maxActivityPerDay() {
      return Math.max(...this.activityByDay.map(d => d.count), 1);
    },
    activityDistribution() {
      const total = this.historyItems.length;
      const distribution = {};

      this.historyItems.forEach(item => {
        let type = 'Apprentissage';
        if (['quiz_completed', 'quiz_started'].includes(item.action)) {
          type = 'Évaluation';
        } else if (['completed', 'certificate_obtained'].includes(item.action)) {
          type = 'Achèvement';
        } else if (item.action === 'course_enrolled') {
          type = 'Inscription';
        }

        distribution[type] = (distribution[type] || 0) + 1;
      });

      return Object.entries(distribution).map(([type, count]) => ({
        type,
        label: type,
        count,
        percentage: Math.round((count / total) * 100)
      }));
    }
  },
  methods: {
    async loadHistory() {
      try {
        const response = await axios.get('/api/historiques', {
          params: {
            period: this.selectedPeriod,
            activity_type: this.selectedActivityType,
            search: this.searchQuery,
            sort_by: this.sortBy,
            sort_order: this.sortOrder
          }
        });

        this.historyItems = response.data.historiques.map(item => ({
          id: item.id,
          title: item.cour?.titre || 'Titre inconnu',
          description: item.cour?.description || 'Description non disponible',
          category: item.cour?.categorie?.nom || 'Catégorie inconnue',
          duration: item.cour?.duree || 0,
          thumbnail: item.cour?.image ? `/storage/${item.cour.image}` : '/images/default.jpg',
          status: item.status || (item.action === 'completed' ? 'completed' : 'in-progress'),
          progress: item.progress !== undefined ? item.progress : (item.action === 'completed' ? 100 : 50),
          created_at: item.created_at,
          bookmarked: this.isBookmarked(item),
          courId: item.cour_id,
          cour: item.cour,
          action: item.action,
          activity_type: item.activity_type,
          content_type: item.content_type,
          score: item.score,
          duration_minutes: item.duration,
          metadata: item.metadata,
          formation_start_date: item.formation_start_date,
          formation_end_date: item.formation_end_date,
          certificat: item.certificat
        }));

        this.groupedHistory = response.data.groupedHistoriques || {};
        this.stats = response.data.stats || {};
        this.loading = false;
      } catch (error) {
        console.error('Erreur lors du chargement de l\'historique:', error);
        this.loading = false;
      }
    },
    debouncedSearch() {
      clearTimeout(this.debouncedSearchTimeout);
      this.debouncedSearchTimeout = setTimeout(() => {
        this.loadHistory();
      }, 500);
    },
    isBookmarked(item) {
      const metadata = item.metadata || {};
      return metadata.bookmarked || false;
    },
    getUserLevel() {
      const completedCourses = this.stats.completedCourses || 0;
      if (completedCourses >= 10) return 'Expert';
      if (completedCourses >= 5) return 'Avancé';
      if (completedCourses >= 2) return 'Intermédiaire';
      return 'Débutant';
    },
    getPeriodLabel(period) {
      const labels = {
        today: 'Aujourd\'hui',
        yesterday: 'Hier',
        this_week: 'Cette semaine',
        this_month: 'Ce mois',
        older: 'Plus ancien'
      };
      return labels[period] || period;
    },
    getActivityClass(action) {
      const classes = {
        'video_viewed': 'learning',
        'document_downloaded': 'learning',
        'live_session_attended': 'learning',
        'quiz_completed': 'assessment',
        'completed': 'completion',
        'certificate_obtained': 'completion',
        'course_enrolled': 'enrollment'
      };
      return classes[action] || 'other';
    },
    getActivityIcon(action) {
      const icons = {
        'viewed': '👁️',
        'started': '🚀',
        'completed': '✅',
        'course_enrolled': '📝',
        'video_viewed': '🎥',
        'document_downloaded': '📄',
        'live_session_attended': '🎙️',
        'quiz_completed': '🧠',
        'certificate_obtained': '🏆'
      };
      return icons[action] || '📌';
    },
    getActivityLabel(action) {
      const labels = {
        'viewed': 'Consultation',
        'started': 'Début',
        'completed': 'Terminé',
        'course_enrolled': 'Inscription',
        'video_viewed': 'Vidéo vue',
        'document_downloaded': 'Document téléchargé',
        'live_session_attended': 'Session en direct',
        'quiz_completed': 'Quiz terminé',
        'certificate_obtained': 'Certificat obtenu'
      };
      return labels[action] || action;
    },
    formatDateTime(dateString) {
      const options = { year: 'numeric', month: 'short', day: 'numeric', hour: '2-digit', minute: '2-digit' };
      return new Date(dateString).toLocaleDateString('fr-FR', options);
    },
    handleAvatarUpload(event) {
      const file = event.target.files[0];
      if (file) {
        const reader = new FileReader();
        reader.onload = (e) => {
          this.user.photoUrl = e.target.result;
        };
        reader.readAsDataURL(file);
      }
    },
    exportHistory() {
      // Fonctionnalité d'export à implémenter
      alert('Fonctionnalité d\'export en développement');
    },
    continueLastCourse() {
      const lastCourse = this.historyItems.find(item => item.status === 'in-progress');
      if (lastCourse) {
        window.location.href = `/cour/${lastCourse.courId}`;
      } else {
        alert('Aucun cours en cours trouvé');
      }
    },
    viewCertificates() {
      // Rediriger vers une page de certificats
      window.location.href = '/certificates';
    },
    downloadReport() {
      // Fonctionnalité de téléchargement de rapport
      alert('Fonctionnalité de rapport en développement');
    },
    shareProgress() {
      // Fonctionnalité de partage
      alert('Fonctionnalité de partage en développement');
    }
  }
}
</script>

<style scoped>
.user-history-extended-container {
  max-width: 1200px;
  margin: 0 auto;
  padding: 20px;
}

.profile-section-extended {
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  border-radius: 15px;
  padding: 30px;
  margin-bottom: 30px;
  color: white;
  display: flex;
  align-items: center;
  gap: 30px;
}

.profile-avatar-container {
  width: 100px;
  height: 100px;
  border-radius: 50%;
  overflow: hidden;
  border: 4px solid white;
}

.profile-avatar {
  width: 100%;
  height: 100%;
  object-fit: cover;
}

.default-avatar {
  width: 100px;
  height: 100px;
  border-radius: 50%;
  background: rgba(255, 255, 255, 0.2);
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 40px;
}

.upload-btn {
  background: rgba(255, 255, 255, 0.2);
  border: 2px dashed white;
  border-radius: 10px;
  padding: 10px;
  cursor: pointer;
  transition: all 0.3s;
}

.upload-btn:hover {
  background: rgba(255, 255, 255, 0.3);
}

.profile-info h1 {
  margin: 0 0 10px 0;
  font-size: 2.5em;
}

.user-email {
  margin: 0 0 20px 0;
  opacity: 0.9;
}

.profile-stats {
  display: flex;
  gap: 20px;
  flex-wrap: wrap;
}

.profile-stats span {
  background: rgba(255, 255, 255, 0.2);
  padding: 8px 15px;
  border-radius: 20px;
  font-size: 0.9em;
}

.history-header-extended {
  margin-bottom: 30px;
}

.history-header-extended h2 {
  color: #333;
  margin-bottom: 20px;
  font-size: 2em;
}

.filter-controls-extended {
  display: flex;
  gap: 15px;
  flex-wrap: wrap;
  align-items: center;
}

.filter-controls-extended select,
.filter-controls-extended input {
  padding: 10px 15px;
  border: 2px solid #e0e0e0;
  border-radius: 8px;
  font-size: 0.9em;
  min-width: 150px;
}

.filter-controls-extended .search-input {
  flex: 1;
  min-width: 250px;
}

.export-btn {
  background: #28a745;
  color: white;
  border: none;
  padding: 10px 20px;
  border-radius: 8px;
  cursor: pointer;
  font-weight: bold;
  transition: background 0.3s;
}

.export-btn:hover {
  background: #218838;
}

.advanced-stats {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
  gap: 20px;
  margin-bottom: 40px;
}

.stat-card-large {
  background: white;
  border-radius: 15px;
  padding: 25px;
  box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
  border-left: 5px solid #667eea;
}

.stat-header {
  display: flex;
  align-items: center;
  gap: 15px;
  margin-bottom: 15px;
}

.stat-icon {
  font-size: 2em;
}

.stat-title {
  font-size: 1.1em;
  color: #666;
  margin: 0;
}

.stat-value {
  font-size: 3em;
  font-weight: bold;
  color: #333;
  margin: 10px 0;
}

.stat-subtitle {
  color: #666;
  margin-bottom: 15px;
}

.progress-bar-container {
  width: 100%;
  height: 8px;
  background: #e0e0e0;
  border-radius: 4px;
  overflow: hidden;
}

.progress-bar-fill {
  height: 100%;
  background: linear-gradient(90deg, #667eea, #764ba2);
  transition: width 0.3s ease;
}

.stat-detail {
  font-size: 0.9em;
  color: #888;
}

.timeline-container {
  background: white;
  border-radius: 15px;
  padding: 30px;
  margin-bottom: 40px;
  box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
}

.timeline-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 30px;
}

.timeline-header h3 {
  color: #333;
  margin: 0;
}

.timeline-controls {
  display: flex;
  gap: 10px;
}

.timeline-controls button {
  padding: 8px 16px;
  border: 2px solid #e0e0e0;
  background: white;
  border-radius: 20px;
  cursor: pointer;
  transition: all 0.3s;
}

.timeline-controls button.active {
  background: #667eea;
  color: white;
  border-color: #667eea;
}

.timeline-content {
  position: relative;
}

.timeline-period {
  margin-bottom: 30px;
}

.period-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 20px;
}

.period-header h4 {
  color: #333;
  margin: 0;
}

.period-count {
  background: #f0f0f0;
  padding: 4px 12px;
  border-radius: 12px;
  font-size: 0.9em;
  color: #666;
}

.timeline-items {
  position: relative;
  padding-left: 30px;
}

.timeline-items::before {
  content: '';
  position: absolute;
  left: 15px;
  top: 0;
  bottom: 0;
  width: 2px;
  background: #e0e0e0;
}

.timeline-item {
  position: relative;
  margin-bottom: 20px;
  padding: 15px;
  background: #f9f9f9;
  border-radius: 10px;
  border-left: 4px solid #667eea;
}

.timeline-marker {
  position: absolute;
  left: -22px;
  top: 15px;
  width: 30px;
  height: 30px;
  border-radius: 50%;
  background: white;
  border: 3px solid #667eea;
  display: flex;
  align-items: center;
  justify-content: center;
}

.activity-icon {
  font-size: 1.2em;
}

.activity-title {
  font-weight: bold;
  color: #333;
  margin-bottom: 5px;
}

.activity-course {
  color: #666;
  margin-bottom: 5px;
}

.activity-time {
  font-size: 0.9em;
  color: #888;
}

.activity-score {
  font-size: 0.9em;
  color: #28a745;
  font-weight: bold;
}

.analytics-section {
  margin-bottom: 40px;
}

.analytics-section h3 {
  color: #333;
  margin-bottom: 20px;
}

.charts-container {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
  gap: 20px;
}

.chart-card {
  background: white;
  border-radius: 15px;
  padding: 25px;
  box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
}

.chart-card h4 {
  color: #333;
  margin-bottom: 20px;
}

.chart-placeholder {
  display: flex;
  align-items: end;
  justify-content: space-between;
  height: 200px;
  gap: 10px;
}

.chart-bar {
  display: flex;
  flex-direction: column;
  align-items: center;
  flex: 1;
}

.bar-fill {
  width: 100%;
  background: linear-gradient(180deg, #667eea, #764ba2);
  border-radius: 4px 4px 0 0;
  transition: height 0.3s ease;
}

.bar-label {
  margin-top: 10px;
  font-size: 0.8em;
  color: #666;
}

.bar-value {
  margin-top: 5px;
  font-weight: bold;
  color: #333;
}

.pie-chart-placeholder {
  display: flex;
  flex-direction: column;
  gap: 10px;
}

.pie-segment {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 10px;
  background: #f9f9f9;
  border-radius: 8px;
}

.quick-actions {
  background: white;
  border-radius: 15px;
  padding: 30px;
  box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
}

.quick-actions h3 {
  color: #333;
  margin-bottom: 20px;
}

.action-buttons {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
  gap: 15px;
}

.action-btn {
  padding: 15px 20px;
  border: none;
  border-radius: 10px;
  font-weight: bold;
  cursor: pointer;
  transition: all 0.3s;
  text-align: center;
}

.action-btn.primary {
  background: #667eea;
  color: white;
}

.action-btn.primary:hover {
  background: #5a6fd8;
  transform: translateY(-2px);
}

.action-btn.secondary {
  background: #f8f9fa;
  color: #333;
  border: 2px solid #e0e0e0;
}

.action-btn.secondary:hover {
  background: #e9ecef;
  border-color: #adb5bd;
}

@media (max-width: 768px) {
  .profile-section-extended {
    flex-direction: column;
    text-align: center;
  }

  .filter-controls-extended {
    flex-direction: column;
  }

  .filter-controls-extended select,
  .filter-controls-extended input {
    min-width: auto;
    width: 100%;
  }

  .advanced-stats {
    grid-template-columns: 1fr;
  }

  .charts-container {
    grid-template-columns: 1fr;
  }

  .timeline-header {
    flex-direction: column;
    gap: 15px;
  }

  .action-buttons {
    grid-template-columns: 1fr;
  }
}
</style>
