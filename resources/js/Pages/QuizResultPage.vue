<template>
    <Navbar />
    <div class="quiz-result-container">
        <div class="result-header">
            <div class="result-icon">
                <i :class="result.passed ? 'fas fa-check-circle' : 'fas fa-times-circle'"></i>
            </div>
            <h1>{{ result.passed ? 'Félicitations !' : 'Échec du Quiz' }}</h1>
            <p class="result-message">
                {{ result.passed ? 'Vous avez réussi ce quiz avec succès.' : 'Vous n\'avez pas atteint le score requis. Vous pouvez retenter le quiz.' }}
            </p>
        </div>

        <div class="result-details">
            <div class="score-card">
                <h2>Résultats du Quiz</h2>
                <div class="score-info">
                    <div class="score-item">
                        <span class="label">Score obtenu :</span>
                        <span class="value">{{ result.score }}%</span>
                    </div>
                    <div class="score-item">
                        <span class="label">Score requis :</span>
                        <span class="value">{{ quiz.passing_score }}%</span>
                    </div>
                    <div class="score-item">
                        <span class="label">Temps pris :</span>
                        <span class="value">{{ formatTime(result.time_taken) }}</span>
                    </div>
                    <div class="score-item">
                        <span class="label">Réponses correctes :</span>
                        <span class="value">{{ result.correct_answers }}/{{ result.total_questions }}</span>
                    </div>
                </div>
            </div>

            <div class="certificate-section" v-if="result.passed && certificate">
                <div class="certificate-card">
                    <h3><i class="fas fa-certificate"></i> Certificat obtenu !</h3>
                    <p>Vous avez obtenu un certificat pour avoir réussi ce quiz.</p>
                    <div class="certificate-actions">
                        <button class="btn-download" @click="downloadCertificate">
                            <i class="fas fa-download"></i> Télécharger
                        </button>
                        <button class="btn-email" @click="resendCertificateEmail">
                            <i class="fas fa-envelope"></i> Renvoyer par email
                        </button>
                    </div>
                </div>
            </div>

            <div class="answers-review" v-if="showAnswers">
                <h3>Révision des réponses</h3>
                <div class="question-review" v-for="(question, index) in quiz.questions" :key="index">
                    <div class="question-text">{{ question.question }}</div>
                    <div class="options-review">
                        <div
                            v-for="(option, optIndex) in question.options"
                            :key="optIndex"
                            class="option-review"
                            :class="{
                                correct: question.correct_answers.includes(option),
                                selected: result.answers.includes(option),
                                'selected-correct': question.correct_answers.includes(option) && result.answers.includes(option),
                                'selected-wrong': !question.correct_answers.includes(option) && result.answers.includes(option)
                            }"
                        >
                            <i :class="getOptionIcon(option, question.correct_answers, result.answers)"></i>
                            {{ option }}
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="result-actions">
            <button class="btn-primary" @click="retakeQuiz" v-if="!result.passed && canRetake">
                <i class="fas fa-redo"></i> Refaire le Quiz
            </button>
            <button class="btn-secondary" @click="goToCourse">
                <i class="fas fa-arrow-left"></i> Retour au Cours
            </button>
            <button class="btn-outline" @click="toggleAnswers" v-if="!showAnswers">
                <i class="fas fa-eye"></i> Voir les réponses
            </button>
            <button class="btn-outline" @click="toggleAnswers" v-else>
                <i class="fas fa-eye-slash"></i> Masquer les réponses
            </button>
        </div>
    </div>
    <Footer />
</template>

<script>
import { ref, onMounted } from 'vue'
import { usePage } from '@inertiajs/vue3'
import Navbar from '/resources/js/Pages/NavBar.vue'
import Footer from '/resources/js/Pages/Footer.vue'
import axios from 'axios'

