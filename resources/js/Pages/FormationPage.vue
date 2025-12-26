<template>
  <div class="formations-page">
    <NavBar />
    <HeroFormation />
    <!-- Catégories de formations -->
    <section class="categories-sections">
      <div class="containers">
        <h3 style="font-size: 2rem; font-weight: 700; text-indent: 30px;">Dans quel domaine souhaiter-vous former ?</h3>
        
        <div class="categories-grids">
          <button
            class="category-cards"
            v-for="categorie in visibleCategories"
            :key="categorie.id"
            @click="showCategoryDetails(categorie)"
          >
            <h3>{{ categorie.nom }}</h3>
            <p>{{ categorie.cours_count ?? 0 }} formations</p>
          </button>
        </div>
        
        <!-- Bouton Voir Plus/Voir Moins -->
        <div class="view-more-container" v-if="showViewMoreButton">
          <button class="view-more-btn" @click="toggleViewMore">
            {{ showAllCategories ? 'Voir moins' : 'Voir plus' }}
          </button>
        </div>
      </div>
      
      <!-- Modal pour afficher les détails de la catégorie -->
      <div class="category-modal" v-if="selectedCategory" @click.self="selectedCategory = null">
        <div class="modal-content">
          <button class="close-modal" @click="selectedCategory = null">
            <font-awesome-icon :icon="['fas', 'times']" />
          </button>
          
          <div class="modal-header">
            <div class="category-icon">
              <font-awesome-icon :icon="getCategoryIcon(selectedCategory.nom)" />
            </div>
            <h2>{{ selectedCategory.nom }}</h2>
            <p>{{ selectedCategory.cours_count ?? 0 }} formations disponibles</p>
          </div>
          
          <div class="modal-body">
            <p v-if="selectedCategory.description">{{ selectedCategory.description }}</p>
            <p v-else>Découvrez nos formations spécialisées dans ce domaine passionnant.</p>
            
            <div class="popular-courses" v-if="selectedCategory.cours && selectedCategory.cours.length">
              <h3>Formations populaires</h3>
              <div class="courses-list">
                <div class="course-item" v-for="course in selectedCategory.cours.slice(0, 3)" :key="course.id">
                  <a :href="`/cour/${course.slug}`">{{ course.titre }}</a>
                </div>
              </div>
            </div>
            <button class="view-all-btn" @click="goToCategorieContainer(selectedCategory)">
              Voir toutes les formations
            </button>
          </div>
        </div>
      </div>
    </section>

    <AllCourses />
   

    <Footer />
  </div>
</template>

<script>
import NavBar from '/resources/js/Pages/NavBar.vue';
import Footer from '/resources/js/Pages/Footer.vue';
import HeroFormation from '/resources/js/Pages/HeroFormation.vue';
import AllCourses from '/resources/js/Pages/AllCourses.vue';
import { FontAwesomeIcon } from '@fortawesome/vue-fontawesome';
import { faLightbulb, faHeadset, faComments, faBook } from '@fortawesome/free-solid-svg-icons';
import axios from 'axios';
import { router } from '@inertiajs/vue3';

export default {
  name: 'FormationsPage',
  components: {
    NavBar,
    Footer,
    HeroFormation,
    AllCourses,
    FontAwesomeIcon,
  },
  data() {
    return {
      faLightbulb,
      faBook,
      faHeadset,
      faComments,
      categories: [],
      selectedCategory: null,
      showAllCategories: false,
      desktopLimit: 8,
      mobileLimit: 4,
      windowWidth: window.innerWidth
    };
  },
  computed: {
    showViewMoreButton() {
      if (this.isMobileView) {
        return this.categories.length > this.mobileLimit;
      }
      return this.categories.length > this.desktopLimit;
    },
    visibleCategories() {
      if (this.showAllCategories) return this.categories;
      
      if (this.isMobileView) {
        return this.categories.slice(0, this.mobileLimit);
      }
      return this.categories.slice(0, this.desktopLimit);
    },
    isMobileView() {
      return this.windowWidth <= 1024;
    }
  },
  mounted() {
    axios.get('/api/categories').then((res) => {
      this.categories = res.data;
    }).catch((error) => {
      console.error('Erreur lors du chargement des catégories:', error);
    });
    
    window.addEventListener('resize', this.handleResize);
  },
  beforeDestroy() {
    window.removeEventListener('resize', this.handleResize);
  },
  methods: {
    handleResize() {
      this.windowWidth = window.innerWidth;
    },
    toggleViewMore() {
      this.showAllCategories = !this.showAllCategories;
    },
    getCategoryIcon(nom) {
      const icons = {
        // Ajoutez vos icônes spécifiques ici si nécessaire
      };
      return icons[nom] || faBook;
    },
    goToCategorieContainer(categorie) {
      router.visit(`/categoriecontainer/${categorie.id}`);
    },
    async showCategoryDetails(categorie) {
      if (!categorie.description) {
        try {
          const response = await axios.get(`/api/categories/${categorie.id}`);
          // Fusionner les données pour préserver cours_count si absent dans la réponse
          this.selectedCategory = { ...categorie, ...response.data };
        } catch (error) {
          console.error('Erreur lors du chargement des détails:', error);
          this.selectedCategory = categorie;
        }
      } else {
        this.selectedCategory = categorie;
      }
    },
  },
};
</script>

