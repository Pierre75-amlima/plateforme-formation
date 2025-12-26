<template>
    <Navbar />
    <!-- Course Header -->
    <section class="course-header" v-if="cour">
        <div class="course-header-container">
            <div class="course-title">
                <h1>{{ cour.titre }}</h1>
                <div class="course-meta">
                    <span><i class="fas fa-star"></i> 4.8 (24 avis)</span>
                    <span><i class="fas fa-users"></i> 125 étudiants</span>
                    <span><i class="fas fa-clock"></i> 8 heures</span>
                    <span><i class="fas fa-signal"></i> Débutant</span>
                </div>
                <div class="course-instructor">
                    <img :src="cour.user?.photo_url || '/images/default-avatar.jpeg'" alt="Formateur">
                    <div class="instructor-info">
                        <h4>{{ cour.user ? cour.user.nom + ' ' + cour.user.prenom : 'Auteur inconnu' }}</h4>
                        <p>{{ cour.user?.domaine_formation || '' }}</p>
                    </div>
                </div>
                <div class="course-description">
                    <p>{{ cour.description }}</p>
                </div>



                <!-- Les modules sont affichés seulement pour les inscrits -->
                <div class="course-modules" v-if="isInscrit">
                    <h3>Contenu de votre formation</h3>
                    <div class="modules-list">
                        <div
                            v-for="module in modules"
                            :key="module.id"
                            class="module-item"
                        >
                            <div class="module-header">
                                <h4>Chapitre {{ module.ordre }} : {{ module.titre }}</h4>
                                <span class="lessons-count">{{ module.lecons_count }} leçons</span>
                            </div>
                            <div class="module-lessons">
                                <div
                                    v-for="lecon in module.lecons.slice(0, 3)"
                                    :key="lecon.id"
                                    class="lesson-preview"
                                >
                                    <i :class="lecon.contenu === 'video' ? 'fas fa-play-circle' : 'fas fa-file-alt'"></i>
                                    <span>{{ lecon.titre }}</span>
                                    <small>{{ lecon.duree }}</small>
                                </div>
                                <a
                                    :href="`/course/${cour.id}/module/${module.id}/lessons`"
                                    class="view-all-lessons"
                                    v-if="module.lecons_count > 3"
                                >
                                    Voir toutes les leçons ({{ module.lecons_count }})
                                </a>
                            </div>
                            <a
                                :href="`/course/${cour.id}/module/${module.id}/lessons`"
                                class="module-btn"
                            >
                                Accéder au chapitre
                            </a>
                        </div>
                    </div>
                </div>
                <!-- Section Quiz -->
                <div class="course-quiz-section" v-if="isInscrit && quizzes.length > 0">
                    <h3>Évaluations et Quiz</h3>
                    <div class="quiz-list">
                        <div
                            v-for="quiz in quizzes"
                            :key="quiz.id"
                            class="quiz-item"
                        >
                            <div class="quiz-header">
                                <h4>{{ quiz.question }}</h4>
                                <div class="quiz-meta">
                                    <span><i class="fas fa-clock"></i> {{ quiz.time_limit || 30 }} min</span>
                                    <span><i class="fas fa-trophy"></i> {{ quiz.passing_score || 70 }}% requis</span>
                                    <span v-if="quiz.max_attempts"><i class="fas fa-redo"></i> {{ quiz.max_attempts }} tentatives max</span>
                                </div>
                            </div>
                            <div class="quiz-status" v-if="quiz.user_attempts > 0">
                                <p>Dernière tentative: {{ quiz.last_result ? Math.round(quiz.last_result.score) : 0 }}%</p>
                                <p>Tentatives: {{ quiz.user_attempts }}/{{ quiz.max_attempts || '∞' }}</p>
                            </div>
                            <button
                                v-if="quiz.can_take"
                                @click="startQuiz(quiz.id)"
                                class="quiz-btn btn-start"
                            >
                                <i class="fas fa-play"></i> Commencer le Quiz
                            </button>
                            <div v-else class="quiz-disabled">
                                <i class="fas fa-lock"></i>
                                <span>{{ quiz.user_attempts >= (quiz.max_attempts || 999) ? 'Tentatives épuisées' : 'Quiz non disponible' }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="course-sidebar">
                <div class="course-preview">
                    <img :src="cour.image ? '/storage/' + cour.image : '/images/default.jpg'" alt="Prévisualisation de la formation">
                </div>
                <div class="course-price" :class="{ free: cour.is_free }">
                    {{ cour.is_free ? 'Gratuit' : cour.prix + '€' }}
                </div>
                <div class="course-actions" v-if="!isInscrit">
                    <a :href="`/inscription/${cour.id}`" class="course-btn btn-enroll">S'inscrire maintenant</a>
                    <button class="course-btn btn-wishlist"><i class="far fa-heart"></i> Ajouter à ma liste</button>
                </div>
                <div class="course-actions" v-else>
                    <div class="enrolled-message">
                        <i class="fas fa-check-circle"></i>
                        <span>Vous êtes inscrit à cette formation</span>
                    </div>
                    <a :href="`/course/${cour.id}/module/${modules[0]?.id}/lessons`" class="course-btn btn-continue">Accéder aux modules</a>
                </div>
                <div class="course-features">
                    <div class="course-feature">
                        <i class="fas fa-play-circle"></i>
                        <span>8 heures de vidéo à la demande</span>
                    </div>
                    <div class="course-feature">
                        <i class="fas fa-file-alt"></i>
                        <span>12 ressources téléchargeables</span>
                    </div>
                    <div class="course-feature">
                        <i class="fas fa-infinity"></i>
                        <span>Accès à vie</span>
                    </div>
                    <div class="course-feature">
                        <i class="fas fa-mobile-alt"></i>
                        <span>Accessible sur mobile et TV</span>
                    </div>
                    <div class="course-feature">
                        <i class="fas fa-trophy"></i>
                        <span>Certificat de fin de formation</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Course Content -->
    <section class="course-content">
        <div class="course-content-container">
            <div class="content-section">
                <h2>Contenu de la formation</h2>
                <p>Cette formation comprend 5 modules complets avec des vidéos, des exercices pratiques et des quiz pour valider vos acquis. Voici le détail du programme :</p>
                
                <div class="chapter-list">
                    <div class="chapter-item">
                        <div class="chapter-header">
                            <h3>Module 1 : Introduction à l'agriculture biologique</h3>
                            <i class="fas fa-chevron-down"></i>
                        </div>
                        <div class="lesson-list">
                            <div class="lesson-item">
                                <div class="lesson-icon"><i class="fas fa-play-circle"></i></div>
                                <div class="lesson-info">
                                    <h4>1.1 Qu'est-ce que l'agriculture biologique ?</h4>
                                    <div class="lesson-meta">
                                        <span><i class="far fa-clock"></i> 15 min</span>
                                        <span><i class="far fa-eye"></i> 98% ont terminé</span>
                                    </div>
                                </div>
                                <div class="lesson-preview">Prévisualiser</div>
                            </div>
                            <div class="lesson-item">
                                <div class="lesson-icon"><i class="fas fa-play-circle"></i></div>
                                <div class="lesson-info">
                                    <h4>1.2 Histoire et développement</h4>
                                    <div class="lesson-meta">
                                        <span><i class="far fa-clock"></i> 20 min</span>
                                        <span><i class="far fa-eye"></i> 92% ont terminé</span>
                                    </div>
                                </div>
                                <div class="lesson-preview">Prévisualiser</div>
                            </div>
                            <div class="lesson-item">
                                <div class="lesson-icon"><i class="fas fa-file-alt"></i></div>
                                <div class="lesson-info">
                                    <h4>1.3 Fiche pratique : Principes de base</h4>
                                    <div class="lesson-meta">
                                        <span><i class="far fa-file-alt"></i> PDF</span>
                                    </div>
                                </div>
                            </div>
                            <div class="lesson-item">
                                <div class="lesson-icon"><i class="fas fa-question-circle"></i></div>
                                <div class="lesson-info">
                                    <h4>1.4 Quiz d'évaluation</h4>
                                    <div class="lesson-meta">
                                        <span><i class="far fa-clock"></i> 10 questions</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="chapter-item">
                        <div class="chapter-header">
                            <h3>Module 2 : Techniques de culture biologique</h3>
                            <i class="fas fa-chevron-down"></i>
                        </div>
                        <div class="lesson-list">
                            <div class="lesson-item">
                                <div class="lesson-icon"><i class="fas fa-play-circle"></i></div>
                                <div class="lesson-info">
                                    <h4>2.1 Préparation du sol</h4>
                                    <div class="lesson-meta">
                                        <span><i class="far fa-clock"></i> 25 min</span>
                                    </div>
                                </div>
                                <div class="lesson-preview">Prévisualiser</div>
                            </div>
                            <div class="lesson-item">
                                <div class="lesson-icon"><i class="fas fa-play-circle"></i></div>
                                <div class="lesson-info">
                                    <h4>2.2 Gestion des nutriments</h4>
                                    <div class="lesson-meta">
                                        <span><i class="far fa-clock"></i> 30 min</span>
                                    </div>
                                </div>
                                <div class="lesson-preview">Prévisualiser</div>
                            </div>
                            <div class="lesson-item">
                                <div class="lesson-icon"><i class="fas fa-video"></i></div>
                                <div class="lesson-info">
                                    <h4>2.3 Démonstration pratique</h4>
                                    <div class="lesson-meta">
                                        <span><i class="far fa-clock"></i> 45 min</span>
                                    </div>
                                </div>
                                <div class="lesson-preview">Prévisualiser</div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="chapter-item">
                        <div class="chapter-header">
                            <h3>Module 3 : Gestion des ravageurs et maladies</h3>
                            <i class="fas fa-chevron-down"></i>
                        </div>
                        <div class="lesson-list">
                            <!-- Le contenu serait similaire aux modules précédents -->
                        </div>
                    </div>
                    
                    <div class="chapter-item">
                        <div class="chapter-header">
                            <h3>Module 4 : Certification et commercialisation</h3>
                            <i class="fas fa-chevron-down"></i>
                        </div>
                        <div class="lesson-list">
                            <!-- Le contenu serait similaire aux modules précédents -->
                        </div>
                    </div>
                    
                    <div class="chapter-item">
                        <div class="chapter-header">
                            <h3>Module 5 : Étude de cas et conclusion</h3>
                            <i class="fas fa-chevron-down"></i>
                        </div>
                        <div class="lesson-list">
                            <!-- Le contenu serait similaire aux modules précédents -->
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="content-section">
                <h2>Prérequis</h2>
                <p>Cette formation est accessible à tous, sans prérequis particuliers. Cependant, les éléments suivants vous seront utiles :</p>
                <ul class="requirements-list">
                    <li>Un intérêt pour l'agriculture et le développement durable</li>
                    <li>Un accès à internet pour suivre les cours en ligne</li>
                    <li>Un ordinateur ou une tablette pour consulter les ressources</li>
                </ul>
            </div>
            
            <div class="content-section">
                <h2>Public cible</h2>
                <p>Cette formation s'adresse à :</p>
                <ul class="requirements-list">
                    <li>Les agriculteurs souhaitant se convertir au bio</li>
                    <li>Les étudiants en agronomie</li>
                    <li>Les porteurs de projets agricoles</li>
                    <li>Les jardiniers amateurs</li>
                    <li>Toute personne intéressée par l'agriculture durable</li>
                </ul>
            </div>
        </div>
    </section>

    <!-- Course Content -->
    <section class="course-content">
        <div class="course-content-container">
            <div class="content-section">
                <h2>Contenu de la formation</h2>
                <p>Cette formation comprend {{ modules.length }} module(s) complets avec des vidéos, des exercices pratiques et des quiz pour valider vos acquis.</p>

                <div class="chapter-list">
                    <div
                        v-for="module in modules"
                        :key="module.id"
                        class="chapter-item"
                    >
                        <div class="chapter-header">
                            <h3>Chapitre {{ module.ordre }} : {{ module.titre }}</h3>
                            <span class="lessons-count">{{ module.lecons_count }} leçons</span>
                        </div>
                        <div class="lesson-list">
                            <div
                                v-for="lecon in module.lecons.slice(0, 5)"
                                :key="lecon.id"
                                class="lesson-item"
                            >
                                <div class="lesson-icon">
                                    <i :class="lecon.contenu === 'video' ? 'fas fa-play-circle' : 'fas fa-file-alt'"></i>
                                </div>
                                <div class="lesson-info">
                                    <h4>{{ lecon.titre }}</h4>
                                    <div class="lesson-meta">
                                        <span v-if="lecon.duree"><i class="far fa-clock"></i> {{ lecon.duree }}</span>
                                        <span><i class="far fa-eye"></i> {{ lecon.contenu === 'video' ? 'Vidéo' : 'Document' }}</span>
                                    </div>
                                </div>
                                <div v-if="isInscrit" class="lesson-preview">
                                    <a :href="lecon.contenu === 'video' ? `/lecon/video/${lecon.id}` : `/lecon/document/${lecon.id}`" class="preview-link">
                                        Accéder
                                    </a>
                                </div>
                                <div v-else class="lesson-preview">
                                    <span class="preview-locked">
                                        <i class="fas fa-lock"></i> Inscrivez-vous
                                    </span>
                                </div>
                            </div>
                            <div v-if="module.lecons_count > 5" class="view-more-lessons">
                                <span>... et {{ module.lecons_count - 5 }} leçon(s) supplémentaire(s)</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="content-section">
                <h2>Prérequis</h2>
                <p>Cette formation est accessible à tous, sans prérequis particuliers. Cependant, les éléments suivants vous seront utiles :</p>
                <ul class="requirements-list">
                    <li>Un intérêt pour l'agriculture et le développement durable</li>
                    <li>Un accès à internet pour suivre les cours en ligne</li>
                    <li>Un ordinateur ou une tablette pour consulter les ressources</li>
                </ul>
            </div>

            <div class="content-section">
                <h2>Public cible</h2>
                <p>Cette formation s'adresse à :</p>
                <ul class="requirements-list">
                    <li>Les agriculteurs souhaitant se convertir au bio</li>
                    <li>Les étudiants en agronomie</li>
                    <li>Les porteurs de projets agricoles</li>
                    <li>Les jardiniers amateurs</li>
                    <li>Toute personne intéressée par l'agriculture durable</li>
                </ul>
            </div>
        </div>
    </section>

    <!-- Instructor Section -->
    <section class="course-content" style="background-color: #f5f7fa;">
        <div class="course-content-container">
            <div class="content-section">
                <h2>Votre formateur</h2>
                <div class="instructor-section">
                    <div class="instructor-image">
                        <img src="https://via.placeholder.com/200" alt="Dr. Jean Dupont">
                    </div>
                    <div class="instructor-bio">
                        <h3>Dr. Jean Dupont</h3>
                        <p>Expert en agriculture durable avec plus de 10 ans d'expérience sur le terrain et dans la recherche. Diplômé de l'Institut National Agronomique, il a accompagné plus de 200 exploitations dans leur transition vers l'agriculture biologique.</p>
                        <p>Auteur de plusieurs ouvrages de référence sur le sujet, il partage dans cette formation son expertise pratique et théorique.</p>
                        
                        <div class="instructor-stats">
                            <div class="instructor-stat">
                                <h4>4.8/5</h4>
                                <p>Note moyenne</p>
                            </div>
                            <div class="instructor-stat">
                                <h4>1,250+</h4>
                                <p>Étudiants</p>
                            </div>
                            <div class="instructor-stat">
                                <h4>8</h4>
                                <p>Formations</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <Footer />
</template>
  
  <script>
import { computed } from 'vue'
import Navbar from '/resources/js/Pages/NavBar.vue'
import Footer from '/resources/js/Pages/Footer.vue'
import { FontAwesomeIcon } from '@fortawesome/vue-fontawesome'
import { usePage } from '@inertiajs/vue3'
  
  export default {
    name: 'FormationsPage',
    components: {
      Navbar,
      Footer,
      FontAwesomeIcon
    },
  setup() {
    const cour = computed(() => usePage().props.cour)
    const isInscrit = computed(() => usePage().props.isInscrit || false)
    const modules = computed(() => usePage().props.modules || [])
    const quizzes = computed(() => usePage().props.quizzes || [])
    const user = computed(() => usePage().props.user)
    const modulesSorted = computed(() => {
      // Sécurise si cour.value.module est undefined
      return cour.value && cour.value.module
        ? [...cour.value.module].sort((a, b) => a.ordre - b.ordre)
        : []
    })

    const startQuiz = (quizId) => {
      // Logique pour démarrer le quiz
      console.log('Starting quiz:', quizId)
      // Rediriger vers la page du quiz
      window.location.href = `/quiz/${quizId}`
    }

    return { cour, modulesSorted, isInscrit, modules, quizzes, user, startQuiz }
  }
  };
  </script>
<style scoped>
    :root {
            --primary-color: #2c3e50;
            --secondary-color: #3498db;
            --accent-color: #e74c3c;
            --light-color: #ecf0f1;
            --dark-color: #2c3e50;
            --success-color: #27ae60;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background-color: #f5f7fa;
            color: var(--dark-color);
        }
        
        /* Header */
        header {
            background-color: white;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            position: sticky;
            top: 0;
            z-index: 100;
        }
        
        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1rem 5%;
            max-width: 1400px;
            margin: 0 auto;
        }
        
        .logo {
            display: flex;
            align-items: center;
        }
        
        .logo img {
            height: 40px;
            margin-right: 10px;
        }
        
        .logo h1 {
            color: var(--primary-color);
            font-size: 1.5rem;
        }
        
        .nav-links {
            display: flex;
            list-style: none;
        }
        
        .nav-links li {
            margin-left: 2rem;
        }
        
        .nav-links a {
            text-decoration: none;
            color: var(--dark-color);
            font-weight: 500;
            transition: color 0.3s;
        }
        
        .nav-links a:hover {
            color: var(--secondary-color);
        }
        
        .auth-buttons .btn {
            margin-left: 1rem;
            padding: 0.5rem 1.5rem;
            border-radius: 5px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s;
        }
        
        .btn-login {
            background-color: transparent;
            border: 1px solid var(--secondary-color);
            color: var(--secondary-color);
        }
        
        .btn-login:hover {
            background-color: var(--secondary-color);
            color: white;
        }
        
        .btn-signup {
            background-color: var(--secondary-color);
            border: 1px solid var(--secondary-color);
            color: white;
        }
        
        .btn-signup:hover {
            background-color: #2980b9;
            border-color: #2980b9;
        }
        
        /* Course Header */
        .course-header {
            background-color: white;
            padding: 3rem 5%;
        }
        
        .course-header-container {
            max-width: 1400px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 3rem;
        }
        
        .course-title h1 {
            font-size: 2.2rem;
            margin-bottom: 1rem;
            color: var(--primary-color);
        }
        
        .course-meta {
            display: flex;
            align-items: center;
            margin-bottom: 1.5rem;
        }
        
        .course-meta span {
            margin-right: 1.5rem;
            display: flex;
            align-items: center;
            color: #7f8c8d;
            font-size: 0.9rem;
        }
        
        .course-meta i {
            margin-right: 0.5rem;
        }
        
        .course-instructor {
            display: flex;
            align-items: center;
            margin-bottom: 1.5rem;
        }
        
        .course-instructor img {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            margin-right: 1rem;
        }
        
        .instructor-info h4 {
            margin-bottom: 0.25rem;
        }
        
        .instructor-info p {
            color: #7f8c8d;
            font-size: 0.9rem;
        }
        
        .course-description {
            margin-bottom: 2rem;
            line-height: 1.6;
        }
        
        .course-tags {
            display: flex;
            flex-wrap: wrap;
            gap: 0.5rem;
            margin-bottom: 2rem;
        }
        
        .course-tag {
            background-color: var(--light-color);
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-size: 0.8rem;
            color: var(--dark-color);
        }
        
        .course-sidebar {
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            padding: 2rem;
            height: fit-content;
            position: sticky;
            top: 100px;
        }
        
        .course-preview {
            width: 100%;
            height: 200px;
            border-radius: 10px;
            overflow: hidden;
            margin-bottom: 1.5rem;
        }
        
        .course-preview img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        
        .course-price {
            font-size: 2rem;
            font-weight: 700;
            color: var(--primary-color);
            margin-bottom: 1.5rem;
        }
        
        .course-price.free {
            color: var(--success-color);
        }

        .course-actions {
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }

        .enrolled-message {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            color: var(--success-color);
            font-weight: 500;
            margin-bottom: 1rem;
        }

        .enrolled-message i {
            font-size: 1.2rem;
        }

        .btn-continue {
            background-color: var(--success-color);
            color: white;
            border: none;
        }

        .btn-continue:hover {
            background-color: #27ae60;
        }

        .course-modules {
            margin-top: 2rem;
        }

        .course-modules h3 {
            color: var(--primary-color);
            margin-bottom: 1.5rem;
            font-size: 1.4rem;
        }

        .modules-list {
            display: flex;
            flex-direction: column;
            gap: 1.5rem;
        }

        .module-item {
            border: 1px solid var(--light-gray);
            border-radius: 10px;
            padding: 1.5rem;
            background-color: white;
        }

        .module-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1rem;
        }

        .module-header h4 {
            color: var(--primary-color);
            margin: 0;
        }

        .lessons-count {
            background-color: var(--light-color);
            padding: 0.25rem 0.75rem;
            border-radius: 15px;
            font-size: 0.8rem;
            color: var(--gray-color);
        }

        .module-lessons {
            margin-bottom: 1rem;
        }

        .lesson-preview {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.5rem 0;
            color: var(--gray-color);
        }

        .lesson-preview i {
            color: var(--secondary-color);
            width: 16px;
        }

        .lesson-preview small {
            color: var(--light-gray);
            font-size: 0.8rem;
        }

        .view-all-lessons {
            color: var(--secondary-color);
            text-decoration: none;
            font-size: 0.9rem;
            font-weight: 500;
            margin-top: 0.5rem;
            display: inline-block;
        }

        .view-all-lessons:hover {
            text-decoration: underline;
        }

        .module-btn {
            display: inline-block;
            background-color: var(--secondary-color);
            color: white;
            padding: 0.75rem 1.5rem;
            border-radius: 6px;
            text-decoration: none;
            font-weight: 500;
            transition: background-color 0.3s ease;
        }

        .module-btn:hover {
            background-color: #2980b9;
        }
        
        .course-btn {
            padding: 1rem;
            border-radius: 5px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s;
            text-align: center;
            text-decoration: none;
        }
        
        .btn-enroll {
            background-color: var(--secondary-color);
            color: white;
            border: none;
        }
        
        .btn-enroll:hover {
            background-color: #2980b9;
        }
        
        .btn-wishlist {
            background-color: transparent;
            border: 1px solid var(--secondary-color);
            color: var(--secondary-color);
        }
        
        .btn-wishlist:hover {
            background-color: rgba(52, 152, 219, 0.1);
        }
        
        .course-features {
            margin-top: 1.5rem;
            border-top: 1px solid #eee;
            padding-top: 1.5rem;
        }
        
        .course-feature {
            display: flex;
            align-items: center;
            margin-bottom: 1rem;
        }
        
        .course-feature i {
            margin-right: 1rem;
            color: var(--secondary-color);
            width: 20px;
            text-align: center;
        }
        
        /* Course Content */
        .course-content {
            padding: 3rem 5%;
            background-color: white;
        }
        
        .course-content-container {
            max-width: 1400px;
            margin: 0 auto;
        }
        
        .content-section {
            margin-bottom: 3rem;
        }
        
        .content-section h2 {
            font-size: 1.8rem;
            margin-bottom: 1.5rem;
            color: var(--primary-color);
            position: relative;
            padding-bottom: 0.5rem;
        }
        
        .content-section h2::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 50px;
            height: 3px;
            background-color: var(--secondary-color);
        }
        
        .content-section p {
            margin-bottom: 1.5rem;
            line-height: 1.6;
        }
        
        .chapter-list {
            border: 1px solid #eee;
            border-radius: 10px;
            overflow: hidden;
        }
        
        .chapter-item {
            border-bottom: 1px solid #eee;
        }
        
        .chapter-item:last-child {
            border-bottom: none;
        }
        
        .chapter-header {
            padding: 1.5rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            cursor: pointer;
            background-color: #f9f9f9;
        }
        
        .chapter-header h3 {
            font-size: 1.1rem;
            color: var(--primary-color);
        }
        
        .chapter-header i {
            transition: transform 0.3s;
        }
        
        .chapter-header.active i {
            transform: rotate(180deg);
        }
        
        .lesson-list {
            padding: 0 1.5rem;
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.3s ease-out;
        }
        
        .lesson-list.show {
            max-height: 1000px;
            padding-bottom: 1.5rem;
        }
        
        .lesson-item {
            display: flex;
            align-items: center;
            padding: 1rem 0;
            border-bottom: 1px dashed #eee;
        }
        
        .lesson-item:last-child {
            border-bottom: none;
        }
        
        .lesson-icon {
            margin-right: 1rem;
            color: var(--secondary-color);
        }
        
        .lesson-info {
            flex: 1;
        }
        
        .lesson-info h4 {
            font-size: 1rem;
            margin-bottom: 0.25rem;
        }
        
        .lesson-meta {
            display: flex;
            align-items: center;
            font-size: 0.8rem;
            color: #7f8c8d;
        }
        
        .lesson-meta span {
            margin-right: 1rem;
            display: flex;
            align-items: center;
        }
        
        .lesson-meta i {
            margin-right: 0.25rem;
        }
        
        .lesson-preview {
            color: var(--secondary-color);
            font-weight: 500;
            cursor: pointer;
        }
        
        /* Requirements */
        .requirements-list {
            list-style-position: inside;
            margin-left: 1rem;
        }
        
        .requirements-list li {
            margin-bottom: 0.5rem;
        }
        
        /* Instructor Section */
        .instructor-section {
            display: grid;
            grid-template-columns: 200px 1fr;
            gap: 2rem;
            align-items: center;
        }
        
        .instructor-image {
            width: 200px;
            height: 200px;
            border-radius: 50%;
            overflow: hidden;
        }
        
        .instructor-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        
        .instructor-bio h3 {
            font-size: 1.5rem;
            margin-bottom: 1rem;
            color: var(--primary-color);
        }
        
        .instructor-stats {
            display: flex;
            gap: 2rem;
            margin: 1.5rem 0;
        }
        
        .instructor-stat {
            text-align: center;
        }
        
        .instructor-stat h4 {
            font-size: 1.5rem;
            color: var(--secondary-color);
        }
        
        .instructor-stat p {
            font-size: 0.9rem;
            color: #7f8c8d;
        }
        
        /* Reviews Section */
        .review-summary {
            display: flex;
            align-items: center;
            margin-bottom: 2rem;
        }
        
        .review-rating {
            text-align: center;
            margin-right: 3rem;
        }
        
        .review-rating h3 {
            font-size: 3.5rem;
            color: var(--primary-color);
        }
        
        .review-stars {
            display: flex;
            justify-content: center;
            margin-bottom: 0.5rem;
        }
        
        .review-stars i {
            color: #f39c12;
        }
        
        .review-bars {
            flex: 1;
        }
        
        .review-bar {
            display: flex;
            align-items: center;
            margin-bottom: 0.75rem;
        }
        
        .review-bar-label {
            width: 80px;
            font-size: 0.9rem;
        }
        
        .review-bar-progress {
            flex: 1;
            height: 8px;
            background-color: #eee;
            border-radius: 4px;
            margin: 0 1rem;
            overflow: hidden;
        }
        
        .review-bar-fill {
            height: 100%;
            background-color: #f39c12;
        }
        
        .review-bar-percent {
            width: 40px;
            font-size: 0.9rem;
            text-align: right;
        }
        
        .review-list {
            display: grid;
            gap: 2rem;
        }
        
        .review-item {
            background-color: #f9f9f9;
            padding: 1.5rem;
            border-radius: 10px;
        }
        
        .review-header {
            display: flex;
            justify-content: space-between;
            margin-bottom: 1rem;
        }
        
        .review-user {
            display: flex;
            align-items: center;
        }
        
        .review-user img {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            margin-right: 1rem;
        }
        
        .review-info h4 {
            margin-bottom: 0.25rem;
        }
        
        .review-date {
            color: #7f8c8d;
            font-size: 0.9rem;
        }
        
        .review-stars {
            display: flex;
        }
        
        .review-content p {
            line-height: 1.6;
        }
        
        /* Related Courses */
        .related-courses {
            padding: 3rem 5%;
            background-color: #f5f7fa;
        }
        
        .related-courses-container {
            max-width: 1400px;
            margin: 0 auto;
        }
        
        .section-title {
            text-align: center;
            margin-bottom: 3rem;
        }
        
        .section-title h2 {
            font-size: 2rem;
            color: var(--primary-color);
            margin-bottom: 1rem;
        }
        
        .course-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 2rem;
        }
        
        .course-card {
            background-color: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s, box-shadow 0.3s;
        }
        
        .course-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.15);
        }
        
        .course-image {
            height: 180px;
            overflow: hidden;
            position: relative;
        }
        
        .course-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s;
        }
        
        .course-card:hover .course-image img {
            transform: scale(1.1);
        }
        
        .course-price {
            position: absolute;
            top: 1rem;
            right: 1rem;
            background-color: var(--secondary-color);
            color: white;
            padding: 0.25rem 0.75rem;
            border-radius: 20px;
            font-size: 0.9rem;
            font-weight: 500;
        }
        
        .free {
            background-color: var(--success-color);
        }
        
        .course-info {
            padding: 1.5rem;
        }
        
        .course-info h4 {
            margin-bottom: 0.5rem;
            color: var(--primary-color);
        }
        
        .course-instructor {
            display: flex;
            align-items: center;
            margin-bottom: 0.75rem;
        }
        
        .course-instructor img {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            margin-right: 0.5rem;
        }
        
        .course-instructor p {
            font-size: 0.9rem;
            color: #7f8c8d;
        }
        
        .course-meta {
            display: flex;
            justify-content: space-between;
            margin-bottom: 1rem;
            font-size: 0.9rem;
            color: #7f8c8d;
        }
        
        .course-rating {
            display: flex;
            align-items: center;
            color: #f39c12;
        }
        
        .course-rating span {
            color: #7f8c8d;
            margin-left: 0.25rem;
        }
        
        .course-btn {
            display: block;
            width: 100%;
            padding: 0.75rem;
            background-color: var(--secondary-color);
            color: white;
            border: none;
            border-radius: 5px;
            font-weight: 500;
            cursor: pointer;
            transition: background-color 0.3s;
        }
        
        .course-btn:hover {
            background-color: #2980b9;
        }
        
        /* Footer */
        footer {
            background-color: var(--dark-color);
            color: white;
            padding: 4rem 5% 2rem;
        }
        
        .footer-container {
            max-width: 1400px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 3rem;
        }
        
        .footer-col h4 {
            margin-bottom: 1.5rem;
            font-size: 1.2rem;
            position: relative;
            padding-bottom: 0.75rem;
        }
        
        .footer-col h4::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 50px;
            height: 2px;
            background-color: var(--secondary-color);
        }
        
        .footer-col p {
            margin-bottom: 1rem;
            opacity: 0.8;
            line-height: 1.6;
        }
        
        .footer-links {
            list-style: none;
        }
        
        .footer-links li {
            margin-bottom: 0.75rem;
        }
        
        .footer-links a {
            color: white;
            opacity: 0.8;
            text-decoration: none;
            transition: opacity 0.3s;
        }
        
        .footer-links a:hover {
            opacity: 1;
        }
        
        .social-links {
            display: flex;
            gap: 1rem;
            margin-top: 1rem;
        }
        
        .social-links a {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            background-color: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            color: white;
            transition: background-color 0.3s;
        }
        
        .social-links a:hover {
            background-color: var(--secondary-color);
        }
        
        .footer-bottom {
            max-width: 1400px;
            margin: 3rem auto 0;
            padding-top: 2rem;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .copyright {
            opacity: 0.8;
            font-size: 0.9rem;
        }
        
        .footer-nav {
            display: flex;
            list-style: none;
        }
        
        .footer-nav li {
            margin-left: 1.5rem;
        }
        
        .footer-nav a {
            color: white;
            opacity: 0.8;
            text-decoration: none;
            font-size: 0.9rem;
            transition: opacity 0.3s;
        }
        
        .footer-nav a:hover {
            opacity: 1;
        }
        
        /* Quiz Section */
        .course-quiz-section {
            margin-top: 3rem;
            padding: 2rem;
            background-color: #f8f9fa;
            border-radius: 10px;
            border: 1px solid #e9ecef;
        }

        .course-quiz-section h3 {
            color: var(--primary-color);
            margin-bottom: 1.5rem;
            font-size: 1.4rem;
        }

        .quiz-list {
            display: flex;
            flex-direction: column;
            gap: 1.5rem;
        }

        .quiz-item {
            background-color: white;
            border-radius: 10px;
            padding: 1.5rem;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            border: 1px solid #e9ecef;
        }

        .quiz-header {
            margin-bottom: 1rem;
        }

        .quiz-header h4 {
            color: var(--primary-color);
            margin-bottom: 0.5rem;
            font-size: 1.1rem;
        }

        .quiz-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 1rem;
            font-size: 0.9rem;
            color: #7f8c8d;
        }

        .quiz-meta span {
            display: flex;
            align-items: center;
        }

        .quiz-meta i {
            margin-right: 0.5rem;
            color: var(--secondary-color);
        }

        .quiz-status {
            margin-bottom: 1rem;
            padding: 0.75rem;
            background-color: #f8f9fa;
            border-radius: 6px;
            border-left: 4px solid var(--secondary-color);
        }

        .quiz-status p {
            margin: 0.25rem 0;
            font-size: 0.9rem;
            color: #495057;
        }

        .quiz-btn {
            padding: 0.75rem 1.5rem;
            border: none;
            border-radius: 6px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .btn-start {
            background-color: var(--success-color);
            color: white;
        }

        .btn-start:hover {
            background-color: #27ae60;
            transform: translateY(-1px);
        }

        .quiz-disabled {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            color: #6c757d;
            font-style: italic;
        }

        .quiz-disabled i {
            color: #dc3545;
        }

        /* Responsive */
        @media (max-width: 1200px) {
            .course-header-container {
                grid-template-columns: 1fr 350px;
                gap: 2rem;
            }

            .course-sidebar {
                width: 100%;
                max-width: 350px;
            }

            .instructor-section {
                grid-template-columns: 150px 1fr;
                gap: 1.5rem;
            }

            .instructor-image {
                width: 150px;
                height: 150px;
            }
        }

        @media (max-width: 1024px) {
            .course-header-container {
                grid-template-columns: 1fr;
                gap: 2rem;
            }

            .course-sidebar {
                position: static;
                margin-top: 2rem;
                max-width: none;
            }

            .instructor-section {
                grid-template-columns: 1fr;
                text-align: center;
                gap: 1.5rem;
            }

            .instructor-image {
                margin: 0 auto;
                width: 200px;
                height: 200px;
            }

            .footer-container {
                grid-template-columns: repeat(2, 1fr);
            }

            .course-content-container {
                padding: 2rem 3%;
            }

            .content-section h2 {
                font-size: 1.6rem;
            }

            .chapter-header h3 {
                font-size: 1rem;
            }

            .lesson-item {
                padding: 0.75rem 0;
            }

            .lesson-info h4 {
                font-size: 0.95rem;
            }
        }
        
        @media (max-width: 768px) {
            .navbar {
                flex-direction: column;
                padding: 1rem;
            }
            
            .nav-links {
                margin: 1.5rem 0;
            }
            
            .review-summary {
                flex-direction: column;
                align-items: flex-start;
            }
            
            .review-rating {
                margin-right: 0;
                margin-bottom: 1.5rem;
                text-align: left;
            }
            
            .review-stars {
                justify-content: flex-start;
            }
        }
        
        @media (max-width: 576px) {
            .footer-container {
                grid-template-columns: 1fr;
            }
            
            .nav-links {
                flex-wrap: wrap;
                justify-content: center;
            }
            
            .nav-links li {
                margin: 0.5rem;
            }
            
            .auth-buttons {
                margin-top: 1rem;
            }
            
            .course-meta {
                flex-wrap: wrap;
            }
            
            .course-meta span {
                margin-right: 0.5rem;
                margin-bottom: 0.5rem;
            }
            
            .footer-bottom {
                flex-direction: column;
                text-align: center;
            }
            
            .footer-nav {
                margin-top: 1rem;
            }
            
            .footer-nav li {
                margin: 0 0.75rem;
            }
        }

</style>

  
  