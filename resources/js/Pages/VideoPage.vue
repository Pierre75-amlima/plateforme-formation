<template>
  <NavBar/>
  
  <div class="video-training-page">
    <div class="video-layout">
      <!-- Zone principale avec le lecteur vidéo -->
      <div class="video-main">
        <div class="video-wrapper">
          <!-- Remplacement du video-player par une balise vidéo HTML5 native -->
          <video 
            ref="videoPlayer"
            class="video-js"
            controls
            preload="auto"
            :poster="lecon.thumbnail || currentVideo.thumbnail"
            @play="isPlaying = true"
            @pause="isPlaying = false"
          >
            <source :src="videoSource" type="video/mp4">
            Votre navigateur ne supporte pas la balise vidéo HTML5.
          </video>
          
          <div class="video-controls">
            <button class="control-btn" @click="togglePlay">
              <font-awesome-icon :icon="isPlaying ? faPause : faPlay" />
            </button>
            <button class="control-btn" @click="skip(-10)">
              <font-awesome-icon :icon="faBackward" />
            </button>
            <button class="control-btn" @click="skip(10)">
              <font-awesome-icon :icon="faForward" />
            </button>
            <button class="control-btn" @click="toggleFullscreen">
              <font-awesome-icon :icon="isFullscreen ? faCompress : faExpand" />
            </button>
          </div>
        </div>
        
        <!-- Informations sur la vidéo -->
        <div class="video-info">
          <h1>{{ currentVideo.titre }}</h1>
          <div class="video-meta">
            <div class="course-info">
              <span class="course-module">Module {{ moduleOrder }} : {{ moduleTitle }}</span>
              <span class="course-duration">{{ currentVideo.duree }}</span>
              <span class="module-total-duration">Total module : {{ totalDuration }} min</span>
            </div>
            <div class="video-actions">
              <img v-if="courseImage" :src="courseImage" alt="Image du cours" style="height:40px;border-radius:6px;">
              <button class="action-btn">
                <font-awesome-icon :icon="faShare" /> Partager
              </button>
              <button class="action-btn">
                <font-awesome-icon :icon="faDownload" /> Télécharger
              </button>
            </div>
          </div>
          <div class="video-description">
            <p>{{ currentVideo.description }}</p>
          </div>
        </div>
      </div>
      
      <!-- Sidebar des suggestions -->
      <div class="video-sidebar" :class="{ 'collapsed': isSidebarCollapsed }">
        <div class="sidebar-content">
          <h3 class="sidebar-title">Vidéos du module</h3>
          <div class="chapters-list">
            <div class="chapter">
              <h4 class="chapter-title">
                <font-awesome-icon :icon="faChevronDown" />
                {{ moduleTitle }}
              </h4>
              <div class="videos-list">
                <div
                  v-for="video in videos"
                  :key="video.id"
                  class="video-item"
                  :class="{ 'active': video.id === currentVideo.id }"
                  @click="changeVideo(video)"
                >
                  <div class="video-thumbnail">
                    <img :src="cour.image ? `/storage/${cour.image}` : 'https://via.placeholder.com/160x90'" alt="">
                    <span class="video-duration">{{ video.duree }}</span>
                  </div>
                  <div class="video-details">
                    <h5>{{ video.titre }}</h5>
                    <div class="video-progress">
                      <div class="progress-bar" :style="{ width: video.progress + '%' }"></div>
                    </div>
                  </div>
                </div>
              </div>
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
import { FontAwesomeIcon } from '@fortawesome/vue-fontawesome';
import { 
  faPlay, 
  faPause, 
  faBackward, 
  faForward, 
  faExpand, 
  faCompress,
  faChevronRight,
  faChevronLeft,
  faChevronDown
} from '@fortawesome/free-solid-svg-icons';
import { 
  faShare, 
  faDownload 
} from '@fortawesome/free-solid-svg-icons';

