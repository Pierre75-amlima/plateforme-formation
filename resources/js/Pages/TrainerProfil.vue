<template>
  <div class="trainer-profile-container">
    <NavBar />
    
    <!-- Section Profil Formateur -->
    <div class="max-w-6xl mx-auto p-4 md:p-8">
      <!-- En-tête avec photo -->
      <div class="flex flex-col md:flex-row gap-8 items-center mb-8 bg-white p-6 rounded-lg shadow">
        <!-- Photo de profil + upload -->
        <div class="relative group">
          <div v-if="trainer.photoUrl" class="profile-avatar-container">
            <img :src="trainer.photoUrl" class="w-32 h-32 md:w-48 md:h-48 rounded-full object-cover border-4 border-blue-100">
          </div>
          <div v-else class="default-avatar w-32 h-32 md:w-48 md:h-48 rounded-full bg-gray-200 flex items-center justify-center">
            <font-awesome-icon :icon="faUser" class="text-4xl text-gray-400" />
          </div>
          <label for="avatar-upload" class="upload-btn" >
            <font-awesome-icon :icon="faCamera" />
            <input 
              id="avatar-upload" 
              type="file" 
              accept="image/*" 
              @change="handleAvatarUpload"
              class="hidden"
            >
          </label> 
        </div>
         

        <!-- Infos formateur -->
        <div class="flex-1">
          <h1 class="text-3xl font-bold text-gray-800">{{ trainer.firstName }} {{ trainer.lastName }}</h1>
          <p class="text-blue-600 text-xl">{{ trainer.title }}</p>
          <div class="flex mt-2">
            ★★★★★ <span class="text-gray-600 ml-2">({{ trainer.rating }}/5)</span>
          </div>
          <div class="profile-stats mt-4 flex flex-wrap gap-4">
            <span class="flex items-center">
              <i class="fas fa-chalkboard-teacher mr-2"></i> {{ trainer.stats.courses }} cours créés
            </span>
            <span class="flex items-center">
              <i class="fas fa-users mr-2"></i> {{ trainer.stats.students }} étudiants
            </span>
            <span class="flex items-center">
              <i class="fas fa-medal mr-2"></i> {{ trainer.stats.years }} ans d'expérience
            </span>
          </div>
        </div>
      </div>

      <!-- Bio éditable -->
      <div class="mb-8 p-6 bg-white rounded-lg shadow">
        <div class="flex justify-between items-center mb-4">
          <h2 class="text-2xl font-semibold">Bio</h2>
          <button 
            @click="toggleBioEdit"
            class="px-4 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600 transition"
          >
            {{ isEditingBio ? 'Enregistrer' : 'Modifier ma bio' }}
          </button>
        </div>
        
        <p v-if="!isEditingBio" class="whitespace-pre-line">{{ trainer.bio }}</p>
        <textarea 
          v-else 
          v-model="trainer.bio" 
          class="w-full p-3 border rounded-lg h-40"
          placeholder="Décrivez votre parcours, spécialités..."
        ></textarea>
      </div>

      <!-- Expérience professionnelle -->
      <div class="mb-8 p-6 bg-white rounded-lg shadow">
        <div class="flex justify-between items-center mb-4">
          <h2 class="text-2xl font-semibold">Expérience Professionnelle</h2>
          <button 
            @click="showExpModal = true"
            class="px-4 py-2 bg-green-500 text-white rounded-lg hover:bg-green-600 transition"
          >
            + Ajouter
          </button>
        </div>

        <ul class="space-y-4">
          <li v-for="exp in trainer.experiences" :key="exp.id" class="p-4 border-l-4 border-blue-500 bg-gray-50">
            <div class="flex justify-between">
              <div>
                <h3 class="font-bold">{{ exp.role }} - {{ exp.company }}</h3>
                <p class="text-gray-600">{{ exp.period }}</p>
                <p class="mt-2 whitespace-pre-line">{{ exp.description }}</p>
              </div>
              <div class="flex gap-2">
                <button @click="editExperience(exp)" class="text-blue-500">✏️</button>
                <button @click="deleteExperience(exp.id)" class="text-red-500">✕</button>
              </div>
            </div>
          </li>
        </ul>
      </div>

      <!-- Formations proposées -->
      <div class="mb-8 p-6 bg-white rounded-lg shadow">
        <h2 class="text-2xl font-semibold mb-4">Mes Formations</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
          <div v-for="course in trainer.courses" :key="course.id" class="border rounded-lg p-4 hover:shadow-md transition">
            <img :src="course.thumbnail" :alt="course.title" class="w-full h-40 object-cover rounded mb-2">
            <h3 class="font-bold">{{ course.title }}</h3>
            <p class="text-sm text-gray-600">{{ course.students }} étudiants</p>
            <div class="mt-2 flex justify-between items-center">
              <span class="text-yellow-500">★★★★★</span>
              <router-link to="#" class="text-blue-500 text-sm">Voir</router-link>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Modal Expérience -->
    <div v-if="showExpModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center p-4 z-50">
      <div class="bg-white rounded-lg p-6 w-full max-w-md">
        <h3 class="text-xl font-bold mb-4">{{ editingExp ? 'Modifier' : 'Ajouter' }} une Expérience</h3>
        <input v-model="newExp.role" placeholder="Poste occupé" class="w-full p-2 border rounded mb-2">
        <input v-model="newExp.company" placeholder="Entreprise" class="w-full p-2 border rounded mb-2">
        <input v-model="newExp.period" placeholder="Période (ex: 2018-2023)" class="w-full p-2 border rounded mb-2">
        <textarea v-model="newExp.description" placeholder="Description" class="w-full p-2 border rounded h-24"></textarea>
        <div class="flex justify-end gap-2 mt-4">
          <button @click="cancelExpEdit" class="px-4 py-2 bg-gray-300 rounded-lg">Annuler</button>
          <button @click="saveExperience" class="px-4 py-2 bg-blue-500 text-white rounded-lg">Enregistrer</button>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import { FontAwesomeIcon } from '@fortawesome/vue-fontawesome';
