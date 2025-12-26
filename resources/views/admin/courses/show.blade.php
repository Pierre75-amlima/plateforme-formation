@extends('layout_admin.layout')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                    <h4 class="card-title mb-0">
                        <i class="ti-book"></i> Détails du cours: {{ $course->titre }}
                    </h4>
                    <div>
                        <a href="{{ route('admin.courses.pending') }}" class="btn btn-light btn-sm">
                            <i class="ti-arrow-left"></i> Retour à la liste
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-8">
                            <div class="course-info-section">
                                <h5 class="section-title">
                                    <i class="ti-info-alt"></i> Informations générales
                                </h5>
                                <div class="info-grid">
                                    <div class="info-item">
                                        <label class="info-label">Titre:</label>
                                        <span class="info-value">{{ $course->titre }}</span>
                                    </div>
                                    <div class="info-item">
                                        <label class="info-label">Description:</label>
                                        <span class="info-value">{{ $course->description }}</span>
                                    </div>
                                    <div class="info-item">
                                        <label class="info-label">Formateur:</label>
                                        <span class="info-value">
                                            <div class="d-flex align-items-center">
                                                <img src="{{ $course->user ? $course->user->photo_url ?? asset('images/default-avatar.jpeg') : asset('images/default-avatar.jpeg') }}" alt="Avatar" class="rounded-circle mr-2" style="width: 30px; height: 30px; object-fit: cover;">
                                                {{ $course->user ? $course->user->nom . ' ' . $course->user->prenom : 'Utilisateur inconnu' }}
                                            </div>
                                        </span>
                                    </div>
                                    <div class="info-item">
                                        <label class="info-label">Catégorie:</label>
                                        <span class="info-value">
                                            <span class="badge badge-info">{{ $course->categorie ? $course->categorie->nom : 'Catégorie inconnue' }}</span>
                                        </span>
                                    </div>
                                    <div class="info-item">
                                        <label class="info-label">Prix:</label>
                                        <span class="info-value">
                                            @if($course->prix)
                                                <span class="text-success font-weight-bold h5">{{ $course->prix }}€</span>
                                            @else
                                                <span class="badge badge-success">Gratuit</span>
                                            @endif
                                        </span>
                                    </div>
                                    <div class="info-item">
                                        <label class="info-label">Statut:</label>
                                        <span class="info-value">
                                            @if($course->status === 'pending')
                                                <span class="badge badge-warning badge-lg">
                                                    <i class="ti-time"></i> En attente
                                                </span>
                                            @elseif($course->status === 'approved')
                                                <span class="badge badge-success badge-lg">
                                                    <i class="ti-check"></i> Approuvé
                                                </span>
                                            @elseif($course->status === 'rejected')
                                                <span class="badge badge-danger badge-lg">
                                                    <i class="ti-close"></i> Rejeté
                                                </span>
                                            @endif
                                        </span>
                                    </div>
                                    <div class="info-item">
                                        <label class="info-label">Date de soumission:</label>
                                        <span class="info-value">{{ $course->created_at->format('d/m/Y H:i') }}</span>
                                    </div>
                                    @if($course->reviewed_at)
                                    <div class="info-item">
                                        <label class="info-label">Date de révision:</label>
                                        <span class="info-value">{{ $course->reviewed_at->format('d/m/Y H:i') }}</span>
                                    </div>
                                    @endif
                                </div>

                                @if($course->status === 'rejected' && $course->rejection_reason)
                                <div class="alert alert-danger mt-4">
                                    <h6 class="alert-heading">
                                        <i class="ti-alert"></i> Motif du rejet
                                    </h6>
                                    <p class="mb-0">{{ $course->rejection_reason }}</p>
                                </div>
                                @endif
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="action-section">
                                <h5 class="section-title">
                                    <i class="ti-settings"></i> Actions
                                </h5>
                                @if($course->status === 'pending')
                                    <div class="action-buttons">
                                        <form action="{{ route('admin.courses.approve', $course->id) }}" method="POST" class="mb-3">
                                            @csrf
                                            <button type="submit" class="btn btn-success btn-block btn-lg" onclick="return confirm('Êtes-vous sûr de vouloir approuver ce cours ?')">
                                                <i class="ti-check"></i> Approuver le cours
                                            </button>
                                        </form>
                                        <button type="button" class="btn btn-danger btn-block btn-lg" data-toggle="modal" data-target="#rejectModal">
                                            <i class="ti-close"></i> Rejeter le cours
                                        </button>
                                    </div>
                                @endif

                                <div class="course-stats mt-4">
                                    <h6 class="text-muted">Statistiques du cours</h6>
                                    <div class="stats-grid">
                                        <div class="stat-item">
                                            <span class="stat-value">
                                                @php
                                                    $totalLessons = 0;
                                                    if($course->module) {
                                                        foreach($course->module as $module) {
                                                            if($module->lecons) {
                                                                $totalLessons += $module->lecons->count();
                                                            }
                                                        }
                                                    }
                                                    echo $totalLessons;
                                                @endphp
                                            </span>
                                            <span class="stat-label">Leçons</span>
                                        </div>
                                        <div class="stat-item">
                                            <span class="stat-value">{{ $course->inscriptions ? $course->inscriptions->count() : 0 }}</span>
                                            <span class="stat-label">Inscriptions</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    @if($course->module && $course->module->count() > 0)
                    <div class="row mt-5">
                        <div class="col-12">
                            <div class="content-section">
                                <h5 class="section-title">
                                    <i class="ti-layers"></i> Contenu du cours
                                </h5>
                                <div class="accordion" id="courseContent">
                                    @foreach($course->module as $module)
                                    <div class="card">
                                        <div class="card-header" id="headingModule{{ $module->id }}">
                                            <h5 class="mb-0">
                                                <button class="btn btn-link collapsed" type="button" data-toggle="collapse" data-target="#collapseModule{{ $module->id }}" aria-expanded="false" aria-controls="collapseModule{{ $module->id }}">
                                                    <i class="ti-folder"></i> {{ $module->titre }}
                                                    @if($module->lecons)
                                                        <span class="badge badge-primary ml-2">{{ $module->lecons->count() }} leçons</span>
                                                    @endif
                                                </button>
                                            </h5>
                                        </div>
                                        <div id="collapseModule{{ $module->id }}" class="collapse" aria-labelledby="headingModule{{ $module->id }}" data-parent="#courseContent">
                                            <div class="card-body">
                                                @if($module->lecons && $module->lecons->count() > 0)
                                                <div class="lessons-list">
                                                    @foreach($module->lecons as $lecon)
                                                        <div class="lesson-item">
                                                            <div class="lesson-icon">
                                                                @if($lecon->contenu === 'video')
                                                                    <i class="ti-video-camera text-danger"></i>
                                                                @elseif($lecon->contenu === 'document')
                                                                    <i class="ti-file text-primary"></i>
                                                                @else
                                                                    <i class="ti-book text-success"></i>
                                                                @endif
                                                            </div>
                                                            <div class="lesson-info">
                                                                <h6 class="lesson-title">{{ $lecon->titre }}</h6>
                                                                <p class="lesson-description">{{ Str::limit($lecon->description ?? 'Aucune description', 100) }}</p>
                                                                @if($lecon->duree)
                                                                    <small class="text-muted">
                                                                        <i class="ti-time"></i> {{ $lecon->duree }}
                                                                    </small>
                                                                @endif
                                                            </div>
                                                            <div class="lesson-status">
                                                                @if($lecon->is_published)
                                                                    <span class="badge badge-success">Publié</span>
                                                                @else
                                                                    <span class="badge badge-warning">Brouillon</span>
                                                                @endif
                                                            </div>
                                                        </div>
                                                    @endforeach
                                                </div>
                                                @else
                                                <div class="text-center py-3">
                                                    <i class="ti-info-alt text-muted"></i>
                                                    <p class="text-muted mb-0">Aucune leçon dans ce module</p>
                                                </div>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Reject Modal -->
