<template>
  <section class="hero-section">
    <div class="hero-container">
      <!-- Left content -->
      <div class="hero-content">
        <h1 class="hero-title">
          Développez vos <span class="highlight">compétences</span> avec Agrivision Holding Executive Academy.
        </h1>
        <div>
        <p class="hero-subtitle">
          Accédez à des centaines de formations en ligne dans divers domaines et apprenez à votre rythme avec des experts.
        </p>
        <button class="cta-button">Démarrer votre inscription</button>
        </div>
      </div>
      <!-- Right image -->
      <div class="hero-image-container">
        <img src="../../images/mahila.png" alt="Student learning" class="hero-image">

      </div>
    </div>
  </section>
</template>

<script>
export default {
  name: 'HeroSection'
}
</script>

<style>
/* Base styles */
.hero-section {
  position: relative;
  overflow: hidden;
  background-color: #f7f8f9;
  padding: 0px 0;
  
}

.hero-container {
  max-width: 1200px;
  margin: 0 auto;
  padding: 0 20px;
  display: flex;
  flex-wrap: wrap;
  align-items: center;
}

.hero-content {
  flex: 1;
  min-width: 300px;
  padding-right: 40px;
  margin-top: -80px;
}

.hero-image-container {
  flex: 1;
  min-width: 300px;
  position: relative;
  padding: 40px 0;
}
.cta-button {
  padding: 0.8rem ;
  background-color: var(--secondary-color);
  color: white;
  border: none;
  border-radius: 20px;
  font-size: 1rem;
  cursor: pointer;
  transition: background-color 0.3s ease;
}
/* Discount badge */
.discount-badge {
  display: inline-flex;
  align-items: center;
  background-color: #ebf4ff;
  color: #2b6cb0;
  padding: 8px 16px;
  border-radius: 9999px;
  font-size: 14px;
  font-weight: 600;
  margin-bottom: 24px;
}

.check-icon {
  width: 16px;
  height: 16px;
  fill: currentColor;
  margin-right: 8px;
}

/* Typography */
.hero-title {
  font-size: 48px;
  font-weight: 700;
  color: #1a202c;
  line-height: 1.2;
  margin-bottom: 20px;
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
  flex-wrap: wrap;
  gap: 16px;
  margin-bottom: 40px;
}

.feature-item {
  display: flex;
  align-items: center;
  color: #4a5568;
}


/* Stats */
.stats-container {
  display: flex;
  gap: 40px;
}

.stat-item {
  display: flex;
  flex-direction: column;
}

.stat-number {
  font-size: 32px;
  font-weight: 700;
  color: #1a202c;
  margin-bottom: 4px;
}

.stat-label {
  font-size: 16px;
  color: #718096;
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

/* Decorative circles */
.decorative-circle {
  position: absolute;
  border-radius: 9999px;
  z-index: 0;
}

/* Responsive adjustments */
@media (max-width: 768px) {
  .hero-content {
    padding-right: 0;
    margin-bottom: 40px;
  }
  
  .hero-title {
    font-size: 26px;
    margin-top: 100px;
  }
  
  .hero-image-container {
    padding: 20px 0;
  }
}
</style>