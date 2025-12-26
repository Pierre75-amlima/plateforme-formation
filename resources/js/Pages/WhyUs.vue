<template>
    <section class="why-agrivision">
        <div>
            <div class="section-title">
                <h3>Pourquoi choisir <span style="color: #006633;">Agrivision</span> ?</h3>
                <p>Découvrez ce qui fait de notre académie le meilleur choix pour vos formations</p>
            </div>
            <br> 
            <div class="reasons-grid">
                <div>
                    <div class="reason-icon">
                        <font-awesome-icon :icon="faCertificate" />
                    </div>
                    <h4>Certifications reconnues</h4>
                    <p>Obtenez des certifications valorisantes reconnues par les professionnels de votre domaine.</p>
                </div>
                <div>
                    <div class="reason-icon">
                        <font-awesome-icon :icon="faLaptop" />
                    </div>
                    <h4>Flexibilité totale</h4>
                    <p>Apprenez à votre rythme, quand vous voulez et où vous voulez grâce à notre plateforme accessible 24h/24.</p>
                </div>
                <div>
                    <div class="reason-icon">
                        <font-awesome-icon :icon="faChalkboardTeacher" />
                    </div>
                    <h4>Experts du secteur</h4>
                    <p>Nos formateurs sont des professionnels reconnus dans leurs domaines avec des années d'expérience.</p>
                </div>
            </div>
        </div>
    </section>
</template>
<script>
import { FontAwesomeIcon } from '@fortawesome/vue-fontawesome';
import { faCertificate, faLaptop, faChalkboardTeacher } from '@fortawesome/free-solid-svg-icons';
export default {
    name: 'WhyUsSection',
    components: {
        FontAwesomeIcon
    },
    data() {
        return {
            faCertificate,
            faLaptop,
            faChalkboardTeacher
        };
    }
}
</script>
<style scoped>
.why-agrivision {
    padding: 4rem 5%;
    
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


.reasons-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 2rem;
    max-width: 1400px;
    margin: 0 auto;
}

.reasons-grid > div {
    background-color: var(--white);
    padding: 2rem;
    border-radius: 10px;
    text-align: center;
    box-shadow: var(--box-shadow);
    transition: var(--transition);
    display: flex;
    flex-direction: column;
    align-items: center;
}

.reasons-grid > div:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 20px rgba(0, 0, 0, 0.15);
}

.reason-icon {
    color: var(--secondary-color);
    font-size: 3rem;
    margin-bottom: 1rem;
    display: flex;
    align-items: center;
    justify-content: center;
    width: 70px;
    height: 70px;
    border-radius: 50%;
    background-color: rgba(var(--secondary-color-rgb), 0.1);
}

.reasons-grid h4 {
    margin-bottom: 0.75rem;
    color: var(---black);
    font-size: 1.2rem;
    font-weight: 600;
    text-align: center;
}

.reasons-grid p {
    color: var(--dark-color);
    line-height: 1.6;
    font-size: 1rem;
    text-align: center;
    max-width: 250px; /* Ensures text doesn't stretch too wide */
}

/* Responsive */
@media (max-width: 768px) {
    .reasons-grid {
        grid-template-columns: 1fr;
    }

    .reasons-grid p {
        max-width: 100%; /* Allow text to take full width on smaller screens */
    }
}
</style>