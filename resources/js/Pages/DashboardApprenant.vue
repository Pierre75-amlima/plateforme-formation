<template>
  <div class="dashboard-apprenant">
    <NavBar />
    <div class="dashboard-container">
      <aside class="sidebar">
        <div class="user-info">
          <img :src="user?.photo_url ? '/storage/' + user.photo_url : '/images/default-avatar.jpeg'" alt="Avatar" class="avatar">
          <h3>{{ user?.nom }} {{ user?.prenom }}</h3>
          <p>Apprenant</p>
        </div>
        <nav class="sidebar-nav">
          <a href="#mes-formations" class="nav-link active" @click="activeTab = 'formations'">
            <i class="fas fa-book"></i> Mes formations
          </a>
          <a href="#progression" class="nav-link" @click="activeTab = 'progression'">
            <i class="fas fa-chart-line"></i> Ma progression
          </a>
          <a href="#certificats" class="nav-link" @click="activeTab = 'certificats'">
            <i class="fas fa-certificate"></i> Mes certificats
          </a>
          <a href="/historique" class="nav-link">
            <i class="fas fa-history"></i> Mon historique
          </a>
          <a href="#profil" class="nav-link" @click="activeTab = 'profil'">
            <i class="fas fa-user"></i> Mon profil
          </a>
          <hr class="nav-divider">
          <a href="/historique" class="nav-link">
            <i class="fas fa-external-link-alt"></i> Historique détaillé
          </a>
          <a href="/formation" class="nav-link">
            <i class="fas fa-arrow-left"></i> Retour aux formations
          </a>
          <a href="/" class="nav-link">
            <i class="fas fa-home"></i> Accueil
          </a>
        </nav>
      </aside>

      <main class="main-content">
        <!-- Mes formations -->
        <section v-if="activeTab === 'formations'" class="formations-section">
          <div class="section-header">
            <h2>Mes formations</h2>
            <a href="/formation" class="btn-primary">Explorer plus de formations</a>
          </div>

          <div v-if="inscriptions.length === 0" class="empty-state">
            <i class="fas fa-book-open"></i>
            <h3>Aucune formation inscrite</h3>
            <p>Commencez votre apprentissage en vous inscrivant à une formation.</p>
            <a href="/formation" class="btn-primary">Voir les formations</a>
          </div>

          <div v-else class="formations-grid">
            <div v-for="inscription in inscriptions" :key="inscription.id" class="formation-card">
              <div class="formation-image">
                <img :src="inscription.cour?.image ? '/storage/' + inscription.cour.image : '/images/default.jpg'" alt="Formation">
                <div class="formation-status" :class="inscription.payment_status">
                  {{ inscription.payment_status === 'completed' ? 'Payé' : 'En attente' }}
                </div>
              </div>
              <div class="formation-content">
                <h3>{{ inscription.cour?.titre }}</h3>
                <p>{{ inscription.cour?.description }}</p>
                <div class="formation-meta">
                  <span><i class="fas fa-calendar"></i> Inscrit le {{ formatDate(inscription.date_inscription) }}</span>
                  <span><i class="fas fa-clock"></i> {{ inscription.cour?.duree || 'Durée non spécifiée' }}</span>
                </div>
                <div class="formation-actions">
                  <a :href="`/cour/${inscription.cour?.id}`" class="btn-secondary">
                    Continuer le cours
                  </a>
                  <button class="btn-outline" @click="viewProgress(inscription)">
                    Voir progression
                  </button>
                </div>
              </div>
            </div>
          </div>
        </section>

        <!-- Progression -->
        <section v-if="activeTab === 'progression'" class="progression-section">
          <div class="section-header">
            <h2>Ma progression</h2>
          <a href="/historique" class="btn-outline">
              <i class="fas fa-history"></i> Voir historique complet
            </a>
          </div>

          <!-- Statistiques générales -->
          <div class="progress-overview">
            <div class="progress-stat">
              <div class="stat-icon">
                <i class="fas fa-book"></i>
              </div>
              <h3>{{ progressData.length }}</h3>
              <p>Formations suivies</p>
            </div>
            <div class="progress-stat">
              <div class="stat-icon">
                <i class="fas fa-check-circle"></i>
              </div>
              <h3>{{ completedCourses }}</h3>
              <p>Formations terminées</p>
            </div>
            <div class="progress-stat">
              <div class="stat-icon">
                <i class="fas fa-chart-line"></i>
              </div>
              <h3>{{ Math.round(averageProgress) }}%</h3>
              <p>Progression moyenne</p>
            </div>
            <div class="progress-stat">
              <div class="stat-icon">
                <i class="fas fa-brain"></i>
              </div>
              <h3>{{ totalQuizAttempts }}</h3>
              <p>Quiz passés</p>
            </div>
          </div>

          <!-- Activité récente -->
          <div class="recent-activity">
            <h3>📅 Activité récente</h3>
            <div v-if="recentActivities.length === 0" class="empty-activity">
              <i class="fas fa-clock"></i>
              <p>Aucune activité récente</p>
            </div>
            <div v-else class="activity-list">
              <div v-for="activity in recentActivities.slice(0, 5)" :key="activity.id" class="activity-item">
                <div class="activity-icon">
                  <i :class="getActivityIcon(activity.action)"></i>
                </div>
                <div class="activity-content">
                  <p>{{ getActivityLabel(activity.action) }}</p>
                  <small>{{ activity.cour?.titre }} • {{ formatDate(activity.created_at) }}</small>
                </div>
              </div>
            </div>
          </div>

          <!-- Détails de progression par formation -->
          <div class="progress-details">
            <div v-for="progress in progressData" :key="progress.course_id" class="progress-item">
              <div class="progress-header">
                <h4>{{ progress.course_title }}</h4>
                <span class="progress-percentage">{{ progress.progress_percentage }}%</span>
              </div>
              <div class="progress-bar">
                <div class="progress-fill" :style="{ width: progress.progress_percentage + '%' }"></div>
              </div>
              <div class="progress-meta">
                <span><i class="fas fa-calendar"></i> Inscrit le {{ formatDate(progress.enrolled_at) }}</span>
                <span><i class="fas fa-brain"></i> {{ progress.quiz_attempts }} tentative(s) de quiz</span>
                <span v-if="progress.quiz_avg_score > 0"><i class="fas fa-star"></i> Moyenne quiz: {{ progress.quiz_avg_score }}%</span>
              </div>
              <div class="progress-actions">
                <button class="btn-outline" @click="viewDetailedProgress(progress.course_id)">
                  Détails
                </button>
                <button v-if="progress.progress_percentage >= 100" class="btn-primary">
                  <i class="fas fa-certificate"></i> Certificat
                </button>
              </div>
            </div>
          </div>

          <!-- Graphique de progression générale -->
          <div class="progress-chart">
            <h3>Évolution de ma progression</h3>
            <div class="chart-placeholder">
              <i class="fas fa-chart-line"></i>
              <p>Graphique de progression à implémenter</p>
            </div>
          </div>
        </section>

        <!-- Certificats -->
        <section v-if="activeTab === 'certificats'" class="certificats-section">
          <h2>Mes certificats</h2>
          <div v-if="certificats.length === 0" class="empty-state">
            <i class="fas fa-certificate"></i>
            <h3>Aucun certificat obtenu</h3>
            <p>Terminez vos formations pour obtenir vos certificats.</p>
          </div>
          <div v-else class="certificats-grid">
            <div v-for="certificat in certificats" :key="certificat.id" class="certificat-card">
              <div class="certificat-icon">
                <i class="fas fa-certificate"></i>
              </div>
              <div class="certificat-info">
                <h3>{{ certificat.cour?.titre }}</h3>
                <p>Obtenu le {{ formatDate(certificat.date_obtention) }}</p>
                <button class="btn-primary" @click="downloadCertificat(certificat)">
                  Télécharger
                </button>
              </div>
            </div>
          </div>
        </section>

        <!-- Historique -->
        <section v-if="activeTab === 'historique'" class="historique-section">
          <UserHistory />
        </section>

        <!-- Profil -->
        <section v-if="activeTab === 'profil'" class="profil-section">
          <h2>Mon profil</h2>
          <div class="profil-photo-section">
            <div class="current-photo">
              <img :src="user?.photo_url ? '/storage/' + user.photo_url : '/images/default-avatar.jpeg'" alt="Photo de profil" class="profil-avatar">
            </div>
            <div class="photo-upload">
              <label for="photo">Photo de profil</label>
              <input type="file" id="photo" @change="handleFileChange" accept="image/*">
              <small>Sélectionnez une image depuis votre ordinateur (JPG, PNG, GIF)</small>
            </div>
          </div>
          <form @submit.prevent="updateProfil" class="profil-form">
            <div class="form-row">
              <div class="form-group">
                <label for="nom">Nom</label>
                <input type="text" id="nom" v-model="profilForm.nom" required>
              </div>
              <div class="form-group">
                <label for="prenom">Prénom</label>
                <input type="text" id="prenom" v-model="profilForm.prenom" required>
              </div>
            </div>
            <div class="form-group">
              <label for="email">Email</label>
              <input type="email" id="email" v-model="profilForm.email" required>
            </div>
            <div class="form-group">
              <label for="telephone">Téléphone</label>
              <input type="text" id="telephone" v-model="profilForm.telephone">
            </div>
            <button type="submit" class="btn-primary" :disabled="loading">
              {{ loading ? 'Mise à jour...' : 'Mettre à jour' }}
            </button>
          </form>
        </section>
      </main>
    </div>
    <Footer />
  </div>
