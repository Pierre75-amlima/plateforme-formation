<template>
    <div class="user-history-container">
        <NavBar /> <br><br>
        <!-- Section Profil -->
    <div class="profile-section">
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
          <span><i class="fas fa-graduation-cap"></i> 🎓 {{ stats.completedCourses || 0 }} cours terminés</span>
          <span><i class="fas fa-medal"></i> 🏆 {{ stats.certificates || 0 }} certificats</span>
          <span><i class="fas fa-star"></i> ⭐ Niveau 1</span>
        </div>
      </div>
    </div>

      <!-- En-tête -->
      <div class="history-header">
        <h2>📚 Mon Historique d'Apprentissage</h2>
        <div class="filter-controls">
          <select v-model="selectedFilter" class="filter-select">
            <option value="all">🌟 Tous les cours</option>
            <option value="completed">✅ Complétés</option>
            <option value="in-progress">🚀 En cours</option>
            <option value="bookmarked">❤️ Favoris</option>
          </select>
          <select v-model="selectedPeriod" @change="loadHistory" class="period-select">
            <option value="all">📅 Tout le temps</option>
            <option value="7days">📆 7 derniers jours</option>
            <option value="30days">📆 30 derniers jours</option>
            <option value="3months">📆 3 derniers mois</option>
          </select>
          <input
            type="text"
            v-model="searchQuery"
            placeholder="🔍 Rechercher dans l'historique..."
            class="search-input"
          >
        </div>
      </div>
  
      <!-- Statistiques rapides -->
      <div class="quick-stats">
        <div class="stat-card">
          <div class="stat-value">{{ stats.completedCourses || 0 }}</div>
          <div class="stat-label">🎓 Cours terminés</div>
        </div>
        <div class="stat-card">
          <div class="stat-value">{{ stats.videosViewed || 0 }}</div>
          <div class="stat-label">🎥 Vidéos vues</div>
        </div>
        <div class="stat-card">
          <div class="stat-value">{{ stats.certificates || 0 }}</div>
          <div class="stat-label">🏆 Certificats obtenus</div>
        </div>
        <div class="stat-card">
          <div class="stat-value">{{ stats.quizzesCompleted || 0 }}</div>
          <div class="stat-label">🧠 Quiz complétés</div>
        </div>
      </div>
  
      <!-- Liste d'historique groupée chronologiquement -->
      <div class="history-list">
        <!-- Aujourd'hui -->
        <div v-if="groupedHistory.today && groupedHistory.today.length > 0" class="history-group">
          <h3 class="group-title">📅 Aujourd'hui</h3>
          <div
            v-for="item in groupedHistory.today"
            :key="item.id"
            class="history-item"
            :class="{ 'completed': item.status === 'completed', 'active': item.status === 'in-progress' }"
          >
            <div class="item-content">
              <div class="item-thumbnail">
                <img :src="item.thumbnail" :alt="item.title">
                <div v-if="item.status === 'completed'" class="completion-badge">
                  <font-awesome-icon :icon="faCheck" />
                </div>
                <div v-else class="progress-indicator">
                  <div class="progress-bar" :style="{ width: item.progress + '%' }"></div>
                  <span>{{ item.progress }}%</span>
                </div>
              </div>
              <div class="item-details">
                <h3>{{ item.title }}</h3>
                <div class="item-meta">
                  <span class="category">📚 {{ item.category }}</span>
                  <span class="duration">⏰ {{ item.duration }} heures</span>
                  <span class="activity-type" v-if="item.activity_type">{{ getActivityIcon(item.action) }} {{ getActivityLabel(item.action) }}</span>
                  <span class="last-accessed">🕒 {{ formatTime(item.created_at) }}</span>
                  <span v-if="item.formation_start_date" class="formation-dates">
                    📅 Début: {{ formatDate(item.formation_start_date) }}
                    <span v-if="item.formation_end_date"> - Fin: {{ formatDate(item.formation_end_date) }}</span>
                  </span>
                </div>
                <p class="item-description">{{ item.description }}</p>
                <div v-if="item.metadata" class="activity-details">
                  <small v-if="item.metadata.progress">📊 Progression: {{ item.metadata.progress }}%</small>
                  <small v-if="item.metadata.quality">🎥 Qualité: {{ item.metadata.quality }}</small>
                  <small v-if="item.score">🎯 Score: {{ item.score }}/100</small>
                  <small v-if="item.duration_minutes">⏱️ Durée: {{ item.duration_minutes }} min</small>
                </div>
                <div v-if="item.certificat" class="certificate-info">
                  <small>🏆 Certificat obtenu - <a :href="`/api/certificats/${item.certificat.id}/download`" target="_blank">Télécharger</a></small>
                </div>
                <div class="item-actions">
                  <button
                    v-if="item.status === 'in-progress'"
                    class="continue-btn"
                    @click="continueCourse(item.courId)"
                  >
                    Continuer
                  </button>
                  <button
                    v-if="item.status === 'completed'"
                    class="review-btn"
                    @click="reviewCourse(item.courId)"
                  >
                    Réviser
                  </button>
                  <button class="bookmark-btn" @click="toggleBookmark(item.courId)">
                    <font-awesome-icon :icon="item.bookmarked ? fasBookmark : farBookmark" />
                  </button>
                  <button class="more-btn" @click="showDetails(item.id)">
                    <font-awesome-icon :icon="faEllipsisV" />
                  </button>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Hier -->
        <div v-if="groupedHistory.yesterday && groupedHistory.yesterday.length > 0" class="history-group">
          <h3 class="group-title">📅 Hier</h3>
          <div
            v-for="item in groupedHistory.yesterday"
            :key="item.id"
            class="history-item"
            :class="{ 'completed': item.status === 'completed', 'active': item.status === 'in-progress' }"
          >
            <div class="item-content">
              <div class="item-thumbnail">
                <img :src="item.thumbnail" :alt="item.title">
                <div v-if="item.status === 'completed'" class="completion-badge">
                  <font-awesome-icon :icon="faCheck" />
                </div>
                <div v-else class="progress-indicator">
                  <div class="progress-bar" :style="{ width: item.progress + '%' }"></div>
                  <span>{{ item.progress }}%</span>
                </div>
              </div>
              <div class="item-details">
                <h3>{{ item.title }}</h3>
                <div class="item-meta">
                  <span class="category">📚 {{ item.category }}</span>
                  <span class="duration">⏰ {{ item.duration }} heures</span>
                  <span class="activity-type" v-if="item.activity_type">{{ getActivityIcon(item.action) }} {{ getActivityLabel(item.action) }}</span>
                  <span class="last-accessed">🕒 {{ formatTime(item.created_at) }}</span>
                  <span v-if="item.formation_start_date" class="formation-dates">
                    📅 Début: {{ formatDate(item.formation_start_date) }}
                    <span v-if="item.formation_end_date"> - Fin: {{ formatDate(item.formation_end_date) }}</span>
                  </span>
                </div>
                <p class="item-description">{{ item.description }}</p>
                <div v-if="item.metadata" class="activity-details">
                  <small v-if="item.metadata.progress">📊 Progression: {{ item.metadata.progress }}%</small>
                  <small v-if="item.metadata.quality">🎥 Qualité: {{ item.metadata.quality }}</small>
                  <small v-if="item.score">🎯 Score: {{ item.score }}/100</small>
                  <small v-if="item.duration_minutes">⏱️ Durée: {{ item.duration_minutes }} min</small>
                </div>
                <div v-if="item.certificat" class="certificate-info">
                  <small>🏆 Certificat obtenu - <a :href="`/api/certificats/${item.certificat.id}/download`" target="_blank">Télécharger</a></small>
                </div>
                <div class="item-actions">
                  <button
                    v-if="item.status === 'in-progress'"
                    class="continue-btn"
                    @click="continueCourse(item.courId)"
                  >
                    Continuer
                  </button>
                  <button
                    v-if="item.status === 'completed'"
                    class="review-btn"
                    @click="reviewCourse(item.courId)"
                  >
                    Réviser
                  </button>
                  <button class="bookmark-btn" @click="toggleBookmark(item.courId)">
                    <font-awesome-icon :icon="item.bookmarked ? fasBookmark : farBookmark" />
                  </button>
                  <button class="more-btn" @click="showDetails(item.id)">
                    <font-awesome-icon :icon="faEllipsisV" />
                  </button>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Cette semaine -->
        <div v-if="groupedHistory.this_week && groupedHistory.this_week.length > 0" class="history-group">
          <h3 class="group-title">📅 Cette semaine</h3>
          <div
            v-for="item in groupedHistory.this_week"
            :key="item.id"
            class="history-item"
            :class="{ 'completed': item.status === 'completed', 'active': item.status === 'in-progress' }"
          >
            <div class="item-content">
              <div class="item-thumbnail">
                <img :src="item.thumbnail" :alt="item.title">
                <div v-if="item.status === 'completed'" class="completion-badge">
                  <font-awesome-icon :icon="faCheck" />
                </div>
                <div v-else class="progress-indicator">
                  <div class="progress-bar" :style="{ width: item.progress + '%' }"></div>
                  <span>{{ item.progress }}%</span>
                </div>
              </div>
              <div class="item-details">
                <h3>{{ item.title }}</h3>
                <div class="item-meta">
                  <span class="category">📚 {{ item.category }}</span>
                  <span class="duration">⏰ {{ item.duration }} heures</span>
                  <span class="activity-type" v-if="item.activity_type">{{ getActivityIcon(item.action) }} {{ getActivityLabel(item.action) }}</span>
                  <span class="last-accessed">🕒 {{ formatDate(item.created_at) }}</span>
                  <span v-if="item.formation_start_date" class="formation-dates">
                    📅 Début: {{ formatDate(item.formation_start_date) }}
                    <span v-if="item.formation_end_date"> - Fin: {{ formatDate(item.formation_end_date) }}</span>
                  </span>
                </div>
                <p class="item-description">{{ item.description }}</p>
                <div v-if="item.metadata" class="activity-details">
                  <small v-if="item.metadata.progress">📊 Progression: {{ item.metadata.progress }}%</small>
                  <small v-if="item.metadata.quality">🎥 Qualité: {{ item.metadata.quality }}</small>
                  <small v-if="item.score">🎯 Score: {{ item.score }}/100</small>
                  <small v-if="item.duration_minutes">⏱️ Durée: {{ item.duration_minutes }} min</small>
                </div>
                <div v-if="item.certificat" class="certificate-info">
                  <small>🏆 Certificat obtenu - <a :href="`/api/certificats/${item.certificat.id}/download`" target="_blank">Télécharger</a></small>
                </div>
                <div class="item-actions">
                  <button
                    v-if="item.status === 'in-progress'"
                    class="continue-btn"
                    @click="continueCourse(item.courId)"
                  >
                    Continuer
                  </button>
                  <button
                    v-if="item.status === 'completed'"
                    class="review-btn"
                    @click="reviewCourse(item.courId)"
                  >
                    Réviser
                  </button>
                  <button class="bookmark-btn" @click="toggleBookmark(item.courId)">
                    <font-awesome-icon :icon="item.bookmarked ? fasBookmark : farBookmark" />
                  </button>
                  <button class="more-btn" @click="showDetails(item.id)">
                    <font-awesome-icon :icon="faEllipsisV" />
                  </button>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Ce mois -->
        <div v-if="groupedHistory.this_month && groupedHistory.this_month.length > 0" class="history-group">
          <h3 class="group-title">📅 Ce mois</h3>
          <div
            v-for="item in groupedHistory.this_month"
            :key="item.id"
            class="history-item"
            :class="{ 'completed': item.status === 'completed', 'active': item.status === 'in-progress' }"
          >
            <div class="item-content">
              <div class="item-thumbnail">
                <img :src="item.thumbnail" :alt="item.title">
                <div v-if="item.status === 'completed'" class="completion-badge">
                  <font-awesome-icon :icon="faCheck" />
                </div>
                <div v-else class="progress-indicator">
                  <div class="progress-bar" :style="{ width: item.progress + '%' }"></div>
                  <span>{{ item.progress }}%</span>
                </div>
              </div>
              <div class="item-details">
                <h3>{{ item.title }}</h3>
                <div class="item-meta">
                  <span class="category">📚 {{ item.category }}</span>
                  <span class="duration">⏰ {{ item.duration }} heures</span>
                  <span class="activity-type" v-if="item.activity_type">{{ getActivityIcon(item.action) }} {{ getActivityLabel(item.action) }}</span>
                  <span class="last-accessed">🕒 {{ formatDate(item.created_at) }}</span>
                  <span v-if="item.formation_start_date" class="formation-dates">
                    📅 Début: {{ formatDate(item.formation_start_date) }}
                    <span v-if="item.formation_end_date"> - Fin: {{ formatDate(item.formation_end_date) }}</span>
                  </span>
                </div>
                <p class="item-description">{{ item.description }}</p>
                <div v-if="item.metadata" class="activity-details">
                  <small v-if="item.metadata.progress">📊 Progression: {{ item.metadata.progress }}%</small>
                  <small v-if="item.metadata.quality">🎥 Qualité: {{ item.metadata.quality }}</small>
                  <small v-if="item.score">🎯 Score: {{ item.score }}/100</small>
                  <small v-if="item.duration_minutes">⏱️ Durée: {{ item.duration_minutes }} min</small>
                </div>
                <div v-if="item.certificat" class="certificate-info">
                  <small>🏆 Certificat obtenu - <a :href="`/api/certificats/${item.certificat.id}/download`" target="_blank">Télécharger</a></small>
                </div>
                <div class="item-actions">
                  <button
                    v-if="item.status === 'in-progress'"
                    class="continue-btn"
                    @click="continueCourse(item.courId)"
                  >
                    Continuer
                  </button>
                  <button
                    v-if="item.status === 'completed'"
                    class="review-btn"
                    @click="reviewCourse(item.courId)"
                  >
                    Réviser
                  </button>
                  <button class="bookmark-btn" @click="toggleBookmark(item.courId)">
                    <font-awesome-icon :icon="item.bookmarked ? fasBookmark : farBookmark" />
                  </button>
                  <button class="more-btn" @click="showDetails(item.id)">
                    <font-awesome-icon :icon="faEllipsisV" />
                  </button>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Plus ancien -->
        <div v-if="groupedHistory.older && groupedHistory.older.length > 0" class="history-group">
          <h3 class="group-title">📅 Plus ancien</h3>
          <div
            v-for="item in groupedHistory.older"
            :key="item.id"
            class="history-item"
            :class="{ 'completed': item.status === 'completed', 'active': item.status === 'in-progress' }"
          >
            <div class="item-content">
              <div class="item-thumbnail">
                <img :src="item.thumbnail" :alt="item.title">
                <div v-if="item.status === 'completed'" class="completion-badge">
                  <font-awesome-icon :icon="faCheck" />
                </div>
                <div v-else class="progress-indicator">
                  <div class="progress-bar" :style="{ width: item.progress + '%' }"></div>
                  <span>{{ item.progress }}%</span>
                </div>
              </div>
              <div class="item-details">
                <h3>{{ item.title }}</h3>
                <div class="item-meta">
                  <span class="category">📚 {{ item.category }}</span>
                  <span class="duration">⏰ {{ item.duration }} heures</span>
                  <span class="activity-type" v-if="item.activity_type">{{ getActivityIcon(item.action) }} {{ getActivityLabel(item.action) }}</span>
                  <span class="last-accessed">🕒 {{ formatDate(item.created_at) }}</span>
                  <span v-if="item.formation_start_date" class="formation-dates">
                    📅 Début: {{ formatDate(item.formation_start_date) }}
                    <span v-if="item.formation_end_date"> - Fin: {{ formatDate(item.formation_end_date) }}</span>
                  </span>
                </div>
                <p class="item-description">{{ item.description }}</p>
                <div v-if="item.metadata" class="activity-details">
                  <small v-if="item.metadata.progress">📊 Progression: {{ item.metadata.progress }}%</small>
                  <small v-if="item.metadata.quality">🎥 Qualité: {{ item.metadata.quality }}</small>
                  <small v-if="item.score">🎯 Score: {{ item.score }}/100</small>
                  <small v-if="item.duration_minutes">⏱️ Durée: {{ item.duration_minutes }} min</small>
                </div>
                <div v-if="item.certificat" class="certificate-info">
                  <small>🏆 Certificat obtenu - <a :href="`/api/certificats/${item.certificat.id}/download`" target="_blank">Télécharger</a></small>
                </div>
                <div class="item-actions">
                  <button
                    v-if="item.status === 'in-progress'"
                    class="continue-btn"
                    @click="continueCourse(item.courId)"
                  >
                    Continuer
                  </button>
                  <button
                    v-if="item.status === 'completed'"
                    class="review-btn"
                    @click="reviewCourse(item.courId)"
                  >
                    Réviser
                  </button>
                  <button class="bookmark-btn" @click="toggleBookmark(item.courId)">
                    <font-awesome-icon :icon="item.bookmarked ? fasBookmark : farBookmark" />
                  </button>
                  <button class="more-btn" @click="showDetails(item.id)">
                    <font-awesome-icon :icon="faEllipsisV" />
                  </button>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Liste d'historique filtrée (ancienne version pour compatibilité) -->
        <div v-if="!groupedHistory || Object.keys(groupedHistory).every(key => !groupedHistory[key] || groupedHistory[key].length === 0)" class="history-group">
          <div
            v-for="item in filteredHistory"
            :key="item.id"
            class="history-item"
            :class="{ 'completed': item.status === 'completed', 'active': item.status === 'in-progress' }"
          >
            <div class="item-thumbnail">
              <img :src="item.thumbnail" :alt="item.title">
              <div v-if="item.status === 'completed'" class="completion-badge">
                <font-awesome-icon :icon="faCheck" />
              </div>
              <div v-else class="progress-indicator">
                <div class="progress-bar" :style="{ width: item.progress + '%' }"></div>
                <span>{{ item.progress }}%</span>
              </div>
            </div>

            <div class="item-details">
              <h3>{{ item.title }}</h3>
              <div class="item-meta">
                <span class="category">📚 {{ item.category }}</span>
                <span class="duration">⏰ {{ item.duration }} heures</span>
                <span class="activity-type" v-if="item.activity_type">{{ getActivityIcon(item.action) }} {{ getActivityLabel(item.action) }}</span>
                <span class="last-accessed">🕒 Dernier accès: {{ formatDate(item.created_at) }}</span>
              </div>
              <p class="item-description">{{ item.description }}</p>
              <div v-if="item.metadata" class="activity-details">
                <small v-if="item.metadata.progress">📊 Progression: {{ item.metadata.progress }}%</small>
                <small v-if="item.metadata.quality">🎥 Qualité: {{ item.metadata.quality }}</small>
                <small v-if="item.score">🎯 Score: {{ item.score }}/100</small>
                <small v-if="item.duration_minutes">⏱️ Durée: {{ item.duration_minutes }} min</small>
              </div>

              <div class="item-actions">
                <button
                  v-if="item.status === 'in-progress'"
                  class="continue-btn"
                  @click="continueCourse(item.courId)"
                >
                  Continuer
                </button>
                <button
                  v-if="item.status === 'completed'"
                  class="review-btn"
                  @click="reviewCourse(item.courId)"
                >
                  Réviser
                </button>
                <button class="bookmark-btn" @click="toggleBookmark(item.courId)">
                  <font-awesome-icon :icon="item.bookmarked ? fasBookmark : farBookmark" />
                </button>
                <button class="more-btn" @click="showDetails(item.id)">
                  <font-awesome-icon :icon="faEllipsisV" />
                </button>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <Footer />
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
import '../../css/UserHistory.css';

  export default {
    name: 'UserHistory',
    components: {
      NavBar,
      Footer,
      FontAwesomeIcon,
    },
    props: {
      user: {
        type: Object,
        default: null
      }
    },
    setup(props) {
      const user = computed(() => props.user);
      return { user };
    },
    data() {
      return {
        selectedFilter: 'all',
        selectedPeriod: 'all',
        searchQuery: '',
        currentPage: 1,
        itemsPerPage: 5,
        historyItems: [],
        groupedHistory: {},
        stats: {},
        loading: true
      }
    },
    mounted() {
      this.loadHistory();
    },
    computed: {
      filteredHistory() {
        let filtered = this.historyItems;

        // Filtre par statut
        if (this.selectedFilter !== 'all') {
          filtered = filtered.filter(item => {
            if (this.selectedFilter === 'completed') return item.status === 'completed';
            if (this.selectedFilter === 'in-progress') return item.status === 'in-progress';
            if (this.selectedFilter === 'bookmarked') return item.bookmarked;
            return true;
          });
        }

        // Filtre de recherche
        if (this.searchQuery) {
          const query = this.searchQuery.toLowerCase();
          filtered = filtered.filter(item =>
            item.title.toLowerCase().includes(query) ||
            item.description.toLowerCase().includes(query) ||
            item.category.toLowerCase().includes(query))
        }

        // Pagination
        const start = (this.currentPage - 1) * this.itemsPerPage;
        return filtered.slice(start, start + this.itemsPerPage);
      },
      totalPages() {
        return Math.ceil(this.historyItems.length / this.itemsPerPage);
      }
    },
    methods: {
      async loadHistory() {
        try {
          const response = await axios.get('/api/historiques', {
            params: { period: this.selectedPeriod }
          });
          console.log('Historiques reçus:', response.data.historiques);
          this.historyItems = response.data.historiques.map(item => {
            // Parser metadata si c'est une string JSON
            let metadata = item.metadata;
            if (typeof metadata === 'string') {
              try {
                metadata = JSON.parse(metadata);
              } catch (e) {
                metadata = {};
              }
            }

            return {
              id: item.id,
              title: item.cour?.titre || 'Titre inconnu',
              description: item.cour?.description || 'Description non disponible',
              category: item.cour?.categorie?.nom || 'Catégorie inconnue',
              duration: item.cour?.duree || 0,
              thumbnail: item.cour?.image ? `/storage/${item.cour.image}` : '/images/default.jpg',
              status: item.status || (item.action === 'completed' ? 'completed' : 'in-progress'),
              progress: item.progress !== undefined ? item.progress : (item.action === 'completed' ? 100 : (metadata?.progress || 50)),
              created_at: item.created_at,
              bookmarked: this.isBookmarked(item),
              courId: item.cour_id,
              action: item.action,
              activity_type: item.activity_type,
              content_type: item.content_type,
              score: item.score,
              duration_minutes: item.duration,
              metadata: metadata,
              formation_start_date: item.formation_start_date,
              formation_end_date: item.formation_end_date,
              certificat: item.certificat
            };
          });
          console.log('History items mappés:', this.historyItems);
          this.groupedHistory = response.data.groupedHistoriques || {};
          this.stats = response.data.stats || {};
          this.loading = false;
        } catch (error) {
          console.error('Erreur lors du chargement de l\'historique:', error);
          this.loading = false;
        }
      },
      isBookmarked(item) {
        const metadata = item.metadata || {};
        return metadata.bookmarked || false;
      },
      async toggleBookmark(courId) {
        try {
          const response = await axios.post(`/api/historiques/${courId}/bookmark`);
          // Update local data
          const item = this.historyItems.find(h => h.courId === courId);
          if (item) {
            item.bookmarked = response.data.bookmarked;
          }
        } catch (error) {
          console.error('Erreur lors du toggle bookmark:', error);
        }
      },
      continueCourse(courId) {
        // Redirect to course
        window.location.href = `/cour/${courId}`;
      },
      reviewCourse(courId) {
        // Same as continue for now
        this.continueCourse(courId);
      },
      showDetails(courId) {
        // Show modal or redirect to course details
        window.location.href = `/cour/${courId}`;
      },
      handleAvatarUpload(event) {
        const file = event.target.files[0];
        if (file) {
          const reader = new FileReader();
          reader.onload = (e) => {
            this.user.photoUrl = e.target.result;
            // Upload to server
          };
          reader.readAsDataURL(file);
        }
      },
      formatDate(dateString) {
        const options = { year: 'numeric', month: 'short', day: 'numeric' };
        return new Date(dateString).toLocaleDateString('fr-FR', options);
      },
      formatTime(dateString) {
        const options = { hour: '2-digit', minute: '2-digit' };
        return new Date(dateString).toLocaleTimeString('fr-FR', options);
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
      nextPage() {
        if (this.currentPage < this.totalPages) this.currentPage++;
      },
      prevPage() {
        if (this.currentPage > 1) this.currentPage--;
      }
    }
  }

import '../../css/UserHistory.css';
  </script>
  
