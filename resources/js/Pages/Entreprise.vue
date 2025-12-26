<template>
  <div class="page-root">
    <NavBar />

    <!-- CONTENT WRAPPER -->
    <main class="content-wrapper">

      <!-- TOP HERO (3-column layout like the image) -->
      <section class="hero-grid">
        <!-- Left: Qui sommes-nous -->
        <div class="who">
          <h1 class="who-title">Qui sommes-nous ?</h1>
          <p class="who-text">
            Fondé en 2022, Agrivision Holding est un cabinet de conseils en stratégie, en gouvernance d’entreprise, de formation et de recrutement du personnel et plus généralement de Solutions RH.
            Nous croyons en la puissance de la collaboration et de l’innovation pour créer des solutions qui transforment réellement nos clients.
            Agrivision Holding est un cabinet de conseils en stratégie, en gouvernance d’entreprise, de formation et de recrutement du personnel et plus généralement de Solutions RH.
            Nous croyons en la puissance de la collaboration et de l’innovation pour créer des solutions qui transforment réellement nos clients.
          </p>
        </div>

        <!-- Middle: Card / Visuel + domaines d'expertise -->
        <div class="expertise-card">
          <!-- placeholder image box to match maquette -->
          <div class="expertise-visual">
            <!-- you can replace this with an <img> if you have one -->
            <div class="logo-box">Agrivision<br/><span>HOLDING</span></div>
            <div class="expertise-list">
              <h4>NOS DOMAINES D'EXPERTISE</h4>
              <ul>
                <li>Gouvernance d’entreprise</li>
                <li>Recrutement</li>
                <li>Interim AIH</li>
                <li>Développement organisationnel</li>
                <li>Marketing & Communication</li>
                <li>Commerce international</li>
                <li>Feasibility plan</li>
                <li>Strategic plan / Business plan</li>
              </ul>
            </div>
          </div>
        </div>

        <!-- Right: Vision + Slogan -->
        <aside class="vision-block">
          <div class="vision-box">
            <h3>Vision</h3>
            <p class="vision-text">
              "Être un leader mondial reconnu pour son expertise en conseil stratégique et en renforcement des compétences des organisations et de leurs équipes."
            </p>
          </div>

          <div class="slogan-box">
            <h4>Notre Slogan</h4>
            <p class="slogan-text">"A higher vision of your organization"</p>
          </div>
        </aside>
      </section>

      <!-- SECTION: Nos services (cards) -->
      <section class="section services-section">
        <h2 class="section-title">Nos services</h2>
        <div class="services-grid">
          <article class="service-card">
            <h3>Solutions RH Intégrées</h3>
            <p>Recrutement sur mesure, gestion des talents et développement des compétences pour construire des équipes performantes.</p>
          </article>

          <article class="service-card">
            <h3>Conseil en Stratégie</h3>
            <p>Nous accompagnons les entreprises dans la définition et la mise en œuvre de stratégies gagnantes pour une croissance durable et compétitive.</p>
          </article>

          <article class="service-card">
            <h3>Gouvernance d’Entreprise</h3>
            <p>Optimisation des structures de gouvernance pour aligner les intérêts des parties prenantes et améliorer la performance organisationnelle.</p>
          </article>

          <article class="service-card">
            <h3>Formation Executive</h3>
            <p>Programmes de formation sur mesure pour leaders et managers, combinant expertise sectorielle et méthodes pédagogiques innovantes.</p>
          </article>
        </div>
      </section>

      <!-- SECTION: Missions + Achievements (side-by-side on desktop) -->
      <section class="section mission-achievements">
        <div class="missions-card">
          <h2>Missions</h2>
          <ul class="missions-list">
            <li>Accompagner les entreprises à l’échelle locale et internationale dans leur transformation et leur montée en compétence.</li>
            <li>Développer des solutions de formation et de conseil de haut niveau pour optimiser la performance des organisations.</li>
            <li>Concevoir et piloter des projets stratégiques d’envergure en apportant une expertise reconnue et innovante.</li>
            <li>Renforcer les capacités des dirigeants et des équipes pour relever leurs défis avec succès et atteindre leurs objectifs.</li>
          </ul>
        </div>

        <div class="achievements-card">
          <h2>Nos réalisations</h2>
          <div class="achievements-grid">
            <div class="ach-card">
              <div class="ach-number">521</div>
              <div class="ach-label">Entreprises en collaboration avec nous</div>
            </div>
            <div class="ach-card">
              <div class="ach-number">98%</div>
              <div class="ach-label">Satisfaction client</div>
            </div>
            <div class="ach-card">
              <div class="ach-number">15</div>
              <div class="ach-label">Hard Workers</div>
            </div>
          </div>
        </div>
      </section>

      <!-- CTA -->
      <section class="section cta-section">
        <div class="cta-inner">
          <h2>Prêt à collaborer avec nous ?</h2>
          <p class="cta-sub">Contactez notre équipe</p>
          <a class="btn-action" href="https://agrivisionholding.com/" target="_blank" rel="noopener noreferrer">Contactez notre équipe</a>
        </div>
      </section>

    </main>

    <Footer />
  </div>
