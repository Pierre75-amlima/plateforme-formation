<template>
  <footer class="main-footer">
    <div class="footer-container">
      <!-- Colonne À propos -->
      <div class="footer-col">
        <h4>À propos d'Agrivision</h4>
        <p>Agrivision Holding Executive Academy est la plateforme de référence pour les formations professionnelles dans le domaine agricole.</p>
        <div class="social-links">
          <a href="https://www.facebook.com/AgrivisionHolding/" aria-label="Facebook"><FontAwesomeIcon :icon="faFacebook" /></a>
          <a href="https://wa.me/+22951070320" aria-label="WhatsApp"><font-awesome-icon :icon="faWhatsapp" /></a>
          <a href="#" aria-label="LinkedIn"><i class="fab fa-linkedin-in"></i></a>
          <a href="#" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
        </div>
      </div>

      <!-- Colonne Liens rapides -->
      <div class="footer-col">
        <h4>Liens rapides</h4>
        <ul class="footer-links">
          <li><a href="/home">Accueil</a></li>
          <li><a href="/formation">Formations</a></li>
          <li><a href="/live">Live</a></li>
          <li><a href="/userhistory">Historique</a></li>
          <li><a href="#">Entreprise</a></li>
          
        </ul>
      </div>

      <!-- Colonne Support -->
      <div class="footer-col">
        <h4>Support</h4>
        <ul class="footer-links">
          <li><a to="/faq">FAQ</a></li>
          <li><a to="/aide">Centre d'aide</a></li>
          <li><a to="/conditions">Conditions</a></li>
          <li><a to="/confidentialite">Confidentialité</a></li>
          <li><a href="/contactus">Contact</a></li>
        </ul>
      </div>

      <!-- Colonne Newsletter -->
      <div class="footer-col">
        <h4>Newsletter</h4>
        <p>Abonnez-vous pour recevoir nos dernières actualités et offres.</p>
        <form class="newsletter-form" @submit.prevent="subscribeNewsletter">
          <input 
            type="email" 
            v-model="email" 
            placeholder="Votre email" 
            required
          >
          <button type="submit">S'abonner</button>
        </form>
      </div>
    </div>

    <!-- Footer bottom -->
    <div class="footer-bottom">
      <div class="copyright">
        &copy; {{ new Date().getFullYear() }} Agrivision Holding. Tous droits réservés.
      </div>
      <ul class="footer-nav">
        <li><a to="/mentions-legales">Mentions légales</a></li>
        <li><a to="/cgu">CGU</a></li>
        <li><a to="/cookies">Cookies</a></li>
      </ul>
    </div>
  </footer>
</template>

<script>
import { FontAwesomeIcon } from '@fortawesome/vue-fontawesome'
import { faWhatsapp } from '@fortawesome/free-brands-svg-icons';
import { faFacebook } from '@fortawesome/free-brands-svg-icons';


export default {
  name: 'Footer',
  components:{
    FontAwesomeIcon
    },
  data() {
    return {
      email: '',
      faWhatsapp,
      faFacebook,
    }
  },
  methods: {
    subscribeNewsletter() {
      // Ici vous pourriez ajouter la logique pour envoyer l'email à votre backend
      console.log('Email submitted:', this.email);
      alert('Merci pour votre inscription à notre newsletter!');
      this.email = '';
    }
  }
}
</script>

<style scoped>
.main-footer {
  background-color: #2c3e50;
  color: #ecf0f1;
  padding: 1.5rem 0; /* Réduit le padding en haut */
  font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
  margin-top: 0; /* Supprime toute marge en haut */
}

.footer-container {
  max-width: 1200px;
  margin: 0 auto;
  padding: 0; /* Supprime le padding horizontal */
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
  gap: 2rem;
}

.footer-bottom {
  background: rgba(0, 0, 0, 0.2);
  padding: 1rem 0; /* Réduit le padding */
  margin-top: 1rem; /* Réduit la marge en haut */
}

.footer-col h4 {
  color: #f8f9fa;
  margin-bottom: 1.5rem;
  font-size: 1.2rem;
  position: relative;
  padding-bottom: 0.5rem;
}

.footer-col h4::after {
  content: '';
  position: absolute;
  left: 0;
  bottom: 0;
  width: 50px;
  height: 2px;
  background: #125a28;
}

.footer-col p {
  margin-bottom: 1rem;
  line-height: 1.6;
}

.social-links {
  display: flex;
  gap: 1rem;
  margin-top: 1.5rem;
}

.social-links a {
  display: flex;
  align-items: center;
  justify-content: center;
  width: 44px;
  height: 44px;
  background: rgba(255, 255, 255, 0.1);
  border-radius: 50%;
  color: #ecf0f1;
  font-size: 20px; /* taille des icônes */
  transition: all 0.3s ease;
  transition: all 0.3s ease;
}

.social-links a:hover {
  background: #125a28;
  transform: scale(1.1);
}

.footer-links {
  list-style: none;
  padding: 0;
}

.footer-links li {
  margin-bottom: 0.8rem;
}

.footer-links a {
  color: #fff;
  text-decoration: none;
}



.newsletter-form {
  display: flex;
  flex-direction: column;
  gap: 0.5rem;
}

.newsletter-form input {
  padding: 0.75rem;
  border: none;
  border-radius: 4px;
  background: rgba(255, 255, 255, 0.1);
  color: white;
}

.newsletter-form input::placeholder {
  color: #bdc3c7;
}

.newsletter-form button {
  padding: 0.75rem;
  background: #125a28;
  color: white;
  border: none;
  border-radius: 4px;
  cursor: pointer;
  transition: background 0.3s ease;
}

.newsletter-form button:hover {
  background: #0e4920;
}

.footer-bottom {
  background: rgba(0, 0, 0, 0.2);
  padding: 1.5rem 0;
  margin-top: 2rem;
}

.footer-bottom .footer-container {
  display: flex;
  flex-direction: column;
  align-items: center;
  text-align: center;
  gap: 1rem;
}

.copyright {
  color: #bdc3c7;
  font-size: 0.9rem;
}

.footer-nav {
  display: flex;
  gap: 1.5rem;
  list-style: none;
  padding: 0;
  margin: 0;
}

.footer-nav a {
  color: #bdc3c7;
  font-size: 0.9rem;
  text-decoration: none;
  transition: color 0.3s ease;
}

.footer-nav a:hover {
  color: #125a28;
}

/* Responsive */
@media (max-width: 768px) {
  .footer-container {
    grid-template-columns: 1fr;
    gap: 1.5rem;
  }
  
  .footer-col {
    text-align: center;
  }
  
  .footer-col h4::after {
    left: 50%;
    transform: translateX(-50%);
  }
  
  .social-links {
    justify-content: center;
  }
  
  .footer-bottom .footer-container {
    flex-direction: column;
  }
  
  .footer-nav {
    flex-wrap: wrap;
    justify-content: center;
  }
}
</style>