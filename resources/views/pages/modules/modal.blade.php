<div class="modal fade" id="detailsModal-{{ $module->cour->id }}" tabindex="-1" aria-labelledby="detailsModalLabel-{{ $module->cour->id }}" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header custom-modal-header text-white">
        <h5 class="modal-title" id="detailsModalLabel-{{ $module->cour->id }}">Détails de la Formation : {{ $module->cour->titre }}</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="row">
          <div class="col-md-12">
            <p><strong>Formation :</strong> {{ $module->cour->titre }}</p>
            <p><strong>Chapitres :</strong></p>
            <ul class="list-group">
              @foreach ($modules->where('cour_id', $module->cour->id) as $chapitre)
                <li class="list-group-item">
                  <strong>Chapitre {{ $chapitre->ordre }} :</strong> {{ $chapitre->titre }}
                </li>
              @endforeach
            </ul>
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
      </div>
    </div>
  </div>
</div>