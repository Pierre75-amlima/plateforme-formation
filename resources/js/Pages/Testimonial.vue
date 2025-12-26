<template>
    <section class="testimonials">
        <div class="testimonials-container">
            <div class="section-title">
                <h3>Ce que disent nos étudiants</h3>
                
            </div>
            <div class="testimonial-grid">
                <div class="testimonial-card">
                    <div class="testimonial-content">
                        <p>Les formations sur AgriLearn m'ont permis d'acquérir des compétences pratiques que j'ai pu immédiatement appliquer dans mon exploitation. La qualité du contenu est exceptionnelle.</p>
                    </div>
                    <div class="testimonial-author">
                        <div class="author-info">
                            <h5>Thomas Leroy</h5>
                        </div>
                    </div>
                </div>
                <div class="testimonial-card">
                    <div class="testimonial-content">
                        <p>En tant que débutant dans le domaine agricole, j'ai trouvé les cours très accessibles et bien structurés. Les formateurs sont disponibles et répondent rapidement aux questions.</p>
                    </div>
                    <div class="testimonial-author">
                        <div class="author-info">
                            <h5>Sophie Dubois</h5>
                        </div>
                    </div>
                </div>
                <div class="testimonial-card">
                    <div class="testimonial-content">
                        <p>La plateforme est intuitive et les formations sont de haute qualité. J'ai particulièrement apprécié les études de cas concrets qui illustrent parfaitement les concepts théoriques.</p>
                    </div>
                    <div class="testimonial-author">
                        <div class="author-info">
                            <h5>Marc Bertrand</h5>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</template>
<script>
export default {
    name: 'TestimonialSection'
}
</script>
<style scoped>
.section-title {
    text-align: center;
    margin-bottom: 3rem;
}

.section-title h3 {
    font-size: 2rem;
    color: var(--black);
    margin-bottom: 1rem;
    font-weight: 700;
}

.section-title p {
    color: var(--gray-color);
    max-width: 700px;
    margin: 0 auto;
}
.testimonials {
    padding: 4rem 5%;
    background-color: var(--white);
}

.testimonials-container {
    max-width: 1400px;
    margin: 0 auto;
}

.testimonial-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
    gap: 2rem;
}

.testimonial-card {
    background-color: var(--beige-color);
    padding: 2rem;
    border-radius: 10px;
    position: relative;
}

.testimonial-card::before {
    content: '"';
    position: absolute;
    top: 1rem;
    left: 1rem;
    font-size: 4rem;
    color: rgba(0, 0, 0, 0.1);
    font-family: serif;
    line-height: 1;
}

.testimonial-content {
    margin-bottom: 1.5rem;
    font-style: italic;
    color: var(--black);
    position: relative;
    z-index: 1;
}

.testimonial-author {
    display: flex;
    align-items: center;
}

.testimonial-author img {
    width: 50px;
    height: 50px;
    border-radius: 50%;
    margin-right: 1rem;
}

.author-info h5 {
    margin-bottom: 0.50rem;
    color: var(--black);
    font-weight: 700;
}

.author-info p {
    font-size: 1.2rem;
    color: var(--gray-color);
}
@media (max-width: 480px) {
    /* Pour les smartphones */
    
    .testimonial-grid {
        grid-template-columns: 1fr;
    }
    
    .testimonial-card {
        padding: 1.5rem;
    }
    
    .testimonial-author img {
        width: 40px;
        height: 40px;
    }
}

@media (max-width: 320px) {
    /* Pour les très petits smartphones */
    
    .testimonial-content {
        font-size: 0.9rem;
    }
    
    .author-info h5 {
        font-size: 0.9rem;
    }
    
    .author-info p {
        font-size: 0.8rem;
    }
}
</style>