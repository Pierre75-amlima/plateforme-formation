@extends($layout ?? 'layout_trainer.layout')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="text-primary mb-0">
                    <i class="ti-help-alt"></i> Gestion des Quiz
                </h2>
                <a href="{{ route('admin.quizzes.create') }}" class="btn btn-primary">
                    <i class="ti-plus"></i> Nouveau Quiz
                </a>
            </div>

            @if($quizzes->count() > 0)
                <div class="row">
                    @foreach($quizzes as $quiz)
                        <div class="col-xl-4 col-lg-6 col-md-6 mb-4">
                            <div class="card quiz-card h-100 shadow-sm">
                                <div class="card-header bg-light d-flex justify-content-between align-items-center">
                                    <div class="quiz-status">
                                        @if($quiz->is_active)
                                            <span class="badge badge-success">
                                                <i class="ti-check"></i> Actif
                                            </span>
                                        @else
                                            <span class="badge badge-warning">
                                                <i class="ti-close"></i> Inactif
                                            </span>
                                        @endif
                                    </div>
                                    <small class="text-muted">
                                        <i class="ti-calendar"></i> {{ $quiz->created_at->format('d/m/Y') }}
                                    </small>
                                </div>

                                <div class="card-body">
                                    <div class="quiz-question mb-3">
                                        <h6 class="card-title text-primary mb-2">
                                            <i class="ti-help"></i> Question
                                        </h6>
                                        <p class="mb-2">{{ Str::limit($quiz->question, 100) }}</p>
                                    </div>

                                    <div class="quiz-details mb-3">
                                        <div class="row text-center">
                                            <div class="col-4">
                                                <div class="detail-item">
                                                    <i class="ti-time text-info"></i>
                                                    <small class="d-block">{{ $quiz->time_limit }} min</small>
                                                </div>
                                            </div>
                                            <div class="col-4">
                                                <div class="detail-item">
                                                    <i class="ti-target text-success"></i>
                                                    <small class="d-block">{{ $quiz->passing_score }}%</small>
                                                </div>
                                            </div>
                                            <div class="col-4">
                                                <div class="detail-item">
                                                    <i class="ti-reload text-warning"></i>
                                                    <small class="d-block">{{ $quiz->max_attempts }} tent.</small>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="quiz-course mb-3">
                                        <h6 class="card-subtitle mb-2 text-muted">
                                            <i class="ti-book"></i> Cours associé
                                        </h6>
                                        <span class="badge badge-info">{{ Str::limit($quiz->cour->titre ?? 'Cours inconnu', 40) }}</span>
                                        @if($quiz->module)
                                            <br><small class="text-muted">Module: {{ Str::limit($quiz->module->titre, 35) }}</small>
                                        @else
                                            <br><small class="text-muted">Cours entier</small>
                                        @endif
                                    </div>
                                </div>

                                <div class="card-footer bg-transparent">
                                    <div class="row no-gutters">
                                        <div class="col-6 pr-1">
                                            <a href="{{ route('admin.quizzes.show', $quiz->id) }}" class="btn btn-outline-info btn-sm btn-block">
                                                <i class="ti-eye"></i> Voir
                                            </a>
                                        </div>
                                        <div class="col-6 pl-1">
                                            <a href="{{ route('admin.quizzes.edit', $quiz->id) }}" class="btn btn-outline-warning btn-sm btn-block">
                                                <i class="ti-pencil"></i> Modifier
                                            </a>
                                        </div>
                                    </div>
                                    <div class="row no-gutters mt-2">
                                        <div class="col-6 pr-1">
                                            <form action="{{ route('admin.quizzes.toggle', $quiz->id) }}" method="POST" style="display: inline;">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="btn btn-outline-{{ $quiz->is_active ? 'danger' : 'success' }} btn-sm btn-block">
                                                    <i class="ti-{{ $quiz->is_active ? 'close' : 'check' }}"></i> {{ $quiz->is_active ? 'Désactiver' : 'Activer' }}
                                                </button>
                                            </form>
                                        </div>
                                        <div class="col-6 pl-1">
                                            <button type="button" class="btn btn-outline-danger btn-sm btn-block" data-toggle="modal" data-target="#deleteModal{{ $quiz->id }}">
                                                <i class="ti-trash"></i> Supprimer
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Delete Modal -->
                        <div class="modal fade" id="deleteModal{{ $quiz->id }}" tabindex="-1" role="dialog" aria-labelledby="deleteModalLabel{{ $quiz->id }}" aria-hidden="true">
                            <div class="modal-dialog modal-lg" role="document">
                                <div class="modal-content">
                                    <div class="modal-header bg-danger text-white">
                                        <h5 class="modal-title" id="deleteModalLabel{{ $quiz->id }}">
                                            <i class="ti-trash"></i> Supprimer le quiz
                                        </h5>
                                        <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                                            <span aria-hidden="true">&times;</span>
                                        </button>
                                    </div>
                                    <form action="{{ route('admin.quizzes.destroy', $quiz->id) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <div class="modal-body">
                                            <div class="alert alert-danger">
                                                <i class="ti-alert"></i> <strong>Attention:</strong> Cette action est irréversible. Tous les résultats associés à ce quiz seront également supprimés.
                                            </div>
                                            <p>Êtes-vous sûr de vouloir supprimer le quiz suivant ?</p>
                                            <div class="quiz-preview">
                                                <strong>Question:</strong> {{ $quiz->question }}
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-dismiss="modal">
                                                <i class="ti-arrow-left"></i> Annuler
                                            </button>
                                            <button type="submit" class="btn btn-danger">
                                                <i class="ti-trash"></i> Supprimer définitivement
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-5">
                    <div class="empty-state">
                        <i class="ti-help-alt text-muted" style="font-size: 4rem;"></i>
                        <h4 class="mt-3 text-muted">Aucun quiz trouvé</h4>
                        <p class="text-muted">Vous n'avez pas encore créé de quiz pour vos cours.</p>
                        <a href="{{ route('admin.quizzes.create') }}" class="btn btn-primary">
                            <i class="ti-plus"></i> Créer votre premier quiz
                        </a>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>

