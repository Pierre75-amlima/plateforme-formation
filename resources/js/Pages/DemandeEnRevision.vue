<template>
  <div class="revision-page">
    <NavBar />
    <section class="revision-section">
      <div class="revision-container">
        <h2>Votre demande est en révision</h2>
        <p>
          Merci d’avoir soumis votre demande pour devenir formateur.<br>
          Notre équipe va l’examiner et vous recevrez un email dès qu’une décision sera prise.<br>
          <strong>Vous pourrez vous connecter une fois votre demande validée.</strong>
        </p>
        <router-link to="/">Retour à l’accueil</router-link>
      </div>
    </section>
    <Footer />
  </div>
</template>

<script>
import NavBar from '/resources/js/Pages/NavBar.vue';
import Footer from '/resources/js/Pages/Footer.vue';

export default {
  name: "DemandeEnRevision",
  components: {
    NavBar,
    Footer,
  },
};
</script>

<style scoped>
.revision-container {
  max-width: 500px;
  margin: 60px auto;
  padding: 32px;
  background: #fff;
  border-radius: 12px;
  box-shadow: 0 2px 16px rgba(0,0,0,0.07);
  text-align: center;
}
h2 {
  color: #2d7a2d;
  margin-bottom: 18px;
}
</style>