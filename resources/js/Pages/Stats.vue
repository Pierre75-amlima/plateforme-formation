<template>
    <section class="stats" ref="statsSection">
        <div class="stats-container">
            <div class="stat-item">
                <h3>{{ formationsCount }}</h3>
                <p>Formations disponibles</p>
            </div>
            <div class="stat-item">
                <h3>{{ studentsCount }}</h3>
                <p>Étudiants inscrits</p>
            </div>
            <div class="stat-item">
                <h3>{{ expertsCount }}</h3>
                <p>Experts formateurs</p>
            </div>
            <div class="stat-item">
                <h3>{{ satisfactionCount }}%</h3>
                <p>Satisfaction</p>
            </div>
        </div>
    </section>
</template>

<script>
export default {
    name: 'StatsSection',
    data() {
        return {
            formationsCount: 0,
            studentsCount: 0,
            expertsCount: 0,
            satisfactionCount: 0,
            targetValues: {
                formations: 250,
                students: 15000,
                experts: 50,
                satisfaction: 98
            },
            animationStarted: false,
            observer: null
        }
    },
    methods: {
        animateCount(start, end, property, duration = 2000) {
            const range = end - start;
            const startTime = performance.now();
            const step = (timestamp) => {
                const progress = Math.min((timestamp - startTime) / duration, 1);
                const currentValue = Math.floor(start + progress * range);
                
                this[property] = currentValue;
                
                if (progress < 1) {
                    requestAnimationFrame(step);
                } else {
                    // Ajout du '+' ou '%' à la fin de l'animation
                    if (property === 'satisfactionCount') {
                        this[property] = currentValue;
                    } else if (property === 'studentsCount') {
                        this[property] = currentValue.toLocaleString() + '+';
                    } else {
                        this[property] = currentValue + '+';
                    }
                }
            };
            
            requestAnimationFrame(step);
        },
        startCounters() {
            if (!this.animationStarted) {
                this.animateCount(0, this.targetValues.formations, 'formationsCount');
                this.animateCount(0, this.targetValues.students, 'studentsCount');
                this.animateCount(0, this.targetValues.experts, 'expertsCount');
                this.animateCount(0, this.targetValues.satisfaction, 'satisfactionCount');
                this.animationStarted = true;
            }
        },
        initIntersectionObserver() {
            this.observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        this.startCounters();
                        this.observer.disconnect();
                    }
                });
            }, { threshold: 0.5 });
            
            this.observer.observe(this.$refs.statsSection);
        }
    },
    mounted() {
        this.initIntersectionObserver();
    },
    beforeDestroy() {
        if (this.observer) {
            this.observer.disconnect();
        }
    }
}
</script>

<style scoped>
.stats {
    padding: 3rem 5%;
    background-color: var(--secondary-color);
    color: var(--white);
}

.stats-container {
    max-width: 1400px;
    margin: 0 auto;
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 2rem;
    text-align: center;
}

.stat-item h3 {
    font-size: 2.5rem;
    margin-bottom: 0.5rem;
    transition: all 0.3s ease;
}

.stat-item p {
    font-size: 1rem;
    opacity: 0.8;
}

.stat-item:hover h3 {
    transform: scale(1.1);
}

@media (max-width: 480px) {
    .stats-container {
        grid-template-columns: 1fr;
        gap: 1.5rem;
    }
    
    .stat-item h3 {
        font-size: 1.8rem;
    }
    
    .stat-item p {
        font-size: 0.9rem;
    }
}

@media (max-width: 320px) {
    .stats {
        padding: 1.5rem 5%;
    }
    
    .stat-item h3 {
        font-size: 1.5rem;
    }
}
</style>