<style scoped>
/* Base Styles */
* {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
}

body {
  font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
  line-height: 1.6;
  color: var(--dark-color);
  background-color: var(--light-color);
}

html {
  font-size: 14px;
}

@media (min-width: 768px) {
  html {
    font-size: 16px;
  }
}

.container {
  max-width: 1200px;
  margin: 0 auto;
  padding: 0 20px;
}

/* Categories Section */
.categories-sections {
  padding: 4rem 5%;
}

.categories-grids {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
  gap: 1.5rem;
  margin-top: 2rem;
}

.category-cards {
  padding: 1rem 0.5rem;
  border: none;
  border-radius: 10px;
  cursor: pointer;
  font-weight: bold;
  text-decoration: none;
  text-align: center;
  transition: all 0.3s;
  background-color: #E1E1D6;
  color: #000000;
  min-height: 120px;
  display: flex;
  flex-direction: column;
  justify-content: center;
  align-items: center;
}

.category-cards:hover {
  transform: translateY(-5px);
  box-shadow: 0 10px 20px rgba(0,0,0,0.1);
  background-color: #D0D0C0;
}

.category-cards h3 {
  font-size: 1.2rem;
  margin-bottom: 0.5rem;
}

.category-cards p {
  font-size: 0.9rem;
  opacity: 0.8;
}

/* Bouton Voir Plus */
.view-more-container {
  display: flex;
  justify-content: center;
  margin-top: 2rem;
  width: 100%;
}

.view-more-btn {
  background-color: transparent;
  border: none;
  color: #103F69;
  padding: 0.7rem 2rem;
  font-weight: 600;
  cursor: pointer;
  transition: all 0.3s ease;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  position: relative;
  overflow: hidden;
}



.view-more-btn::after {
  content: '';
  position: absolute;
  top: 50%;
  left: 50%;
  width: 5px;
  height: 5px;
  background: rgba(255, 255, 255, 0.5);
  opacity: 0;
  border-radius: 100%;
  transform: scale(1, 1) translate(-50%);
  transform-origin: 50% 50%;
}

.view-more-btn:focus:not(:active)::after {
  animation: ripple 1s ease-out;
}

@keyframes ripple {
  0% {
    transform: scale(0, 0);
    opacity: 0.5;
  }
  100% {
    transform: scale(20, 20);
    opacity: 0;
  }
}

/* Responsive Design */
@media (max-width: 1024px) {
  .categories-grids {
    grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
    gap: 1.2rem;
  }
}

@media (max-width: 768px) {
  .categories-sections {
    padding: 2rem 1rem;
  }
  
  .categories-grids {
    grid-template-columns: repeat(2, 1fr);
    gap: 1rem;
  }
  
  .category-cards {
    padding: 1rem 0.5rem;
    min-height: 100px;
  }
  
  .category-cards h3 {
    font-size: 1rem;
  }
  
  .view-more-btn {
    padding: 0.6rem 1.5rem;
    font-size: 0.9rem;
  }
}

@media (max-width: 480px) {
  .categories-grids {
    grid-template-columns: 1fr;
  }
  
  .category-cards {
    min-height: 80px;
    padding: 1rem;
  }
}

/* Modal des catégories */
.category-modal {
  position: fixed;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background: rgba(0, 0, 0, 0.5);
  display: flex;
  align-items: center;
  justify-content: center;
  z-index: 1000;
  padding: 1rem;
}

.modal-content {
  background: var(--white);
  border-radius: 12px;
  max-width: 600px;
  width: 100%;
  max-height: 90vh;
  overflow-y: auto;
  position: relative;
  animation: modalFadeIn 0.3s ease;
}

@keyframes modalFadeIn {
  from { opacity: 0; transform: translateY(20px); }
  to { opacity: 1; transform: translateY(0); }
}

.close-modal {
  position: absolute;
  top: 1rem;
  right: 1rem;
  background: none;
  border: none;
  font-size: 1.5rem;
  cursor: pointer;
  color: var(--gray-color);
}

.modal-header {
  padding: 2rem 2rem 1rem;
  text-align: center;
  border-bottom: 1px solid var(--modal-border);
}

.modal-header .category-icon {
  font-size: 3rem;
  margin-bottom: 1rem;
  color: var(--secondary-color);
}