@if($course->status === 'pending')
<div class="modal fade" id="rejectModal" tabindex="-1" role="dialog" aria-labelledby="rejectModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title" id="rejectModalLabel">
                    <i class="ti-close"></i> Rejeter le cours: {{ $course->titre }}
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="{{ route('admin.courses.reject', $course->id) }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="alert alert-warning">
                        <i class="ti-alert"></i> <strong>Attention:</strong> Cette action est irréversible. Le formateur sera notifié du rejet.
                    </div>
                    <div class="form-group">
                        <label for="rejection_reason" class="font-weight-bold">
                            <i class="ti-comment-alt"></i> Motif du rejet <span class="text-danger">*</span>
                        </label>
                        <textarea class="form-control" id="rejection_reason" name="rejection_reason" rows="4" required placeholder="Veuillez expliquer pourquoi ce cours est rejeté..."></textarea>
                        <small class="form-text text-muted">Cette raison sera communiquée au formateur.</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">
                        <i class="ti-arrow-left"></i> Annuler
                    </button>
                    <button type="submit" class="btn btn-danger">
                        <i class="ti-close"></i> Rejeter définitivement
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif

<style>
.card-header {
    border-bottom: none;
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
    grid-template-columns: 1fr;
    gap: 15px;
}

.info-item {
    display: flex;
    flex-direction: column;
    padding: 15px;
    background: #f8f9fa;
    border-radius: 8px;
    border-left: 4px solid #007bff;
}

