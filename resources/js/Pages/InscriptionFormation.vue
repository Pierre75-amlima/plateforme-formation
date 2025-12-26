<template>
  <div class="inscription-formation">
    <NavBar />
    <div class="container">
      <div class="formation-info">
        <h1>S'inscrire à la formation</h1>
        <div class="cour-details" v-if="cour">
          <img :src="cour.image ? '/storage/' + cour.image : '/images/default.jpg'" alt="Formation" class="cour-image">
          <div class="cour-info">
            <h2>{{ cour.titre }}</h2>
            <p>{{ cour.description }}</p>
            <div class="cour-meta">
              <span><i class="fas fa-user"></i> {{ cour.user ? cour.user.nom + ' ' + cour.user.prenom : 'Auteur inconnu' }}</span>
              <span><i class="fas fa-clock"></i> Durée estimée</span>
              <span><i class="fas fa-euro-sign"></i> {{ cour.is_free ? 'Gratuit' : cour.prix + '€' }}</span>
            </div>
          </div>
        </div>
      </div>

      <div class="inscription-form">
        <h2>Informations d'inscription</h2>
        <form @submit.prevent="inscrireFormation">
          <div class="form-section">
            <h3>Informations personnelles</h3>
            <div class="form-row">
              <div class="form-group">
                <label for="nom">Nom</label>
                <input type="text" id="nom" v-model="form.nom" required>
              </div>
              <div class="form-group">
                <label for="prenom">Prénom</label>
                <input type="text" id="prenom" v-model="form.prenom" required>
              </div>
            </div>

            <div class="form-group">
              <label for="email">Email</label>
              <input type="email" id="email" v-model="form.email" required>
            </div>

            <div class="form-group">
              <label for="telephone">Téléphone</label>
              <input type="text" id="telephone" v-model="form.telephone" required>
            </div>

            <div class="form-group">
              <label for="password">Mot de passe</label>
              <input type="password" id="password" v-model="form.password" required>
            </div>

            <div class="form-group">
              <label for="password_confirmation">Confirmer le mot de passe</label>
              <input type="password" id="password_confirmation" v-model="form.password_confirmation" required>
            </div>
          </div>

          <div class="form-section" v-if="!cour.is_free">
            <h3>Informations de paiement</h3>
            <div class="payment-methods">
              <div class="payment-method" v-for="method in paymentMethods" :key="method.id"
                   :class="{ active: selectedPaymentMethod === method.id }"
                   @click="selectedPaymentMethod = method.id">
                <input type="radio" :id="method.id" :value="method.id" v-model="selectedPaymentMethod">
                <label :for="method.id">
                  <i :class="method.icon"></i>
                  {{ method.name }}
                </label>
              </div>
            </div>
          </div>

          <div class="terms">
            <input type="checkbox" id="acceptTerms" v-model="acceptTerms" required>
            <label for="acceptTerms">
              J'accepte les <a href="#" target="_blank">conditions générales</a> et la <a href="#" target="_blank">politique de confidentialité</a>
            </label>
          </div>

          <button type="submit" class="btn-inscription" :disabled="loading || !acceptTerms">
            {{ loading ? 'Inscription en cours...' : (cour && cour.is_free ? 'S\'inscrire gratuitement' : 'Procéder au paiement') }}
          </button>

          <p v-if="errorMessage" class="error-message">{{ errorMessage }}</p>
          <p v-if="successMessage" class="success-message">{{ successMessage }}</p>
        </form>
      </div>
    </div>
    <Footer />
  </div>
</template>

<script>
import NavBar from '/resources/js/Pages/NavBar.vue';
import Footer from '/resources/js/Pages/Footer.vue';
import axios from 'axios';