</template>

<script>
import NavBar from '@/Pages/NavBar.vue';
import Footer from '@/Pages/Footer.vue';

export default {
  name: "Entreprise",
  components: {
    NavBar,
    Footer
  }
};
</script>

<style scoped>
/* ---------- ROOT ---------- */
.page-root {
  display: flex;
  flex-direction: column;
  min-height: 100vh;
  background: #ffffff;
}

/* keep main content flexible so footer stays after content */
.content-wrapper {
  width: 100%;
  max-width: 1200px;
  margin: 0 auto;
  padding: 2.5rem 1.25rem;
  box-sizing: border-box;
  flex: 1 0 auto;
}

/* ---------- HERO GRID (3 columns) ---------- */
.hero-grid {
  display: grid;
  grid-template-columns: 1fr 420px 360px;
  gap: 1.75rem;
  align-items: start;
  margin-bottom: 2.5rem;
}

/* Left: Qui sommes-nous */
.who {
  background: transparent;
  padding: 1rem 0.25rem;
}
.who-title {
  font-size: 2rem;
  font-weight: 800;
  color: #0d2e4d; /* deep-blue title like maquette */
  margin-bottom: 1rem;
}
.who-text {
  color: #374151;
  line-height: 1.7;
  font-size: 1rem;
  max-width: 100%;
}

/* Middle: expertise card */
.expertise-card {
  display: flex;
  justify-content: center;
  align-items: flex-start;
}
.expertise-visual {
  width: 100%;
  background: #fff;
  border-radius: 12px;
  padding: 1.2rem;
  box-shadow: 0 10px 24px rgba(13,46,77,0.08);
  border-left: 6px solid #103F69;
}

/* logo area inside visual */
.logo-box {
  height: 90px;
  background: linear-gradient(135deg,#103F69 0%, #0d2e4d 100%);
  color: #fff;
  display: flex;
  align-items: center;
  justify-content: center;
  font-weight: 800;
  border-radius: 8px;
  font-size: 1.1rem;
  text-align: center;
  padding: 0.5rem;
  margin-bottom: 0.9rem;
}
.logo-box span { font-weight: 700; font-size: 0.85rem; opacity: 0.9; }

/* list */
.expertise-list h4 {
  margin: 0 0 0.6rem 0;
  font-size: 0.95rem;
  color: #0d2e4d;
  font-weight: 700;
}
.expertise-list ul {
  list-style: none;
  padding: 0;
  margin: 0;
  column-count: 1;
}
.expertise-list li {
  font-size: 0.92rem;
  color: #374151;
  padding: 0.25rem 0;
  border-bottom: 1px dashed rgba(16,63,105,0.06);
}

/* Right: vision + slogan */
.vision-block {
  display: flex;
  flex-direction: column;
  gap: 1rem;
}
.vision-box, .slogan-box {
  background: #f8fafc;
  padding: 1rem;
  border-radius: 10px;
  border: 1px solid rgba(16,63,105,0.06);
  box-shadow: 0 6px 18px rgba(13,46,77,0.03);
}
.vision-box h3 {
  margin: 0 0 0.5rem 0;
  color: #0d2e4d;
  font-weight: 800;
}
.vision-text {
  font-size: 0.98rem;
  color: #374151;
  font-style: italic;
  margin: 0;
}
.slogan-box h4 {
  margin: 0 0 0.3rem 0;
  color: #0d2e4d;
  font-weight: 800;
}
.slogan-text {
  margin: 0;
  font-weight: 700;
  color: #1f2937;
}

/* ---------- SERVICES ---------- */
.section {
  margin-top: 1.5rem;
  margin-bottom: 1.5rem;
}
.section-title {
  display: inline-block;
  font-size: 1.4rem;
  font-weight: 800;
  color: #0d2e4d;
  margin-bottom: 1rem;
  padding-bottom: 0.4rem;
  border-bottom: 4px solid #103F69;
}

/* services grid */
.services-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
  gap: 1.25rem;
  margin-top: 1rem;
}
.service-card {
  background: #ffffff;
  padding: 1.25rem;
  border-radius: 12px;
  border-left: 4px solid #103F69;
  box-shadow: 0 8px 18px rgba(13,46,77,0.04);
  transition: transform .18s ease, box-shadow .18s ease;
}
.service-card h3 {
  margin: 0 0 0.5rem 0;
  font-size: 1.05rem;
  color: #0d2e4d;
  font-weight: 800;
}
.service-card p {
  margin: 0;
  color: #4b5563;
  font-size: 0.95rem;
}
.service-card:hover {
  transform: translateY(-6px);
  box-shadow: 0 18px 38px rgba(13,46,77,0.08);
}