.info-label {
    font-weight: 600;
    color: #495057;
    margin-bottom: 5px;
    font-size: 0.875rem;
}

.info-value {
    color: #212529;
    font-size: 0.95rem;
}

.action-section {
    background: #f8f9fa;
    padding: 20px;
    border-radius: 8px;
    border: 1px solid #dee2e6;
}

.action-buttons .btn {
    font-weight: 600;
    padding: 12px;
}

.course-stats {
    background: white;
    padding: 15px;
    border-radius: 8px;
    border: 1px solid #dee2e6;
}

.stats-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 15px;
    margin-top: 10px;
}

.stat-item {
    text-align: center;
    padding: 10px;
    background: #f8f9fa;
    border-radius: 6px;
}

.stat-value {
    display: block;
    font-size: 1.5rem;
    font-weight: bold;
    color: #007bff;
}

.stat-label {
    font-size: 0.875rem;
    color: #6c757d;
}

.content-section {
    background: #f8f9fa;
    padding: 20px;
    border-radius: 8px;
}

.lessons-list {
    display: flex;
    flex-direction: column;
    gap: 15px;
}

.lesson-item {
    display: flex;
    align-items: center;
    padding: 15px;
    background: white;
    border-radius: 8px;
    border: 1px solid #dee2e6;
    transition: box-shadow 0.2s;
}

.lesson-item:hover {
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
}

.lesson-icon {
    font-size: 1.5rem;
    margin-right: 15px;
    width: 40px;
    text-align: center;
}

.lesson-info {
    flex: 1;
}

.lesson-title {
    margin-bottom: 5px;
    color: #212529;
}

.lesson-description {
    color: #6c757d;
    margin-bottom: 5px;
    font-size: 0.875rem;
}

.lesson-status {
    margin-left: 15px;
}

.badge-lg {
    font-size: 0.875rem;
    padding: 8px 12px;
}

.alert {
    border-radius: 8px;
}

.modal-content {
    border-radius: 8px;
}

@media (max-width: 768px) {
    .info-grid {
        grid-template-columns: 1fr;
    }

    .stats-grid {
        grid-template-columns: 1fr;
    }

    .lesson-item {
        flex-direction: column;
        text-align: center;
    }

    .lesson-icon {
        margin-bottom: 10px;
        margin-right: 0;
    }

    .lesson-status {
        margin-left: 0;
        margin-top: 10px;
    }
}
</style>
@endsection