export default {
  name: 'InscriptionFormation',
  components: {
    NavBar,
    Footer
  },
  props: {
    cour: {
      type: Object,
      required: true
    }
  },
  data() {
    return {
      form: {
        nom: '',
        prenom: '',
        email: '',
        telephone: '',
        password: '',
        password_confirmation: ''
      },
      selectedPaymentMethod: null,
      acceptTerms: false,
      loading: false,
      errorMessage: '',
      successMessage: '',
      paymentMethods: [
        { id: 'moov', name: 'Moov Money', icon: 'fas fa-mobile-alt' },
        { id: 'mtn', name: 'MTN Mobile Money', icon: 'fas fa-mobile-alt' },
        { id: 'celtiis', name: 'Celtiis Money', icon: 'fas fa-mobile-alt' }
      ]
    };
  },
  methods: {
    inscrireFormation() {
      this.errorMessage = '';
      this.successMessage = '';
      this.loading = true;

      if (!this.cour.is_free && !this.selectedPaymentMethod) {
        this.errorMessage = 'Veuillez sélectionner un moyen de paiement.';
        this.loading = false;
        return;
      }

      const inscriptionData = {
        cour_id: this.cour.id,
        ...this.form,
        payment_method: this.selectedPaymentMethod,
        is_free: this.cour.is_free,
        create_account: true
      };

      axios.post('/api/inscrire-formation', inscriptionData)
        .then(response => {
          this.successMessage = response.data.message;
          this.loading = false;

          if (!this.cour.is_free) {
            // Pour les formations payantes, initier le paiement
            this.initiatePayment(response.data.inscription_id);
          } else {
            // Pour les formations gratuites, rediriger directement vers le dashboard apprenant
            setTimeout(() => {
              window.location.href = response.data.redirect_url || '/dashboard-apprenant';
            }, 2000);
          }
        })
        .catch(error => {
          if (error.response && error.response.data && error.response.data.errors) {
            this.errorMessage = Object.values(error.response.data.errors)[0][0];
          } else {
            this.errorMessage = error.response?.data?.message || "Erreur lors de l'inscription.";
          }
          this.loading = false;
        });
    },

    initiatePayment(inscriptionId) {
      const paymentData = {
        provider: this.selectedPaymentMethod,
        amount: this.cour.prix * 100, // Convertir en centimes
        phone: this.form.telephone,
        inscription_id: inscriptionId,
        description: `Paiement pour la formation: ${this.cour.titre}`
      };

      axios.post('/api/payment/initiate', paymentData)
        .then(response => {
          this.successMessage = 'Paiement initié. Veuillez confirmer le paiement sur votre téléphone.';
          // Vérifier le statut du paiement périodiquement
          this.checkPaymentStatus(inscriptionId);
        })
        .catch(error => {
          this.errorMessage = error.response?.data?.error || 'Erreur lors de l\'initiation du paiement.';
          this.loading = false;
        });
    },

    checkPaymentStatus(inscriptionId) {
      const checkInterval = setInterval(() => {
        axios.get(`/api/payment/status/${inscriptionId}`)
          .then(response => {
            if (response.data.payment_status === 'completed') {
              clearInterval(checkInterval);
              this.successMessage = 'Paiement confirmé ! Redirection vers votre dashboard...';
              setTimeout(() => {
                window.location.href = response.data.redirect_url || '/dashboard-apprenant';
              }, 2000);
            }
          })
          .catch(error => {
            console.error('Erreur lors de la vérification du paiement:', error);
          });
      }, 5000); // Vérifier toutes les 5 secondes

      // Arrêter la vérification après 5 minutes
      setTimeout(() => {
        clearInterval(checkInterval);
        this.errorMessage = 'Le paiement prend trop de temps. Veuillez réessayer.';
        this.loading = false;
      }, 300000);
    }
  }
};
</script>

<style scoped>
@import '../Styles/Allcolors.css';

.inscription-formation {
  min-height: 100vh;
  background-color: var(--light-color);
}

.container {
  max-width: 1200px;
  margin: 0 auto;
  padding: 2rem;
}

.formation-info {
  background: white;
  border-radius: 12px;
  padding: 2rem;
  margin-bottom: 2rem;
  box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
}

