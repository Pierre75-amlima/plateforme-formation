<template>
    <Navbar />
    <div class="quiz-container">
        <div class="quiz-header">
            <h1>{{ quiz.question }}</h1>
            <div class="quiz-info">
                <span><i class="fas fa-clock"></i> {{ timeLimit }} minutes</span>
                <span><i class="fas fa-trophy"></i> {{ passingScore }}% requis</span>
                <span><i class="fas fa-redo"></i> Tentative {{ attemptCount }}/{{ maxAttempts }}</span>
            </div>
        </div>

        <div class="quiz-content">
            <div class="question-section">
                <h2>Question</h2>
                <p class="question-text">{{ quiz.question }}</p>

                <div class="options-section">
                    <div
                        v-for="(option, index) in quiz.options"
                        :key="index"
                        class="option-item"
                        :class="{ selected: selectedAnswers.includes(option) }"
                        @click="toggleAnswer(option)"
                    >
                        <div class="option-radio">
                            <input
                                type="checkbox"
                                :checked="selectedAnswers.includes(option)"
                                @change="toggleAnswer(option)"
                            />
                        </div>
                        <div class="option-text">{{ option }}</div>
                    </div>
                </div>
            </div>

            <div class="quiz-controls">
                <div class="timer-section">
                    <div class="timer-display">
                        <i class="fas fa-clock"></i>
                        <span>{{ formatTime(timeRemaining) }}</span>
                    </div>
                </div>

                <div class="control-buttons">
                    <button
                        class="btn-submit"
                        :disabled="selectedAnswers.length === 0 || timeRemaining <= 0"
                        @click="submitQuiz"
                    >
                        <i class="fas fa-paper-plane"></i>
                        Soumettre le Quiz
                    </button>
                </div>
            </div>
        </div>
    </div>
    <Footer />
</template>

<script>
import { ref, onMounted, onUnmounted } from 'vue'
import { usePage } from '@inertiajs/vue3'
import Navbar from '/resources/js/Pages/NavBar.vue'
import Footer from '/resources/js/Pages/Footer.vue'
import axios from 'axios'

export default {
    name: 'QuizPage',
    components: {
        Navbar,
        Footer
    },
    setup() {
        const page = usePage()
        const route = page.props.route || {}
        const router = page.props.router || page.router || {}

        const quiz = ref({})
        const options = ref([])
        const selectedAnswers = ref([])
        const timeLimit = ref(30)
        const passingScore = ref(70)
        const maxAttempts = ref(3)
        const attemptCount = ref(1)
        const timeRemaining = ref(0)
        const timer = ref(null)
        const startTime = ref(null)

        const loadQuiz = async () => {
            try {
                const quizId = route.params.id
                // Try to start the quiz via API, but don't fail if it doesn't work
                try {
                    const startResponse = await axios.post(`/api/quiz/${quizId}/start`)
                } catch (startError) {
                    console.log('Could not start quiz via API, continuing with local data')
                }

                // Use the data passed from server
                const quizData = page.props.quiz

                if (quizData) {
                    quiz.value = {
                        id: quizData.id,
                        question: quizData.question,
                        options: JSON.parse(quizData.options || '[]'),
                        correct_answers: quizData.correct_answers
                    }
                    timeLimit.value = quizData.time_limit && quizData.time_limit > 0 && quizData.time_limit < 120 ? quizData.time_limit : 30
                    passingScore.value = quizData.passing_score || 70
                    maxAttempts.value = quizData.max_attempts || 3
                    attemptCount.value = page.props.attemptCount || 1
                }

                timeRemaining.value = timeLimit.value * 60 // Convertir en secondes
                startTime.value = Date.now()
                startTimer()
            } catch (error) {
                console.error('Erreur lors du chargement du quiz:', error)
                router.visit('/formation') // Rediriger en cas d'erreur
            }
        }

        const startTimer = () => {
            timer.value = setInterval(() => {
                timeRemaining.value--
                if (timeRemaining.value <= 0) {
                    clearInterval(timer.value)
                    submitQuiz()
                }
            }, 1000)
        }

        const toggleAnswer = (option) => {
            const index = selectedAnswers.value.indexOf(option)
            if (index > -1) {
                selectedAnswers.value.splice(index, 1)
            } else {
                selectedAnswers.value.push(option)
            }
        }

        const formatTime = (seconds) => {
            const mins = Math.floor(seconds / 60)
            const secs = seconds % 60
            return `${mins.toString().padStart(2, '0')}:${secs.toString().padStart(2, '0')}`
        }

        const submitQuiz = async () => {
            if (timer.value) {
                clearInterval(timer.value)
            }

            const timeTaken = Math.floor((Date.now() - startTime.value) / 1000)

            try {
                const response = await axios.post(`/api/quiz/${route.params.id}/submit`, {
                    answers: selectedAnswers.value,
                    time_taken: timeTaken
                })

                // Rediriger vers la page de résultats
                router.visit(`/quiz/${route.params.id}/result`)
            } catch (error) {
                console.error('Erreur lors de la soumission:', error)
                // Afficher un message d'erreur
            }
        }

        onMounted(() => {
            loadQuiz()
        })

        onUnmounted(() => {
            if (timer.value) {
                clearInterval(timer.value)
            }
        })

        return {
            quiz,
            options,
            selectedAnswers,
            timeLimit,
            passingScore,
            maxAttempts,
            attemptCount,
            timeRemaining,
            toggleAnswer,
            formatTime,
            submitQuiz
        }
    }
}
</script>