/* ---------- MISSION + ACHIEVEMENTS ---------- */
.mission-achievements {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 1.25rem;
  align-items: start;
  margin-top: 2rem;
}

/* missions */
.missions-card {
  background: #ffffff;
  padding: 1.5rem;
  border-radius: 12px;
  box-shadow: 0 10px 24px rgba(13,46,77,0.04);
  border-left: 6px solid #16a34a;
}
.missions-card h2 {
  margin: 0 0 0.75rem 0;
  color: #0d2e4d;
  font-size: 1.15rem;
}
.missions-list {
  list-style: none;
  padding: 0;
  margin: 0;
}
.missions-list li {
  position: relative;
  padding-left: 1.6rem;
  margin-bottom: 0.9rem;
  color: #374151;
  line-height: 1.6;
  font-size: 0.98rem;
}
.missions-list li:before {
  content: "✓";
  position: absolute;
  left: 0;
  top: 0;
  color: #16a34a;
  font-weight: 700;
}

/* achievements */
.achievements-card {
  background: linear-gradient(180deg,#103F69 0%, #0d2e4d 100%);
  color: #fff;
  padding: 1.25rem;
  border-radius: 12px;
  box-shadow: 0 10px 24px rgba(13,46,77,0.12);
}
.achievements-card h2 {
  margin: 0 0 0.75rem 0;
  color: #fff;
  font-size: 1.15rem;
}
.achievements-grid {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 0.9rem;
}
.ach-card {
  background: rgba(255,255,255,0.08);
  padding: 1rem;
  border-radius: 10px;
  text-align: center;
  border: 1px solid rgba(255,255,255,0.08);
}
.ach-number {
  font-size: 2rem;
  font-weight: 800;
  margin-bottom: 0.25rem;
}
.ach-label {
  font-size: 0.9rem;
  color: rgba(255,255,255,0.9);
}

/* ---------- CTA ---------- */
.cta-section {
  margin-top: 2rem;
}
.cta-inner {
  background: #fff;
  padding: 1.5rem;
  border-radius: 12px;
  text-align: center;
  box-shadow: 0 8px 20px rgba(13,46,77,0.04);
}
.cta-inner h2 {
  font-size: 1.4rem;
  margin-bottom: 0.4rem;
  color: #0d2e4d;
}
.cta-sub {
  margin: 0 0 1rem 0;
  color: #4b5563;
  font-weight: 600;
}
.btn-action {
  display: inline-block;
  background: linear-gradient(135deg,#16a34a 0%, #15803d 100%);
  color: #fff;
  padding: 0.85rem 1.6rem;
  border-radius: 999px;
  font-weight: 700;
  text-decoration: none;
  box-shadow: 0 10px 26px rgba(22,163,74,0.18);
}

/* ---------- RESPONSIVE ---------- */
@media (max-width: 1100px) {
  .hero-grid {
    grid-template-columns: 1fr 360px;
  }
  .vision-block { display: none; } /* vision moves under later for smaller screens */
  .mission-achievements {
    grid-template-columns: 1fr;
  }
  .achievements-grid {
    grid-template-columns: repeat(3, 1fr);
  }
}

@media (max-width: 900px) {
  .hero-grid {
    grid-template-columns: 1fr;
    gap: 1rem;
  }
  .expertise-card {
    order: 2;
  }
  .who {
    order: 1;
  }
  .vision-block {
    display: block;
    order: 3;
  }
  .achievements-grid {
    grid-template-columns: repeat(3, 1fr);
    gap: 0.65rem;
  }
}

@media (max-width: 600px) {
  .content-wrapper { padding: 1.25rem; }
  .achievements-grid {
    grid-template-columns: repeat(1, 1fr);
  }
  .services-grid {
    grid-template-columns: 1fr;
  }
  .logo-box { height: 70px; font-size: 0.95rem; }
  .who-title { font-size: 1.45rem; }
  .who-text { font-size: 0.95rem; }
  .section-title { font-size: 1.1rem; border-bottom-width: 3px; }
  .service-card { padding: 1rem; }
  .mission-achievements { gap: 1rem; }
}
</style>