import { faUser, faCamera } from '@fortawesome/free-solid-svg-icons';

export default {
  name: 'TrainerProfile',
  components: {   
    FontAwesomeIcon
  },
  data() {
    return {
      faUser,
      faCamera,
      trainer: {
        firstName: 'Edma',
        lastName: 'Da Cruz',
        title: 'Formateur en Développement Web',
        photoUrl: null,
        bio: "15 ans d'expérience dans la formation en ligne. Spécialisé en Vue.js et Node.js. Passionné par le partage de connaissances et la création de parcours pédagogiques efficaces.",
        rating: 4.9,
        stats: {
          courses: 8,
          students: 1245,
          years: 12
        },
        experiences: [
          {
            id: 1,
            role: "Lead Developer",
            company: "TechCorp",
            period: "2020-2023",
            description: "Formation des équipes internes sur les technologies modernes\nCréation de modules de formation avancés"
          },
          {
            id: 2,
            role: "CTO",
            company: "StartUp",
            period: "2015-2020",
            description: "Direction technique et formation des équipes\nDéveloppement de la stratégie pédagogique"
          }
        ],
        courses: [
          {
            id: 1,
            title: "Vue.js Avancé",
            students: 245,
            thumbnail: "https://via.placeholder.com/300x200?text=Vue.js"
          },
          {
            id: 2,
            title: "Node.js pour Débutants",
            students: 180,
            thumbnail: "https://via.placeholder.com/300x200?text=Node.js"
          },
          {
            id: 3,
            title: "UX/UI Design",
            students: 98,
            thumbnail: "https://via.placeholder.com/300x200?text=UX/UI"
          }
        ]
      },
      isEditingBio: false,
      showExpModal: false,
      editingExp: null,
      newExp: {
        role: '',
        company: '',
        period: '',
        description: ''
      }
    }
  },
  methods: {
    handleAvatarUpload(event) {
      const file = event.target.files[0];
      if (file) {
        const reader = new FileReader();
        reader.onload = (e) => {
          this.trainer.photoUrl = e.target.result;
          // Ici vous devriez envoyer l'image au serveur
        };
        reader.readAsDataURL(file);
      }
    },
    toggleBioEdit() {
      this.isEditingBio = !this.isEditingBio;
    },
    addExperience() {
      this.newExp = { role: '', company: '', period: '', description: '' };
      this.editingExp = null;
      this.showExpModal = true;
    },
    editExperience(exp) {
      this.editingExp = exp;
      this.newExp = { ...exp };
      this.showExpModal = true;
    },
    saveExperience() {
      if (this.editingExp) {
        // Mise à jour de l'expérience existante
        const index = this.trainer.experiences.findIndex(e => e.id === this.editingExp.id);
        this.trainer.experiences.splice(index, 1, { ...this.newExp, id: this.editingExp.id });
      } else {
        // Ajout d'une nouvelle expérience
        this.trainer.experiences.push({
          ...this.newExp,
          id: Date.now() // Génère un ID temporaire
        });
      }
      this.cancelExpEdit();
    },
    deleteExperience(id) {
      if (confirm("Supprimer cette expérience ?")) {
        this.trainer.experiences = this.trainer.experiences.filter(exp => exp.id !== id);
      }
    },
    cancelExpEdit() {
      this.showExpModal = false;
      this.editingExp = null;
      this.newExp = { role: '', company: '', period: '', description: '' };
    }
  }
}
</script>

<style scoped>
.trainer-profile-container {
  min-height: 100vh;
  background-color: #f7fafc;
}

.profile-avatar-container img {
  object-fit: cover;
}

.default-avatar {
  background-color: #e2e8f0;
  display: flex;
  align-items: center;
  justify-content: center;
}
.upload-btn { 
  position: absolute;
  bottom: 0;
  right: 0;
  background: #3b82f6;
  color: white;
  width: 36px;
  height: 36px;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  cursor: pointer;
  border: 2px solid white;
}
.upload-btn:hover {
  background: #3b82f6;
}
.profile-stats span {
  background-color: #f0f4f8;
  padding: 0.5rem 1rem;
  border-radius: 9999px;
  font-size: 0.9rem;
}

.completion-badge {
  position: absolute;
  bottom: 10px;
  right: 10px;
  background: #10b981;
  color: white;
  border-radius: 50%;
  width: 24px;
  height: 24px;
  display: flex;
  align-items: center;
  justify-content: center;
}

.progress-indicator {
  position: absolute;
  bottom: 0;
  left: 0;
  right: 0;
  background: rgba(0,0,0,0.1);
  padding: 2px;
}

.progress-bar {
  height: 4px;
  background: #3b82f6;
  border-radius: 2px;
}

.z-50 {
  z-index: 50;
}
</style>