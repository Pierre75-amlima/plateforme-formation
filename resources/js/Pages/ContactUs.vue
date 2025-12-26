<template>
  <div class="contact-page">
    <NavBar />
    
    <header class="header">
      <div class="container">
        <div class="header-content">
          <div class="header-badge">Contact</div>
          <h1 class="header-title">Contactez-nous</h1>
          <p class="header-subtitle">
            Notre équipe est à votre écoute pour répondre à toutes vos questions, 
            recevoir vos suggestions et vous accompagner dans vos projets
          </p>
          <div class="header-stats">
            <div class="stat-item">
              <div class="stat-number">24h</div>
              <div class="stat-label">Réponse maximale</div>
            </div>
            <div class="stat-item">
              <div class="stat-number">100%</div>
              <div class="stat-label">Satisfaction client</div>
            </div>
            <div class="stat-item">
              <div class="stat-number">5j/7</div>
              <div class="stat-label">Support disponible</div>
            </div>
          </div>
        </div>
      </div>
    </header>

    <main class="main-content">
      <div class="container">
        <!-- Bannière d'urgence -->
        <div class="urgent-banner">
          <div class="urgent-content">
            <font-awesome-icon :icon="faExclamationTriangle" class="urgent-icon" />
            <div class="urgent-text">
              <strong>Besoin d'une aide urgente ?</strong>
              <span>Contactez-nous directement par téléphone</span>
            </div>
          </div>
          <a href="tel:+22951070320" class="urgent-button">
            <font-awesome-icon :icon="faPhone" />
            Appeler maintenant
          </a>
        </div>

        <section class="contact-grid" aria-label="Informations de contact">
          <!-- Carte Informations de contact -->
          <article class="contact-card contact-info-card">
            <div class="card-header">
              <h2 class="card-title">Nos coordonnées</h2>
              <p class="card-subtitle">Plusieurs canaux de communication à votre disposition</p>
            </div>

            <!-- Support téléphonique -->
            <div class="contact-section">
              <div class="section-header">
                <div class="contact-icon" aria-hidden="true">
                  <font-awesome-icon :icon="faHeadset" />
                </div>
                <div>
                  <h3>Support téléphonique</h3>
                  <p class="section-subtitle">Assistance directe et personnalisée</p>
                </div>
              </div>
              <div class="section-content">
                <div class="availability-card">
                  <div class="availability-header">
                    <font-awesome-icon :icon="faClock" />
                    <span>Horaires d'ouverture</span>
                  </div>
                  <div class="availability-grid">
                    <div class="availability-item">
                      <span class="day">Lundi - Vendredi</span>
                      <div class="time-badge">8h - 18h30</div>
                    </div>
                    <div class="availability-item">
                      <span class="day">Samedi</span>
                      <div class="time-badge">9h - 13h</div>
                    </div>
                  </div>
                </div>
                
                <div class="contact-actions">
                  <a href="https://wa.me/+22951070320" class="contact-action-btn whatsapp-btn" target="_blank">
                    <font-awesome-icon :icon="faWhatsapp" class="btn-icon" />
                    <div class="btn-content">
                      <span class="btn-title">WhatsApp</span>
                      <span class="btn-subtitle">Message instantané</span>
                    </div>
                    <font-awesome-icon :icon="faExternalLinkAlt" class="btn-arrow" />
                  </a>
                  
                  <a href="tel:+22951070320" class="contact-action-btn phone-btn">
                    <font-awesome-icon :icon="faPhone" class="btn-icon" />
                    <div class="btn-content">
                      <span class="btn-title">Appel direct</span>
                      <span class="btn-subtitle">Urgences</span>
                    </div>
                    <font-awesome-icon :icon="faPhone" class="btn-arrow" />
                  </a>
                </div>
              </div>
            </div>

            <!-- Email -->
            <div class="contact-section">
              <div class="section-header">
                <div class="contact-icon" aria-hidden="true">
                  <font-awesome-icon :icon="faEnvelopeOpen" />
                </div>
                <div>
                  <h3>Communication écrite</h3>
                  <p class="section-subtitle">Pour les demandes détaillées</p>
                </div>
              </div>
              <div class="section-content">
                <div class="email-cards">
                  <a href="mailto:agrivisionholding@gmail.com" class="email-card">
                    <div class="email-icon">
                      <font-awesome-icon :icon="faEnvelope" />
                    </div>
                    <div class="email-content">
                      <span class="email-type">Contact général</span>
                      <span class="email-address">agrivisionholding@gmail.com</span>
                    </div>
                    <div class="email-badge">Réponse sous 24h</div>
                  </a>
                </div>
              </div>
            </div>

            <!-- Localisation -->
            <div class="contact-section">
              <div class="section-header">
                <div class="contact-icon" aria-hidden="true">
                  <font-awesome-icon :icon="faMapMarkedAlt" />
                </div>
                <div>
                  <h3>Localisation</h3>
                  <p class="section-subtitle">Venez nous rencontrer</p>
                </div>
              </div>
              <div class="section-content">
                <div class="location-card">
                  <div class="location-info">
                    <font-awesome-icon :icon="faBuilding" class="location-icon" />
                    <div class="location-details">
                      <strong>Bureau principal</strong>
                      <span>Cotonou, Bénin</span>
                    </div>
                  </div>
                  <div class="map-container">
                    <iframe
                      src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d397.55668059478614!2d2.32085185472639!3d6.423790532628761!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x102296f00388c667%3A0x2bf93fd4fb6f474c!2sAgrivision%20Academy!5e0!3m2!1sfr!2sbj!4v1692369108658!5m2!1sfr!2sbj"
                      width="100%"
                      height="200"
                      style="border:0; border-radius: 12px;"
                      allowfullscreen=""
                      loading="lazy"
                      referrerpolicy="no-referrer-when-downgrade"
                      title="Localisation d'Agrivision Academy à Cotonou, Bénin">
                    </iframe>
                  </div>
                  <a href="https://maps.google.com/?q=Agrivision+Academy+Cotonou+Benin" 
                     target="_blank" 
                     class="map-link">
                    <font-awesome-icon :icon="faDirections" />
                    Voir l'itinéraire
                  </a>
                </div>
              </div>
            </div>
          </article>

          <!-- Formulaire de suggestion -->
          <article class="contact-card suggestion-form">
            <div class="form-header">
              <div class="form-badge">Suggestion</div>
              <h2 class="card-title">Faites-nous une suggestion</h2>
              <p class="card-subtitle">
                Vos idées sont précieuses pour nous aider à améliorer continuellement nos services
              </p>
            </div>

            <form id="suggestionForm" @submit.prevent="handleSubmit" class="contact-form" novalidate>
              <div class="form-row">
                <div class="form-group">
                  <label for="name" class="form-label">
                    Votre nom complet *
                    <span class="required-indicator">*</span>
                  </label>
                  <div class="input-container">
                    <font-awesome-icon :icon="faUser" class="input-icon" />
                    <input 
                      type="text" 
                      id="name" 
                      name="name" 
                      class="form-input"
                      required 
                      aria-required="true"
                      placeholder="Ex: Jean Dupont"
                    />
                  </div>
                </div>
                
                <div class="form-group">
                  <label for="email" class="form-label">
                    Votre email *
                    <span class="required-indicator">*</span>
                  </label>
                  <div class="input-container">
                    <font-awesome-icon :icon="faEnvelope" class="input-icon" />
                    <input 
                      type="email" 
                      id="email" 
                      name="email" 
                      class="form-input"
                      required 
                      aria-required="true"
                      placeholder="exemple@email.com"
                    />
                  </div>
                </div>
              </div>
              
              <div class="form-group">
                <label for="subject" class="form-label">
                  Domaine de votre suggestion *
                  <span class="required-indicator">*</span>
                </label>
                <div class="input-container">
                  <font-awesome-icon :icon="faTag" class="input-icon" />
                  <select id="subject" name="subject" class="form-select" required aria-required="true">
                    <option value="">Choisissez un domaine</option>
                    <option value="product">Produits & Services</option>
                    <option value="website">Expérience utilisateur</option>
                    <option value="customer-service">Service client</option>
                    <option value="innovation">Innovation & R&D</option>
                    <option value="other">Autre domaine</option>
                  </select>
                  <font-awesome-icon :icon="faChevronDown" class="select-arrow" />
                </div>
              </div>
              
              <div class="form-group">
                <label for="message" class="form-label">
                  Votre suggestion détaillée *
                  <span class="required-indicator">*</span>
                </label>
                <div class="input-container">
                  <font-awesome-icon :icon="faCommentAlt" class="input-icon textarea-icon" />
                  <textarea 
                    id="message" 
                    name="message" 
                    class="form-textarea"
                    required 
                    aria-required="true"
                    rows="6"
                    placeholder="Décrivez votre suggestion en détail, en précisant le contexte et les bénéfices attendus..."
                  ></textarea>
                </div>
                <div class="character-count">
                  <span class="count">0</span>/500 caractères
                </div>
              </div>

              <div class="form-footer">
                <div class="privacy-notice">
                  <font-awesome-icon :icon="faShieldAlt" />
                  <span>Vos données sont confidentielles et ne seront pas partagées</span>
                </div>
                <button type="submit" class="submit-button" :disabled="isSubmitting">
                  <span class="button-text">
                    {{ isSubmitting ? 'Envoi en cours...' : 'Envoyer la suggestion' }}
                  </span>
                  <font-awesome-icon 
                    :icon="isSubmitting ? faSpinner : faPaperPlane" 
                    class="button-icon" 
                    :class="{ 'spinning': isSubmitting }"
                  />
                </button>
              </div>
            </form>

            <transition name="slide-up">
              <div 
                v-if="showSuccessMessage" 
                class="success-message" 
                role="alert" 
                aria-live="polite"
              >
                <div class="success-header">
                  <font-awesome-icon :icon="faCheckCircle" class="success-icon" />
                  <strong>Suggestion envoyée avec succès !</strong>
                </div>
                <p>Nous vous remercions pour votre contribution. Notre équipe étudiera votre suggestion avec attention et vous recontactera si nécessaire.</p>
                <div class="success-actions">
                  <button @click="showSuccessMessage = false" class="success-action-btn">
                    Fermer
                  </button>
                  <button @click="submitAnother" class="success-action-btn primary">
                    Nouvelle suggestion
                  </button>
                </div>
              </div>
            </transition>
          </article>
        </section>

        <!-- FAQ Rapide -->
        <section class="faq-section">
          <div class="faq-header">
            <h2>Questions fréquentes</h2>
            <p>Retrouvez les réponses aux questions les plus courantes</p>
          </div>
          <div class="faq-grid">
            <div class="faq-item">
              <font-awesome-icon :icon="faClock" class="faq-icon" />
              <div class="faq-content">
                <h3>Délai de réponse</h3>
                <p>Nous nous engageons à vous répondre sous 24 heures ouvrées maximum</p>
              </div>
            </div>
            <div class="faq-item">
              <font-awesome-icon :icon="faUserCheck" class="faq-icon" />
              <div class="faq-content">
                <h3>Suivi personnalisé</h3>
                <p>Chaque demande est traitée par un conseiller dédié</p>
              </div>
            </div>
            <div class="faq-item">
              <font-awesome-icon :icon="faLightbulb" class="faq-icon" />
              <div class="faq-content">
                <h3>Idées innovantes</h3>
                <p>Vos suggestions contribuent à l'amélioration continue de nos services</p>
              </div>
            </div>
          </div>
        </section>
      </div>
    </main>
    
    <Footer />
  </div>
