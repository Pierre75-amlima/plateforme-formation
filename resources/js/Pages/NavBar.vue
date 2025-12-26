<template>
  <div>
    <header>
      <nav class="navbare">
        <div class="logos">
          <img :src="logos" alt="AgriLearn Logo">
        </div>
        
        <!-- Menu Hamburger -->
        <div class="menu-icon" @click="toggleMenu">
          <font-awesome-icon :icon="faBars" />
        </div>
        
        <ul class="nav-links" :class="{ 'open': isMenuOpen }">
          <li>
            <a href="/home">Accueil</a>
          </li>
          <li>
            <a href="#" @click.prevent="handleProtectedLink('/formation')">Formations</a>
          </li>
          <li>
            <a href="#" @click.prevent="handleProtectedLink('/live')">Live</a>
          </li>
          <li>
            <a href="#" @click.prevent="handleProtectedLink('/historique')">Historique</a>
          </li>
          <li>
            <a href="#" @click.prevent="handleProtectedLink('/notifications')">Notifications</a>
          </li>
<li><a href="/entreprise">Entreprise</a></li>
          <li><a href="/contactus">Contact</a></li>
          
          <!-- Ajout des boutons dans le menu mobile -->
          <li class="mobile-auth-buttons" v-if="isMobileView">
            <template v-if="!isAuthenticated">
              <a href="/login" class="btn btn-login">Connexion</a>
              <a href="/choixprofile" class="btn btn-signup">Inscription</a>
            </template>
            <template v-else>
              <div v-if="hasInscriptions" class="mobile-dashboard-btn">
                <a href="/dashboard-apprenant" class="btn btn-dashboard">Mon Dashboard</a>
              </div>
              <a href="#" @click.prevent="handleLogout" class="btn btn-signup">Déconnexion</a>
            </template>
          </li>
        </ul>
        
        <div class="auth-buttons" v-if="!isMobileView">
          <template v-if="!isAuthenticated">
            <button class="btn btn-login"><a href="/login">Connexion</a></button>
            <button class="btn btn-signup"><a href="/choixprofile">Inscription</a></button>
          </template>
          <template v-else>
            <div v-if="hasInscriptions" class="dashboard-btn-container">
              <button class="btn btn-dashboard"><a href="/dashboard-apprenant">Dashboard</a></button>
            </div>
            <div class="logout-container" @click="handleLogout">
              <button class="btn btn-signup">Déconnexion</button>
            </div>
          </template>
        </div>
      </nav>
    </header>
  </div> 
</template>
<script>
import logos from '../../images/logos.jpg';
import { FontAwesomeIcon } from '@fortawesome/vue-fontawesome';
import { faBars, faSignOutAlt } from '@fortawesome/free-solid-svg-icons';
import axios from 'axios';

export default {
  name: 'NavBar',
  components: {
    FontAwesomeIcon
  },
  data() {
    return {
      logos,
      faBars,
      faSignOutAlt,
      isAuthenticated: !!localStorage.getItem('apprenant_connected'),
      isMenuOpen: false,
      isMobileView: false,
      hasInscriptions: false
    };
  },
  methods: {
    handleProtectedLink(url) {
      if (!localStorage.getItem('apprenant_connected')) {
        localStorage.setItem('after_login_redirect', url);
        window.location.href = '/login';
      } else {
        window.location.href = url;
      }
    },
    handleLogout() {
      axios.post('/api/logout')
        .then(response => {
          localStorage.removeItem('apprenant_connected');
          this.isAuthenticated = false;
          this.hasInscriptions = false;
          window.location.href = response.data.redirect_url;
        })
        .catch(error => {
          console.error('Erreur lors de la déconnexion:', error);
          // Fallback: clear localStorage anyway
          localStorage.removeItem('apprenant_connected');
          this.isAuthenticated = false;
          this.hasInscriptions = false;
          window.location.href = '/home';
        });
    },
    toggleMenu() {
      this.isMenuOpen = !this.isMenuOpen;
    },
    checkScreenSize() {
      this.isMobileView = window.innerWidth <= 768;
    },
    checkInscriptions() {
      if (this.isAuthenticated) {
        axios.get('/api/apprenant/inscriptions')
          .then(response => {
            this.hasInscriptions = response.data.inscriptions && response.data.inscriptions.length > 0;
          })
          .catch(error => {
            console.error('Erreur lors de la vérification des inscriptions:', error);
            this.hasInscriptions = false;
          });
      } else {
        this.hasInscriptions = false;
      }
    }
  },
  mounted() {
    this.isAuthenticated = !!localStorage.getItem('apprenant_connected');
    this.checkScreenSize();
    this.checkInscriptions();
    window.addEventListener('storage', () => {
      this.isAuthenticated = !!localStorage.getItem('apprenant_connected');
      this.checkInscriptions();
    });
    window.addEventListener('resize', this.checkScreenSize);
  },
  beforeDestroy() {
    window.removeEventListener('resize', this.checkScreenSize);
  }
};
</script>
<style scoped >
.navbare {
    color: #333;
    padding: 1rem 2rem;
    display: flex;
    justify-content: space-between;
    align-items: center;
    position: relative;
}

.logos {
    display: flex;
    align-items: center;
}

.logos img { 
    max-height: 60px;
    margin-right: 1rem;
}

