<template>
     <section class="cta">
        <div class="cta-container">
            <div class="section-title">
                <h3>Prêt à développer vos compétences ?</h3>
                <p>Rejoignez notre communauté d'apprenants et accédez à des centaines de formations de qualité dans plusieurs domaines.</p>
            
            </div>
            <div class="cta-buttons">
                <button class="cta-btn btn-primary01"><a href="/formation">Parcourir les formations</a></button>
                <button class="cta-btn btn-secondary02"><a href="/formulaire">Devenir formateur</a></button>
            </div>
        </div>
    </section>
</template>
<script>
export default {
    name: 'CTASection'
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
.cta {
    padding: 5rem 5%;
    color: var(--black);
    text-align: center;
    background-color: #f7f8f9;
}

.cta-container {
    max-width: 800px;
    margin: 0 auto;
}

.cta h3 {
    font-size: 2rem;
    margin-bottom: 1.5rem;
}

.cta p {
    font-size: 1.2rem;
    margin-bottom: 2rem;
    line-height: 1.6;
}

.cta-buttons {
    display: flex;
    justify-content: center;
    gap: 1rem;
}

.cta-btn {
    padding: 0.75rem 2rem;
    border-radius: 5px;
    font-weight: 500;
    cursor: pointer;
    transition: var(--transition);
    font-size: 1rem;
}

.btn-primary01 {
    background-color: var(--primary-color);
    color: var(--white);
    border: 2px solid var(--primary-color);
}

.btn-primary01:hover {
    background-color: var(--primary-color);
    color: var(--white);
}

.btn-secondary02 {
    background-color: var(--white);
    border: 2px solid var(--primary-color);
}

.btn-secondary02 a {
    text-decoration: none;
    color: var(--primary-color);
}

.btn-secondary02:hover {
    background-color: var(--white);
    color: var(--primary-color);
}
</style>