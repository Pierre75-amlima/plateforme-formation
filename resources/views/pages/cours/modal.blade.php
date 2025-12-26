<div class="modal fade" id="detailsModal-{{ $cour->id }}" tabindex="-1" aria-labelledby="detailsModalLabel-{{ $cour->id }}" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header custom-modal-header text-white"> <!-- Classe personnalisée pour le header -->
        <h5 class="modal-title" id="detailsModalLabel-{{ $cour->id }}">Détails du cours</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button> <!-- Classe personnalisée pour le bouton -->
      </div>
      <div class="modal-body">
        <div class="row">
          <div class="col-md-6">
            <p><strong>Titre :</strong> {{ $cour->titre }}</p>
            <p><strong>Description :</strong> {{ $cour->description }}</p>
            <p><strong>Prix :</strong> {{ $cour->prix }} €</p>
            <p><strong>Catégorie :</strong> {{ $cour->categorie->nom }}</p>
            <p><strong>Gratuit :</strong></p>
            <label class="switch">
              <input type="checkbox" disabled {{ $cour->is_free ? 'checked' : '' }}>
              <span class="check"></span>
            </label>
            <p><strong>Publié :</strong> 
              <span class="badge {{ $cour->is_published ? 'bg-success' : 'bg-warning' }}">
                {{ $cour->is_published ? 'Oui' : 'Non' }}
              </span>
            </p>
          </div>
          <div class="col-md-6 text-center">
            <p><strong>Image :</strong></p>
            <img src="{{ asset('storage/' . $cour->image) }}" alt="Image du cours" class="img-fluid rounded shadow" style="max-height: 300px;">
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
      </div>
    </div>
  </div>
</div>