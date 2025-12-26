@extends('layout_admin.layout')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                    <h4 class="card-title mb-0">
                        <i class="ti-bookmark-alt"></i> Cours en attente d'approbation
                    </h4>
                    <span class="badge badge-light badge-pill">{{ $pendingCourses->count() }}</span>
                </div>
                <div class="card-body">
                    @if($pendingCourses->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover table-striped table-compact">
                                <thead class="thead-dark">
                                    <tr>
                                        <th class="col-title"><i class="ti-book"></i> Titre</th>
                                        <th class="col-formateur d-none d-lg-table-cell"><i class="ti-user"></i> Formateur</th>
                                        <th class="col-categorie d-none d-md-table-cell"><i class="ti-tag"></i> Catégorie</th>
                                        <th class="col-prix d-none d-sm-table-cell"><i class="ti-money"></i> Prix</th>
                                        <th class="col-date d-none d-xl-table-cell"><i class="ti-calendar"></i> Date</th>
                                        <th class="col-actions"><i class="ti-settings"></i> Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($pendingCourses as $course)
                                        <tr>
                                            <td class="col-title">
                                                <div class="course-title-cell">
                                                    <i class="ti-book text-primary mr-2"></i>
                                                    <div class="course-content">
                                                        <strong class="course-title">{{ Str::limit($course->titre, 50) }}</strong><br>
                                                        <small class="text-muted course-description">{{ Str::limit($course->description, 40) }}</small>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="col-formateur d-none d-lg-table-cell">
                                                <div class="d-flex align-items-center">
                                                    <div class="avatar avatar-sm mr-3">
                                                        <img src="{{ $course->user ? $course->user->photo_url ?? asset('images/default-avatar.jpeg') : asset('images/default-avatar.jpeg') }}" alt="Avatar" class="rounded-circle">
                                                    </div>
                                                    <div>
                                                        {{ $course->user ? $course->user->nom . ' ' . $course->user->prenom : 'Utilisateur inconnu' }}
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="col-categorie d-none d-md-table-cell">
                                                <span class="badge badge-info">
                                                    {{ $course->categorie ? $course->categorie->nom : 'Catégorie inconnue' }}
                                                </span>
                                            </td>
                                            <td class="col-prix d-none d-sm-table-cell">
                                                @if($course->prix)
                                                    <span class="text-success font-weight-bold">{{ $course->prix }}€</span>
                                                @else
                                                    <span class="badge badge-success">Gratuit</span>
                                                @endif
                                            </td>
                                            <td class="col-date d-none d-xl-table-cell">
                                                <div>
                                                    <strong>{{ $course->created_at->format('d/m/Y') }}</strong>
                                                    <br>
                                                    <small class="text-muted">{{ $course->created_at->format('H:i') }}</small>
                                                </div>
                                            </td>
                                            <td class="col-actions">
                                                <div class="action-buttons">
                                                    <div class="btn-group-vertical" role="group">
                                                        <a href="{{ route('admin.courses.show', $course->id) }}" class="btn btn-outline-info btn-sm mb-1" title="Voir les détails">
                                                            <i class="ti-eye"></i> Voir
                                                        </a>
                                                        <form action="{{ route('admin.courses.approve', $course->id) }}" method="POST" style="display: inline;" onsubmit="return confirm('Êtes-vous sûr de vouloir approuver ce cours ?')">
                                                            @csrf
                                                            <button type="submit" class="btn btn-outline-success btn-sm mb-1" title="Approuver">
                                                                <i class="ti-check"></i> Approuver
                                                            </button>
                                                        </form>
                                                        <button type="button" class="btn btn-outline-danger btn-sm" data-toggle="modal" data-target="#rejectModal{{ $course->id }}" title="Rejeter">
                                                            <i class="ti-close"></i> Rejeter
                                                        </button>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>

                                        <!-- Reject Modal -->
                                        <div class="modal fade" id="rejectModal{{ $course->id }}" tabindex="-1" role="dialog" aria-labelledby="rejectModalLabel{{ $course->id }}" aria-hidden="true">
                                            <div class="modal-dialog modal-lg" role="document">
                                                <div class="modal-content">
                                                    <div class="modal-header bg-danger text-white">
                                                        <h5 class="modal-title" id="rejectModalLabel{{ $course->id }}">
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
                                                                <label for="rejection_reason{{ $course->id }}" class="font-weight-bold">
                                                                    <i class="ti-comment-alt"></i> Motif du rejet <span class="text-danger">*</span>
                                                                </label>
                                                                <textarea class="form-control" id="rejection_reason{{ $course->id }}" name="rejection_reason" rows="4" required placeholder="Veuillez expliquer pourquoi ce cours est rejeté..."></textarea>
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
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-5">
                            <div class="empty-state">
                                <i class="ti-check-box text-success" style="font-size: 4rem;"></i>
                                <h4 class="mt-3 text-muted">Aucun cours en attente</h4>
                                <p class="text-muted">Tous les cours ont été traités. Vous serez notifié lorsqu'un nouveau cours sera soumis.</p>
                                <a href="{{ route('setAdmin.dashboard') }}" class="btn btn-primary">
                                    <i class="ti-dashboard"></i> Retour au tableau de bord
                                </a>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.avatar {
    width: 40px;
    height: 40px;
}

.avatar img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.card-header {
    border-bottom: none;
}

.table th {
    border-top: none;
    font-weight: 600;
}

.table-compact {
    margin-bottom: 0;
}

.table-compact td {
    padding: 0.5rem;
    vertical-align: middle;
}

.col-title {
    min-width: 200px;
    max-width: 300px;
    word-wrap: break-word;
    overflow-wrap: break-word;
    hyphens: auto;
}

.course-title-cell {
    display: flex;
    align-items: flex-start;
    gap: 0.5rem;
}

.course-content {
    flex: 1;
    min-width: 0;
}

.course-title {
    font-weight: 600;
    color: #212529;
    line-height: 1.2;
    word-break: break-word;
    overflow-wrap: break-word;
    display: block;
}

.course-description {
    color: #6c757d;
    font-size: 0.875rem;
    line-height: 1.3;
    word-break: break-word;
    overflow-wrap: break-word;
    display: block;
}

.col-formateur {
    min-width: 150px;
}

.col-categorie {
    min-width: 120px;
}

.col-prix {
    min-width: 80px;
}

.col-date {
    min-width: 100px;
}

.col-actions {
    min-width: 140px;
    width: 140px;
}

.action-buttons {
    min-width: 120px;
}

.btn-group-vertical .btn {
    margin-bottom: 2px;
    font-size: 0.8rem;
    padding: 0.25rem 0.5rem;
}

.btn-group-vertical .btn:last-child {
    margin-bottom: 0;
}

.empty-state {
    padding: 3rem 0;
}

.badge {
    font-size: 0.75rem;
}

@media (max-width: 1200px) {
    .col-date {
        display: none;
    }
}

@media (max-width: 992px) {
    .col-formateur {
        display: none;
    }
}

@media (max-width: 768px) {
    .table-responsive {
        font-size: 0.875rem;
    }

    .col-categorie {
        display: none;
    }

    .col-prix {
        display: none;
    }

    .btn-group-vertical {
        flex-direction: row;
        flex-wrap: wrap;
    }

    .btn-group-vertical .btn {
        margin-bottom: 5px;
        margin-right: 5px;
        font-size: 0.75rem;
        padding: 0.2rem 0.4rem;
    }

    .action-buttons {
        min-width: auto;
    }

    .col-title {
        min-width: 150px;
    }
}
</style>
@endsection
