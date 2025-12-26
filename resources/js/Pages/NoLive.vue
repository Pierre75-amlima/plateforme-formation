<template>
  <div class="no-live-container">
    <!-- En-tête -->
    <NavBar />

    <!-- Message principal -->
    <main class="main-content">
      <div class="message-wrapper">
        <svg class="live-icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z" />
        </svg>
        <h2 class="message-title">Aucun Live Disponible</h2>
        <p class="message-text">
          Aucun live n'est disponible actuellement. Veuillez vérifier plus tard ou consulter le programme des sessions.
        </p>
        <button @click="goToSchedule" class="schedule-btn">
          Voir le Programme
        </button>
      </div>
    </main>
  </div>
</template>

<script>
import NavBar from './NavBar.vue';
export default {
  name: 'NoLive',
  components: {
    NavBar,
  },
  methods: {
    goToSchedule() {
      // Remplacer par une vraie route vers la page du programme
      this.$router.push('/schedule');
    },
  },
};
</script>

<style scoped>
/* Styles avec Tailwind CSS */
.no-live-container {
  @apply flex flex-col h-screen bg-gray-100;
}

.header {
  @apply flex items-center p-4 bg-blue-200 shadow;
}

.title {
  @apply text-xl font-semibold;
}

.main-content {
  @apply flex-1 flex items-center justify-center p-4;
}

.message-wrapper {
  @apply flex flex-col items-center text-center bg-white rounded-lg shadow p-6 max-w-md w-full;
}

.live-icon {
  @apply w-16 h-16 text-gray-400 mb-4;
}

.message-title {
  @apply text-2xl font-semibold text-gray-800 mb-2;
}

.message-text {
  @apply text-gray-600 mb-6;
}

.schedule-btn {
  @apply px-4 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600;
}

/* Responsivité */
@media (max-width: 640px) {
  .header {
    @apply p-2;
  }

  .title {
    @apply text-lg;
  }

  .message-wrapper {
    @apply p-4;
  }

  .live-icon {
    @apply w-12 h-12;
  }

  .message-title {
    @apply text-xl;
  }

  .message-text {
    @apply text-sm;
  }

  .schedule-btn {
    @apply px-3 py-1 text-sm;
  }
}
</style>