<style scoped>
.quiz-container {
    max-width: 800px;
    margin: 0 auto;
    padding: 2rem;
    background-color: #f8f9fa;
    min-height: 100vh;
}

.quiz-header {
    background-color: white;
    padding: 2rem;
    border-radius: 10px;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
    margin-bottom: 2rem;
}

.quiz-header h1 {
    color: #2c3e50;
    margin-bottom: 1rem;
    font-size: 1.5rem;
}

.quiz-info {
    display: flex;
    gap: 1rem;
    flex-wrap: wrap;
}

.quiz-info span {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    background-color: #e9ecef;
    padding: 0.5rem 1rem;
    border-radius: 20px;
    font-size: 0.9rem;
    color: #495057;
}

.quiz-content {
    background-color: white;
    border-radius: 10px;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
    overflow: hidden;
}

.question-section {
    padding: 2rem;
}

.question-section h2 {
    color: #2c3e50;
    margin-bottom: 1rem;
    font-size: 1.2rem;
}

.question-text {
    font-size: 1.1rem;
    line-height: 1.6;
    margin-bottom: 2rem;
    color: #495057;
}

.options-section {
    display: flex;
    flex-direction: column;
    gap: 1rem;
}

.option-item {
    display: flex;
    align-items: center;
    padding: 1rem;
    border: 2px solid #e9ecef;
    border-radius: 8px;
    cursor: pointer;
    transition: all 0.3s ease;
}

.option-item:hover {
    border-color: #007bff;
    background-color: #f8f9ff;
}

.option-item.selected {
    border-color: #007bff;
    background-color: #e7f3ff;
}

.option-radio {
    margin-right: 1rem;
}

.option-radio input {
    width: 18px;
    height: 18px;
    accent-color: #007bff;
}

.option-text {
    flex: 1;
    font-size: 1rem;
    color: #495057;
}

.quiz-controls {
    background-color: #f8f9fa;
    padding: 2rem;
    border-top: 1px solid #e9ecef;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.timer-section {
    display: flex;
    align-items: center;
}

.timer-display {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    background-color: #fff3cd;
    color: #856404;
    padding: 0.75rem 1.5rem;
    border-radius: 25px;
    font-weight: bold;
    font-size: 1.1rem;
}

.control-buttons {
    display: flex;
    gap: 1rem;
}

.btn-submit {
    background-color: #28a745;
    color: white;
    border: none;
    padding: 0.75rem 2rem;
    border-radius: 25px;
    font-weight: 500;
    cursor: pointer;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.btn-submit:hover:not(:disabled) {
    background-color: #218838;
    transform: translateY(-1px);
}

.btn-submit:disabled {
    background-color: #6c757d;
    cursor: not-allowed;
    transform: none;
}

@media (max-width: 768px) {
    .quiz-container {
        padding: 1rem;
    }

    .quiz-header {
        padding: 1.5rem;
    }

    .quiz-info {
        flex-direction: column;
        align-items: flex-start;
    }

    .quiz-controls {
        flex-direction: column;
        gap: 1rem;
    }

    .timer-display {
        font-size: 1rem;
    }
}
</style>
