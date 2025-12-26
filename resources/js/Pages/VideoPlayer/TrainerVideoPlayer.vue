<template>
    <div class="video-player-container trainer-view">
      <div v-if="!videoUrl" class="upload-section">
        <h2>Importer une nouvelle vidéo</h2>
        <input 
          type="file" 
          accept="video/*" 
          @change="handleFileUpload"
          class="upload-input"
        />
        <div class="upload-preview" v-if="uploadProgress > 0">
          <progress :value="uploadProgress" max="100"></progress>
          <span>{{ uploadProgress }}%</span>
        </div>
      </div>
  
      <div v-else class="video-section">
        <video 
          ref="videoPlayer" 
          :src="videoUrl" 
          controls
          class="video-element"
          @play="onPlay"
          @pause="onPause"
          @ended="onEnded"
        ></video>
        
        <VideoControls 
          :is-playing="isPlaying" 
          :current-time="currentTime"
          :duration="duration"
          @play="playVideo"
          @pause="pauseVideo"
          @seek="seekVideo"
        />
        
        <div class="video-info">
          <h3>{{ videoTitle }}</h3>
          <button @click="resetVideo" class="btn btn-secondary">
            Importer une autre vidéo
          </button>
        </div>
      </div>
    </div>
  </template>
  
  <script setup>
  import { ref, onMounted, onBeforeUnmount } from 'vue';
  import VideoControls from './VideoControls.vue'
  
  const videoPlayer = ref(null);
  const videoUrl = ref('');
  const videoTitle = ref('');
  const isPlaying = ref(false);
  const currentTime = ref(0);
  const duration = ref(0);
  const uploadProgress = ref(0);
  const progressInterval = ref(null);
  
  const handleFileUpload = (event) => {
    const file = event.target.files[0];
    if (!file) return;
  
    videoTitle.value = file.name;
    
    // Simuler un upload progressif (dans un vrai projet, utiliser une API)
    uploadProgress.value = 0;
    progressInterval.value = setInterval(() => {
      uploadProgress.value += 10;
      if (uploadProgress.value >= 100) {
        clearInterval(progressInterval.value);
        videoUrl.value = URL.createObjectURL(file);
      }
    }, 300);
  };
  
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
  
  const resetVideo = () => {
    videoUrl.value = '';
    videoTitle.value = '';
    uploadProgress.value = 0;
  };
  
  onMounted(() => {
    if (videoPlayer.value) {
      videoPlayer.value.addEventListener('timeupdate', updateTime);
    }
  });
  
  onBeforeUnmount(() => {
    if (videoPlayer.value) {
      videoPlayer.value.removeEventListener('timeupdate', updateTime);
    }
    if (progressInterval.value) {
      clearInterval(progressInterval.value);
    }
    if (videoUrl.value) {
      URL.revokeObjectURL(videoUrl.value);
    }
  });
  </script>
  
  <style scoped>
.video-player-container {
  max-width: 800px;
  margin: 0 auto;
  background-color: white;
  border-radius: 8px;
  box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
  overflow: hidden;
}

.video-element {
  width: 100%;
  display: block;
  background-color: #000;
}

.video-info {
  padding: 1rem;
}

.video-info h3 {
  margin: 0 0 0.5rem 0;
}

.btn {
  padding: 0.5rem 1rem;
  border: none;
  border-radius: 4px;
  cursor: pointer;
  font-weight: 500;
}

.btn-primary {
  background-color: #007bff;
  color: white;
}

.btn-secondary {
  background-color: #6c757d;
  color: white;
}

/* Responsive design */
@media (max-width: 768px) {
  .video-player-container {
    border-radius: 0;
  }
  
  .video-controls {
    flex-direction: column;
    gap: 0.5rem;
  }
  
  .progress-container {
    width: 100%;
  }
}
  
  .trainer-view .upload-section {
    border: 2px dashed #ccc;
    padding: 2rem;
    text-align: center;
    border-radius: 8px;
    margin-bottom: 1rem;
  }
  
  .upload-input {
    margin: 1rem 0;
  }
  
  .upload-preview {
    margin-top: 1rem;
  }
  
  .btn-secondary {
    background-color: #6c757d;
    color: white;
  }
  </style>