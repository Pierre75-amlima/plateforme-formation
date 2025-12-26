<template>
  <div class="lesson-viewer">
    <!-- En-tête avec navigation -->
    <div class="lesson-header">
      <div class="header-content">
        <button @click="$router.back()" class="back-button">
          <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
            <path fill-rule="evenodd" d="M9.707 16.707a1 1 0 01-1.414 0l-6-6a1 1 0 010-1.414l6-6a1 1 0 011.414 1.414L5.414 9H17a1 1 0 110 2H5.414l4.293 4.293a1 1 0 010 1.414z" clip-rule="evenodd" />
          </svg>
          Retour
        </button>
        
        <h1 class="lesson-title">{{ lesson.title }}</h1>
        
        <div class="actions">
        

          <button @click="downloadPdf" class="action-button">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
              <path fill-rule="evenodd" d="M3 17a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm3.293-7.707a1 1 0 011.414 0L9 10.586V3a1 1 0 112 0v7.586l1.293-1.293a1 1 0 111.414 1.414l-3 3a1 1 0 01-1.414 0l-3-3a1 1 0 010-1.414z" clip-rule="evenodd" />
            </svg>
            Télécharger
          </button>
          
          <button @click="shareLesson" class="action-button">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
              <path d="M15 8a3 3 0 10-2.977-2.63l-4.94 2.47a3 3 0 100 4.319l4.94 2.47a3 3 0 10.895-1.789l-4.94-2.47a3.027 3.027 0 000-.74l4.94-2.47C13.456 7.68 14.19 8 15 8z" />
            </svg>
            Partager
          </button>
        </div>
      </div>
    </div>

    <!-- Contenu PDF -->
    <div class="pdf-container">
      <div v-if="loading" class="loading-state">
        <div class="spinner"></div>
        <p>Chargement du document...</p>
      </div>
      
      <div v-if="error" class="error-state">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 text-red-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
        </svg>
        <p>Impossible de charger le document PDF</p>
        <button @click="retryLoading" class="retry-button">Réessayer</button>
      </div>
      
      <VuePdf
        v-if="!loading && !error"
        ref="pdfViewer"
        :src="pdfSource"
        :page="currentPage"
        @num-pages="pageCount = $event"
        @error="handlePdfError"
        style="width: 100%; height: 100%;"
      />
    </div>

    <!-- Contrôles de navigation PDF -->
    <div v-if="!loading && !error" class="pdf-controls">
      <button 
        @click="prevPage" 
        :disabled="currentPage <= 1"
        class="page-button"
      >
        Précédent
      </button>
      
      <div class="page-info">
        Page {{ currentPage }} sur {{ pageCount }}
      </div>
      
      <button 
        @click="nextPage" 
        :disabled="currentPage >= pageCount"
        class="page-button"
      >
        Suivant
      </button>
    </div>
  </div>
</template>

<script>
import { VuePdf } from 'vue3-pdfjs';
import Lecon from '../../images/ABD Exam.pdf'

