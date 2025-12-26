<template>
  <div class="live-stream-container">
    <NavBar />
    <!-- Zone principale avec la vidéo et les interactions -->
    <main class="main-content">
      <!-- Vidéo et indicateurs -->
      <div class="video-wrapper">
        <div class="video-placeholder">
          <!-- Placeholder pour la vidéo (remplacez par un vrai lecteur vidéo si nécessaire) -->
          <div class="video-overlay">
            <span class="live-indicator">LIVE</span>
            <span class="viewer-count">
              <svg class="eye-icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
              </svg>
              {{ viewerCount }}
            </span>
          </div>
        </div>

        <!-- Réactions flottantes -->
        <div class="reactions">
          <span v-for="(reaction, index) in reactions" :key="index" class="reaction" :style="reaction.style">
            {{ reaction.emoji }}
          </span>
        </div>
      </div>

      <!-- Barre d'interaction -->
      <div class="interaction-bar">
        <button class="comment-btn" @click="toggleCommentSection">
          <svg class="comment-icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z" />
          </svg>
          Commenter
        </button>
        <div class="reaction-buttons">
          <button @click="addReaction('❤️')" class="reaction-btn">❤️</button>
          <button @click="addReaction('👍')" class="reaction-btn">👍</button>
          <button @click="addReaction('😮')" class="reaction-btn">😮</button>
          <button @click="addReaction('😂')" class="reaction-btn">😂</button>
        </div>
      </div>

      <!-- Section des commentaires (visible si showComments est true) -->
      <div v-if="showComments" class="comment-section">
        <div class="comment-list">
          <div v-for="(comment, index) in comments" :key="index" class="comment">
            <span class="comment-user">{{ comment.user }}:</span>
            <span class="comment-text">{{ comment.text }}</span>
          </div>
        </div>
        <div class="comment-input-wrapper">
          <input
            v-model="newComment"
            @keyup.enter="submitComment"
            type="text"
            placeholder="Écrire un commentaire..."
            class="comment-input"
          />
          <button @click="submitComment" class="send-comment-btn">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" class="send-icon">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8" />
            </svg>
          </button>
        </div>
      </div>
    </main>
  </div>
</template>

<script>
import NavBar from './NavBar.vue';

export default {
  name: 'LiveView',
  components: {
    NavBar,
  },
  data() {
    return {
      viewerCount: 1763,
      reactions: [],
      showComments: false,
      comments: [
        { user: 'User1', text: 'Super stream !' },
        { user: 'User2', text: 'J’adore ce contenu !' },
      ],
      newComment: '',
    };
  },
  methods: {
    addReaction(emoji) {
      const newReaction = {
        emoji,
        style: {
          bottom: `${Math.random() * 50 + 10}%`,
          right: `${Math.random() * 50 + 10}%`,
          animation: `float 3s ease-in-out ${Math.random()}s`,
        },
      };
      this.reactions.push(newReaction);
      setTimeout(() => {
        this.reactions.shift();
      }, 3000);
    },
    toggleCommentSection() {
      this.showComments = !this.showComments;
    },
    submitComment() {
      if (this.newComment.trim()) {
        this.comments.push({
          user: 'You',
          text: this.newComment,
        });
        this.newComment = '';
      }
    },
  },
};
import '../Styles/LiveView.css';

</script>

