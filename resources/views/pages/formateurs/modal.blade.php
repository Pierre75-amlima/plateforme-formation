<!-- Modal détails formateur -->
<div class="modal fade" id="detailsModal-{{ $formateur->id }}" tabindex="-1" aria-labelledby="detailsModalLabel-{{ $formateur->id }}" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header custom-modal-header text-white">
        <h5 class="modal-title" id="detailsModalLabel-{{ $formateur->id }}">Détails du formateur</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
      </div>
      <div class="modal-body">
        <div class="row">
          <div class="col-md-6">
            <p><strong>Nom :</strong> {{ $formateur->nom }}</p>
            <p><strong>Prénom :</strong> {{ $formateur->prenom }}</p>
            <p><strong>Email :</strong> {{ $formateur->email }}</p>
            <p><strong>Téléphone :</strong> {{ $formateur->telephone }}</p>
            <p><strong>Domaine de formation :</strong> {{ $formateur->domaine_formation }}</p>
            <p><strong>CV :</strong>
              @if ($formateur->cv)
                <a href="{{ route('formateurs.download', $formateur->id) }}" target="_blank">{{ $formateur->cv_original_name ?? basename($formateur->cv) }}</a>
                <div class="mt-2">
                  @php
                    $extension = strtolower(pathinfo($formateur->cv, PATHINFO_EXTENSION));
                  @endphp
                  @if($extension === 'pdf')
                    <embed src="{{ route('formateurs.download', $formateur->id) }}" type="application/pdf" style="width:100%; min-height:70vh; border:none;" />
                  @else
                    <a href="{{ route('formateurs.download', $formateur->id) }}" target="_blank" class="btn btn-info">Ouvrir le CV</a>
                  @endif
                </div>
              @else
                Aucun CV
              @endif
            </p>
          </div>
          <div class="col-md-6 text-center">
            <p><strong>Photo :</strong></p>
            <a href="{{ $formateur->photo_url }}" target="_blank" title="Ouvrir l'image en grand">
              <img src="{{ $formateur->photo_url }}"
                   alt="Photo"
                   class="img-fluid rounded shadow"
                   style="max-height: 300px; width: auto;">
            </a>
            <div class="mt-2">
              <a href="{{ $formateur->photo_url }}" target="_blank" class="btn btn-sm btn-outline-primary">Ouvrir en grand</a>
            </div>
          </div>
        </div>
        <hr>
        <!-- Section Révision de la demande -->
        <div class="mt-3">
          <h5>Révision de la demande</h5>
          <div id="revision-section-{{ $formateur->id }}">
            <button type="button" class="btn btn-success mb-2" onclick="accepterDemande({{ $formateur->id }})" id="btn-accepter-{{ $formateur->id }}">
              Envoyer le code de vérification
            </button>
            <div class="mb-2">
              <button class="btn btn-danger" type="button" data-bs-toggle="collapse" data-bs-target="#refusForm-{{ $formateur->id }}">
                Refuser la demande
              </button>
              <div class="collapse mt-2" id="refusForm-{{ $formateur->id }}">
                <form onsubmit="event.preventDefault(); refuserDemande({{ $formateur->id }}, this.motif.value)">
                  <textarea name="motif" class="form-control mb-2" placeholder="Motif du refus (optionnel)"></textarea>
                  <button class="btn btn-danger" type="submit">Envoyer le message de refus</button>
                </form>
              </div>
            </div>
            <div id="revision-message-{{ $formateur->id }}" class="mt-2"></div>
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
      </div>
    </div>
  </div>
</div>
<script>
function accepterDemande(id) {
  const btn = document.getElementById('btn-accepter-' + id);
  btn.disabled = true;
  fetch('/admin/formateurs/' + id + '/accepter', {
    method: 'POST',
    headers: {
      'X-CSRF-TOKEN': '{{ csrf_token() }}',
      'Accept': 'application/json'
    }
  })
  .then(res => res.json())
  .then(data => {
    if (btn) btn.style.display = 'none';
    document.getElementById('revision-message-' + id).innerHTML =
      '<div class="alert alert-success">' + data.message + '</div>';
  })
  .catch(() => {
    btn.disabled = false;
    document.getElementById('revision-message-' + id).innerHTML =
      '<div class="alert alert-danger">Erreur lors de l\'envoi du code.</div>';
  });
}

function refuserDemande(id, motif) {
  fetch('/admin/formateurs/' + id + '/refuser', {
    method: 'POST',
    headers: {
      'X-CSRF-TOKEN': '{{ csrf_token() }}',
      'Accept': 'application/json',
      'Content-Type': 'application/json'
    },
    body: JSON.stringify({ motif })
  })
  .then(res => res.json())
  .then(data => {
    document.getElementById('revision-message-' + id).innerHTML =
      '<div class="alert alert-warning">' + data.message + '</div>';
  })
  .catch(() => {
    document.getElementById('revision-message-' + id).innerHTML =
      '<div class="alert alert-danger">Erreur lors de l\'envoi du refus.</div>';
  });
}
</script>