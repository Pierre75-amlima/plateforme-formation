<template>
  <div>
    <NavBar />
    <section>
      <div>
        <div>
          <div class="auth-form">
            <div class="live-header">
              <h2>
                <font-awesome-icon :icon="faCircle" class="live-icon" />
                Formations en Direct – Apprenez en Live !
              </h2>
            </div>

            <!-- Si aucun live publié -->
            <div v-if="publishedLives.length === 0" class="empty-message">
              Aucun live en cours pour le moment.
            </div>

            <!-- Sinon, affiche le compte à rebours puis le live -->
            <div v-else>
              <!-- Lives actifs (en cours) -->
              <div v-if="activeLives.length > 0" class="live-list">
                <h3 class="section-title">Sessions en Direct</h3>
                <div
                  v-for="live in activeLives"
                  :key="live.id"
                  class="live-card"
                >
                  <div class="live-badge">
                    <font-awesome-icon :icon="faCircle" class="live-icon" /> EN DIRECT
                  </div>
                  <div class="card-content">
                    <h3>{{ live.title }}</h3>
                    <p class="live-description">{{ live.description }}</p>
                    <div class="live-meta course-instructor">
                      <img :src="live.user?.photo_url || '/images/default-avatar.jpeg'" alt="Formateur" style="width:32px;height:32px;border-radius:50%;margin-right:8px;">
                        <div class="instructor-info">
                          <strong>Formateur :</strong>
                            <span>
                              {{ live.user ? live.user.nom + ' ' + live.user.prenom : 'Auteur inconnu' }}
                            </span>
                            <div style="font-size:0.85em;color:#888;">
                            {{ live.user?.domaine_formation || '' }}
                          </div>
                        </div>
                      </div>
                  </div>
                  <div class="live-actions">
                    <a
                      v-if="live.link"
                      :href="live.link"
                      class="join-button"
                      target="_blank"
                    >
                      Rejoindre
                    </a>
                  </div>
                </div>
              </div>

              <!-- Lives à venir -->
              <div v-if="upcomingLives.length > 0" class="upcoming-lives">
                <h3 class="section-title">Sessions à Venir</h3>
                <div
                  v-for="live in upcomingLives"
                  :key="live.id"
                  class="live-card upcoming"
                >
                  <div class="live-badge upcoming-badge">
                    <font-awesome-icon :icon="faCircle" class="upcoming-icon" /> À VENIR
                  </div>
                  <div class="card-content">
                    <h3>{{ live.title }}</h3>
                    <p class="live-description">{{ live.description }}</p>
                    <div class="live-meta course-instructor">
                      <img :src="live.user?.photo_url || '/images/default-avatar.jpeg'" alt="Formateur" style="width:32px;height:32px;border-radius:50%;margin-right:8px;">
                        <div class="instructor-info">
                          <strong>Formateur :</strong>
                            <span>
                              {{ live.user ? live.user.nom + ' ' + live.user.prenom : 'Auteur inconnu' }}
                            </span>
                            <div style="font-size:0.85em;color:#888;">
                            {{ live.user?.domaine_formation || '' }}
                          </div>
                        </div>
                      </div>
                    <div class="live-time">
                      Début le {{ new Date(live.start_time).toLocaleDateString('fr-FR') }} à {{ new Date(live.start_time).toLocaleTimeString('fr-FR', {hour: '2-digit', minute:'2-digit'}) }}
                    </div>
                  </div>
                  <div class="live-actions">
                    <span class="upcoming-text">Bientôt disponible</span>
                  </div>
                </div>
              </div>

              <!-- Compte à rebours pour le prochain live -->
              <div v-if="showCountdown && nextLive" class="countdown-container">
                <h3 class="countdown-title">
                  <span class="live-dot"></span>
                  Prochain live dans :
                </h3>
                <div class="countdown-animated">
                  <span class="countdown-part pulse">{{ countdown.hours }}</span>
                  <span class="countdown-label">h</span>
                  <span class="countdown-part pulse">{{ countdown.minutes }}</span>
                  <span class="countdown-label">min</span>
                  <span class="countdown-part pulse">{{ countdown.seconds }}</span>
                  <span class="countdown-label">s</span>
                </div>
                <p class="countdown-live-title">{{ nextLive.title }}</p>
              </div>
            </div>

          </div>
        </div>
      </div>
    </section>
    <Footer />
  </div>
</template>

<script>
import NavBar from '/resources/js/Pages/NavBar.vue';
import Footer from '/resources/js/Pages/Footer.vue';
import { FontAwesomeIcon } from '@fortawesome/vue-fontawesome';
import { faCircle, faUserTie } from '@fortawesome/free-solid-svg-icons';