.formation-info h1 {
  color: var(--primary-color);
  margin-bottom: 1.5rem;
  font-size: 2rem;
}

.cour-details {
  display: flex;
  gap: 2rem;
  align-items: center;
}

.cour-image {
  width: 200px;
  height: 150px;
  object-fit: cover;
  border-radius: 8px;
}

.cour-info h2 {
  color: var(--dark-color);
  margin-bottom: 0.5rem;
  font-size: 1.5rem;
}

.cour-info p {
  color: var(--gray-color);
  margin-bottom: 1rem;
}

.cour-meta {
  display: flex;
  gap: 1rem;
  font-size: 0.9rem;
  color: var(--gray-color);
}

.cour-meta span {
  display: flex;
  align-items: center;
  gap: 0.5rem;
}

.inscription-form {
  background: white;
  border-radius: 12px;
  padding: 2rem;
  box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
}

.inscription-form h2 {
  color: var(--primary-color);
  margin-bottom: 2rem;
  font-size: 1.8rem;
}

.form-section {
  margin-bottom: 2rem;
  padding-bottom: 2rem;
  border-bottom: 1px solid var(--light-gray);
}

.form-section:last-child {
  border-bottom: none;
}

.form-section h3 {
  color: var(--dark-color);
  margin-bottom: 1rem;
  font-size: 1.2rem;
}

.form-row {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 1rem;
}

.form-group {
  margin-bottom: 1rem;
}

.form-group label {
  display: block;
  margin-bottom: 0.5rem;
  color: var(--dark-color);
  font-weight: 500;
}

.form-group input {
  width: 100%;
  padding: 0.75rem;
  border: 1px solid var(--light-gray);
  border-radius: 6px;
  font-size: 1rem;
}

.form-group input:focus {
  outline: none;
  border-color: var(--primary-color);
}

.payment-methods {
  display: grid;
  grid-template-columns: repeat(2, 1fr);
  gap: 1rem;
}

.payment-method {
  border: 2px solid var(--light-gray);
  border-radius: 8px;
  padding: 1rem;
  cursor: pointer;
  transition: all 0.3s ease;
  display: flex;
  align-items: center;
  gap: 0.5rem;
}

.payment-method:hover,
.payment-method.active {
  border-color: var(--primary-color);
  background-color: rgba(16, 63, 105, 0.05);
}

.payment-method input[type="radio"] {
  display: none;
}

.payment-method label {
  cursor: pointer;
  display: flex;
  align-items: center;
  gap: 0.5rem;
  width: 100%;
}

.terms {
  display: flex;
  align-items: flex-start;
  gap: 0.5rem;
  margin-bottom: 2rem;
}

.terms input[type="checkbox"] {
  margin-top: 0.25rem;
}

.terms label {
  font-size: 0.9rem;
  line-height: 1.4;
}

.terms a {
  color: var(--primary-color);
  text-decoration: none;
}

.terms a:hover {
  text-decoration: underline;
}

.btn-inscription {
  width: 100%;
  padding: 1rem;
  background-color: var(--primary-color);
  color: white;
  border: none;
  border-radius: 8px;
  font-size: 1.1rem;
  font-weight: 600;
  cursor: pointer;
  transition: background-color 0.3s ease;
}

.btn-inscription:hover:not(:disabled) {
  background-color: var(--secondary-color);
}

.btn-inscription:disabled {
  background-color: var(--gray-color);
  cursor: not-allowed;
}

.error-message {
  color: #e74c3c;
  margin-top: 1rem;
  text-align: center;
}

.success-message {
  color: var(--success-color);
  margin-top: 1rem;
  text-align: center;
}

/* Responsive */
@media (max-width: 768px) {
  .cour-details {
    flex-direction: column;
    text-align: center;
  }

  .form-row {
    grid-template-columns: 1fr;
  }

  .payment-methods {
    grid-template-columns: 1fr;
  }
}
</style>
