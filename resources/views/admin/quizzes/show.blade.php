@extends($layout ?? 'layout_trainer.layout')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-header bg-info text-white d-flex justify-content-between align-items-center">
                    <h4 class="card-title mb-0">
                        <i class="ti-eye"></i> Détails du quiz
                    </h4>
                    <div>
                        <a href="{{ route('admin.quizzes.edit', $quiz->id) }}" class="btn btn-light btn-sm mr-2">
                            <i class="ti-pencil"></i> Modifier
                        </a>
                        <a href="{{ route('admin.quizzes.index') }}" class="btn btn-light btn-sm">
                            <i class="ti-arrow-left"></i> Retour à la liste
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <!-- Informations générales -->
                    <div class="row mb-4">
                        <div class="col-md-8">
                            <div class="quiz-info-section">
                                <h5 class="section-title">
                                    <i class="ti-info-alt"></i> Informations générales
                                </h5>
                                <div class="info-grid">
                                    <div class="info-item">
                                        <strong><i class="ti-book"></i> Cours:</strong>
                                        <span>{{ $quiz->cour->titre ?? 'Cours inconnu' }}</span>
                                    </div>
                                    <div class="info-item">
                                        <strong><i class="ti-layers"></i> Module:</strong>
                                        <span>{{ $quiz->module->titre ?? 'Tous les modules' }}</span>
                                    </div>
                                    <div class="info-item">
                                        <strong><i class="ti-time"></i> Limite de temps:</strong>
                                        <span>{{ $quiz->time_limit }} minutes</span>
                                    </div>
                                    <div class="info-item">
                                        <strong><i class="ti-target"></i> Score requis:</strong>
                                        <span>{{ $quiz->passing_score }}%</span>
                                    </div>
                                    <div class="info-item">
                                        <strong><i class="ti-reload"></i> Tentatives max:</strong>
                                        <span>{{ $quiz->max_attempts }}</span>
                                    </div>
                                    <div class="info-item">
                                        <strong><i class="ti-calendar"></i> Créé le:</strong>
                                        <span>{{ $quiz->created_at->format('d/m/Y à H:i') }}</span>
                                    </div>
                                    <div class="info-item">
                                        <strong><i class="ti-check-box"></i> Statut:</strong>
                                        <span class="badge {{ $quiz->is_active ? 'badge-success' : 'badge-danger' }} badge-lg">
                                            {{ $quiz->is_active ? 'Actif' : 'Inactif' }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="stats-section">
                                <h5 class="section-title">
                                    <i class="ti-stats-up"></i> Statistiques
                                </h5>
                                <div class="stats-grid">
                                    <div class="stat-item">
                                        <div class="stat-number">{{ $quiz->quizResults()->count() }}</div>
                                        <div class="stat-label">Tentatives totales</div>
                                    </div>
                                    <div class="stat-item">
                                        <div class="stat-number">{{ $quiz->quizResults()->where('passed', true)->count() }}</div>
                                        <div class="stat-label">Réussites</div>
                                    </div>
                                    <div class="stat-item">
                                        <div class="stat-number">
                                            @if($quiz->quizResults()->count() > 0)
                                                {{ round(($quiz->quizResults()->where('passed', true)->count() / $quiz->quizResults()->count()) * 100) }}%
                                            @else
                                                0%
                                            @endif
                                        </div>
                                        <div class="stat-label">Taux de réussite</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Question et réponses -->
                    <div class="quiz-content-section">
                        <h5 class="section-title">
                            <i class="ti-help-alt"></i> Question et réponses
                        </h5>
                        <div class="question-display">
                            <div class="question-text">
                                <h6><i class="ti-help"></i> Question:</h6>
                                <p class="lead">{{ $quiz->question }}</p>
                            </div>
                            <div class="options-display">
                                <h6><i class="ti-list"></i> Options de réponse:</h6>
                                <div class="options-list">
                                    @php
                                        $options = json_decode($quiz->options, true);
                                        $correctAnswers = json_decode($quiz->correct_answers, true);
                                    @endphp
                                    @foreach($options as $index => $option)
                                        <div class="option-item {{ in_array($index, $correctAnswers) ? 'correct' : '' }}">
                                            <div class="option-marker">
                                                @if(in_array($index, $correctAnswers))
                                                    <i class="ti-check text-success"></i>
                                                @else
                                                    <i class="ti-close text-muted"></i>
                                                @endif
                                            </div>
                                            <div class="option-text">
                                                <strong>Option {{ $index + 1 }}:</strong> {{ $option }}
                                                @if(in_array($index, $correctAnswers))
                                                    <span class="badge badge-success ml-2">Bonne réponse</span>
                                                @endif
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Résultats récents -->
                    @if($quiz->quizResults()->count() > 0)
                        <div class="recent-results-section mt-4">
                            <h5 class="section-title">
                                <i class="ti-chart-bar"></i> Derniers résultats ({{ $quiz->quizResults()->count() }})
                            </h5>
                            <div class="table-responsive">
                                <table class="table table-sm table-hover">
                                    <thead class="thead-light">
                                        <tr>
                                            <th><i class="ti-user"></i> Apprenant</th>
                                            <th><i class="ti-target"></i> Score</th>
                                            <th><i class="ti-check-box"></i> Statut</th>
                                            <th><i class="ti-time"></i> Temps</th>
                                            <th><i class="ti-calendar"></i> Date</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($quiz->quizResults()->with('user')->orderBy('created_at', 'desc')->limit(10)->get() as $result)
                                            <tr>
                                                <td>{{ $result->user->nom ?? 'N/A' }} {{ $result->user->prenom ?? '' }}</td>
                                                <td>
                                                    <span class="badge badge-{{ $result->passed ? 'success' : 'danger' }}">
                                                        {{ $result->score }}%
                                                    </span>
                                                </td>
                                                <td>
                                                    <span class="badge badge-{{ $result->passed ? 'success' : 'danger' }}">
                                                        {{ $result->passed ? 'Réussi' : 'Échec' }}
                                                    </span>
                                                </td>
                                                <td>{{ $result->time_taken ?? 'N/A' }} min</td>
                                                <td>{{ $result->created_at->format('d/m/Y H:i') }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.card-header {
    border-bottom: none;
}

.quiz-info-section, .stats-section, .quiz-content-section, .recent-results-section {
    background: #f8f9fa;
    padding: 20px;
    border-radius: 8px;
    margin-bottom: 20px;
}

.section-title {
    color: #495057;
    border-bottom: 2px solid #e9ecef;
    padding-bottom: 10px;
    margin-bottom: 20px;
    font-weight: 600;
}

.info-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 15px;
}

.info-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 10px 0;
    border-bottom: 1px solid #e9ecef;
}

