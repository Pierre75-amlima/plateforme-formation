@include('layout_admin.css')

<body>
  <div class="container-scroller">
    @include('layout_admin.nav')
    <div class="container-fluid page-body-wrapper">
      @include('layout_admin.side')
      <div class="main-panel">
        <div class="content-wrapper">
          <div class="row">
            <div class="col-12 grid-margin stretch-card">
              <div class="card">
                <div class="card-body">
                  <h4 class="card-title">Modifier le cours</h4>
                  <form action="{{ route('cours.update', $cours->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="form-group">
                      <label for="titre">Titre</label>
                      <input type="text" name="titre" class="form-control @error('titre') is-invalid @enderror" id="titre" value="{{ old('titre', $cours->titre) }}" required>
                      @error('titre')
                        <div class="invalid-feedback">{{ $message }}</div>
                      @enderror
                    </div>
                    <div class="form-group">
                      <label for="description">Description</label>
                      <textarea name="description" class="form-control @error('description') is-invalid @enderror" id="description" required>{{ old('description', $cours->description) }}</textarea>
                      @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                      @enderror
                    </div>
                    <div class="form-group">
                      <label for="prix">Prix</label>
                      <input type="number" name="prix" class="form-control @error('prix') is-invalid @enderror" id="prix" value="{{ old('prix', $cours->prix) }}">
                      @error('prix')
                        <div class="invalid-feedback">{{ $message }}</div>
                      @enderror
                    </div>
                    <div class="form-group">
                      <label for="categorie_id">Catégorie</label>
                      <select name="categorie_id" class="form-control @error('categorie_id') is-invalid @enderror" id="categorie_id" required>
                        @foreach ($categories as $categorie)
                          <option value="{{ $categorie->id }}" {{ $cours->categorie_id == $categorie->id ? 'selected' : '' }}>
                            {{ $categorie->nom }}
                          </option>
                        @endforeach
                      </select>
                      @error('categorie_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                      @enderror
                    </div>
                    <div class="form-group">
                      <label for="image">Image</label>
                      <input type="file" name="image" class="form-control @error('image') is-invalid @enderror" id="image" accept=".png,.jpg,.jpeg,.svg" onchange="validateAndPreviewImage(event)">
                      <small class="text-danger" id="imageError" style="display: none;">Veuillez sélectionner une image valide (png, jpg, jpeg, svg).</small>
                      @error('image')
                        <div class="invalid-feedback">{{ $message }}</div>
                      @enderror
                    </div>
                    <div class="form-group">
                      <label>Aperçu de l'image</label>
                      <img id="imagePreview" src="{{ asset('storage/' . $cours->image) }}" alt="Aperçu de l'image" style="max-width: 200px; margin-top: 10px;">
                    </div>
                    <div class="form-group">
                      <label for="is_free">Gratuit</label>
                      <select name="is_free" class="form-control @error('is_free') is-invalid @enderror" id="is_free">
                        <option value="1" {{ $cours->is_free ? 'selected' : '' }}>Oui</option>
                        <option value="0" {{ !$cours->is_free ? 'selected' : '' }}>Non</option>
                      </select>
                      @error('is_free')
                        <div class="invalid-feedback">{{ $message }}</div>
                      @enderror
                    </div>
                    <button type="submit" class="btn btn-primary mr-2">Mettre à jour</button>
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