export default {
  name: 'LessonViewer',
  components: { VuePdf },
  props: {
    courseId: {
      type: String,
      required: true
    },
    chapterId: {
      type: String,
      required: true
    },
    lessonId: {
      type: String,
      required: true
    }
  },
  data() {
    return {
      lesson: {
        id: this.lessonId,
        title: 'Introduction au HTML',
        pdfUrl: Lecon // À remplacer par votre URL réelle
      },
      currentPage: 1,
      pageCount: 0,
      pdfSource: null,
      loading: true,
      error: false,
      loadingProgress: 0
    }
  },
  created() {
    this.loadPdf()
  },
  methods: {
    async loadPdf() {
      try {
        this.loading = true
        this.error = false
        this.pdfSource = this.lesson.pdfUrl // vue3-pdfjs accepte directement l'URL
        
        // Simuler un délai pour le chargement (vue3-pdfjs gère le chargement directement)
        setTimeout(() => {
          this.loading = false
        }, 500)
      } catch (err) {
        console.error('Erreur de chargement PDF:', err)
        this.error = true
        this.loading = false
      }
    },
    
    retryLoading() {
      this.loadPdf()
    },
    
    handlePdfError(error) {
      console.error('Erreur PDF:', error)
      this.error = true
      this.loading = false
    },
    
    nextPage() {
      if (this.currentPage < this.pageCount) {
        this.currentPage++
      }
    },
    
    prevPage() {
      if (this.currentPage > 1) {
        this.currentPage--
      }
    },
    
    downloadPdf() {
      const link = document.createElement('a')
      link.href = this.lesson.pdfUrl
      link.download = `cours-${this.courseId}-chapitre-${this.chapterId}-lecon-${this.lessonId}.pdf`
      link.target = '_blank'
      document.body.appendChild(link)
      link.click()
      document.body.removeChild(link)
    },
    
    shareLesson() {
      if (navigator.share) {
        navigator.share({
          title: this.lesson.title,
          text: `Découvrez cette leçon du cours ${this.courseId}`,
          url: window.location.href
        }).catch(err => {
          console.log('Erreur de partage:', err)
        })
      } else {
        // Fallback pour les navigateurs sans Web Share API
        navigator.clipboard.writeText(window.location.href)
        alert('Lien copié dans le presse-papiers !')
      }
    }
  }
}
</script>

<style scoped>
.lesson-viewer {
  display: flex;
  flex-direction: column;
  height: 100vh;
  background-color: #f5f7fa;
}

.lesson-header {
  background-color: white;
  box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
  padding: 1rem;
}

.header-content {
  display: flex;
  justify-content: space-between;
  align-items: center;
  max-width: 1200px;
  margin: 0 auto;
}

.back-button {
  display: flex;
  align-items: center;
  gap: 0.5rem;
  background: none;
  border: none;
  color: #4b5563;
  cursor: pointer;
  font-weight: 500;
}

.back-button:hover {
  color: #1e40af;
}

.lesson-title {
  font-size: 1.25rem;
  font-weight: 600;
  color: #1f2937;
  margin: 0 1rem;
  text-align: center;
  flex-grow: 1;
}

.actions {
  display: flex;
  gap: 0.5rem;
}

.action-button {
  display: flex;
  align-items: center;
  gap: 0.5rem;
  background-color: #e5e7eb;
  border: none;
  border-radius: 0.375rem;
  padding: 0.5rem 1rem;
  cursor: pointer;
  color: #374151;
  font-weight: 500;
}

.action-button:hover {
  background-color: #d1d5db;
}

.pdf-container {
  flex-grow: 1;
  padding: 1rem;
  background-color: #e5e7eb;
  display: flex;
  justify-content: center;
  align-items: center;
  position: relative;
}

.loading-state, .error-state {
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  gap: 1rem;
  text-align: center;
}

.spinner {
  border: 4px solid rgba(0, 0, 0, 0.1);
  border-left-color: #3b82f6;
  border-radius: 50%;
  width: 40px;
  height: 40px;
  animation: spin 1s linear infinite;
}

@keyframes spin {
  to { transform: rotate(360deg); }
}

.error-state {
  color: #ef4444;
}

.retry-button {
  margin-top: 1rem;
  padding: 0.5rem 1rem;
  background-color: #3b82f6;
  color: white;
  border: none;
  border-radius: 0.375rem;
  cursor: pointer;
}

.retry-button:hover {
  background-color: #2563eb;
}

.pdf-controls {
  display: flex;
  justify-content: center;
  align-items: center;
  gap: 2rem;
  padding: 1rem;
  background-color: white;
  box-shadow: 0 -2px 4px rgba(0, 0, 0, 0.1);
}

.page-button {
  padding: 0.5rem 1rem;
  background-color: #3b82f6;
  color: white;
  border: none;
  border-radius: 0.375rem;
  cursor: pointer;
}

.page-button:disabled {
  background-color: #9ca3af;
  cursor: not-allowed;
}

.page-button:not(:disabled):hover {
  background-color: #2563eb;
}

.page-info {
  font-weight: 500;
  color: #4b5563;
}
</style>