</template>

<script>
import NavBar from '/resources/js/Pages/NavBar.vue';
import Footer from '/resources/js/Pages/Footer.vue';
import { FontAwesomeIcon } from '@fortawesome/vue-fontawesome'
import { 
  faPhone, 
  faEnvelope, 
  faMapMarkerAlt,
  faPaperPlane,
  faCheckCircle,
  faUser,
  faTag,
  faCommentAlt,
  faChevronDown,
  faShieldAlt,
  faSpinner,
  faHeadset,
  faClock,
  faExclamationTriangle,
  faExternalLinkAlt,
  faEnvelopeOpen,
  faMapMarkedAlt,
  faBuilding,
  faDirections,
  faUserCheck,
  faLightbulb
} from '@fortawesome/free-solid-svg-icons'
import { faWhatsapp } from '@fortawesome/free-brands-svg-icons'

export default {
  name: "ContactUs",
  components: {
    NavBar,
    Footer,
    FontAwesomeIcon
  },
  data() {
    return {
      faPhone,
      faWhatsapp,
      faEnvelope,
      faMapMarkerAlt,
      faPaperPlane,
      faCheckCircle,
      faUser,
      faTag,
      faCommentAlt,
      faChevronDown,
      faShieldAlt,
      faSpinner,
      faHeadset,
      faClock,
      faExclamationTriangle,
      faExternalLinkAlt,
      faEnvelopeOpen,
      faMapMarkedAlt,
      faBuilding,
      faDirections,
      faUserCheck,
      faLightbulb,
      showSuccessMessage: false,
      isSubmitting: false
    }
  },
  methods: {
    async handleSubmit() {
      this.isSubmitting = true;
      
      // Simulation d'envoi avec délai
      await new Promise(resolve => setTimeout(resolve, 2000));
      
      this.showSuccessMessage = true;
      this.isSubmitting = false;
    },
    
    submitAnother() {
      this.showSuccessMessage = false;
      document.getElementById('suggestionForm').reset();
    }
  }
}
</script>

