<template>
  <div>
    <Navbar />
    <div class="chapter-hero">
      <div class="chapter-hero-bg"></div>
      <div class="chapter-hero-content">
        <h1 class="chapter-title">{{ module.titre }}</h1>
        <p class="chapter-description">{{ cour.description }}</p>
        <div class="chapter-stats">
          <div class="stat-item">
            <i class="fas fa-book-open stat-icon"></i>
            <span>{{ lessons.length }} leçons</span>
          </div>
          <div class="stat-item">
            <i class="fas fa-clock stat-icon"></i>
            <span v-if="totalVideoDuration > 0">{{ totalVideoDuration }} minutes</span>
          </div>
        </div>
      </div>
    </div>
    <div class="chapter-container" v-if="cour && module && categorie">
      <nav class="navigation">
        <a :href="`/categoriecontainer/${categorie.id}`" class="nav-link">{{ categorie.nom }}</a>
        <span class="nav-separator">›</span>
        <a :href="`/cour/${cour.id}`" class="nav-link">{{ cour.titre }}</a>
        <span class="nav-separator">›</span>
        <span class="nav-current">{{ module.titre }}</span>
      </nav>
      <main class="lessons-grid">
        <article 
          v-for="(lecon, index) in lessons" 
          :key="lecon.id" 
          class="lesson-card"
          @click="openLessonContent(lecon)"
        >
          <div class="lesson-header">
            <span class="lesson-number">Leçon {{ index + 1 }}</span>
            <span v-if="lecon.is_completed" class="completion-badge">
              <i class="fas fa-check-circle"></i> Terminé
            </span>
          </div>
          <div class="lesson-body">
            <h3 class="lesson-title">{{ lecon.titre }}</h3>
            <p class="lesson-summary">{{ lecon.summary }}</p>
          </div>
          <div class="lesson-footer">
            <span
              class="lesson-type"
              :class="[lecon.contenu, { 'disabled': !lecon.content_uploaded }]"
              :style="{ cursor: lecon.content_uploaded ? 'pointer' : 'not-allowed' }"
              @click.stop="openLessonType(lecon)"
              @keydown.enter.stop="openLessonType(lecon)"
              tabindex="0"
            >
              <i :class="getLessonTypeIcon(lecon.contenu)"></i>
              {{ getLessonTypeLabel(lecon.contenu) }}
            </span>
            <span class="lesson-duration" v-if="lecon.duree">
              <i class="fas fa-clock"></i> {{ parseDuration(lecon.duree) }} min
            </span>
            <div class="lesson-actions">
              <button 
                v-if="isFormateur" 
                class="upload-btn"
                @click.stop="openFileUpload(lecon)"
              >
                <i class="fas fa-upload"></i> Uploader
              </button>
              <span v-else class="lesson-status">
                {{ getLessonStatus(lecon) }}
              </span>
            </div>
          </div>
        </article>
      </main>
      <!-- Modal pour l'upload de fichiers -->
      <div v-if="showUploadModal" class="upload-modal">
        <div class="modal-content">
          <h3>Uploader du contenu pour {{ currentLesson.titre }}</h3>
          <form @submit.prevent="handleFileUpload">
            <div class="form-group">
              <label v-if="currentLesson.contenu === 'video'">Fichier vidéo</label>
              <label v-else-if="currentLesson.contenu === 'document'">Fichier document</label>
              <input 
                type="file" 
                :accept="getFileAccept()"
                @change="handleFileChange"
                ref="fileInput"
                required
              >
            </div>
            <div class="form-actions">
              <button type="button" @click="closeUploadModal">Annuler</button>
              <button type="submit">Uploader</button>
            </div>
          </form>
        </div>
      </div>
    </div>
    <Footer />
  </div>
</template>

<script>
import Navbar from '/resources/js/Pages/NavBar.vue'
import Footer from '/resources/js/Pages/Footer.vue';

