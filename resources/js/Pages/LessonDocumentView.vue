<template>
  <div>
    <Navbar />
    <div class="doc-view-container">
      <h2 class="doc-title">{{ lecon.titre }}</h2>
      <div class="doc-viewer">
        <iframe
          v-if="isPdf"
          :src="`/storage/${lecon.document_url}#toolbar=1`"
          width="100%"
          height="700px"
          frameborder="0"
        ></iframe>
        <iframe
          v-else
          :src="googleDocViewer"
          width="100%"
          height="700px"
          frameborder="0"
        ></iframe>
      </div>
    </div>
    <Footer />
  </div>
</template>

<script>
import Navbar from '/resources/js/Pages/NavBar.vue';
import Footer from '/resources/js/Pages/Footer.vue';

export default {
  name: 'LessonDocumentView',
  components: { Navbar },
  props: {
    lecon: Object
  },
  computed: {
    isPdf() {
      return this.lecon.document_url && this.lecon.document_url.endsWith('.pdf');
    },
    googleDocViewer() {
      return `https://docs.google.com/gview?url=${window.location.origin}/storage/${this.lecon.document_url}&embedded=true`;
    },
  },
};
</script>

<style scoped>
.doc-view-container {
  max-width: 1080px;
  margin: 2rem auto;
  background: #fff;
  border-radius: 12px;
  box-shadow: 0 4px 32px rgba(0,0,0,0.07);
  padding: 2rem;
}
.doc-title {
  text-align: center;
  margin-bottom: 2rem;
  font-size: 2rem;
  font-weight: 700;
}
.doc-viewer {
  width: 100%;
  min-height: 700px;
  border: 1px solid #e5e7eb;
  border-radius: 8px;
  background: #f9fafb;
  overflow: hidden;
}
</style>