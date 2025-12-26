<template>
    <div>
    <NavBar /> 
    <Hero />
    <Courses />
    <categories />
    <WhyUs />
    <Stats />
    <CTA />
    <Testimonial />
    <Footer />
    </div>
</template>
   
<script>
  import NavBar from '/resources/js/Pages/NavBar.vue';
  import Hero from '/resources/js/Pages/Hero.vue';
  import Courses from '/resources/js/Pages/Courses.vue';
  import Categories from '/resources/js/Pages/Categories.vue';
  import WhyUs from '/resources/js/Pages/WhyUs.vue';
  import Stats from '/resources/js/Pages/Stats.vue';
  import CTA from '/resources/js/Pages/CTA.vue';
  import Testimonial from '/resources/js/Pages/Testimonial.vue';
  import Footer from '/resources/js/Pages/Footer.vue';
  
  export default {
    name: "HomePage",
    components: {
    NavBar,
    Hero,
    Courses,
    Categories,
    WhyUs,
    Stats,
    CTA,
    Testimonial,
    Footer,
    },
  };
</script>
  
    