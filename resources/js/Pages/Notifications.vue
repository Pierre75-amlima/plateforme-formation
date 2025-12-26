<template>
  <div class="notifications-page">
    <NavBar />
    <div class="container">
      <h1 class="page-title">Mes Notifications</h1>

      <div v-if="loading" class="loading">
        <p>Chargement des notifications...</p>
      </div>

      <div v-else-if="notifications.length === 0" class="no-notifications">
        <p>Vous n'avez aucune notification pour le moment.</p>
      </div>

      <div v-else class="notifications-list">
        <div class="notifications-header">
          <h2>{{ notifications.length }} notification{{ notifications.length > 1 ? 's' : '' }}</h2>
          <button
            v-if="unreadCount > 0"
            @click="markAllAsRead"
            class="btn-mark-all-read"
            :disabled="markingAllAsRead"
          >
            {{ markingAllAsRead ? 'Marquage...' : 'Tout marquer comme lu' }}
          </button>
        </div>

        <div class="notification-item" v-for="notification in notifications" :key="notification.id">
          <div class="notification-content">
            <div class="notification-header">
              <h3 class="notification-title">{{ notification.data.title || 'Notification' }}</h3>
              <span class="notification-date">{{ formatDate(notification.created_at) }}</span>
            </div>
            <p class="notification-message">{{ notification.data.message || notification.data }}</p>
          </div>
          <div class="notification-actions">
            <button
              v-if="!notification.read_at"
              @click="markAsRead(notification.id)"
              class="btn-mark-read"
              :disabled="markingAsRead === notification.id"
            >
              {{ markingAsRead === notification.id ? 'Marquage...' : 'Marquer comme lu' }}
            </button>
            <button
              @click="deleteNotification(notification.id)"
              class="btn-delete"
              :disabled="deleting === notification.id"
            >
              {{ deleting === notification.id ? 'Suppression...' : 'Supprimer' }}
            </button>
          </div>
          <div v-if="!notification.read_at" class="unread-indicator"></div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import axios from 'axios';
import NavBar from './NavBar.vue';

export default {
  components: {
    NavBar
  },
  name: 'Notifications',
  data() {
    return {
      notifications: [],
      unreadCount: 0,
      loading: true,
      markingAsRead: null,
      markingAllAsRead: false,
      deleting: null
    };
  },
  mounted() {
    this.fetchNotifications();
  },
  methods: {
    async fetchNotifications() {
      try {
        const response = await axios.get('/api/notifications');
        this.notifications = response.data.notifications.data || [];
        this.unreadCount = response.data.unread_count || 0;
      } catch (error) {
        console.error('Erreur lors du chargement des notifications:', error);
        this.notifications = [];
        this.unreadCount = 0;
      } finally {
        this.loading = false;
      }
    },

    async markAsRead(notificationId) {
      this.markingAsRead = notificationId;
      try {
        await axios.post(`/api/notifications/${notificationId}/read`);
        // Update local state
        const notification = this.notifications.find(n => n.id === notificationId);
        if (notification) {
          notification.read_at = new Date().toISOString();
          this.unreadCount = Math.max(0, this.unreadCount - 1);
        }
      } catch (error) {
        console.error('Erreur lors du marquage comme lu:', error);
      } finally {
        this.markingAsRead = null;
      }
    },

    async markAllAsRead() {
      this.markingAllAsRead = true;
      try {
        await axios.post('/api/notifications/mark-all-read');
        // Update local state
        this.notifications.forEach(notification => {
          if (!notification.read_at) {
            notification.read_at = new Date().toISOString();
          }
        });
        this.unreadCount = 0;
      } catch (error) {
        console.error('Erreur lors du marquage de toutes les notifications:', error);
      } finally {
        this.markingAllAsRead = false;
      }
    },

    async deleteNotification(notificationId) {
      if (!confirm('Êtes-vous sûr de vouloir supprimer cette notification ?')) {
        return;
      }

      this.deleting = notificationId;
      try {
        await axios.delete(`/api/notifications/${notificationId}`);
        // Remove from local state
        const index = this.notifications.findIndex(n => n.id === notificationId);
        if (index > -1) {
          const wasUnread = !this.notifications[index].read_at;
          this.notifications.splice(index, 1);
          if (wasUnread) {
            this.unreadCount = Math.max(0, this.unreadCount - 1);
          }
        }
      } catch (error) {
        console.error('Erreur lors de la suppression:', error);
      } finally {
        this.deleting = null;
      }
    },

    formatDate(dateString) {
      const date = new Date(dateString);
      return date.toLocaleDateString('fr-FR', {
        year: 'numeric',
        month: 'long',
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit'
      });
    }
  }
};
</script>

