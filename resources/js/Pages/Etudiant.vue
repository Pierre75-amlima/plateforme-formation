<script setup>
import StudentVideoPlayer from '../Pages/VideoPlayer/StudentVideoPlayer.vue';
import Video from '../../images/video.mp4'
const currentVideo = {
  url: Video,
  title: 'Introduction au cours',
  course: 'Développement Web Avancé'
};
</script>

<template>
  <div class="student-view">
    <br><br><br>
    <StudentVideoPlayer 
      :video-url="currentVideo.url"
      :video-title="currentVideo.title"
      :course-info="currentVideo.course"
    />
  </div>
</template>