export default {
  name: 'ChapterLessons',
  components: {
    Navbar,
    Footer,
  },
  props: {
    cour: Object,
    module: Object,
    categorie: Object,
    isFormateur: {
      type: Boolean,
      default: false
    }
  },
  data() {
    return {
      showUploadModal: false,
      currentLesson: null,
      selectedFile: null
    }
  },
  computed: {
    lessons() {
      return (this.module.lecons || []).map(lecon => ({
        ...lecon,
        content_uploaded: true
      }));
    },
    totalVideoDuration() {
      const lessons = Array.isArray(this.lessons) ? this.lessons : [];
      return lessons
        .filter(l => l.contenu === 'video')
        .reduce((sum, l) => sum + this.parseDuration(l.duree), 0)
    }
  },
  methods: {
    getLessonTypeIcon(type) {
      if (type === 'video') return 'fas fa-video'
      if (type === 'document') return 'fas fa-file-alt'
      if (type === 'live') return 'fas fa-broadcast-tower'
      return 'fas fa-question'
    },
    getLessonTypeLabel(type) {
      const labels = {
        'video': 'Vidéo',
        'document': 'Document',
        'live': 'Live'
      };
      return labels[type] || 'Contenu';
    },
    getLessonStatus(lecon) {
      if (!lecon.content_uploaded) return 'Contenu non disponible';
      if (lecon.is_completed) return 'Terminé';
      return 'À commencer';
    },
    parseDuration(duree) {
      if (!duree) return 0
      const match = duree.match(/(\d{2})h(\d{2})min(\d{2})s/)
      if (!match) return 0
      const [, h, min, s] = match.map(Number)
      return h * 60 + min + (s > 0 ? 1 : 0)
    },
    openLessonType(lecon) {
      if (!lecon.content_uploaded) return;
      if (lecon.contenu === 'video') {
        window.location.href = `/lecon/video/${lecon.id}`;
      } else if (lecon.contenu === 'document') {
        window.location.href = `/lecon/document/${lecon.id}`;
      }
    },
    openLessonContent(lecon) {
      if (!this.isFormateur && lecon.content_uploaded) {
        if (lecon.contenu === 'video') {
          window.location.href = `/lecon/video/${lecon.id}`;
        } else if (lecon.contenu === 'document') {
          this.openLessonDocument(lecon);
        } else {
          this.$emit('view-lesson', lecon);
        }
      } else if (this.isFormateur) {
        this.openFileUpload(lecon);
      }
    },
    openLessonDocument(lecon) {
      if (lecon.contenu === 'document' && lecon.document_url) {
        window.location.href = `/lecon/document/${lecon.id}`;
      }
    },
    openFileUpload(lecon) {
      this.currentLesson = lecon;
      this.showUploadModal = true;
      this.selectedFile = null;
    },
    closeUploadModal() {
      this.showUploadModal = false;
      this.currentLesson = null;
    },
    getFileAccept() {
      if (this.currentLesson?.contenu === 'video') return 'video/*';
      if (this.currentLesson?.contenu === 'document') return '.pdf,.doc,.docx,.ppt,.pptx,.txt';
      return '*';
    },
    handleFileChange(event) {
      this.selectedFile = event.target.files[0];
    },
    handleFileUpload() {
      if (!this.selectedFile) return;
      const formData = new FormData();
      formData.append('file', this.selectedFile);
      formData.append('lesson_id', this.currentLesson.id);
      axios.post('/api/lessons/upload', formData, {
        headers: {
          'Content-Type': 'multipart/form-data'
        }
      })
      .then(response => {
        this.$emit('lesson-updated', {
          ...this.currentLesson,
          content_uploaded: true,
          content_url: response.data.fileUrl
        });
        this.closeUploadModal();
      })
      .catch(error => {
        console.error('Upload error:', error);
        alert("Une erreur s'est produite lors de l'upload");
      });
    }
  }
}
</script>

