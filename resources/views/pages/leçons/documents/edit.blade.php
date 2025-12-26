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
                  <h4 class="card-title">Modifier les Leçons Document</h4>
                  <form id="update-form" action="{{ route('leçons.documents.update', $lecon->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="form-group">
                      <label for="cour_id">Formation</label>
                      <select name="cour_id" class="form-control" id="cour_id" required>
                        <option value="">-- Sélectionner une formation --</option>
                        @foreach ($cours as $cour)
                          <option value="{{ $cour->id }}" {{ $lecon->cour_id == $cour->id ? 'selected' : '' }}>{{ $cour->titre }}</option>
                        @endforeach
                      </select>
                    </div>

                    <div id="existing-lecons-container">
                      <h5>Leçons existantes pour ce chapitre</h5>
                      @foreach ($module->lecons->where('contenu', 'document') as $index => $existingLecon)
                        <div class="lecon-group border p-2 mb-2">
                          <input type="hidden" name="lecons[{{ $index }}][id]" value="{{ $existingLecon->id }}">
                          <div class="form-group">
                            <label>Titre de la leçon</label>
                            <input type="text" name="lecons[{{ $index }}][titre]" class="form-control" value="{{ $existingLecon->titre }}" required>
                          </div>
                          <div class="form-group">
                            <label>Document actuel : {{ basename($existingLecon->document_url) }}</label><br>
                            <label>Remplacer le document (optionnel)</label>
                            <input type="file" name="lecons[{{ $index }}][document_url]" class="form-control" accept=".pdf,.doc,.docx,.txt">
                          </div>
                          <button type="button" class="btn btn-danger btn-sm remove-lecon" onclick="removeLeconExistante({{ $existingLecon->id }})">Supprimer</button>
                        </div>
                      @endforeach
                    </div>

                    <div id="new-lecons-container">
                      <h5>Ajouter de nouvelles leçons à ce chapitre</h5>
                    </div>
                    <button type="button" id="add-lecon-btn" class="btn btn-secondary">Ajouter une leçon</button>
                    <button type="submit" class="btn btn-primary">Enregistrer les modifications</button>
                  </form>
                  <form id="delete-lecon-form" method="POST" style="display:none;">
                    @csrf
                    @method('DELETE')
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

  <script>
    let newLeconIndex = 0;

    document.getElementById('add-lecon-btn').addEventListener('click', function() {
      const container = document.getElementById('new-lecons-container');
      const group = document.createElement('div');
      group.className = 'lecon-group border p-2 mb-2';
      group.innerHTML = `
        <div class="form-group">
          <label>Titre de la leçon</label>
          <input type="text" name="new_lecons[${newLeconIndex}][titre]" class="form-control" required>
        </div>
        <div class="form-group">
          <label>Document (PDF, DOC, DOCX, TXT)</label>
          <input type="file" name="new_lecons[${newLeconIndex}][document_url]" class="form-control" accept=".pdf,.doc,.docx,.txt" required>
        </div>
        <button type="button" class="btn btn-danger btn-sm remove-lecon" onclick="this.parentNode.remove()">Supprimer</button>
      `;
      container.appendChild(group);
      newLeconIndex++;
    });

    // Suppression d'une leçon existante (optionnel, AJAX ou confirmation)
    function removeLeconExistante(leconId) {
      if (confirm('Voulez-vous vraiment supprimer cette leçon ?')) {
        const form = document.getElementById('delete-lecon-form');
        form.action = '/leçons/documents/' + leconId;
        form.submit();
      }
    }
  </script>
</body>