export default {
  components: {
    NavBar,
    Footer,
    FontAwesomeIcon
  },
  props: {
    lecon: Object,
    module: Object,
    cour: Object,
    videos: Array,
    totalDuration: Number
  },
  data() {
    return {
      isSidebarCollapsed: false,
      isPlaying: false,
      isFullscreen: false,
      faPlay, faPause, faBackward, faForward, faExpand, faCompress,
      faChevronRight, faChevronLeft, faChevronDown, faShare, faDownload,
      currentVideo: this.lecon // La vidéo courante est la leçon reçue
    }
  },
  methods: {
    changeVideo(video) {
      this.currentVideo = video;
      this.isPlaying = false;
      this.$nextTick(() => {
        const player = this.$refs.videoPlayer;
        player.load();
      });
    },
    toggleChapter(chapter) {
      chapter.isOpen = !chapter.isOpen;
    },
    toggleSidebar() {
      this.isSidebarCollapsed = !this.isSidebarCollapsed;
    },
    togglePlay() {
      const player = this.$refs.videoPlayer;
      if (this.isPlaying) {
        player.pause();
      } else {
        player.play();
      }
    },
    skip(seconds) {
      const player = this.$refs.videoPlayer;
      player.currentTime += seconds;
    },
    toggleFullscreen() {
      const player = this.$refs.videoPlayer;
      if (!this.isFullscreen) {
        if (player.requestFullscreen) {
          player.requestFullscreen();
        } else if (player.webkitRequestFullscreen) {
          player.webkitRequestFullscreen();
        } else if (player.msRequestFullscreen) {
          player.msRequestFullscreen();
        }
      } else {
        if (document.exitFullscreen) {
          document.exitFullscreen();
        } else if (document.webkitExitFullscreen) {
          document.webkitExitFullscreen();
        } else if (document.msExitFullscreen) {
          document.msExitFullscreen();
        }
      }
      this.isFullscreen = !this.isFullscreen;
    }
  },
  computed: {
    videoSource() {
      if (this.currentVideo && this.currentVideo.video_url) {
        return `/storage/${this.currentVideo.video_url}`;
      }
      return '';
    },
    moduleOrder() {
      return this.module?.ordre ?? '';
    },
    moduleTitle() {
      return this.module?.titre ?? '';
    },
    courseImage() {
      return this.cour?.image ? `/storage/${this.cour.image}` : '';
    }
  },
  mounted() {
    document.addEventListener('fullscreenchange', () => {
      this.isFullscreen = !!document.fullscreenElement;
    });
    document.addEventListener('webkitfullscreenchange', () => {
      this.isFullscreen = !!document.webkitFullscreenElement;
    });
    document.addEventListener('msfullscreenchange', () => {
      this.isFullscreen = !!document.msFullscreenElement;
    });
  }
}
</script>

<style scoped>
/* Vos styles existants restent les mêmes */
.video-training-page {
  height: 100vh;
  background: #f5f7fa;
  padding: 20px;
}

.video-layout {
  display: flex;
  height: calc(100vh - 40px);
  background: white;
  border-radius: 8px;
  box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
  overflow: hidden;
}

.video-main {
  flex: 1;
  min-width: 0;
  display: flex;
  flex-direction: column;
  padding: 20px;
}

.video-wrapper {
  position: relative;
  width: 100%;
  background: #000;
  border-radius: 8px;
  overflow: hidden;
}

video {
  width: 100%;
  height: auto;
  display: block;
}

.video-controls {
  position: absolute;
  bottom: 10px;
  left: 10px;
  display: flex;
  gap: 8px;
  background: rgba(0, 0, 0, 0.5);
  padding: 5px;
  border-radius: 4px;
}

.control-btn {
  background: none;
  border: none;
  color: white;
  width: 32px;
  height: 32px;
  border-radius: 4px;
  cursor: pointer;
  display: flex;
  align-items: center;
  justify-content: center;
}

.control-btn:hover {
  background: rgba(255, 255, 255, 0.1);
}

.video-info {
  margin-top: 20px;
}

.video-info h1 {
  font-size: 1.5rem;
  margin: 0 0 10px 0;
  color: #2d3748;
}

.video-meta {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 15px;
}

.course-info {
  display: flex;
  gap: 15px;
  color: #4a5568;
  font-size: 0.9rem;
}

.video-actions {
  display: flex;
  gap: 10px;
}

