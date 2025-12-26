<script setup>
import { defineEmits } from 'vue';

const props = defineProps({
  isPlaying: Boolean,
  currentTime: Number,
  duration: Number,
  progressPercentage: Number
});

const emit = defineEmits(['play', 'pause', 'seek', 'fullscreen']);

const togglePlayPause = () => {
  if (props.isPlaying) {
    emit('pause');
  } else {
    emit('play');
  }
};

const handleSeek = (event) => {
  const seekTime = (event.target.value / 100) * props.duration;
  emit('seek', seekTime);
};

const formatTime = (time) => {
  if (isNaN(time)) return '00:00';
  const minutes = Math.floor(time / 60);
  const seconds = Math.floor(time % 60);
  return `${minutes.toString().padStart(2, '0')}:${seconds.toString().padStart(2, '0')}`;
};

const toggleFullscreen = () => {
  emit('fullscreen');
};
</script>

<template>
  <div class="video-controls-container">
    <div class="controls-bar">
      <button @click="togglePlayPause" class="control-btn play-pause-btn">
        <svg v-if="isPlaying" width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
          <path d="M6 19H10V5H6V19ZM14 5V19H18V5H14Z" fill="currentColor"/>
        </svg>
        <svg v-else width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
          <path d="M8 5V19L19 12L8 5Z" fill="currentColor"/>
        </svg>
      </button>
      
      <span class="time-display">{{ formatTime(currentTime) }}</span>
      
      <div class="progress-track">
        <input 
          type="range" 
          min="0" 
          max="100" 
          :value="progressPercentage" 
          @input="handleSeek"
          class="progress-slider"
        />
        <div class="progress-bg" :style="{ width: `${progressPercentage}%` }"></div>
      </div>
      
      <span class="time-display">{{ formatTime(duration) }}</span>
      
      <button @click="toggleFullscreen" class="control-btn fullscreen-btn">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
          <path d="M7 14H5V19H10V17H7V14ZM5 10H7V7H10V5H5V10ZM17 17H14V19H19V14H17V17ZM14 5V7H17V10H19V5H14Z" fill="currentColor"/>
        </svg>
      </button>
    </div>
  </div>
</template>

<style scoped>
.video-controls-container {
  background: linear-gradient(0deg, rgba(0,0,0,0.7) 0%, rgba(0,0,0,0.3) 100%);
  padding: 0.75rem 1rem;
  position: absolute;
  bottom: 0;
  left: 0;
  right: 0;
  z-index: 20;
}

.controls-bar {
  display: flex;
  align-items: center;
  gap: 0.75rem;
}

.control-btn {
  background: none;
  border: none;
  color: white;
  cursor: pointer;
  padding: 0.5rem;
  border-radius: 4px;
  display: flex;
  align-items: center;
  justify-content: center;
  transition: all 0.2s ease;
}

.control-btn:hover {
  background-color: rgba(255, 255, 255, 0.1);
}

.control-btn svg {
  display: block;
}

.time-display {
  color: white;
  font-size: 0.875rem;
  font-variant-numeric: tabular-nums;
  min-width: 40px;
  text-align: center;
}

.progress-track {
  flex-grow: 1;
  position: relative;
  height: 4px;
  background-color: rgba(255, 255, 255, 0.3);
  border-radius: 2px;
  cursor: pointer;
}

.progress-slider {
  position: absolute;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  opacity: 0;
  cursor: pointer;
  z-index: 2;
}

.progress-bg {
  position: absolute;
  top: 0;
  left: 0;
  height: 100%;
  background-color: #4f46e5;
  border-radius: 2px;
  z-index: 1;
}

@media (max-width: 480px) {
  .controls-bar {
    gap: 0.5rem;
  }
  
  .time-display {
    min-width: 36px;
    font-size: 0.75rem;
  }
}
</style>