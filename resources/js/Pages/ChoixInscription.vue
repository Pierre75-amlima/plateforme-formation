<template>
    <div>
        <NavBar/>
        <div class="container">
            <header>
                <h1>Choisissez votre profil</h1>
                <p >Sélectionnez le type de compte que vous souhaitez créer</p>
            </header>
            <br>
            <div class="cards-container">
                <!-- Carte Étudiant -->
                <div class="profile-card student-card">
                    <div class="card-content">
                        <div class="card-icon">
                            <font-awesome-icon :icon="faUserGraduate" />
                        </div>
                        <h2>Étudiants</h2>
                        <p class="card-text">
                            Accédez à tous nos cours, suivez votre progression et obtenez des certifications.
                        </p>
                        <div class="card-actions">
                            <a href="/signup" class="action-btn primary-btn">Démarrer mon inscription</a>

                        </div>
                    </div>
                </div>
                
                <!-- Carte Employeur -->
                <div class="profile-card employer-card">
                    <div class="card-content">
                        <div class="card-icon">
                            <font-awesome-icon :icon="faBuilding" />
                        </div>
                        <h2>Formateurs</h2>
                        <p class="card-text">
                            Créez et partagez vos cours, gérez vos élèves et monétisez votre expertise.
                        </p>
                        <div class="card-actions">
                            <a href="/formulaire" class="action-btn primary-btn">Explorer l'espace employeur</a>
                            
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="login-prompt">
                <p>Vous avez déjà un compte ? <a href="/login">Connectez-vous</a></p>
            </div>
        </div>
        <Footer/>
    </div>
</template>

<script>
import NavBar from '/resources/js/Pages/NavBar.vue';
import Footer from '/resources/js/Pages/Footer.vue';
import { FontAwesomeIcon } from '@fortawesome/vue-fontawesome'
import { faUserGraduate, faBuilding } from '@fortawesome/free-solid-svg-icons'

export default {
    name: "ChoixInscription",
    components: {
        NavBar,
        Footer,
        FontAwesomeIcon
    },
    data() {
        return {
            faUserGraduate,
            faBuilding
        }
    }
}
</script>

<style scoped>
@import '../Styles/Allcolors.css';

.container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 2rem;
    background: var(--white);
}

header {
    text-align: center;
    font-size: 1.5rem;
    margin-bottom: 1rem;
    font-weight: 700;
   
}

.cards-container {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
    gap: 2rem;
    margin: 0 auto;
    max-width: 900px;
}

.profile-card {
    border-radius: 12px;
    padding: 2.5rem;
    box-shadow: 0 8px 24px rgba(0, 0, 0, 0.1);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    display: flex;
    flex-direction: column;
}

.student-card {
    background: var(--beige-color);
    border: 2px solid var(--secondary-color);
}

.employer-card {
    background: var(--light-blue-gray);
    border: 2px solid var(--primary-color);
}

.profile-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 12px 28px rgba(0, 0, 0, 0.15);
}

.card-content {
    display: flex;
    flex-direction: column;
    height: 100%;
}

.card-icon {
    font-size: 3rem;
    color: var(--black);
    margin-bottom: 1.5rem;
}

.profile-card h2 {
    font-size: 1.8rem;
    margin-bottom: 1.5rem;
    color: var(--dark-color);
}

.card-text {
    font-size: 1.1rem;
    line-height: 1.6;
    margin-bottom: 2rem;
    color: var(--gray-color);
    flex-grow: 1;
}

.card-actions {
    display: flex;
    flex-direction: column;
    gap: 1rem;
}

.action-btn {
    padding: 0.8rem 1.5rem;
    border-radius: 6px;
    font-weight: 600;
    text-align: center;
    text-decoration: none;
    transition: all 0.3s ease;
}

.primary-btn {
    background-color: var(--primary-color);
    color: white;
    border: 2px solid var(--primary-color);
}

.primary-btn:hover {
    background-color: var(--secondary-color);
    border-color: var(--secondary-color);
}

.secondary-btn {
    background-color: transparent;
    color: var(--primary-color);
    border: 2px solid var(--primary-color);
}

.secondary-btn:hover {
    background-color: var(--primary-color);
    color: white;
}

.login-prompt {
    text-align: center;
    margin-top: 3rem;
    font-size: 1.1rem;
}

.login-prompt a {
    color: var(--primary-color);
    font-weight: 600;
    text-decoration: none;
}

.login-prompt a:hover {
    text-decoration: underline;
}

/* Responsive */
@media (max-width: 900px) {
    .cards-container {
        grid-template-columns: 1fr;
        max-width: 500px;
    }
}

@media (max-width: 600px) {
    .container {
        padding: 1rem;
    }
    
    .profile-card {
        padding: 1.5rem;
    }
    
    .header h1 {
        font-size: 2rem;
    }
}
</style>