export default {
  name: 'LivePage',
  components: {
    NavBar,
    Footer,
    FontAwesomeIcon
  },
  props: {
    lives: {
      type: Array,
      default: () => []
    }
  },
  data() {
    return {
      countdown: {
        hours: '00',
        minutes: '00',
        seconds: '00'
      },
      showCountdown: true,
      countdownInterval: null,
      liveStarted: false,
      faCircle,
      faUserTie
    };
  },
  computed: {
    publishedLives() {
      return this.lives;
    },
    nextLive() {
      // On prend le premier live publié (ou adapte selon ton besoin)
      return this.publishedLives.length > 0 ? this.publishedLives[0] : null;
    },
    activeLives() {
      // Filtrer les lives actifs (ceux dont l'heure de début est passée et l'heure de fin n'est pas définie ou future)
      const now = new Date();
      return this.publishedLives.filter(live => {
        const startTime = new Date(live.start_time);
        const endTime = live.end_time ? new Date(live.end_time) : null;

        // Si end_time est défini, vérifier si maintenant est entre start et end
        if (endTime) {
          return startTime <= now && endTime > now;
        }

        // Si pas d'end_time, considérer comme actif seulement pendant 2 heures après le début
        const effectiveEndTime = new Date(startTime.getTime() + 2 * 60 * 60 * 1000); // 2 heures
        return startTime <= now && effectiveEndTime > now;
      });
    },
    upcomingLives() {
      // Filtrer les lives à venir
      const now = new Date();
      return this.publishedLives.filter(live => {
        const startTime = new Date(live.start_time);
        return startTime > now;
      });
    }
  },
  mounted() {
  if (this.nextLive && this.nextLive.start_time) {
    this.startCountdown();
  } else {
    this.showCountdown = false;
    this.liveStarted = true;
  }
},
methods: {
  startCountdown() {
    const startTime = new Date(this.nextLive.start_time).getTime();
    this.countdownInterval = setInterval(() => {
      const now = Date.now();
      let diff = Math.floor((startTime - now) / 1000);
      if (diff <= 0) {
        this.showCountdown = false;
        this.liveStarted = true;
        clearInterval(this.countdownInterval);
        return;
      }
      const hours = Math.floor(diff / 3600);
      const minutes = Math.floor((diff % 3600) / 60);
      const seconds = diff % 60;
      this.countdown.hours = String(hours).padStart(2, '0');
      this.countdown.minutes = String(minutes).padStart(2, '0');
      this.countdown.seconds = String(seconds).padStart(2, '0');
    }, 1000);
  }
},
  beforeDestroy() {
    if (this.countdownInterval) clearInterval(this.countdownInterval);
  }
};
</script>

<style scoped>
.auth-layout {
  max-width: 1200px;
  margin: 0 auto;
  padding: 1rem;
}

.auth-form {
  width: 100%;
}

.live-list {
  display: flex;
  flex-direction: column;
  gap: 1rem;
  width: 100%;
}

.live-card {
  display: flex;
  align-items: center;
  justify-content: space-between;
  border: 1px solid #e0e0e0;
  border-radius: 10px;
  padding: 1rem;
  background: white;
  width: 100%;
  box-sizing: border-box;
}

.card-content {
  flex-grow: 1;
  padding-right: 1rem;
}

.live-actions {
  display: flex;
  flex-direction: column;
  align-items: flex-end;
  gap: 0.5rem;
}

.live-badge {
  display: inline-block;
  padding: 0.2rem 0.6rem;
  border-radius: 20px;
  font-size: 0.75em;
  background: white;
  color: red;
  margin-right: 1rem;
  white-space: nowrap;
  border: 1px solid red;
}

.upcoming-badge {
  background: #f0f0f0;
  color: #666;
  border: 1px solid #ccc;
}

.live-icon {
  color: red;
  margin-right: 0.5rem;
}

.upcoming-icon {
  color: #666;
  margin-right: 0.5rem;
}
.icon{
  color: var(--black);
}
.live-time {
  font-size: 0.8em;
  color: #555;
  white-space: nowrap;
}

h3 {
  font-size: 1.1rem;
  margin: 0 0 0.3rem 0;
  color: var(--black);
}

.live-description {
  color: #666;
  margin: 0.3rem 0;
  font-size: 0.9rem;
  line-height: 1.4;
}

.live-meta {
  display: flex;
  gap: 1rem;
  font-size: 0.8em;
  color: var(--black);
  margin-top: 0.5rem;
}

