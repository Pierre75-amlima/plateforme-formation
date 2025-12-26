<template>
    <!-- Formations populaires -->
    <section class="featured-courses">
      <div class="container" style="padding: 0 5%;">
        <div class="section-title">
          <p>Découvrez nos formation publiées récemment</p>
          <h3>Nos formations <span>récentes</span></h3>
        </div>
        <div class="courses-grid">
          <button class="course-button" @click="$router.push('/formation/culture-biologique')">
            <img src="../../images/recrutement.jpg" class="course-image">
            <div class="course-content">
              <div class="course-category">Recrutements</div>
              <h3 class="course-title">Techniques de recrutement</h3>
              <p class="course-description">Apprenez les techniques essentielles pour une agriculture respectueuse de l'environnement...</p>
              <div class="course-meta">
                <div class="course-duration"><i class="far fa-clock"></i> 8 semaines</div>
              </div>
              <div class="course-footer">
                <div class="course-price">
                  <span class="current-price">5000FCFA</span>
                </div>
                <span class="enroll-btn">Détails</span>
              </div>
            </div>
          </button>
          
          <button class="course-button" @click="$router.push('/formation/elevage-durable')">
            <img src="../../images/coaching.jpg" class="course-image">
            <div class="course-content">
              <div class="course-category">Coaching</div>
              <h3 class="course-title">Maitrise du coaching</h3>
              <p class="course-description">Découvrez les meilleures pratiques pour un élevage respectueux des animaux et de l'environnement...</p>
              <div class="course-meta">
                
                <div class="course-duration"><i class="far fa-clock"></i> 6 semaines</div>
              </div>
              <div class="course-footer">
                <div class="course-price">
                  <span class="current-price">3000FCFA</span>
                </div>
                <span class="enroll-btn">Détails</span>
              </div>
            </div>
          </button>
          
          <button class="course-button" @click="$router.push('/formation/gestion-de-leau')">
            <img src="../../images/personnel.jpg" class="course-image">
            <div class="course-content">
              <div class="course-category">Dévelloppement Personnel</div>
              <h3 class="course-title">Techniques de Dévelloppement</h3>
              <p class="course-description">Optimisez votre consommation d'eau avec des systèmes d'irrigation intelligents...</p>
              <div class="course-meta">
                <div class="course-duration"><i class="far fa-clock"></i> 4 semaines</div>
              </div>
              <div class="course-footer">
                <div class="course-price">
                  <span class="current-price">8000FCFA</span>
                </div>
                <span class="enroll-btn">Détails</span>
              </div>
            </div>
          </button>
          
          <button class="course-button" @click="$router.push('/formation/agroforesterie')">
            <img src="../../images/marketing.jpg" class="course-image">
            <div class="course-content">
              <div class="course-category">Marketing</div>
              <h3 class="course-title">Marketing digital</h3>
              <p class="course-description">Intégrez les arbres dans vos systèmes agricoles pour une production diversifiée et durable...</p>
              <div class="course-meta">
                <div class="course-duration"><i class="far fa-clock"></i> 5 semaines</div>
              </div>
              <div class="course-footer">
                <div class="course-price">
                  <span class="current-price">10000FCFA</span>
                </div>
                <span class="enroll-btn">Détails</span>
              </div>
            </div>
          </button>
        </div>
      </div>
    </section>
</template>
<script>
import { FontAwesomeIcon } from '@fortawesome/vue-fontawesome';
import { faStar, faStarHalfAlt } from '@fortawesome/free-solid-svg-icons';
export default {
    name: 'AllCourses',
    components: {
        FontAwesomeIcon
    },
    data() {
        return {
            faStar,
            faStarHalfAlt
        };
    }
};
</script>
<style scoped>
.featured-courses {
  padding: 80px 0;
  background-color: var(--light-color);
}
.section-title {
    text-align: center;
    margin-bottom: 3rem;
}

.section-title p {
    color: var(--gray-color);
    font-size: 1.2rem;
    margin-bottom: 0.5rem;
}

.section-title h3 {
    font-size: 2rem;
    color: var(--dark-color);
    font-weight: 700;
}

.section-title span {
    color:var(--primary-color);
}

.courses-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
  gap: 1rem;
  flex-wrap: wrap;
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
  height: 160px;
  width: 100%;
  overflow: hidden;
  background-image: cover;
}
.course-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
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