export default {
    name: 'QuizResultPage',
    components: {
        Navbar,
        Footer
    },
    setup() {
        const page = usePage()
        const route = page.props.route || {}
        const router = page.props.router || page.router || {}

        const result = ref({})
        const quiz = ref({})
        const certificate = ref(null)
        const showAnswers = ref(false)
        const canRetake = ref(true)

        const loadResult = async () => {
            try {
                const quizId = route.params.id
                // Get the quiz data first
                const quizData = page.props.quiz

                // Get the latest result for this quiz - need to get results for the course
                const courId = quizData.cour_id
                const response = await axios.get(`/api/quiz/cours/${courId}/results`)
                const results = response.data.results

                // Find the most recent result for this specific quiz
                const quizResults = results.filter(r => r.cour_id === courId).sort((a, b) => new Date(b.created_at) - new Date(a.created_at))

                if (quizResults && quizResults.length > 0) {
                    result.value = quizResults[0] // Most recent result
                    quiz.value = {
                        id: quizId,
                        passing_score: quizData.passing_score || 70,
                        questions: [{
                            question: quizData.question,
                            options: JSON.parse(quizData.options || '[]'),
                            correct_answers: JSON.parse(quizData.correct_answers || '[]')
                        }]
                    }

                    // Check if certificate was earned
                    if (result.value.passed) {
                        // Try to get certificate info
                        try {
                            const certResponse = await axios.get('/api/certificats')
                            const userCertificates = certResponse.data.certificates || []
                            certificate.value = userCertificates.find(cert => cert.cour_id === result.value.cour_id)
                        } catch (certError) {
                            console.log('No certificate found')
                        }
                    }

                    // Check if user can retake
                    canRetake.value = quizResults.length < (quizData.max_attempts || 3)
                }
            } catch (error) {
                console.error('Erreur lors du chargement des résultats:', error)
                router.visit('/formation')
            }
        }

        const formatTime = (seconds) => {
            const mins = Math.floor(seconds / 60)
            const secs = seconds % 60
            return `${mins.toString().padStart(2, '0')}:${secs.toString().padStart(2, '0')}`
        }

        const downloadCertificate = () => {
            if (certificate.value && certificate.value.download_url) {
                window.open(certificate.value.download_url, '_blank')
            }
        }

        const resendCertificateEmail = async () => {
            if (certificate.value) {
                try {
                    await axios.post(`/api/certificats/${certificate.value.id}/resend-email`)
                    alert('Certificat renvoyé par email avec succès!')
                } catch (error) {
                    console.error('Erreur lors du renvoi du certificat:', error)
                    alert('Erreur lors du renvoi du certificat.')
                }
            }
        }

        const retakeQuiz = () => {
            router.visit(`/quiz/${route.params.id}`)
        }

        const goToCourse = () => {
            router.visit(`/cour/${result.value.cour_id}`)
        }

        const toggleAnswers = () => {
            showAnswers.value = !showAnswers.value
        }

        const getOptionIcon = (option, correctAnswers, userAnswers) => {
            if (correctAnswers.includes(option)) {
                return userAnswers.includes(option) ? 'fas fa-check-circle' : 'fas fa-check-circle'
            } else if (userAnswers.includes(option)) {
                return 'fas fa-times-circle'
            }
            return 'far fa-circle'
        }

        onMounted(() => {
            loadResult()
        })

        return {
            result,
            quiz,
            certificate,
            showAnswers,
            canRetake,
            formatTime,
            downloadCertificate,
            resendCertificateEmail,
            retakeQuiz,
            goToCourse,
            toggleAnswers,
            getOptionIcon
        }
    }
}
</script>

<style scoped>
.quiz-result-container {
    max-width: 800px;
    margin: 0 auto;
    padding: 2rem;
    background-color: #f8f9fa;
    min-height: 100vh;
}

.result-header {
    text-align: center;
    background-color: white;
    padding: 3rem 2rem;
    border-radius: 15px;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    margin-bottom: 2rem;
}

.result-icon {
    font-size: 4rem;
    margin-bottom: 1rem;
}

.result-icon .fa-check-circle {
    color: #28a745;
}

.result-icon .fa-times-circle {
    color: #dc3545;
}

.result-header h1 {
    color: #2c3e50;
    margin-bottom: 1rem;
    font-size: 2rem;
}

.result-message {
    color: #6c757d;
    font-size: 1.1rem;
    max-width: 500px;
    margin: 0 auto;
}

