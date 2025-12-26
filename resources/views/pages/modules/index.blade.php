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
                  <h4 class="card-title">Liste des Modules</h4>
                  <div>
                    <a class="nav-link" href="{{ route('modules.create') }}">
                      <button type="button" class="btn btn-primary btn-icon-text btn-rounded">
                        <i class="ti-plus btn-icon-prepend"></i>Ajouter un module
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
                          <th>Actions</th>
                        </tr>
                      </thead>
                      <tbody>
                        @foreach ($modules->groupBy('cour_id') as $courId => $groupedModules)
                          @foreach ($groupedModules as $index => $module)
                            <tr>
                              @if ($index === 0)
                                <td rowspan="{{ $groupedModules->count() }}">{{ $module->cour->titre }}</td>
                              @endif
                              <td>{{ $index + 1 }}</td> <!-- Affiche le numéro du chapitre -->
                              <td>{{ $module->titre }}</td>
                              <td class="actions-column">
                                <div class="actions-container">
                                  <!-- Icône Détails -->
                                  <button type="button" class="icon-btn details-btn" data-bs-toggle="modal" data-bs-target="#detailsModal-{{ $module->cour->id }}">
                                    <i class="ti-eye"></i>
                                  </button>
                                  <!-- Icône Modifier -->
                                  <a href="{{ route('modules.edit', $module->id) }}" class="icon-btn edit-btn">
                                    <i class="ti-pencil"></i>
                                  </a>
                                  <!-- Icône Supprimer -->
                                  <form id="delete-form-{{ $module->id }}" action="{{ route('modules.destroy', $module->id) }}" method="POST" class="d-inline-block">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button" class="icon-btn delete-btn" onclick="confirmDelete({{ $module->id }})">
                                      <i class="ti-trash"></i>
                                    </button>
                                  </form>
                                </div>
                              </td>
                            </tr>
                            <!-- Modal Détails -->
                            @include('pages.modules.modal')
                          @endforeach
                        @endforeach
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