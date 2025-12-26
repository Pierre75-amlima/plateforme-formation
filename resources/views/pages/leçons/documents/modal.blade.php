<!-- Modal Détails Leçon -->
<div class="modal fade" id="detailsModal-{{ $lecon->id }}" tabindex="-1" aria-labelledby="detailsModalLabel-{{ $lecon->id }}" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header custom-modal-header text-white">
        <h5 class="modal-title" id="detailsModalLabel-{{ $lecon->id }}">Détails de la leçon : {{ $lecon->titre }}</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <p><strong>Formation :</strong> {{ $cour->titre }}</p>
        <p><strong>Chapitre :</strong> {{ $module->ordre }} - {{ $module->titre }}</p>
        <p><strong>Titre de la leçon :</strong> {{ $lecon->titre }}</p>
        <p><strong>Nom du document :</strong> {{ basename($lecon->document_url) }}</p>
        <p><strong>Visualisation du document :</strong></p>
        @php
          $extension = strtolower(pathinfo($lecon->document_url, PATHINFO_EXTENSION));
        @endphp
        @if($extension === 'pdf')
          <embed src="{{ asset('storage/'.$lecon->document_url) }}" type="application/pdf" width="100%" height="400px" />
        @elseif(in_array($extension, ['doc', 'docx', 'txt']))
          <a href="{{ asset('storage/'.$lecon->document_url) }}" target="_blank" class="btn btn-info">Ouvrir le document</a>
        @else
          <span class="text-danger">Format non supporté pour l'aperçu.</span>
        @endif
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
      </div>
    </div>
  </div>
</div>