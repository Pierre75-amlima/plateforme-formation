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
                  <h4 class="card-title">Créer des Chapitres</h4>
                  <form action="{{ route('modules.store') }}" method="POST">
                    @csrf
                    <div class="form-group">
                      <label for="cour_id">Cours</label>
                      <select name="cour_id" class="form-control" id="cour_id" required>
                        @foreach ($cours as $cour)
                        <option value="{{ $cour->id }}">{{ $cour->titre }}</option>
                        @endforeach
                      </select>
                    </div>
                    <div id="modules-container">
                      <div class="module-item">
                        <div class="form-group">
                          <label for="modules[0][titre]">Titre du Chapitre</label>
                          <input type="text" name="modules[0][titre]" class="form-control" required>
                        </div>
                        <div class="form-group">
                          <label for="modules[0][ordre]">Ordre</label>
                          <input type="number" name="modules[0][ordre]" class="form-control" value="1" readonly>
                        </div>
                      </div>
                    </div>
                    <button type="button" id="add-chapter-btn" class="btn btn-secondary">Ajouter un chapitre</button>
                    <button type="submit" class="btn btn-primary">Enregistrer</button>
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