<style>
.quiz-card {
    border: 1px solid #e9ecef;
    border-radius: 10px;
    transition: all 0.3s ease;
}

.quiz-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 15px rgba(0,0,0,0.1) !important;
}

.quiz-card .card-header {
    border-bottom: 1px solid #e9ecef;
    padding: 0.75rem 1rem;
}

.quiz-card .card-body {
    padding: 1rem;
}

.quiz-card .card-footer {
    border-top: 1px solid #e9ecef;
    padding: 0.75rem 1rem;
}

.quiz-question p {
    font-size: 0.9rem;
    line-height: 1.4;
    color: #495057;
}

.detail-item {
    padding: 0.5rem;
    background: #f8f9fa;
    border-radius: 6px;
    margin-bottom: 0.5rem;
}

.detail-item i {
    font-size: 1.2rem;
    display: block;
    margin-bottom: 0.25rem;
}

.detail-item small {
    font-weight: 600;
    color: #6c757d;
}

.quiz-course .badge {
    font-size: 0.75rem;
}

.btn-block {
    font-size: 0.8rem;
    padding: 0.375rem 0.5rem;
}

.empty-state {
    padding: 3rem 0;
}

.quiz-preview {
    background: #f8f9fa;
    padding: 15px;
    border-radius: 8px;
    border-left: 4px solid #007bff;
}

@media (max-width: 768px) {
    .quiz-card .card-body {
        padding: 0.75rem;
    }

    .quiz-card .card-footer {
        padding: 0.5rem 0.75rem;
    }

    .detail-item {
        padding: 0.25rem;
    }

    .detail-item i {
        font-size: 1rem;
    }

    .detail-item small {
        font-size: 0.75rem;
    }
}
</style>
@endsection