<style scoped>
.contact-page {
  min-height: 100vh;
  display: flex;
  flex-direction: column;
  background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
}

/* Header */
.header {
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  color: white;
  padding: 5rem 0 4rem;
  text-align: center;
  position: relative;
  overflow: hidden;
}

.header::before {
  content: '';
  position: absolute;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.05'%3E%3Ccircle cx='30' cy='30' r='2'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
}

.header-content {
  max-width: 800px;
  margin: 0 auto;
  position: relative;
  z-index: 1;
}

.header-badge {
  display: inline-block;
  background: rgba(255, 255, 255, 0.2);
  backdrop-filter: blur(10px);
  padding: 0.5rem 1.5rem;
  border-radius: 50px;
  font-size: 0.9rem;
  font-weight: 600;
  margin-bottom: 1.5rem;
  border: 1px solid rgba(255, 255, 255, 0.3);
}

.header-title {
  font-size: 3rem;
  font-weight: 800;
  margin-bottom: 1.5rem;
  line-height: 1.1;
}

.header-subtitle {
  font-size: 1.3rem;
  opacity: 0.95;
  line-height: 1.6;
  margin-bottom: 3rem;
}

.header-stats {
  display: flex;
  justify-content: center;
  gap: 3rem;
  margin-top: 3rem;
}