<style scoped>
.notifications-page {
  min-height: 100vh;
  background: #f8f9fa;
  padding: 2rem 0;
}

.container {
  max-width: 900px;
  margin: 0 auto;
  padding: 0 1.5rem;
}

.page-title {
  color: #1f2937;
  font-size: 2.5rem;
  font-weight: 700;
  margin-bottom: 2.5rem;
  text-align: center;
  letter-spacing: -0.5px;
}

.loading, .no-notifications {
  text-align: center;
  padding: 4rem 2rem;
  background: white;
  border-radius: 16px;
  box-shadow: 0 10px 40px rgba(0, 0, 0, 0.15);
  color: #6b7280;
  font-size: 1.1rem;
}

.notifications-list {
  background: white;
  border-radius: 16px;
  box-shadow: 0 10px 40px rgba(0, 0, 0, 0.15);
  overflow: hidden;
}

.notifications-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 2rem;
  border-bottom: 2px solid #f3f4f6;
  background: linear-gradient(to right, #fafafa, #ffffff);
}

.notifications-header h2 {
  margin: 0;
  color: #1f2937;
  font-size: 1.5rem;
  font-weight: 700;
  letter-spacing: -0.3px;
}

.btn-mark-all-read {
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  color: white;
  border: none;
  padding: 0.65rem 1.5rem;
  border-radius: 8px;
  cursor: pointer;
  font-size: 0.95rem;
  font-weight: 600;
  transition: all 0.3s ease;
  box-shadow: 0 4px 12px rgba(102, 126, 234, 0.3);
}

.btn-mark-all-read:hover:not(:disabled) {
  transform: translateY(-2px);
  box-shadow: 0 6px 20px rgba(102, 126, 234, 0.4);
}

.btn-mark-all-read:disabled {
  opacity: 0.5;
  cursor: not-allowed;
  transform: none;
}

.notification-item {
  position: relative;
  border-bottom: 1px solid #f3f4f6;
  padding: 1.75rem 2rem;
  transition: all 0.3s ease;
  background: white;
}

.notification-item:last-child {
  border-bottom: none;
}

.notification-item:hover {
  background: linear-gradient(to right, #fafafa, #ffffff);
  transform: translateX(4px);
}

.notification-content {
  margin-bottom: 1.25rem;
}

.notification-header {
  display: flex;
  justify-content: space-between;
  align-items: flex-start;
  margin-bottom: 0.75rem;
}

.notification-title {
  margin: 0;
  color: #1f2937;
  font-size: 1.15rem;
  font-weight: 700;
  letter-spacing: -0.2px;
}

.notification-date {
  color: #9ca3af;
  font-size: 0.875rem;
  white-space: nowrap;
  margin-left: 1rem;
  font-weight: 500;
}

.notification-message {
  margin: 0;
  color: #6b7280;
  line-height: 1.6;
  font-size: 0.975rem;
}

.notification-actions {
  display: flex;
  gap: 0.75rem;
}

.btn-mark-read, .btn-delete {
  padding: 0.5rem 1rem;
  border: none;
  border-radius: 8px;
  cursor: pointer;
  font-size: 0.875rem;
  font-weight: 600;
  transition: all 0.3s ease;
  box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
}

.btn-mark-read {
  background: linear-gradient(135deg, #10b981 0%, #059669 100%);
  color: white;
}

.btn-mark-read:hover:not(:disabled) {
  transform: translateY(-2px);
  box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3);
}

.btn-delete {
  background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
  color: white;
}

.btn-delete:hover:not(:disabled) {
  transform: translateY(-2px);
  box-shadow: 0 4px 12px rgba(239, 68, 68, 0.3);
}

.btn-mark-read:disabled, .btn-delete:disabled {
  opacity: 0.5;
  cursor: not-allowed;
  transform: none;
}

.unread-indicator {
  position: absolute;
  left: 0;
  top: 0;
  bottom: 0;
  width: 5px;
  background: linear-gradient(to bottom, #667eea 0%, #764ba2 100%);
  box-shadow: 0 0 10px rgba(102, 126, 234, 0.5);
}

@media (max-width: 768px) {
  .container {
    padding: 0 1rem;
  }

  .page-title {
    font-size: 2rem;
  }

  .notifications-header {
    flex-direction: column;
    gap: 1rem;
    align-items: stretch;
    padding: 1.5rem;
  }

  .notification-item {
    padding: 1.5rem 1rem;
  }

  .notification-header {
    flex-direction: column;
    align-items: flex-start;
    gap: 0.5rem;
  }

  .notification-date {
    margin-left: 0;
  }

  .notification-actions {
    flex-direction: column;
  }

  .btn-mark-read, .btn-delete {
    width: 100%;
  }
}
</style>