.nav-links {
    list-style: none;
    display: flex;
    margin: 0;
    padding: 0;
}

.nav-links li {
    margin-left: 1.5rem;
    margin-right: 1.5rem;
}

.nav-links li a {
    color: #333;
    text-decoration: none;
    transition: color 0.3s;
    font-size: 1.2rem;
    font-weight: 450;
}

.auth-buttons {
    display: flex;
    align-items: center;
}

.btn {
    padding: 0.7rem 1.2rem;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    font-weight: bold;
    text-decoration: none;
    text-align: center;
    transition: all 0.3s;
}
  
.btn-login {
    background-color: #ddd;
    color: #333;
    margin-right: 0.5rem;
}

.btn-login:hover {
    background-color: #103F69;
    color: #FFFFFF;
}

.btn-signup {
    background-color: #103F69; 
    color: white;
}

.btn-signup:hover {
    background-color: #0d2e4d;
}

.btn-dashboard {
    background-color: #28a745;
    color: white;
    margin-right: 0.5rem;
}

.btn-dashboard:hover {
    background-color: #218838;
    color: white;
}

.btn-dashboard a {
    color: white;
    text-decoration: none;
}

.btn-dashboard a:hover {
    color: white;
    text-decoration: none;
}



.logout-container {
    position: relative;
    margin-left: 1rem;
    cursor: pointer;
    color: #333;
    transition: color 0.3s;
}

.logout-container:hover {
    color: #103F69;
}

.logout-tooltip {
    visibility: hidden;
    width: 100px;
    background-color: #333;
    color: #fff;
    text-align: center;
    border-radius: 5px;
    padding: 5px;
    position: absolute;
    z-index: 1;
    bottom: -30px; 
    left: 50%;
    margin-left: -50px;
    opacity: 0;
    transition: opacity 0.3s;
}

.logout-container:hover .logout-tooltip {
    visibility: visible;
    opacity: 1;
}

.menu-icon {
  display: none;
  font-size: 1.5rem;
  cursor: pointer;
  color: #333;
}
.mobile-auth-buttons {
  display: none;
  flex-direction: column;
  padding: 1rem 2rem;
  gap: 0.5rem;
}

.mobile-auth-buttons .btn {
  width: 100%;
  text-align: center;
  padding: 0.75rem;
}
.mobile-auth-buttons .btn-login {
  background-color: #ddd;
  color: #333;
}

.mobile-auth-buttons .btn-login:hover {
  background-color: #103F69;
  color: #FFFFFF;
}

.mobile-auth-buttons .btn-signup {
  background-color: #103F69; 
  color: white;
}

.mobile-auth-buttons .btn-signup:hover {
  background-color: #0d2e4d;
}

.mobile-dashboard-btn {
  margin-bottom: 0.5rem;
}

.mobile-dashboard-btn .btn-dashboard {
  width: 100%;
  background-color: #28a745;
  color: white;
}

.mobile-dashboard-btn .btn-dashboard:hover {
  background-color: #218838;
  color: white;
}





/* Styles pour les tablettes */
@media (max-width: 1024px) {
  .navbare {
    padding: 1rem 1.5rem;
  }

  .logos img {
    max-height: 50px;
  }

  .nav-links {
    gap: 1rem;
  }

  .nav-links li {
    margin-left: 1rem;
    margin-right: 1rem;
  }

  .nav-links li a {
    font-size: 1.1rem;
  }

  .auth-buttons {
    gap: 0.75rem;
  }

  .btn {
    padding: 0.6rem 1rem;
    font-size: 0.9rem;
  }
}

@media (max-width: 768px) {
  .auth-buttons {
    display: none;
  }

  .mobile-auth-buttons {
    display: flex;
  }

  .nav-links li.mobile-auth-buttons {
    border-top: 1px solid #ddd;
    margin-top: 0.5rem;
    padding-top: 1rem;
  }
}
/* Styles pour les écrans plus petits (tablettes, téléphones) */
@media (max-width: 768px) {
    .menu-icon {
        display: block;
        margin-left: auto;
        z-index: 100;
    }
    
    .nav-links {
        display: none;
        flex-direction: column;
        position: absolute;
        top: 100%;
        left: 0;
        right: 0;
        background-color: #ffffff;
        width: 100%;
        box-shadow: 0 8px 16px rgba(0,0,0,0.1);
        z-index: 99;
        padding: 1rem 0;
    }
    .nav-links :hover {
      background-color: grey;
      
    }
    
    .nav-links.open {
        display: flex;
    }

    .nav-links li {
        margin: 0;
        padding: 0.75rem 2rem;
        text-align: left;
        border-bottom: 1px solid #ddd;
    }

    .nav-links li:last-child {
        border-bottom: none;
    }

    .auth-buttons {
        display: none;
    }
}

/* Styles spécifiques pour les écrans très petits (téléphones) */
@media (max-width: 480px) {
    .navbare {
        padding: 1rem;
    }
    
    .logos img {
        max-height: 40px;
        margin-right: 0.5rem;
    }
    
    .menu-icon {
        font-size: 1.2rem;
    }
    
    .nav-links li {
        padding: 0.5rem 1rem;
    }
    
    .logout-tooltip {
        bottom: -40px;
    }
}
</style>
