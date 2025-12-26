<template>
  <section class="hero-section" background-image="../../images/formation3.jpg">
    <div class="hero-container">
      <!-- Left content -->
      <div class="hero-content">
        <h1 class="hero-title">
          Découvrez nos <span class="highlight">formations.</span>
        </h1>
        <p class="hero-subtitle">
          Apprenez des compétences d’aujourd’hui et un métier qui a de l’avenir avec nos formations 100% en ligne
        </p>
        <div class="features-list">
          <div class="feature-item">
            <img src="../../images/check-circle.svg" class="feature-icon" viewBox="0 0 20 20" />
            <span>Des projets concrets comme en entreprise</span>
          </div>
          <div class="feature-item">
            <img src="../../images/check-circle.svg" class="feature-icon" viewBox="0 0 20 20" />
            <span>Un mentor expert dédié</span>
          </div>
          <div class="feature-item">
            <img src="../../images/check-circle.svg" class="feature-icon" viewBox="0 0 20 20" />
            <span>Une communauté accessible</span>
          </div>
        </div>
      </div>
      <!-- Right image -->
      <div class="hero-image-container">
        <img src="../../images/login2.jpg" alt="Student learning" class="hero-image">
      </div>
    </div>
  </section>
</template>

<script>
export default {
  name: 'HeroSection'
}
</script>

<style scoped>
/* Base styles */
.hero-section {
  position: relative;
  overflow: hidden;
  background-color: #f8fafb;
  padding: 60px 0;
}

.hero-container {
  max-width: 1200px;
  margin: 0 auto;
  padding: 0 20px;
  display: flex;
  flex-wrap: wrap;
  align-items: center;
  gap: 20px;
}

.hero-content {
  flex: 1;
  min-width: 300px;
  padding-right: 40px;
}

.hero-image-container {
  flex: 1;
  min-width: 300px;
  position: relative;
  padding: 40px 0;
}

.cta-button {
  padding: 0.8rem 1.5rem;
  background-color: var(--secondary-color);
  color: white;
  border: none;
  border-radius: 20px;
  font-size: 1rem;
  cursor: pointer;
  transition: background-color 0.3s ease;
}

/* Typography */
.hero-title {
  font-size: 48px;
  font-weight: 700;
  color: #1a202c;
  line-height: 1.2;
  margin-bottom: 20px;
  word-break: break-word;
}

.highlight {
  color: var(--primary-color);
}

.hero-subtitle {
  font-size: 18px;
  color: #4a5568;
  margin-bottom: 32px;
  line-height: 1.6;
}

/* Features list */
.features-list {
  display: flex;
  flex-direction: column;
  gap: 16px;
  margin-bottom: 24px;
}

.feature-item {
  display: flex;
  align-items: center;
  color: #4a5568;
}

.feature-icon {
  width: 16px;
  height: 16px;
  fill: currentColor;
  margin-right: 8px;
}

/* Hero image */
.hero-image {
  width: 100%;
  max-width: 600px;
  border-radius: 12px;
  box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
  position: relative;
  z-index: 1;
}

/* Responsive adjustments */
@media (max-width: 768px) {
  .hero-content {
    padding-right: 0;
    margin-bottom: 40px;
  }
  
  .hero-title {
    font-size: 26px;
    margin-top: 0;
  }
  
  .hero-image-container {
    padding: 20px 0;
  }
  
  .features-list {
    align-items: flex-start;
  }
}

@media (max-width: 768px) {
  .hero-content{
    margin-top: -40px;
  }
  .hero-title {
    font-size: 26px;
  }
  
  .hero-subtitle {
    font-size: 18px;
    margin-bottom: 20px;
  }

  
  .hero-image-container {
    margin-top: -50px;
  }
}
</style>