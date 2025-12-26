<template>
  <div class="all-courses-page">
    <NavBar />
    
    <section class="courses-list">
      <div class="container">
        <div class="courses-grid">
          <!-- Formation 1 -->
          <div class="course-card no-image">
            <div class="course-content">
              <div class="course-category">Gestion de l'Eau</div>
              <h3 class="course-title">Techniques d'irrigation avancées</h3>
              <p class="course-description">Optimisez votre consommation d'eau avec des systèmes d'irrigation intelligents et des méthodes de gestion durable des ressources hydriques.</p>
              
              <div class="course-meta">
                <div class="course-level level-avance">Avancé</div>
                <div class="course-duration"><i class="far fa-clock"></i> 4 semaines</div>
                <div class="course-format"><i class="fas fa-laptop"></i> En ligne</div>
              </div>
              
              <div class="course-footer">
                <div class="course-price">
                  <span class="current-price">€129</span>
                  <span class="original-price">€159</span>
                </div>
                <router-link to="/formation/gestion-de-leau" class="enroll-btn">Détails</router-link>
              </div>
            </div>
          </div>
          
          <!-- Formation 2 -->
          <div class="course-card no-image">
            <div class="course-content">
              <div class="course-category">Agriculture Biologique</div>
              <h3 class="course-title">Fondamentaux de l'agriculture bio</h3>
              <p class="course-description">Maîtrisez les principes de base de l'agriculture biologique, les techniques de culture et les certifications.</p>
              
              <div class="course-meta">
                <div class="course-level level-debutant">Débutant</div>
                <div class="course-duration"><i class="far fa-clock"></i> 6 semaines</div>
                <div class="course-format"><i class="fas fa-user-friends"></i> Présentiel</div>
              </div>
              
              <div class="course-footer">
                <div class="course-price">
                  <span class="current-price">€99</span>
                </div>
                <router-link to="/formation/agriculture-bio" class="enroll-btn">Détails</router-link>
              </div>
            </div>
          </div>
          
          <!-- Formation 3 -->
          <div class="course-card no-image">
            <div class="course-content">
              <div class="course-category">Élevage</div>
              <h3 class="course-title">Gestion d'un élevage durable</h3>
              <p class="course-description">Apprenez les meilleures pratiques pour un élevage respectueux du bien-être animal et de l'environnement.</p>
              
              <div class="course-meta">
                <div class="course-level level-intermediaire">Intermédiaire</div>
                <div class="course-duration"><i class="far fa-clock"></i> 8 semaines</div>
                <div class="course-format"><i class="fas fa-blend"></i> Hybride</div>
              </div>
              
              <div class="course-footer">
                <div class="course-price">
                  <span class="current-price">€149</span>
                  <span class="original-price">€179</span>
                </div>
                <router-link to="/formation/elevage-durable" class="enroll-btn">Détails</router-link>
              </div>
            </div>
          </div>
          
          <!-- Formation 4 -->
          <div class="course-card no-image">
            <div class="course-content">
              <div class="course-category">Agroforesterie</div>
              <h3 class="course-title">Introduction aux systèmes agroforestiers</h3>
              <p class="course-description">Découvrez comment intégrer les arbres dans vos systèmes agricoles pour une production diversifiée et durable.</p>
              
              <div class="course-meta">
                <div class="course-level level-debutant">Débutant</div>
                <div class="course-duration"><i class="far fa-clock"></i> 5 semaines</div>
                <div class="course-format"><i class="fas fa-laptop"></i> En ligne</div>
              </div>
              
              <div class="course-footer">
                <div class="course-price">
                  <span class="current-price">€89</span>
                  <span class="original-price">€119</span>
                </div>
                <router-link to="/formation/agroforesterie" class="enroll-btn">Détails</router-link>
              </div>
            </div>
          </div>
        </div>
        
        
      </div>
    </section>
    
   
  </div>
</template>

<script>
import NavBar from '/resources/js/Pages/NavBar.vue';


export default {
  name: 'AllCoursesPage',
  components: {
    NavBar,
    
  },
  data() {
    return {
      categories: [],
      selectedCategory: '',
      selectedLevel: ''
    };
  },
  mounted() {
    // Charger les catégories depuis l'API
    axios.get('/api/categories').then(res => {
      this.categories = res.data;
    });
  },
  methods: {
    resetFilters() {
      this.selectedCategory = '';
      this.selectedLevel = '';
    }
  }
};
</script>

<style scoped>
.all-courses-page {
  background-color: #f9f9f9;
  min-height: 100vh;
}

.courses-list {
  padding: 3rem 0;
}

.courses-grid {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
  gap: 2rem;
  margin-bottom: 3rem;
}

.course-card.no-image {
  background: white;
  border-radius: 8px;
  box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
  transition: transform 0.3s, box-shadow 0.3s;
}

.course-card.no-image:hover {
  transform: translateY(-5px);
  box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
}

.course-content {
  padding: 1.5rem;
  display: flex;
  flex-direction: column;
  height: 100%;
}

.course-category {
  color: #4CAF50;
  font-weight: 600;
  font-size: 0.9rem;
  margin-bottom: 0.5rem;
}

.course-title {
  font-size: 1.3rem;
  margin-bottom: 1rem;
  color: #2c3e50;
}

.course-description {
  color: #546e7a;
  line-height: 1.5;
  margin-bottom: 1.5rem;
  flex-grow: 1;
}

.course-meta {
  display: flex;
  gap: 1rem;
  flex-wrap: wrap;
  margin-bottom: 1.5rem;
  font-size: 0.85rem;
}

.course-level {
  padding: 0.3rem 0.8rem;
  border-radius: 20px;
  font-weight: 500;
}

.level-debutant {
  background-color: #E3F2FD;
  color: #1976D2;
}

.level-intermediaire {
  background-color: #FFF8E1;
  color: #FF8F00;
}

.level-avance {
  background-color: #F1F8E9;
  color: #689F38;
}

.course-duration, .course-format {
  display: flex;
  align-items: center;
  gap: 0.3rem;
  color: #607D8B;
}

.course-footer {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-top: auto;
}

.course-price {
  display: flex;
  align-items: center;
  gap: 0.5rem;
}

.current-price {
  font-size: 1.2rem;
  font-weight: 600;
  color: #2c3e50;
}

.original-price {
  font-size: 0.9rem;
  text-decoration: line-through;
  color: #90A4AE;
}

.enroll-btn {
  background-color: #4CAF50;
  color: white;
  padding: 0.6rem 1.2rem;
  border-radius: 4px;
  text-decoration: none;
  font-weight: 500;
  transition: background-color 0.3s;
}

.enroll-btn:hover {
  background-color: #3d8b40;
}

.pagination {
  display: flex;
  justify-content: center;
  gap: 0.5rem;
  margin-top: 2rem;
}

.page-btn {
  width: 40px;
  height: 40px;
  border-radius: 50%;
  border: 1px solid #ddd;
  background: white;
  cursor: pointer;
  transition: all 0.3s;
}

.page-btn:hover:not(:disabled) {
  background: #f0f0f0;
}

.page-btn.active {
  background: #4CAF50;
  color: white;
  border-color: #4CAF50;
}

.page-btn:disabled {
  opacity: 0.5;
  cursor: not-allowed;
}

@media (max-width: 768px) {
  .courses-grid {
    grid-template-columns: 1fr;
  }
  
  .filters {
    flex-direction: column;
    align-items: stretch;
  }
  
  .filter-group {
    flex-direction: column;
    align-items: stretch;
  }
  
  .filter-group select {
    width: 100%;
  }
}
</style>