<style scoped>
.chapter-hero {
  position: relative;
  background: linear-gradient(120deg, #006633 60%, #858a8b 100%);
  color: #fff;
  padding: 3.5rem 0 2.5rem 0;
  margin-bottom: 2rem;
  overflow: hidden;
}
.chapter-hero-bg {
  position: absolute;
  top: 0; left: 0; right: 0; bottom: 0;
  background: url('https://images.unsplash.com/photo-1513258496099-48168024aec0?auto=format&fit=crop&w=1200&q=80') center/cover no-repeat;
  opacity: 0.18;
  filter: blur(2px);
  z-index: 1;
}
.chapter-hero-content {
  position: relative;
  z-index: 2;
  text-align: center;
  max-width: 700px;
  margin: 0 auto;
}
.chapter-title {
  font-size: 2.8rem;
  font-weight: 900;
  margin-bottom: 0.7rem;
  letter-spacing: 1px;
  color: #fff;
  text-shadow: 0 2px 16px #0002;
}
.chapter-description {
  color: #e0e7ef;
  margin-bottom: 1.5rem;
  font-size: 1.15rem;
  font-weight: 400;
}
.chapter-stats {
  display: flex;
  justify-content: center;
  gap: 2.5rem;
  margin-top: 1.5rem;
}
.stat-item {
  display: flex;
  align-items: center;
  gap: 0.7rem;
  font-size: 1.1rem;
  font-weight: 600;
  background: rgba(255,255,255,0.13);
  padding: 0.7rem 1.3rem;
  border-radius: 18px;
  box-shadow: 0 2px 8px #0001;
}
.stat-icon {
  color: #fff;
  font-size: 1.3rem;
  filter: drop-shadow(0 2px 8px #06b6d4cc);
}
.chapter-container {
  max-width: 950px;
  margin: 0 auto;
  padding: 2.5rem 1.5rem;
  font-family: 'Inter', system-ui, sans-serif;
  color: #1f2937;
}
.navigation {
  display: flex;
  align-items: center;
  margin-bottom: 2.2rem;
  font-size: 1rem;
  font-weight: 500;
  color: #6b7280;
}
.nav-link {
  color: #4f46e5;
  text-decoration: none;
  transition: 0.2s;
  padding: 0.25rem 0.5rem;
  border-radius: 6px;
}
.nav-link:hover {
  background: #e8edff;
  color: #3b0764;
}
.nav-separator {
  margin: 0 0.75rem;
  color: #6b7280;
}
.nav-current {
  font-weight: 700;
  color: #1f2937;
}
.lessons-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
  gap: 2rem;
  margin-bottom: 3rem;
}
.lesson-card {
  background: #fff;
  border: none;
  border-radius: 18px;
  padding: 2.2rem 1.7rem 1.5rem 1.7rem;
  cursor: pointer;
  transition: box-shadow 0.2s, transform 0.2s;
  box-shadow: 0 4px 24px rgba(79,70,229,0.07), 0 1.5px 8px #06b6d422;
  position: relative;
  overflow: hidden;
}
.lesson-card:hover {
  transform: translateY(-7px) scale(1.025);
  box-shadow: 0 12px 32px #4f46e522, 0 4px 16px #06b6d433;
  border-color: #4f46e5;
}
.lesson-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 1.2rem;
}
.lesson-number {
  font-weight: 700;
  color: #4f46e5;
  font-size: 1.1rem;
}
.completion-badge {
  display: inline-flex;
  align-items: center;
  gap: 0.4rem;
  font-size: 0.9rem;
  background: #06b6d4;
  color: white;
  padding: 0.3rem 0.9rem;
  border-radius: 20px;
  font-weight: 500;
  box-shadow: 0 2px 8px #06b6d433;
}
.lesson-body {
  margin-bottom: 1.5rem;
}
.lesson-title {
  font-size: 1.25rem;
  font-weight: 700;
  margin-bottom: 0.7rem;
  color: #1f2937;
}
.lesson-summary {
  color: #6b7280;
  font-size: 1rem;
  line-height: 1.6;
}
.lesson-footer {
  display: flex;
  justify-content: space-between;
  align-items: center;
  font-size: 0.98rem;
  margin-top: 1.2rem;
}
.lesson-type {
  display: inline-flex;
  align-items: center;
  gap: 0.4rem;
  padding: 0.4rem 1.1rem;
  border-radius: 20px;
  font-weight: 600;
  font-size: 1rem;
  background: #e8edff;
  color: #4f46e5;
  transition: background 0.2s, color 0.2s;
}
.lesson-type.video {
  background: #e8edff;
  color: #4f46e5;
}
.lesson-type.document {
  background: #fef3c7;
  color: #d97706;
}
.lesson-type.live {
  background: #fce7f3;
  color: #db2777;
}
.lesson-type.disabled {
  opacity: 0.5;
}
.lesson-duration {
  color: #6b7280;
  display: flex;
  align-items: center;
  gap: 0.4rem;
}
.upload-btn {
  background: linear-gradient(90deg, #4f46e5 60%, #06b6d4 100%);
  color: #fff;
  border: none;
  border-radius: 8px;
  padding: 0.5rem 1.2rem;
  font-weight: 600;
  font-size: 1rem;
  cursor: pointer;
  transition: background 0.2s, transform 0.2s;
  box-shadow: 0 2px 8px #4f46e522;
}
.upload-btn:hover {
  background: linear-gradient(90deg, #06b6d4 60%, #4f46e5 100%);
  transform: scale(1.05);
}
.lesson-status {
  color: #db2777;
  font-weight: 600;
  font-size: 0.98rem;
}
.upload-modal {
  position: fixed;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background: rgba(0, 0, 0, 0.6);
  display: flex;
  align-items: center;
  justify-content: center;
  z-index: 1000;
  animation: fadeIn 0.3s ease;
}
.modal-content {
  background: white;
  padding: 2.2rem 2rem;
  border-radius: 16px;
  max-width: 500px;
  width: 95%;
  box-shadow: 0 8px 24px rgba(0, 0, 0, 0.15);
  transform: scale(0.95);
  animation: scaleIn 0.3s ease forwards;
}
.modal-content h3 {
  margin-top: 0;
  margin-bottom: 1.5rem;
  font-size: 1.5rem;
  font-weight: 700;
  color: #4f46e5;
}
.form-group {
  margin-bottom: 1.5rem;
}
.form-group label {
  display: block;
  margin-bottom: 0.75rem;
  font-weight: 500;
  color: #1f2937;
}
.form-group input[type="file"] {
  width: 100%;
  padding: 0.5rem;
  border: 1px solid #e5e7eb;
  border-radius: 6px;
}
.form-actions {
  display: flex;
  justify-content: flex-end;
  gap: 1rem;
}
.form-actions button {
  padding: 0.75rem 1.5rem;
  border-radius: 8px;
  cursor: pointer;
  font-weight: 600;
  font-size: 1rem;
  transition: background 0.2s;
}
.form-actions button[type="submit"] {
  background: #4f46e5;
  color: white;
  border: none;
}
.form-actions button[type="submit"]:hover {
  background: #06b6d4;
}
.form-actions button[type="button"] {
  background: #f9fafb;
  border: 1px solid #e5e7eb;
  color: #1f2937;
}
.form-actions button[type="button"]:hover {
  background: #e5e7eb;
}
@keyframes fadeIn {
  from { opacity: 0; }
  to { opacity: 1;}
}
@keyframes scaleIn {
  from { transform: scale(0.95); }
  to { transform: scale(1); }
}
@media (max-width: 900px) {
  .chapter-hero-content { padding: 0 1rem; }
  .chapter-container { padding: 2rem 0.5rem; }
  .lessons-grid { gap: 1.2rem; }
}
@media (max-width: 600px) {
  .chapter-hero { padding: 2.2rem 0 1.2rem 0; }
  .chapter-title { font-size: 1.5rem; }
  .chapter-description { font-size: 1rem; }
  .chapter-stats { flex-direction: column; gap: 1rem; }
  .lessons-grid { grid-template-columns: 1fr; }
  .lesson-card { padding: 1.2rem; }
}
</style>