.action-btn {
  background: #edf2f7;
  border: none;
  padding: 8px 12px;
  border-radius: 6px;
  cursor: pointer;
  font-size: 0.85rem;
  color: #2d3748;
  display: flex;
  align-items: center;
  gap: 6px;
}

.action-btn svg {
  margin-right: 5px;
}

.video-description {
  background: #f8fafc;
  padding: 15px;
  border-radius: 6px;
  font-size: 0.95rem;
  line-height: 1.6;
  color: #4a5568;
}

/* Sidebar styles */
.video-sidebar {
  width: 350px;
  border-left: 1px solid #e2e8f0;
  background: white;
  position: relative;
  transition: all 0.3s ease;
  overflow-y: auto;
}

.video-sidebar.collapsed {
  width: 50px;
}

.collapse-btn {
  position: absolute;
  left: -15px;
  top: 20px;
  width: 30px;
  height: 30px;
  background: black;
  border: 1px solid #e2e8f0;
  border-radius: 50%;
  cursor: pointer;
  display: flex;
  align-items: center;
  justify-content: center;
  z-index: 2;
  box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
}

.sidebar-content {
  padding: 15px;
  margin: 0;
}

.sidebar-title {
  font-size: 1.1rem;
  margin: 0 0 10px 0;
  padding: 0;
  color: #2d3748;
}

.chapters-list {
  margin: 0;
}

.chapter {
  margin-bottom: 15px;
}

.chapter-title {
  font-size: 0.95rem;
  font-weight: 600;
  color: #2d3748;
  padding: 8px 0;
  cursor: pointer;
  display: flex;
  align-items: center;
  gap: 8px;
}

.chapter-title svg {
  font-size: 0.8rem;
  color: #718096;
}

.videos-list {
  margin-top: 5px;
  padding-left: 20px;
}

.video-item {
  display: flex;
  gap: 10px;
  padding: 8px 0;
  cursor: pointer;
  border-radius: 4px;
}

.video-item:hover {
  background: #f7fafc;
}

.video-item.active {
  background: #ebf8ff;
}

.video-thumbnail {
  position: relative;
  flex-shrink: 0;
  width: 80px;
  height: 45px;
  border-radius: 4px;
  overflow: hidden;
}

.video-thumbnail img {
  width: 100%;
  height: 100%;
  object-fit: cover;
}

.video-thumbnail .video-duration {
  position: absolute;
  bottom: 3px;
  right: 3px;
  background: rgba(0, 0, 0, 0.7);
  color: white;
  font-size: 0.7rem;
  padding: 1px 4px;
  border-radius: 3px;
}

.video-details {
  flex: 1;
  min-width: 0;
}

.video-details h5 {
  font-size: 0.85rem;
  margin: 0 0 5px 0;
  color: #2d3748;
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
}

.video-progress {
  height: 4px;
  background: #e2e8f0;
  border-radius: 2px;
  overflow: hidden;
}

.progress-bar {
  height: 100%;
  background: #4299e1;
}

/* Responsive styles */
@media (max-width: 1024px) {
  .video-sidebar {
    width: 300px;
  }
  
  .video-sidebar.collapsed {
    width: 40px;
  }
}

@media (max-width: 768px) {
  .video-layout {
    flex-direction: column;
    height: auto;
  }
  
  .video-sidebar {
    width: 100%;
    border-left: none;
    border-top: 1px solid #e2e8f0;
  }
  
  .video-sidebar.collapsed {
    width: 100%;
    height: 40px;
    overflow: hidden;
  }
  
  .collapse-btn {
    left: 50%;
    transform: translateX(-50%);
    top: -15px;
  }
  
  .video-main {
    padding-bottom: 0;
  }
}

@media (max-width: 480px) {
  .video-training-page {
    padding: 10px;
  }
  
  .video-info h1 {
    font-size: 1.2rem;
  }
  
  .video-meta {
    flex-direction: column;
    align-items: flex-start;
    gap: 10px;
  }
  
  .video-actions {
    width: 100%;
    justify-content: space-between;
  }
  
  .action-btn {
    flex: 1;
    justify-content: center;
  }
}
</style>