@extends('layout_admin.layout')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12 grid-margin">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h4 class="font-weight-bold mb-0">Tableau de bord Administrateur</h4>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-12 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Actions rapides</h5>
                    <div class="row">
                        <div class="col-md-3">
                            <a href="{{ route('admin.courses.pending') }}" class="btn btn-primary btn-block">
                                <i class="ti-layers-alt"></i>
                                <br>
                                Gérer les publications
                            </a>
                        </div>
                        <div class="col-md-3">
                            <a href="{{ route('categories.index') }}" class="btn btn-success btn-block">
                                <i class="ti-layers-alt"></i>
                                <br>
                                Gérer les catégories
                            </a>
                        </div>
                        <div class="col-md-3">
                            <a href="{{ route('formateurs.index') }}" class="btn btn-info btn-block">
                                <i class="ti-user"></i>
                                <br>
                                Gérer les formateurs
                            </a>
                        </div>
                        <div class="col-md-3">
                            <a href="{{ route('apprenants.index') }}" class="btn btn-warning btn-block">
                                <i class="ti-user"></i>
                                <br>
                                Liste des apprenants
                            </a>
                        </div>
                        <div class="col-md-3 mt-3">
                            <a href="{{ route('admin.progress') }}" class="btn btn-secondary btn-block">
                                <i class="ti-bar-chart"></i>
                                <br>
                                Suivi des progrès
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">
                    <p class="card-title">Statistiques générales</p>
                    <div class="d-flex flex-wrap mb-4">
                        <div class="mr-5 mt-3">
                            <p class="text-muted">Total cours</p>
                            <h3>{{ \App\Models\Cours::count() }}</h3>
                        </div>
                        <div class="mr-5 mt-3">
                            <p class="text-muted">Cours publiés</p>
                            <h3>{{ \App\Models\Cours::where('is_published', true)->count() }}</h3>
                        </div>
                        <div class="mr-5 mt-3">
                            <p class="text-muted">Cours en attente</p>
                            <h3>{{ \App\Models\Cours::where('status', 'pending')->count() }}</h3>
                        </div>
                        <div class="mt-3">
                            <p class="text-muted">Total apprenants</p>
                            <h3>{{ \App\Models\Apprenant::count() }}</h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">
                    <p class="card-title">Cours récents en attente</p>
                    @if(\App\Models\Cours::where('status', 'pending')->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-sm">
                                <thead>
                                    <tr>
                                        <th>Titre</th>
                                        <th>Formateur</th>
                                        <th>Date</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach(\App\Models\Cours::with('user')->where('status', 'pending')->latest()->take(5) as $course)
                                        <tr>
                                            <td>{{ Str::limit($course->titre, 30) }}</td>
                                            <td>{{ $course->user ? $course->user->nom : 'N/A' }}</td>
                                            <td>{{ $course->created_at->format('d/m') }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <div class="mt-3">
                            <a href="{{ route('admin.courses.pending') }}" class="btn btn-primary btn-sm">Voir tous les cours en attente</a>
                        </div>
                    @else
                        <div class="text-center py-4">
                            <i class="ti-check text-success" style="font-size: 3rem;"></i>
                            <p class="mt-2">Aucun cours en attente d'approbation</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
