@extends('layout_admin.css')

<body>
  <div class="container-scroller">
    <!-- partial:../../partials/_navbar.html -->
    @include('layout_admin.nav')
    <!-- partial -->
    <div class="container-fluid page-body-wrapper">
      <!-- partial:../../partials/_sidebar.html -->

      @include('layout_trainer.side')

      <!-- partial -->
      <div class="main-panel">
        <div class="content-wrapper">
          <div class="row">
            <div class="col-lg-12 grid-margin stretch-card">
              <div class="card">
                <div class="card-body">
                  <h4 class="card-title">Détails du Cours: {{ $cours->titre }}</h4>
                  <div class="row">
                    <div class="col-md-6">
                      <p><strong>Description:</strong> {{ $cours->description }}</p>
                      <p><strong>Prix:</strong> {{ $cours->prix == 0 ? 'Gratuit' : $cours->prix . ' €' }}</p>
                      <p><strong>Gratuit:</strong> {{ $cours->is_free ? 'Oui' : 'Non' }}</p>
                      <p><strong>Publié:</strong> {{ $cours->is_published ? 'Oui' : 'Non' }}</p>
                      <p><strong>Statut:</strong> {{ $cours->status }}</p>
                      <p><strong>Catégorie:</strong> {{ $cours->categorie->nom }}</p>
                      <p><strong>Créé par:</strong> {{ $cours->user->nom }} {{ $cours->user->prenom }}</p>
                      <p><strong>Créé le:</strong> {{ $cours->created_at->format('d/m/Y H:i') }}</p>
                    </div>
                    <div class="col-md-6">
                      @if($cours->image)
                        <img src="{{ asset('storage/' . $cours->image) }}" alt="Image du cours" style="width: 100%; max-width: 300px; height: auto;">
                      @else
                        <p><em>Aucune image</em></p>
                      @endif
                    </div>
                  </div>
                  <div class="mt-3">
                    <a href="{{ route('cours.index') }}" class="btn btn-secondary">Retour à la liste</a>
                    <a href="{{ route('cours.edit', $cours->id) }}" class="btn btn-primary">Modifier</a>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        <!-- content-wrapper ends -->
        <!-- partial:../../partials/_footer.html -->
        @include('layout_admin.footer')
        <!-- partial -->
      </div>
      <!-- main-panel ends -->
    </div>
    <!-- page-body-wrapper ends -->
  </div>
  <!-- container-scroller -->
  <!-- plugins:js -->
  @include('layout_admin.js')
</body>

</html>