.modal-header h2 {
  color: var(--dark-color);
  margin-bottom: 0.5rem;
}

.modal-body {
  padding: 1.5rem 2rem 2rem;
}

.modal-body p {
  color: var(--dark-gray-text);
  line-height: 1.6;
  margin-bottom: 1.5rem;
}

.popular-courses h3 {
  font-size: 1.1rem;
  margin-bottom: 1rem;
  color: var(--dark-color);
}

.courses-list {
  margin-bottom: 1.5rem;
}

.course-item {
  padding: 0.5rem 0;
  border-bottom: 1px solid var(--course-border);
}

.course-item:last-child {
  border-bottom: none;
}

.course-item a {
  color: var(--secondary-color);
  text-decoration: none;
  transition: all 0.3s ease;
}

.course-item a:hover {
  color: var(--primary-dark);
  text-decoration: underline;
}

.view-all-btn {
  display: inline-flex;
  align-items: center;
  background: var(--secondary-color);
  color: var(--white);
  padding: 0.7rem 1.5rem;
  border-radius: 30px;
  text-decoration: none;
  font-weight: 500;
  transition: all 0.3s ease;
  border: none;
  cursor: pointer;
}

.view-all-btn:hover {
  background: var(--primary-dark);
}

/* Featured Courses Section */
.featured-courses {
  padding: 80px 0;
  background-color: var(--light-color);
}

.section-header {
  text-align: center;
  margin-bottom: 50px;
  position: relative;
}

.view-all {
  display: inline-block;
  margin-top: 20px;
  color: var(--primary-color);
  font-weight: 600;
  text-decoration: none;
  transition: all 0.3s ease;
}

.view-all i {
  margin-left: 5px;
  transition: all 0.3s ease;
}

.view-all:hover {
  color: var(--primary-dark);
}

.view-all:hover i {
  transform: translateX(5px);
}

.courses-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
  gap: 30px;
}

.course-button {
  background-color: var(--white);
  border-radius: 10px;
  overflow: hidden;
  box-shadow: var(--box-shadow);
  transition: all 0.3s ease;
  position: relative;
  border: none;
  width: 100%;
  cursor: pointer;
  padding: 0;
}

.course-button:hover {
  transform: translateY(-10px);
  box-shadow: var(--medium-shadow);
}

.course-badge {
  position: absolute;
  top: 15px;
  left: 15px;
  background-color: var(--primary-color);
  color: var(--white);
  padding: 5px 10px;
  border-radius: 5px;
  font-size: 0.75rem;
  font-weight: 600;
  z-index: 2;
}

.course-badge.bestseller {
  background-color: var(--secondary-color);
}

.course-image {
  height: 180px;
  background-size: cover;
  background-position: center;
  position: relative;
}

.course-content {
  padding: 20px;
}

.course-category {
  color: var(--primary-color);
  font-size: 0.8rem;
  font-weight: 600;
  margin-bottom: 10px;
  display: inline-block;
}

.course-title {
  font-size: 1.2rem;
  margin-bottom: 10px;
  color: var(--dark-color);
}

.course-description {
  color: var(--gray-color);
  font-size: 0.9rem;
  margin-bottom: 15px;
  display: -webkit-box;
  -webkit-line-clamp: 3;
  -webkit-box-orient: vertical;
  overflow: hidden;
}

.course-meta {
  display: flex;
  justify-content: space-between;
  margin-bottom: 15px;
  font-size: 0.8rem;
}

.course-level {
  background-color: var(--light-gray);
  padding: 3px 8px;
  border-radius: 5px;
  color: var(--dark-color);
}

.course-duration {
  color: var(--gray-color);
}

.course-duration i {
  margin-right: 5px;
}

.course-footer {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding-top: 15px;
  border-top: 1px solid var(--light-gray);
}

.course-price .current-price {
  font-size: 1.2rem;
  font-weight: 700;
  color: var(--dark-color);
}

.course-price .original-price {
  font-size: 0.9rem;
  text-decoration: line-through;
  color: var(--gray-color);
  margin-left: 8px;
}

.enroll-btn {
  padding: 8px 15px;
  background-color: var(--primary-color);
  color: var(--white);
  border-radius: 5px;
  font-size: 0.9rem;
  font-weight: 500;
  text-decoration: none;
  transition: all 0.3s ease;
  display: inline-block;
}

.enroll-btn:hover {
  background-color: var(--primary-dark);
}

@media (max-width: 767px) {
  .featured-courses {
    padding: 2rem 0;
  }
  .section-header {
    margin-bottom: 2rem;
  }
  .courses-grid {
    grid-template-columns: 1fr;
    gap: 1.5rem;
  }
  .course-image {
    height: 150px;
  }
  .view-all {
    margin-top: 1rem;
  }
}


</style>