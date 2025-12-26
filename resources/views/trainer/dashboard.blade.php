@extends('layout_trainer.layout')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12 grid-margin">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h4 class="font-weight-bold mb-0">Tableau de bord Formateur</h4>
                </div>
                <div>
                    <a href="{{ route('cours.create') }}" class="btn btn-primary">
                        <i class="ti-plus"></i> Nouveau cours
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row">
        <div class="col-md-3 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="p-2">
                            <i class="ti-book text-primary" style="font-size: 2rem;"></i>
                        </div>
                        <div class="ml-3">
                            <h6 class="font-weight-semibold mb-1">Total Cours</h6>
                            <h4 class="font-weight-bold mb-0">{{ $coursesCount }}</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="p-2">
                            <i class="ti-check text-success" style="font-size: 2rem;"></i>
                        </div>
                        <div class="ml-3">
                            <h6 class="font-weight-semibold mb-1">Cours Publiés</h6>
                            <h4 class="font-weight-bold mb-0">{{ $publishedCoursesCount }}</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="p-2">
                            <i class="ti-time text-warning" style="font-size: 2rem;"></i>
                        </div>
                        <div class="ml-3">
                            <h6 class="font-weight-semibold mb-1">Cours en Attente</h6>
                            <h4 class="font-weight-bold mb-0">{{ $pendingCoursesCount }}</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="p-2">
                            <i class="ti-user text-info" style="font-size: 2rem;"></i>
                        </div>
                        <div class="ml-3">
                            <h6 class="font-weight-semibold mb-1">Total Inscriptions</h6>
                            <h4 class="font-weight-bold mb-0">{{ $totalEnrollments }}</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Additional Statistics -->
    <div class="row">
        <div class="col-md-4 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="p-2">
                            <i class="ti-layers text-secondary" style="font-size: 2rem;"></i>
                        </div>
                        <div class="ml-3">
                            <h6 class="font-weight-semibold mb-1">Modules</h6>
                            <h4 class="font-weight-bold mb-0">{{ $modulesCount }}</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="p-2">
                            <i class="ti-video-camera text-danger" style="font-size: 2rem;"></i>
                        </div>
                        <div class="ml-3">
                            <h6 class="font-weight-semibold mb-1">Leçons</h6>
                            <h4 class="font-weight-bold mb-0">{{ $lessonsCount }}</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="p-2">
                            <i class="ti-pencil text-dark" style="font-size: 2rem;"></i>
                        </div>
                        <div class="ml-3">
                            <h6 class="font-weight-semibold mb-1">Quiz</h6>
                            <h4 class="font-weight-bold mb-0">{{ $quizzesCount }}</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Status and Recent Courses -->
    <div class="row">
        <div class="col-md-6 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Statut du Formateur</h5>
                    <div class="d-flex align-items-center">
                        <div class="p-2">
                            @if($status === 'approved')
                                <i class="ti-check-box text-success" style="font-size: 2rem;"></i>
                            @elseif($status === 'pending')
                                <i class="ti-time text-warning" style="font-size: 2rem;"></i>
                            @else
                                <i class="ti-close text-danger" style="font-size: 2rem;"></i>
                            @endif
                        </div>
                        <div class="ml-3">
                            <h6 class="font-weight-semibold mb-1">Statut</h6>
                            <p class="mb-0 {{ $status === 'approved' ? 'text-success' : ($status === 'pending' ? 'text-warning' : 'text-danger') }}">
                                {{ $statusLabel }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Actions Rapides</h5>
                    <div class="row">
                        <div class="col-md-6">
                            <a href="{{ route('cours.index') }}" class="btn btn-outline-primary btn-block mb-2">
                                <i class="ti-list"></i>
                                <br>
                                Mes Cours
                            </a>
                        </div>
                        <div class="col-md-6">
                            <a href="{{ route('modules.index') }}" class="btn btn-outline-success btn-block mb-2">
                                <i class="ti-layers"></i>
                                <br>
                                Modules
                            </a>
                        </div>
                        <div class="col-md-6">
                            <a href="{{ route('leçons.videos.index') }}" class="btn btn-outline-info btn-block mb-2">
                                <i class="ti-video-camera"></i>
                                <br>
                                Leçons
                            </a>
                        </div>
                        <div class="col-md-6">
                            <a href="{{ route('admin.quizzes.index') }}" class="btn btn-outline-warning btn-block mb-2">
                                <i class="ti-pencil"></i>
                                <br>
                                Quiz
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Courses -->
    <div class="row">
        <div class="col-md-12 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Cours Récents</h5>
                    @if($recentCourses->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Titre</th>
                                        <th>Statut</th>
                                        <th>Créé le</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($recentCourses as $course)
                                        <tr>
                                            <td>{{ Str::limit($course->titre, 50) }}</td>
                                            <td>
                                                @if($course->is_published)
                                                    <span class="badge badge-success">Publié</span>
                                                @else
                                                    <span class="badge badge-warning">Brouillon</span>
                                                @endif
                                            </td>
                                            <td>{{ $course->created_at->format('d/m/Y') }}</td>
                                            <td>
                                                <a href="{{ route('cours.show', $course) }}" class="btn btn-sm btn-outline-primary">
                                                    <i class="ti-eye"></i>
                                                </a>
                                                <a href="{{ route('cours.edit', $course) }}" class="btn btn-sm btn-outline-secondary ml-1">
                                                    <i class="ti-pencil"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <div class="mt-3">
                            <a href="{{ route('cours.index') }}" class="btn btn-primary">Voir tous les cours</a>
                        </div>
                    @else
                        <div class="text-center py-4">
                            <i class="ti-book text-muted" style="font-size: 3rem;"></i>
                            <p class="mt-2 text-muted">Aucun cours créé pour le moment</p>
                            <a href="{{ route('cours.create') }}" class="btn btn-primary">Créer votre premier cours</a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
