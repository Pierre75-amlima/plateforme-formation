@include('layout_admin.css')

<body>
  <div class="container-scroller">
    @include('layout_admin.nav')
    <div class="container-fluid page-body-wrapper">
      @include('layout_trainer.side')
      <div class="main-panel">
        <div class="content-wrapper">
          <div class="row">
            <div class="col-lg-12 grid-margin stretch-card">
              <div class="card">
                <div class="card-body">
                  <h4 class="card-title">Liste des Leçons Vidéos</h4>
                  <div>
                    <a class="nav-link" href="{{ route('leçons.videos.create') }}">
                      <button type="button" class="btn btn-primary btn-icon-text btn-rounded">
                        <i class="ti-plus btn-icon-prepend"></i>Ajouter une leçon vidéo
                      </button>
                    </a>
                  </div>
                  <div class="table-responsive">
                    <table class="table table-striped">
                      <thead>
                        <tr>
                          <th>Formations</th>
                          <th>Chapitres</th>
                          <th>Titre</th>
                          <th>Vidéo</th>
                          <th>Durée</th>
                          <th>Actions</th>
                        </tr>
                      </thead>
                      <tbody>
                        @php $hasLecon = false; @endphp
                        @foreach ($cours as $cour)
                          @php
                            $modules = $cour->module;
                            $rowspanCours = $modules->reduce(function($carry, $module) {
                              return $carry + max($module->lecons->where('contenu', 'video')->count(), 0);
                            }, 0);
                            $firstCoursRow = true;
                          @endphp
                          @foreach ($modules as $module)
                            @php
                              $lecons = $module->lecons->where('contenu', 'video');
                              $rowspanModule = max($lecons->count(), 0);
                              $firstModuleRow = true;
                            @endphp
                            @if($lecons->count())
                              @php $hasLecon = true; @endphp
                              @foreach($lecons as $lecon)
                                <tr>
                                  @if($firstCoursRow)
                                    <td rowspan="{{ $rowspanCours }}">{{ $cour->titre }}</td>
                                    @php $firstCoursRow = false; @endphp
                                  @endif
                                  @if($firstModuleRow)
                                    <td rowspan="{{ $rowspanModule }}">{{ $module->ordre }} - {{ $module->titre }}</td>
                                    @php $firstModuleRow = false; @endphp
                                  @endif
                                  <td>{{ $lecon->titre }}</td>
                                  <td>
                                    @if($lecon->video_url)
                                      @if(Str::startsWith($lecon->video_url, 'http'))
                                        <a href="{{ $lecon->video_url }}" target="_blank">{{ $lecon->video_url }}</a>
                                      @else
                                        <a href="{{ asset('storage/' . $lecon->video_url) }}" target="_blank">{{ basename($lecon->video_url) }}</a>
                                      @endif
                                    @else
                                      -
                                    @endif
                                  </td>
                                  <td>{{ $lecon->duree ?? '-' }}</td>
                                  <td class="actions-column">
                                    <div class="actions-container">
                                      <!-- Icône Détails -->
                                      <button type="button" class="icon-btn details-btn" data-bs-toggle="modal" data-bs-target="#detailsModal-{{ $lecon->id }}">
                                        <i class="ti-eye"></i>
                                      </button>
                                      <!-- Icône Modifier -->
                                      <a href="{{ route('leçons.videos.edit', $lecon->id) }}" class="icon-btn edit-btn">
                                        <i class="ti-pencil"></i>
                                      </a>
                                      <!-- Icône Publier -->
                                      <form action="{{ route('leçons.videos.publish', $lecon->id) }}" method="POST" class="d-inline-block">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="icon-btn {{ $lecon->is_published ? 'published-btn' : 'publish-btn' }}" title="{{ $lecon->is_published ? 'Publié' : 'Publier' }}" {{ $lecon->is_published ? 'disabled' : '' }}>
                                          <i class="ti-{{ $lecon->is_published ? 'check' : 'upload' }}"></i>
                                        </button>
                                      </form>
                                      <!-- Icône Supprimer -->
                                      <form id="delete-form-{{ $lecon->id }}" action="{{ route('leçons.videos.destroy', $lecon->id) }}" method="POST" class="d-inline-block">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button" class="icon-btn delete-btn" onclick="confirmDelete({{ $lecon->id }})">
                                          <i class="ti-trash"></i>
                                        </button>
                                      </form>
                                    </div>
                                  </td>
                                </tr>
                                <!-- Modal Détails Leçon Vidéo -->
                                @include('pages.leçons.videos.modal', ['lecon' => $lecon, 'cour' => $cour, 'module' => $module])
                              @endforeach
                            @endif
                          @endforeach
                        @endforeach
                        @if(!$hasLecon)
                          <tr>
                            <td colspan="6" class="text-center">Aucune leçon vidéo pour le moment.</td>
                          </tr>
                        @endif
                      </tbody>
                    </table>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        @include('layout_admin.footer')
      </div>
    </div>
  </div>
  @include('layout_admin.js')
</body>