.result-details {
    display: flex;
    flex-direction: column;
    gap: 2rem;
}

.score-card, .certificate-card {
    background-color: white;
    padding: 2rem;
    border-radius: 10px;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
}

.score-card h2, .certificate-card h3 {
    color: #2c3e50;
    margin-bottom: 1.5rem;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.score-info {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 1rem;
}

.score-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 1rem;
    background-color: #f8f9fa;
    border-radius: 8px;
}

.score-item .label {
    font-weight: 500;
    color: #495057;
}

.score-item .value {
    font-weight: bold;
    color: #2c3e50;
    font-size: 1.1rem;
}

.certificate-section {
    margin-top: 1rem;
}

.certificate-card {
    border-left: 4px solid #28a745;
    background: linear-gradient(135deg, #f8fff8 0%, #ffffff 100%);
}

.certificate-actions {
    display: flex;
    gap: 1rem;
    margin-top: 1.5rem;
}

.btn-download, .btn-email {
    padding: 0.75rem 1.5rem;
    border: none;
    border-radius: 25px;
    font-weight: 500;
    cursor: pointer;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.btn-download {
    background-color: #28a745;
    color: white;
}

.btn-download:hover {
    background-color: #218838;
    transform: translateY(-1px);
}

.btn-email {
    background-color: #007bff;
    color: white;
}

.btn-email:hover {
    background-color: #0056b3;
    transform: translateY(-1px);
}

.answers-review {
    background-color: white;
    padding: 2rem;
    border-radius: 10px;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
}

.answers-review h3 {
    color: #2c3e50;
    margin-bottom: 2rem;
    padding-bottom: 1rem;
    border-bottom: 2px solid #e9ecef;
}

.question-review {
    margin-bottom: 2rem;
    padding-bottom: 2rem;
    border-bottom: 1px solid #e9ecef;
}

.question-review:last-child {
    border-bottom: none;
    margin-bottom: 0;
    padding-bottom: 0;
}

.question-text {
    font-weight: 600;
    color: #2c3e50;
    margin-bottom: 1rem;
    font-size: 1.1rem;
}

.options-review {
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
}

.option-review {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    padding: 0.75rem;
    border-radius: 6px;
    font-size: 0.95rem;
}

.option-review.correct {
    background-color: #d4edda;
    border: 1px solid #c3e6cb;
    color: #155724;
}

.option-review.selected-correct {
    background-color: #d4edda;
    border: 1px solid #28a745;
    color: #155724;
    font-weight: bold;
}

.option-review.selected-wrong {
    background-color: #f8d7da;
    border: 1px solid #dc3545;
    color: #721c24;
}

.result-actions {
    display: flex;
    justify-content: center;
    gap: 1rem;
    margin-top: 3rem;
    flex-wrap: wrap;
}

.btn-primary, .btn-secondary, .btn-outline {
    padding: 0.875rem 2rem;
    border-radius: 25px;
    font-weight: 500;
    cursor: pointer;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    gap: 0.5rem;
    text-decoration: none;
    border: none;
}

.btn-primary {
    background-color: #007bff;
    color: white;
}

.btn-primary:hover {
    background-color: #0056b3;
    transform: translateY(-1px);
}

.btn-secondary {
    background-color: #6c757d;
    color: white;
}

.btn-secondary:hover {
    background-color: #545b62;
    transform: translateY(-1px);
}

.btn-outline {
    background-color: transparent;
    color: #007bff;
    border: 2px solid #007bff;
}

.btn-outline:hover {
    background-color: #007bff;
    color: white;
    transform: translateY(-1px);
}

@media (max-width: 768px) {
    .quiz-result-container {
        padding: 1rem;
    }

    .result-header {
        padding: 2rem 1rem;
    }

    .score-info {
        grid-template-columns: 1fr;
    }

    .certificate-actions {
        flex-direction: column;
    }

    .result-actions {
        flex-direction: column;
        align-items: center;
    }

    .btn-primary, .btn-secondary, .btn-outline {
        width: 100%;
        justify-content: center;
    }
}
</style>
