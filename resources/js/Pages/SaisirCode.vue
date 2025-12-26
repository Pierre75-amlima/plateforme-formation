<template>
  <div class="auth-page">
    <NavBar />
    <section class="auth-section">
      <div class="auth-container">
        <h2>🎯 Validation du code</h2>
        <p class="subtitle">Veuillez saisir le code reçu par mail pour activer votre compte formateur.</p>
        <form @submit.prevent="submitCode">
          <div class="form-group">
            <label for="code">Code reçu par mail</label>
            <input
              type="text"
              id="code"
              v-model="code"
              required
              maxlength="10"
              class="code-input"
              placeholder="Ex: ABC123"
              autocomplete="one-time-code"
            />
          </div>
          <button type="submit" class="btn-primary" :disabled="loading">
            <span v-if="loading">Vérification...</span>
            <span v-else>Valider</span>
          </button>
          <p v-if="errorMessage" class="error-message">{{ errorMessage }}</p>
        </form>
      </div>
    </section>
    <Footer />
  </div>
</template>

<script>
import NavBar from '/resources/js/Pages/NavBar.vue';
import Footer from '/resources/js/Pages/Footer.vue';
import axios from 'axios';

export default {
  name: "SaisirCode",
  components: { NavBar, Footer },
  data() {
    return {
      code: '',
      loading: false,
      errorMessage: '',
      email: localStorage.getItem('pending_formateur_email') || '',
    };
  },
  methods: {
    async submitCode() {
      this.loading = true;
      this.errorMessage = '';
      try {
        const response = await axios.post('/verify-code', {
          email: this.email,
          code: this.code,
        });
        localStorage.removeItem('pending_formateur_email');
        window.location.href = response.data.redirect_url;
      } catch (error) {
        if (error.response && error.response.data.message) {
          this.errorMessage = error.response.data.message;
        } else {
          this.errorMessage = "Erreur lors de la vérification du code.";
        }
        this.loading = false;
      }
    }
  }
};
</script>

<style scoped>
.auth-section {
  min-height: 80vh;
  display: flex;
  align-items: center;
  justify-content: center;
  background: #f8fafc;
}

.auth-container {
  background: #fff;
  border-radius: 14px;
  box-shadow: 0 4px 24px rgba(0,0,0,0.08);
  padding: 2.5rem 2rem 2rem 2rem;
  max-width: 400px;
  width: 100%;
  text-align: center;
}

h2 {
  font-size: 2rem;
  font-weight: 700;
  margin-bottom: 0.5rem;
  color: #1e293b;
}

.subtitle {
  color: #64748b;
  margin-bottom: 1.5rem;
  font-size: 1.05rem;
}

.form-group {
  margin-bottom: 1.5rem;
  text-align: left;
}

label {
  display: block;
  margin-bottom: 0.5rem;
  color: #334155;
  font-weight: 500;
}

.code-input {
  width: 100%;
  padding: 1rem;
  font-size: 1.3rem;
  border: 1.5px solid #cbd5e1;
  border-radius: 8px;
  background: #f1f5f9;
  letter-spacing: 0.2em;
  text-align: center;
  outline: none;
  transition: border 0.2s;
}

.code-input:focus {
  border-color: #2563eb;
  background: #fff;
}

.btn-primary {
  width: 100%;
  padding: 0.9rem 0;
  background: #17436e;
  color: #fff;
  border: none;
  border-radius: 8px;
  font-size: 1.1rem;
  font-weight: 600;
  cursor: pointer;
  transition: background 0.2s;
  margin-top: 0.5rem;
}

.btn-primary:disabled {
  background: #64748b;
  cursor: not-allowed;
}

.error-message {
  color: #dc2626;
  margin-top: 1rem;
  font-size: 1rem;
  font-weight: 500;
  text-align: center;
}
</style>