.info-item:last-child {
    border-bottom: none;
}

.info-item strong {
    color: #495057;
}

.stats-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 15px;
    text-align: center;
}

.stat-item {
    background: white;
    padding: 20px;
    border-radius: 8px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.stat-number {
    font-size: 2rem;
    font-weight: bold;
    color: #007bff;
    display: block;
}

.stat-label {
    font-size: 0.9rem;
    color: #6c757d;
    margin-top: 5px;
}

.question-display {
    background: white;
    padding: 20px;
    border-radius: 8px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.question-text {
    margin-bottom: 20px;
}

.question-text .lead {
    font-size: 1.1rem;
    color: #212529;
}

.options-list {
    display: grid;
    gap: 10px;
}

.option-item {
    display: flex;
    align-items: center;
    padding: 12px 15px;
    background: #f8f9fa;
    border-radius: 6px;
    border-left: 4px solid #dee2e6;
}

.option-item.correct {
    background: #d4edda;
    border-left-color: #28a745;
}

.option-marker {
    margin-right: 15px;
    font-size: 1.2rem;
}

.option-text {
    flex: 1;
}

.badge {
    font-size: 0.75rem;
}

.badge-lg {
    font-size: 0.875rem;
    padding: 8px 12px;
}

.table th {
    border-top: none;
    font-weight: 600;
    font-size: 0.9rem;
}

.table td {
    vertical-align: middle;
    font-size: 0.9rem;
}

@media (max-width: 768px) {
    .info-grid {
        grid-template-columns: 1fr;
    }

    .stats-grid {
        grid-template-columns: 1fr;
    }

    .option-item {
        flex-direction: column;
        align-items: flex-start;
        gap: 8px;
    }

    .option-marker {
        margin-right: 0;
    }
}
</style>
@endsection
