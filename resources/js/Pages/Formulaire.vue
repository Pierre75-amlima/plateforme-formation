<template>
  <div class="trainer-page">
    <NavBar />
    <section>
      <div class="trainer-wrapper">
        <div class="trainer-layout">
          <!-- Colonne image -->
          <div class="trainer-image">
            <div class="trainer-welcome">
              <h1>Bienvenue sur <span>Agrivision</span></h1>
              <p>Inscrivez-vous pour accéder à nos formations et ressources.</p>
            </div>
            <img :src="connexion_image" alt="Image de connexion" />
          </div>

          <!-- Colonne formulaire -->
          <div class="trainer-form">
            <h2>Inscription</h2>
            <form @submit.prevent="submitForm" enctype="multipart/form-data">
              <!-- Nom et Prénom sur la même ligne -->
              <div class="form-row">
                <div class="form-field">
                  <label for="nom">Nom</label>
                  <input type="text" id="nom" v-model="form.nom" required />
                </div>
                <div class="form-field">
                  <label for="prenom">Prénom</label>
                  <input type="text" id="prenom" v-model="form.prenom" required />
                </div>
              </div>

              <!-- Email seul -->
              <div class="form-field full-width">
                <label for="email">Adresse e-mail</label>
                <input type="email" id="email" v-model="form.email" required />
              </div>

              <!-- Mot de passe et Confirmer mot de passe sur la même ligne -->
              <div class="form-row">
                <div class="form-field">
                  <label for="password">Mot de passe</label>
                  <div class="password-input">
                    <input 
                      :type="passwordVisible ? 'text' : 'password'" 
                      id="password" 
                      v-model="form.password" 
                      required 
                    />
                    <font-awesome-icon 
                      :icon="passwordVisible ? faEye : faEyeSlash" 
                      @click="togglePasswordVisibility" 
                      class="eye-icon"
                    />
                  </div>
                </div>
                <div class="form-field">
                  <label for="password_confirmation">Confirmer le mot de passe</label>
                  <div class="password-input">
                    <input 
                      :type="confirmationVisible ? 'text' : 'password'" 
                      id="password_confirmation" 
                      v-model="form.password_confirmation" 
                      required 
                    />
                    <font-awesome-icon 
                      :icon="confirmationVisible ? faEye : faEyeSlash" 
                      @click="toggleConfirmationVisibility" 
                      class="eye-icon"
                    />
                  </div>
                </div>
              </div>

              <!-- Numéro de téléphone et Domaines sur la même ligne -->
              <div class="form-row">
                <div class="form-field">
                  <label for="telephone">Numéro de téléphone</label>
                  <input type="tel" id="telephone" v-model="form.telephone" />
                </div>
                <div class="form-field">
                  <label for="domaines">Domaine(s) de formation</label>
                  <input type="text" id="domaines" v-model="form.domaines" placeholder="Séparer par des virgules" required />
                </div>
              </div>

              <!-- CV et Photo sur la même ligne -->
              <div class="form-row">
                <div class="form-field">
                  <label for="cv">Curriculum Vitae (PDF)</label>
                  <input type="file" id="cv" accept="application/pdf" @change="onFileChange($event, 'cv')" required />
                  <div v-if="cvPreview" class="cv-preview mt-2">
                    <iframe :src="cvPreview" width="100%" height="200px"></iframe>
                    <a :href="cvPreview" target="_blank" class="btn btn-link mt-1">Ouvrir le CV</a>
                  </div>
                </div>
                <div class="form-field">
                  <label for="photo">Photo (optionnel)</label>
                  <input type="file" id="photo" accept="image/*" @change="onFileChange($event, 'photo')" />
                  <div class="avatar-preview mt-2">
                    <img
                      v-if="photoPreview"
                      :src="photoPreview"
                      alt="Aperçu de la photo"
                      class="avatar-img"
                    />
                    <img
                      v-else
                      :src="defaultAvatar"
                      alt="Avatar par défaut"
                      class="avatar-img"
                    />
                  </div>
                </div>
              </div>

              <button type="submit" class="btn btn-primary" :disabled="loading">
                <span v-if="loading">Envoi en cours...</span>
                <span v-else>Envoyer les informations</span>
              </button>
            </form>
            <p v-if="errorMessage" class="error-message">{{ errorMessage }}</p>
            <p v-if="successMessage" class="success-message">{{ successMessage }}</p>
          </div>
        </div>
      </div>
    </section>
    <Footer />
  </div>
</template>

<script>
import NavBar from '/resources/js/Pages/NavBar.vue';
import Footer from '/resources/js/Pages/Footer.vue';
import { FontAwesomeIcon } from '@fortawesome/vue-fontawesome';
import { faEye, faEyeSlash } from '@fortawesome/free-solid-svg-icons';
import axios from 'axios';
import connexion_image from '../../images/login1.jpg';

export default {
  name: "Formulaire",
  components: {
    NavBar,
    Footer,
    FontAwesomeIcon,
  },
  data() {
    return {
      form: {
        nom: '',
        prenom: '',
        email: '',
        telephone: '',
        domaines: '',
        password: '',
        password_confirmation: '',
      },
      cv: null,
      cvPreview: null,
      photo: null,
      photoPreview: null,
      loading: false,
      errorMessage: '',
      successMessage: '',
      defaultAvatar: '/images/default-avatar.jpeg',
      connexion_image,
      passwordVisible: false,
      confirmationVisible: false,
      faEye,
      faEyeSlash,
    };
  },
  methods: {
    onFileChange(event, field) {
      const file = event.target.files[0];
      if (field === 'cv') {
        this.cv = file;
        if (file) {
          this.cvPreview = URL.createObjectURL(file);
        } else {
          this.cvPreview = null;
        }
      }
      if (field === 'photo') {
        this.photo = file;
        if (file) {
          const reader = new FileReader();
          reader.onload = (e) => {
            this.photoPreview = e.target.result;
          };
          reader.readAsDataURL(file);
        } else {
          this.photoPreview = null;
        }
      }
    },
    togglePasswordVisibility() {
      this.passwordVisible = !this.passwordVisible;
    },
    toggleConfirmationVisibility() {
      this.confirmationVisible = !this.confirmationVisible;
    },
    async submitForm() {
      this.loading = true;
      this.errorMessage = '';
      this.successMessage = '';
      const formData = new FormData();
      Object.keys(this.form).forEach(key => {
        formData.append(key, this.form[key]);
      });
      if (this.cv) formData.append('cv', this.cv);
      if (this.photo) formData.append('photo', this.photo);

      try {
        const response = await axios.post('/api/formateurs/register', formData, {
          headers: { 'Content-Type': 'multipart/form-data' },
        });
        this.successMessage = response.data.message;
        setTimeout(() => {
          window.location.href = response.data.redirect_url;
        }, 1200);
      } catch (error) {
        if (error.response && error.response.data && error.response.data.errors) {
          this.errorMessage = Object.values(error.response.data.errors).flat().join(' ');
        } else if (error.response && error.response.data && error.response.data.message) {
          this.errorMessage = error.response.data.message;
        } else {
          'Une erreur est survenue lors de l’enregistrement.';
        }
        this.loading = false;
      } finally {
        this.loading = false;
      }
    }
  }
};
</script>

<style scoped>
@import '../Styles/Formulaire.css';
</style>