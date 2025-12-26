<script setup>
import { ref, computed, onMounted, onBeforeUnmount } from 'vue';
import VideoControls from './VideoControls.vue';

const props = defineProps({
  videoUrl: {
    type: String,
    default: ''
  },
  videoTitle: {
    type: String,
    default: 'Titre de la vidéo'
  },
  courseInfo: {
    type: String,
    default: ''
  },
  showNotes: {
    type: Boolean,
    default: true
  }
});

const videoPlayer = ref(null);
const isPlaying = ref(false);
const currentTime = ref(0);
const duration = ref(0);
const userNotes = ref('');
const isFullscreen = ref(false);

const formattedDuration = computed(() => {
  if (!duration.value) return '00:00';
  const minutes = Math.floor(duration.value / 60);
  const seconds = Math.floor(duration.value % 60);
  return `${minutes.toString().padStart(2, '0')}:${seconds.toString().padStart(2, '0')}`;
});

const progressPercentage = computed(() => {
  return duration.value > 0 ? (currentTime.value / duration.value) * 100 : 0;
});

const playVideo = () => {
  videoPlayer.value.play();
  isPlaying.value = true;
};

const pauseVideo = () => {
  videoPlayer.value.pause();
  isPlaying.value = false;
};

const seekVideo = (time) => {
  videoPlayer.value.currentTime = time;
};

const onPlay = () => {
  isPlaying.value = true;
};

const onPause = () => {
  isPlaying.value = false;
};

const onEnded = () => {
  isPlaying.value = false;
};

const updateTime = () => {
  if (videoPlayer.value) {
    currentTime.value = videoPlayer.value.currentTime;
    duration.value = videoPlayer.value.duration;
  }
};

const toggleFullscreen = () => {
  if (!isFullscreen.value) {
    videoPlayer.value.requestFullscreen?.();
  } else {
    document.exitFullscreen?.();
  }
  isFullscreen.value = !isFullscreen.value;
};

onMounted(() => {
  if (videoPlayer.value) {
    videoPlayer.value.addEventListener('timeupdate', updateTime);
    videoPlayer.value.addEventListener('fullscreenchange', () => {
      isFullscreen.value = document.fullscreenElement !== null;
    });
  }
});

onBeforeUnmount(() => {
  if (videoPlayer.value) {
    videoPlayer.value.removeEventListener('timeupdate', updateTime);
    videoPlayer.value.removeEventListener('fullscreenchange', () => {});
  }
});
</script>

<template>
  <div class="video-player-container" :class="{ 'fullscreen-mode': isFullscreen }">
    <div v-if="videoUrl" class="video-wrapper">
      <!-- Overlay de chargement -->
      <div v-if="!isPlaying" class="video-overlay" @click="playVideo">
        <div class="play-button">
          <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M8 5V19L19 12L8 5Z" fill="currentColor"/>
          </svg>
        </div>
      </div>
      
      <video 
        ref="videoPlayer" 
        :src="videoUrl" 
        class="video-element"
        @play="onPlay"
        @pause="onPause"
        @ended="onEnded"
        @click="togglePlayPause"
      ></video>
      
      <VideoControls 
        :is-playing="isPlaying" 
        :current-time="currentTime"
        :duration="duration"
        :progress-percentage="progressPercentage"
        @play="playVideo"
        @pause="pauseVideo"
        @seek="seekVideo"
        @fullscreen="toggleFullscreen"
      />
    </div>
    
    <div v-else class="no-video-message">
      <div class="empty-state">
        <svg width="48" height="48" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
          <path d="M3 3H21V21H3V3ZM5 5V19H19V5H5ZM10 9V15L15 12L10 9Z" fill="#9CA3AF"/>
        </svg>
        <h3>Aucune vidéo disponible</h3>
        <p>Cette leçon ne contient pas encore de vidéo.</p>
      </div>
    </div>
    
    <div class="video-info-container">
      <div class="video-meta">
        <h2>{{ videoTitle }}</h2>
        <div class="meta-info">
          <span class="course-badge">{{ courseInfo }}</span>
          <span class="duration">{{ formattedDuration }}</span>
        </div>
      </div>
      
      <div v-if="showNotes" class="notes-container">
        <h4>Mes notes</h4>
        <textarea 
          v-model="userNotes" 
          placeholder="Prenez des notes pendant la vidéo..."
          class="notes-textarea"
        ></textarea>
        <button class="save-notes-btn">Enregistrer</button>
      </div>
    </div>
  </div>
