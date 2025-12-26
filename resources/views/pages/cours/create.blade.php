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
                  <h4 class="card-title">Créer un cours</h4>
                  <form action="{{ route('cours.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="form-group">
                      <label for="titre">Titre</label>
                      <input type="text" name="titre" class="form-control" id="titre" required>
                    </div>
                    <div class="form-group">
                      <label for="description">Description</label>
                      <textarea name="description" class="form-control" id="description" required></textarea>
                    </div>
                    <div class="form-group">
                      <label for="prix">Prix</label>
                      <input type="number" name="prix" class="form-control" id="prix" min="0" step="any">
                    </div>
                    <div class="form-group">
                      <label for="categorie_id">Catégorie</label>
                      <select name="categorie_id" class="form-control" id="categorie_id" required>
                        @foreach ($categories as $categorie)
                        <option value="{{ $categorie->id }}">{{ $categorie->nom }}</option>
                        @endforeach
                      </select>
                    </div>
                    <div class="form-group">
                      <label for="image">Image</label>
                      <input type="file" name="image" class="form-control" id="image" accept=".png,.jpg,.jpeg,.svg" onchange="validateAndPreviewImage(event)">
                      <small class="text-danger" id="imageError" style="display: none;">Veuillez sélectionner une image valide (png, jpg, jpeg, svg).</small>
                    </div>
                    <div class="form-group">
                      <label>Aperçu de l'image</label>
                      <img id="imagePreview" src="#" alt="Aperçu de l'image" style="display: none; max-width: 200px; margin-top: 10px;">
                    </div>
                    <div class="form-group">
                      <label for="is_free">Gratuit</label>
                      <select name="is_free" class="form-control" id="is_free">
                        <option value="1">Oui</option>
                        <option value="0">Non</option>
                      </select>
                    </div>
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