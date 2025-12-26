@include('layout_admin.css')

<body>
  <div class="container-scroller">
    @include('layout_admin.nav')
    <div class="container-fluid page-body-wrapper">
      @include('layout_trainer.side')
      <div class="main-panel">
        <div class="content-wrapper">
          <div class="row">
            <div class="col-12 grid-margin stretch-card">
              <div class="card">
                <div class="card-body">
                  <h4 class="card-title">Modifier les Chapitres</h4>
                  <form id="update-form" action="{{ route('modules.update', $module->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div id="existing-chapters-container">
                      <h5>Chapitres existants</h5>
                      @if ($existingModules->isNotEmpty())
                        @foreach ($existingModules as $index => $existingModule)
                          <div class="form-group">
                            <label for="modules[{{ $index }}][titre]">Titre du Chapitre</label>
                            <input type="text" name="modules[{{ $index }}][titre]" class="form-control" value="{{ $existingModule->titre }}" required>
                            <label for="modules[{{ $index }}][ordre]">Ordre</label>
                            <input type="number" name="modules[{{ $index }}][ordre]}" class="form-control" value="{{ $existingModule->ordre }}" readonly>
                            <input type="hidden" name="modules[{{ $index }}][id]" value="{{ $existingModule->id }}">
                          </div>
                        @endforeach
                      @else
                        <p>Aucun chapitre existant pour cette formation.</p>
                      @endif
                    </div>
                    <div id="new-chapters-container">
                      <h5>Ajouter de Nouveaux Chapitres</h5>
                    </div>
                    <button type="button" id="add-chapter-btn" class="btn btn-secondary">Ajouter un chapitre</button>
                    <button type="submit" class="btn btn-primary">Enregistrer les modifications</button>
                  </form>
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