</template>

<style scoped>
.video-player-container {
  max-width: 900px;
  margin: 0 auto;
  background-color: #fff;
  border-radius: 12px;
  box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
  overflow: hidden;
  transition: all 0.3s ease;
}

.video-wrapper {
  position: relative;
  background-color: #000;
}

.video-element {
  width: 100%;
  display: block;
  aspect-ratio: 16/9;
  cursor: pointer;
}

.video-overlay {
  position: absolute;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  display: flex;
  align-items: center;
  justify-content: center;
  background-color: rgba(0, 0, 0, 0.3);
  cursor: pointer;
  transition: opacity 0.3s ease;
  z-index: 10;
}

.video-overlay:hover {
  background-color: rgba(0, 0, 0, 0.5);
}

.play-button {
  width: 80px;
  height: 80px;
  display: flex;
  align-items: center;
  justify-content: center;
  background-color: rgba(255, 255, 255, 0.2);
  border-radius: 50%;
  backdrop-filter: blur(4px);
  transition: transform 0.2s ease;
}

.play-button svg {
  color: white;
  width: 32px;
  height: 32px;
  margin-left: 4px;
}

.video-overlay:hover .play-button {
  transform: scale(1.1);
}

.video-info-container {
  padding: 1.5rem;
}

.video-meta h2 {
  margin: 0 0 0.5rem 0;
  font-size: 1.5rem;
  color: #1f2937;
}

.meta-info {
  display: flex;
  align-items: center;
  gap: 1rem;
  margin-bottom: 1.5rem;
}

.course-badge {
  background-color: #e0e7ff;
  color: #4f46e5;
  padding: 0.25rem 0.75rem;
  border-radius: 9999px;
  font-size: 0.875rem;
  font-weight: 500;
}

.duration {
  color: #6b7280;
  font-size: 0.875rem;
}

.notes-container {
  margin-top: 1.5rem;
  border-top: 1px solid #e5e7eb;
  padding-top: 1.5rem;
}

.notes-container h4 {
  margin: 0 0 1rem 0;
  color: #1f2937;
  font-size: 1.125rem;
}

.notes-textarea {
  width: 100%;
  min-height: 120px;
  padding: 1rem;
  border: 1px solid #e5e7eb;
  border-radius: 8px;
  font-family: inherit;
  resize: vertical;
  transition: border-color 0.2s ease;
}

.notes-textarea:focus {
  outline: none;
  border-color: #4f46e5;
  box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1);
}

.save-notes-btn {
  margin-top: 1rem;
  background-color: #4f46e5;
  color: white;
  border: none;
  padding: 0.625rem 1.25rem;
  border-radius: 6px;
  font-weight: 500;
  cursor: pointer;
  transition: background-color 0.2s ease;
}

.save-notes-btn:hover {
  background-color: #4338ca;
}

.no-video-message {
  padding: 3rem 2rem;
  text-align: center;
}

.empty-state {
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: 1rem;
  color: #6b7280;
}

.empty-state h3 {
  margin: 0;
  color: #4b5563;
  font-size: 1.25rem;
}

.empty-state p {
  margin: 0;
}

/* Mode plein écran */
.fullscreen-mode {
  max-width: none;
  width: 100vw;
  height: 100vh;
  border-radius: 0;
}

.fullscreen-mode .video-element {
  height: calc(100vh - 80px);
}

/* Responsive */
@media (max-width: 768px) {
  .video-info-container {
    padding: 1rem;
  }
  
  .video-meta h2 {
    font-size: 1.25rem;
  }
  
  .meta-info {
    flex-direction: column;
    align-items: flex-start;
    gap: 0.5rem;
  }
}

@media (max-width: 480px) {
  .play-button {
    width: 60px;
    height: 60px;
  }
  
  .notes-textarea {
    min-height: 100px;
  }
}
</style>