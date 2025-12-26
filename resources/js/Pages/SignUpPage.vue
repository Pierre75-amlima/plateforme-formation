<template>
  <div class="auth-page">
    <NavBar />
    <section >
        <div class="auth-layout">
          <!-- Colonne image -->
          <div class="auth-image">
            <div class="welcome-text">
              <h1>Bienvenue sur <span>Agrivision</span></h1>
              <p>Inscrivez-vous pour accéder à nos formations et ressources.</p>
            </div>
            <img :src="connexion_image" alt="Image de connexion" />
          </div>
          
          <!-- Colonne formulaire -->
          <div class="auth-form">
            <h2>Inscription</h2>
            <form @submit.prevent="register">
              <div class="form-row">
                <div class="form-group">
                  <label for="nom">Nom</label>
                  <input type="text" id="nom" v-model="nom" required />
                </div>
                <div class="form-group">
                  <label for="prenom">Prénom</label>
                  <input type="text" id="prenom" v-model="prenom" required />
                </div>
              </div>
              
              <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" v-model="email" required />
              </div>
              
              <div class="form-group">
                <label for="telephone">Téléphone</label>
                <input type="text" id="telephone" v-model="telephone" required />
              </div>
              
              <div class="form-group">
                <label for="motdepasse">Mot de passe</label>
                <div class="password-input">
                  <input 
                    :type="passwordVisible ? 'text' : 'password'" 
                    id="motdepasse" 
                    v-model="motdepasse" 
                    required 
                  />
                  <font-awesome-icon 
                    :icon="passwordVisible ? faEye : faEyeSlash" 
                    @click="togglePasswordVisibility" 
                    class="eye-icon"
                  />
                </div>
              </div>
              
              <div class="form-group">
                <label for="confirmation">Confirmer le mot de passe</label>
                <div class="password-input">
                  <input 
                    :type="confirmationVisible ? 'text' : 'password'" 
                    id="confirmation" 
                    v-model="confirmation" 
                    required 
                  />
                  <font-awesome-icon 
                    :icon="confirmationVisible ? faEye : faEyeSlash" 
                    @click="toggleConfirmationVisibility" 
                    class="eye-icon"
                  />
                </div>
              </div>
              
              <button type="submit" class="btn-primary" :disabled="loading">
                S'inscrire
              </button>
              
              <p v-if="successMessage" class="success-message">{{ successMessage }}</p>
              <p v-if="errorMessage" class="error-message">{{ errorMessage }}</p>
              
              <p class="login-link">
                Déjà un compte ? <a href="/login">Connectez-vous</a>
              </p>
            </form>
          </div>
        </div>
        <Footer />
    </section>
  </div>
</template>

<script>
  import NavBar from '/resources/js/Pages/NavBar.vue';
  import Footer from '/resources/js/Pages/Footer.vue';
  import { FontAwesomeIcon } from '@fortawesome/vue-fontawesome';
  import { faEye, faEyeSlash } from '@fortawesome/free-solid-svg-icons';
  import connexion_image from '../../images/login1.jpg';  


  export default {
    name: "SignUpPage",
    components: {
      NavBar,
      Footer,
      FontAwesomeIcon,
    },
    data() {
      return {
        nom: '',
        prenom: '',
        email: '',
        phone: '',
        motdepasse: '',
        confirmation: '',
        errorMessage: '',
        successMessage: '',
        loading: false,
        passwordVisible: false,
        confirmationVisible: false,
        faEye,
        faEyeSlash,
        connexion_image
      };
    },
    methods: {
      register() {
  this.errorMessage = '';
  this.successMessage = '';
  this.loading = true;

  if (this.motdepasse !== this.confirmation) {
    this.errorMessage = "Les mots de passe ne correspondent pas.";
    this.loading = false;
    return;
  }

  const userData = {
    nom: this.nom,
    prenom: this.prenom,
    email: this.email,
    telephone: this.telephone,
    password: this.motdepasse,
    password_confirmation: this.confirmation, // Pour la validation Laravel
  };

  axios.post('/register-apprenant', userData)
    .then(() => {
      this.successMessage = "Inscription réussie ! Redirection en cours...";
      this.loading = false;
      setTimeout(() => {
        window.location.href = '/formation';
      }, 1500);
    })
    .catch(error => {
  if (error.response && error.response.data && error.response.data.errors) {
    // Affiche la première erreur de validation
    this.errorMessage = Object.values(error.response.data.errors)[0][0];
  } else {
    this.errorMessage = error.response?.data?.message || "Erreur lors de l'inscription.";
  }
  this.loading = false;
});
},
togglePasswordVisibility() {
  this.passwordVisible = !this.passwordVisible;
},
toggleConfirmationVisibility() {
  this.confirmationVisible = !this.confirmationVisible ;
},
},
};
</script>

<style scoped src="../Styles/SignUp.css"></style>