.stat-item {
  text-align: center;
}

.stat-number {
  font-size: 2rem;
  font-weight: 800;
  margin-bottom: 0.5rem;
}

.stat-label {
  font-size: 0.9rem;
  opacity: 0.9;
}

/* Bannière urgente */
.urgent-banner {
  background: linear-gradient(135deg, #fed7d7 0%, #feb2b2 100%);
  border: 1px solid #fc8181;
  border-radius: 16px;
  padding: 1.5rem 2rem;
  display: flex;
  justify-content: between;
  align-items: center;
  margin-bottom: 3rem;
  gap: 2rem;
}

.urgent-content {
  display: flex;
  align-items: center;
  gap: 1rem;
  flex: 1;
}

.urgent-icon {
  color: #e53e3e;
  font-size: 1.5rem;
}

.urgent-text {
  display: flex;
  flex-direction: column;
}

.urgent-text strong {
  color: #742a2a;
  font-size: 1.1rem;
}

.urgent-text span {
  color: #742a2a;
  opacity: 0.8;
}

.urgent-button {
  background: #e53e3e;
  color: white;
  padding: 0.75rem 1.5rem;
  border-radius: 8px;
  text-decoration: none;
  font-weight: 600;
  display: flex;
  align-items: center;
  gap: 0.5rem;
  transition: all 0.3s ease;
  white-space: nowrap;
}

.urgent-button:hover {
  background: #c53030;
  transform: translateY(-2px);
}

/* Contenu principal */
.main-content {
  flex: 1;
  padding: 4rem 0;
}

.contact-grid {
  display: grid;
  grid-template-columns: 1fr 1.2fr;
  gap: 3rem;
  align-items: start;
  margin-bottom: 5rem;
}

/* Cartes de contact */
.contact-card {
  background: white;
  border-radius: 20px;
  padding: 2.5rem;
  box-shadow: 0 10px 40px rgba(0, 0, 0, 0.08);
  border: 1px solid #f1f5f9;
  backdrop-filter: blur(10px);
}

.contact-info-card {
  display: flex;
  flex-direction: column;
  gap: 2.5rem;
}

.card-header {
  margin-bottom: 1rem;
}

.card-title {
  font-size: 1.6rem;
  font-weight: 700;
  color: #1a202c;
  margin-bottom: 0.5rem;
}

.card-subtitle {
  color: #718096;
  line-height: 1.5;
  font-size: 1rem;
}

/* Sections de contact */
.contact-section {
  display: flex;
  flex-direction: column;
  gap: 1.5rem;
}

.section-header {
  display: flex;
  align-items: flex-start;
  gap: 1rem;
}

.section-header h3 {
  font-size: 1.3rem;
  font-weight: 600;
  color: #2d3748;
  margin: 0 0 0.25rem 0;
}

.section-subtitle {
  color: #718096;
  font-size: 0.9rem;
  margin: 0;
}

.contact-icon {
  width: 56px;
  height: 56px;
  background: linear-gradient(135deg, #667eea, #764ba2);
  border-radius: 14px;
  display: flex;
  align-items: center;
  justify-content: center;
  color: white;
  font-size: 1.3rem;
  flex-shrink: 0;
}

/* Carte de disponibilité */
.availability-card {
  background: #f8fafc;
  border: 1px solid #e2e8f0;
  border-radius: 12px;
  padding: 1.5rem;
}

.availability-header {
  display: flex;
  align-items: center;
  gap: 0.5rem;
  color: #4a5568;
  font-weight: 600;
  margin-bottom: 1rem;
}

.availability-grid {
  display: flex;
  flex-direction: column;
  gap: 0.75rem;
}

.availability-item {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 0.75rem 0;
  border-bottom: 1px solid #f1f5f9;
}

.availability-item:last-child {
  border-bottom: none;
}

.day {
  color: #4a5568;
  font-weight: 500;
}

.time-badge {
  background: #e6fffa;
  color: #234e52;
  padding: 0.25rem 0.75rem;
  border-radius: 20px;
  font-size: 0.85rem;
  font-weight: 600;
  border: 1px solid #81e6d9;
}

/* Actions de contact */
.contact-actions {
  display: flex;
  flex-direction: column;
  gap: 1rem;
}

.contact-action-btn {
  display: flex;
  align-items: center;
  gap: 1rem;
  padding: 1.25rem;
  border-radius: 12px;
  text-decoration: none;
  transition: all 0.3s ease;
  border: 1px solid #e2e8f0;
  background: white;
}

.contact-action-btn:hover {
  transform: translateY(-2px);
  box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
}

.whatsapp-btn:hover {
  border-color: #25D366;
  background: #25D36610;
}

.phone-btn:hover {
  border-color: #667eea;
  background: #667eea10;
}

.btn-icon {
  font-size: 1.5rem;
  width: 24px;
}

.whatsapp-btn .btn-icon {
  color: #25D366;
}

.phone-btn .btn-icon {
  color: #667eea;
}

.btn-content {
  display: flex;
  flex-direction: column;
  flex: 1;
}

.btn-title {
  color: #2d3748;
  font-weight: 600;
  font-size: 1rem;
}

.btn-subtitle {
  color: #718096;
  font-size: 0.9rem;
}

.btn-arrow {
  color: #a0aec0;
  font-size: 0.9rem;
}

/* Cartes email */
.email-cards {
  display: flex;
  flex-direction: column;
  gap: 1rem;
}

.email-card {
  display: flex;
  align-items: center;
  gap: 1rem;
  padding: 1.25rem;
  border: 1px solid #e2e8f0;
  border-radius: 12px;
  text-decoration: none;
  transition: all 0.3s ease;
  background: white;
}

.email-card:hover {
  border-color: #e53e3e;
  background: #e53e3e10;
  transform: translateY(-2px);
}

.email-icon {
  width: 48px;
  height: 48px;
  background: #fed7d7;
  border-radius: 10px;
  display: flex;
  align-items: center;
  justify-content: center;
  color: #e53e3e;
  font-size: 1.2rem;
  flex-shrink: 0;
}

.email-content {
  display: flex;
  flex-direction: column;
  flex: 1;
}

.email-type {
  color: #2d3748;
  font-weight: 600;
  font-size: 1rem;
}

.email-address {
  color: #4a5568;
  font-size: 0.9rem;
}

.email-badge {
  background: #e6fffa;
  color: #234e52;
  padding: 0.25rem 0.75rem;
  border-radius: 20px;
  font-size: 0.8rem;
  font-weight: 600;
  border: 1px solid #81e6d9;
}

/* Localisation */
.location-card {
  display: flex;
  flex-direction: column;
  gap: 1.5rem;
}

.location-info {
  display: flex;
  align-items: center;
  gap: 1rem;
  padding: 1rem;
  background: #f8fafc;
  border-radius: 12px;
}

.location-icon {
  color: #667eea;
  font-size: 1.2rem;
}

.location-details {
  display: flex;
  flex-direction: column;
}

.location-details strong {
  color: #2d3748;
}

.location-details span {
  color: #718096;
  font-size: 0.9rem;
}

.map-container {
  border-radius: 12px;
  overflow: hidden;
  position: relative;
}

.map-link {
  display: flex;
  align-items: center;
  gap: 0.5rem;
  color: #667eea;
  text-decoration: none;
  font-weight: 600;
  font-size: 0.9rem;
  align-self: flex-start;
  transition: color 0.3s ease;
}

.map-link:hover {
  color: #5a67d8;
}

/* Formulaire */
.suggestion-form {
  position: sticky;
  top: 2rem;
}

.form-header {
  margin-bottom: 2rem;
}

.form-badge {
  display: inline-block;
  background: linear-gradient(135deg, #667eea, #764ba2);
  color: white;
  padding: 0.5rem 1rem;
  border-radius: 6px;
  font-size: 0.8rem;
  font-weight: 600;
  margin-bottom: 1rem;
}

.contact-form {
  display: flex;
  flex-direction: column;
  gap: 1.5rem;
}

.form-row {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 1.5rem;
}

.form-group {
  display: flex;
  flex-direction: column;
}

.form-label {
  font-weight: 600;
  color: #2d3748;
  margin-bottom: 0.5rem;
  display: flex;
  align-items: center;
  gap: 0.25rem;
}

.required-indicator {
  color: #e53e3e;
}

.input-container {
  position: relative;
  display: flex;
  align-items: center;
}

.input-icon {
  position: absolute;
  left: 1rem;
  color: #a0aec0;
  z-index: 1;
}

.textarea-icon {
  align-self: flex-start;
  margin-top: 1rem;
}

.form-input,
.form-select,
.form-textarea {
  padding: 0.75rem 1rem 0.75rem 3rem;
  border: 2px solid #e2e8f0;
  border-radius: 10px;
  font-size: 1rem;
  transition: all 0.3s ease;
  background: white;
  width: 100%;
  font-family: inherit;
}

.form-textarea {
  padding-left: 3rem;
  min-height: 140px;
  resize: vertical;
}

.form-select {
  appearance: none;
  cursor: pointer;
}

.select-arrow {
  position: absolute;
  right: 1rem;
  color: #a0aec0;
  pointer-events: none;
}

.form-input:focus,
.form-select:focus,
.form-textarea:focus {
  outline: none;
  border-color: #667eea;
  box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
  background: white;
}

.character-count {
  text-align: right;
  color: #a0aec0;
  font-size: 0.8rem;
  margin-top: 0.5rem;
}

.count {
  color: #4a5568;
  font-weight: 600;
}

.form-footer {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-top: 1rem;
}

.privacy-notice {
  display: flex;
  align-items: center;
  gap: 0.5rem;
  color: #718096;
  font-size: 0.85rem;
  flex: 1;
}

.submit-button {
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 0.75rem;
  background: linear-gradient(135deg, #667eea, #764ba2);
  color: white;
  border: none;
  padding: 1rem 2.5rem;
  border-radius: 10px;
  font-size: 1rem;
  font-weight: 600;
  cursor: pointer;
  transition: all 0.3s ease;
  min-width: 200px;
}

.submit-button:hover:not(:disabled) {
  transform: translateY(-2px);
  box-shadow: 0 12px 30px rgba(102, 126, 234, 0.4);
}

.submit-button:disabled {
  opacity: 0.7;
  cursor: not-allowed;
  transform: none;
}

.button-icon.spinning {
  animation: spin 1s linear infinite;
}

@keyframes spin {
  from { transform: rotate(0deg); }
  to { transform: rotate(360deg); }
}

/* Message de succès */
.success-message {
  background: linear-gradient(135deg, #f0fff4, #e6fffa);
  border: 1px solid #9ae6b4;
  border-radius: 16px;
  padding: 2rem;
  margin-top: 2rem;
}

.success-header {
  display: flex;
  align-items: center;
  gap: 1rem;
  margin-bottom: 1rem;
}

.success-icon {
  color: #38a169;
  font-size: 2rem;
}

.success-header strong {
  color: #2d3748;
  font-size: 1.2rem;
}

.success-message p {
  color: #4a5568;
  line-height: 1.6;
  margin-bottom: 1.5rem;
}

.success-actions {
  display: flex;
  gap: 1rem;
  justify-content: flex-end;
}

.success-action-btn {
  padding: 0.75rem 1.5rem;
  border: 1px solid #e2e8f0;
  border-radius: 8px;
  background: white;
  color: #4a5568;
  cursor: pointer;
  transition: all 0.3s ease;
  font-weight: 500;
}

.success-action-btn.primary {
  background: #667eea;
  color: white;
  border-color: #667eea;
}

.success-action-btn:hover {
  transform: translateY(-1px);
}

/* Section FAQ */
.faq-section {
  margin-top: 4rem;
}

.faq-header {
  text-align: center;
  margin-bottom: 3rem;
}

.faq-header h2 {
  font-size: 2.5rem;
  font-weight: 700;
  color: #1a202c;
  margin-bottom: 1rem;
}

.faq-header p {
  color: #718096;
  font-size: 1.1rem;
}

.faq-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
  gap: 2rem;
}

.faq-item {
  display: flex;
  align-items: flex-start;
  gap: 1rem;
  padding: 2rem;
  background: white;
  border-radius: 16px;
  box-shadow: 0 4px 20px rgba(0, 0, 0, 0.06);
  border: 1px solid #f1f5f9;
  transition: all 0.3s ease;
}

.faq-item:hover {
  transform: translateY(-5px);
  box-shadow: 0 12px 40px rgba(0, 0, 0, 0.12);
}

.faq-icon {
  color: #667eea;
  font-size: 1.5rem;
  margin-top: 0.25rem;
  flex-shrink: 0;
}

.faq-content h3 {
  color: #2d3748;
  font-weight: 600;
  margin-bottom: 0.5rem;
}

.faq-content p {
  color: #718096;
  line-height: 1.5;
  margin: 0;
}

/* Animations */
.slide-up-enter-active,
.slide-up-leave-active {
  transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
}

.slide-up-enter-from {
  opacity: 0;
  transform: translateY(30px);
}

.slide-up-leave-to {
  opacity: 0;
  transform: translateY(-30px);
}

/* Responsive */
@media (max-width: 1200px) {
  .contact-grid {
    grid-template-columns: 1fr;
    gap: 2rem;
  }

  .suggestion-form {
    position: static;
  }
}

@media (max-width: 1024px) {
  .header {
    padding: 4rem 0 3rem;
  }

  .header-title {
    font-size: 2.5rem;
  }

  .header-subtitle {
    font-size: 1.2rem;
  }

  .header-stats {
    gap: 2rem;
  }

  .urgent-banner {
    padding: 1.25rem 1.5rem;
    gap: 1.5rem;
  }

  .contact-grid {
    gap: 2.5rem;
  }

  .contact-card {
    padding: 2rem;
  }

  .faq-grid {
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
  }
}

@media (max-width: 768px) {
  .header-title {
    font-size: 2.25rem;
  }

  .header-subtitle {
    font-size: 1.1rem;
  }

  .header-stats {
    flex-direction: column;
    gap: 1.5rem;
    align-items: center;
  }

  .urgent-banner {
    flex-direction: column;
    text-align: center;
    gap: 1rem;
  }

  .contact-actions {
    flex-direction: column;
  }

  .availability-grid {
    grid-template-columns: 1fr;
  }

  .email-cards {
    grid-template-columns: 1fr;
  }

  .form-row {
    grid-template-columns: 1fr;
  }

  .faq-grid {
    grid-template-columns: 1fr;
  }
}

@media (max-width: 600px) {
  .header-title {
    font-size: 2rem;
  }

  .header-subtitle {
    font-size: 1rem;
  }

  .contact-card {
    padding: 1.5rem;
  }
}
</style>