</template>

<script>
import NavBar from '/resources/js/Pages/NavBar.vue';
import Footer from '/resources/js/Pages/Footer.vue';
import UserHistory from '/resources/js/Pages/UserHistory.vue';
import axios from 'axios';
import { usePage } from '@inertiajs/vue3';
import { computed } from 'vue';

export default {
  name: 'DashboardApprenant',
  components: {
    NavBar,
    Footer,
    UserHistory
  },
  setup() {
    const user = computed(() => usePage().props.user);
    return { user };
  },
  data() {
    return {
      activeTab: 'formations',
      inscriptions: [],
      certificats: [],
      historique: [],
      progressData: [], // Données de progression
      recentActivities: [], // Activités récentes
      profilForm: {
        nom: '',
        prenom: '',
        email: '',
        telephone: '',
        photo: null
      },
      loading: false
    };
  },
  computed: {
    completedCourses() {
      return this.progressData.filter(p => p.progress_percentage >= 100).length;
    },
    averageProgress() {
      if (this.progressData.length === 0) return 0;
      return this.progressData.reduce((sum, p) => sum + p.progress_percentage, 0) / this.progressData.length;
    },
    totalQuizAttempts() {
      return this.progressData.reduce((sum, p) => sum + p.quiz_attempts, 0);
    }
  },
  mounted() {
    this.loadUserData();
    this.loadProgressData();
    this.loadRecentActivities();
  },
  methods: {
    loadUserData() {
      // Charger les inscriptions de l'utilisateur
      axios.get('/api/apprenant/inscriptions')
        .then(response => {
          this.inscriptions = response.data.inscriptions;
          this.certificats = response.data.certificats || [];
        })
        .catch(error => {
          console.error('Erreur lors du chargement des données:', error);
        });

      // Charger les données du profil utilisateur
      axios.get('/api/apprenant/profil')
        .then(response => {
          const userData = response.data.user;
          // Pré-remplir le formulaire de profil
          this.profilForm = {
            nom: userData.nom,
            prenom: userData.prenom,
            email: userData.email,
            telephone: userData.telephone || '',
            photo_url: userData.photo_url || ''
          };
        })
        .catch(error => {
          console.error('Erreur lors du chargement du profil:', error);
        });

      // Charger l'historique
      axios.get('/api/historiques')
        .then(response => {
          this.historique = response.data.historiques;
        })
        .catch(error => {
          console.error('Erreur lors du chargement de l\'historique:', error);
        });
    },
    loadProgressData() {
      // Charger les données de progression
      axios.get('/api/progress/user')
        .then(response => {
          this.progressData = response.data.data;
        })
        .catch(error => {
          console.error('Erreur lors du chargement des données de progression:', error);
        });
    },
    formatDate(date) {
      return new Date(date).toLocaleDateString('fr-FR');
    },
    getProgress(inscription) {
      // Trouver la progression correspondante
      const progress = this.progressData.find(p => p.course_id === inscription.cour?.id);
      return progress ? progress.progress_percentage : 0;
    },
    viewProgress(inscription) {
      // Rediriger vers la vue détaillée de progression
      this.activeTab = 'progression';
    },
    viewDetailedProgress(courseId) {
      // Ouvrir une modal ou rediriger vers la page de détails
      alert(`Affichage des détails de progression pour le cours ${courseId}`);
    },
    downloadCertificat(certificat) {
      // Logique pour télécharger le certificat
      window.open(`/api/certificats/${certificat.id}/download`, '_blank');
    },
    handleFileChange(event) {
      const file = event.target.files[0];
      if (file) {
        this.profilForm.photo = file;
      }
    },
    updateProfil() {
      this.loading = true;
      const formData = new FormData();
      formData.append('nom', this.profilForm.nom);
      formData.append('prenom', this.profilForm.prenom);
      formData.append('email', this.profilForm.email);
      formData.append('telephone', this.profilForm.telephone);
      if (this.profilForm.photo) {
        formData.append('photo', this.profilForm.photo);
      }

      axios.post('/api/apprenant/profil', formData, {
        headers: {
          'Content-Type': 'multipart/form-data'
        }
      })
        .then(() => {
          alert('Profil mis à jour avec succès!');
          this.loading = false;
          // Recharger les données utilisateur pour afficher la nouvelle photo
          this.loadUserData();
        })
        .catch(error => {
          console.error('Erreur lors de la mise à jour:', error);
          this.loading = false;
        });
    },
    continueCourse(courId) {
      // Rediriger vers le cours
      window.location.href = `/cour/${courId}`;
    },
    loadRecentActivities() {
      // Charger les activités récentes depuis l'historique
      axios.get('/api/historiques?limit=10')
        .then(response => {
          this.recentActivities = response.data.historiques || [];
        })
        .catch(error => {
          console.error('Erreur lors du chargement des activités récentes:', error);
        });
    },
    getActivityIcon(action) {
      const icons = {
        'video_viewed': 'fas fa-play-circle',
        'document_downloaded': 'fas fa-download',
        'live_session_attended': 'fas fa-video',
        'quiz_completed': 'fas fa-brain',
        'certificate_earned': 'fas fa-certificate',
        'course_enrolled': 'fas fa-user-plus',
        'course_completed': 'fas fa-check-circle'
      };
      return icons[action] || 'fas fa-circle';
    },
    getActivityLabel(action) {
      const labels = {
        'video_viewed': 'Vidéo visionnée',
        'document_downloaded': 'Document téléchargé',
        'live_session_attended': 'Session live suivie',
        'quiz_completed': 'Quiz terminé',
        'certificate_earned': 'Certificat obtenu',
        'course_enrolled': 'Inscription à une formation',
        'course_completed': 'Formation terminée'
      };
      return labels[action] || action;
    }
  }
};
</script>
<style>
@import '../../css/DashboardApprenant.css';
</style>
