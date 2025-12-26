<template>
     <section class="categories">
        <div class="section-title">
            <p>Nos formations dans les domaines les plus demandés</p>
            <h3>Catégories <span style="color: #006633;">populaires</span></h3>
        </div>
        <div class="category-grid">
            <div class="category-card1">
                <div class="category-info">
                    <h3>Recrutement</h3>
                    <p>24 formations</p>
                </div>
            </div> 
            <div class="category-card2">
                <div class="category-info">
                    <h3>Coaching</h3>
                    <p>18 formations</p>
                </div>
            </div>
            <div class="category-card3">
                <div class="category-info">
                    <h3>Audit</h3>
                    <p>15 formations</p>
                </div>
            </div>
            <div class="category-card4">  
                <div class="category-info4">
                    <h3>Planication</h3>
                    <p>22 formations</p>
                </div>
            </div>
        </div>
    </section>
</template>
<script>
export default {
    name: 'CategoriesSection'
}
</script>
<style scoped>
.categories {
    padding: 4rem 5%;
    max-width: 1400px;
    margin: 0 auto;
    background-color:#f7f8f9;
}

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

.category-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
    gap: 2rem;
    
}

.category-card1 {
    background-color: var(--primary-color);
    overflow: hidden;
    border-radius: 12px;
    padding: 2rem 1.5rem;
    text-align: center;
    box-shadow: var(--box-shadow);
    transition: var(--transition);
    
}
.category-card2 {
    background-color: var(--black);
    overflow: hidden;
    border-radius: 12px;
    padding: 2rem 1.5rem;
    text-align: center;
    box-shadow: var(--box-shadow);
    transition: var(--transition);
    
}
.category-card3 {
    background-color: var(--secondary-color);
    overflow: hidden;
    border-radius: 12px;
    padding: 2rem 1.5rem;
    text-align: center;
    box-shadow: var(--box-shadow);
    transition: var(--transition);
    
}
.category-card4 {
    background-color: var(--beige-color);
    overflow: hidden;
    border-radius: 12px;
    padding: 2rem 1.5rem;
    text-align: center;
    box-shadow: var(--box-shadow);
    transition: var(--transition);
    
}
.category-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 20px rgba(0, 0, 0, 0.15);
}


.category-info h3 {
    margin-bottom: 0.5rem;
    font-size: 1.2rem;
    font-weight: 700;
    color: var(--white);
}

.category-info p {
    color: var(--white);
    font-size: 0.9rem;
}

.category-info4 h3 {
    margin-bottom: 0.5rem;
    font-size: 1.2rem;
    font-weight: 700;
    color: var(--black);
}

.category-info4 p {
    color: var(---black);
    font-size: 0.9rem;
}

</style>