.live-meta span {
  display: flex;
  align-items: center;
  gap: 0.3rem;
}

.join-button {
  display: inline-block;
  padding: 0.4rem 0.8rem;
  font-size: 0.8rem;
  border-radius: 6px;
  background: var(--primary-color, #2563eb);
  color: white;
  text-decoration: none;
  transition: background 0.2s;
  white-space: nowrap;
}

.empty-message {
  text-align: center;
  color: #888;
  font-style: italic;
  padding: 2rem;
}

@media (max-width: 768px) {
  .live-card {
    flex-direction: column;
    align-items: flex-start;
  }
  
  .card-content {
    padding-right: 0;
    margin: 0.5rem 0;
  }
  
  .live-actions {
    align-items: flex-end;
    width: 100%;
  }
  
  .join-button {
    align-self: flex-end;
  }
  
  .live-time {
    align-self: flex-end;
  }
}
.countdown-container {
  display: flex;
  flex-direction: column;
  align-items: center;
  margin: 3rem 0 2rem 0;
  background: linear-gradient(90deg, #e0e7ff 0%, #f0fdfa 100%);
  border-radius: 18px;
  box-shadow: 0 8px 32px rgba(30,67,110,0.08);
  padding: 2.5rem 1.5rem 2rem 1.5rem;
  max-width: 520px;
  margin-left: auto;
  margin-right: auto;
  animation: fadeIn 1s;
}

@keyframes fadeIn {
  from { opacity: 0; transform: translateY(-30px);}
  to { opacity: 1; transform: translateY(0);}
}

.countdown-title {
  font-size: 1.5rem;
  font-weight: 700;
  color: #17436e;
  margin-bottom: 1.5rem;
  letter-spacing: 1px;
  display: flex;
  align-items: center;
  gap: 0.7rem;
}

.live-dot {
  display: inline-block;
  width: 18px;
  height: 18px;
  border-radius: 50%;
  background: radial-gradient(circle, #ff3b3b 60%, #ffbaba 100%);
  box-shadow: 0 0 12px 2px #ff3b3b88;
  animation: blink 1.2s infinite alternate;
  margin-right: 0.5rem;
}

@keyframes blink {
  0% { opacity: 1; box-shadow: 0 0 12px 2px #ff3b3b88;}
  100% { opacity: 0.6; box-shadow: 0 0 24px 8px #ff3b3b44;}
}

.countdown-animated {
  display: flex;
  align-items: center;
  gap: 0.7rem;
  font-family: 'Roboto Mono', 'Consolas', monospace;
  font-size: 3.2rem;
  font-weight: 900;
  color: #17436e;
  letter-spacing: 0.1em;
  user-select: none;
}

.countdown-part {
  display: inline-block;
  min-width: 70px;
  text-align: center;
  background: linear-gradient(90deg, #103F69 0%, #E1E1D6 100%);
  color: #fff;
  border-radius: 12px;
  margin: 0 0.1em;
  box-shadow: 0 2px 16px #103F69 22%;
  animation: pulse 1s infinite;
  transition: background 0.3s;
}

@keyframes pulse {
  0% { transform: scale(1); box-shadow: 0 2px 16px #2563eb22;}
  50% { transform: scale(1.08); box-shadow: 0 4px 32px #38bdf866;}
  100% { transform: scale(1); box-shadow: 0 2px 16px #2563eb22;}
}

.countdown-label {
  font-size: 1.2rem;
  color: #17436e;
  font-weight: 600;
  margin: 0 0.1em;
  opacity: 0.7;
}

@media (max-width: 600px) {
  .countdown-animated {
    font-size: 2rem;
  }
  .countdown-part {
    min-width: 40px;
    font-size: 1.2em;
  }
  .countdown-container {
    padding: 1.2rem 0.5rem 1rem 0.5rem;
  }
  }

.upcoming-text {
  display: inline-block;
  padding: 0.4rem 0.8rem;
  font-size: 0.8rem;
  border-radius: 6px;
  background: #f0f0f0;
  color: #666;
  text-decoration: none;
  white-space: nowrap;
}

.section-title {
  font-size: 1.2rem;
  font-weight: 600;
  color: var(--black);
  margin: 2rem 0 1rem 0;
  padding-bottom: 0.5rem;
  border-bottom: 2px solid #e0e0e0;
}

.upcoming-lives {
  margin-top: 2rem;
}

.countdown-live-title {
  font-size: 1rem;
  color: #17436e;
  margin-top: 1rem;
  text-align: center;
  font-weight: 500;
}
</style>
