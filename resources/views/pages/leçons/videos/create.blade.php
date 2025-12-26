{{-- filepath: c:\xampp\htdocs\agrivision\resources\views\pages\leçons\videos\create.blade.php --}}
@include('layout_admin.css')

<body>
  <div class="container-scroller">
    @include('layout_admin.nav')
    <div class="container-fluid page-body-wrapper">
      @include('layout_trainer.side')
      <div class="main-panel">
        <div class="content-wrapper">
          <div class="row">
            <div class="col-lg-12 grid-margin stretch-card">
              <div class="card">
                <div class="card-body">
                  <h4 class="card-title">Créer plusieurs Leçons Vidéo</h4>
                  <form action="{{ route('leçons.videos.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="form-group">
                      <label for="cour_id">Formation</label>
                      <select name="cour_id" class="form-control" id="cour_id" required>
                        <option value="">-- Sélectionner une formation --</option>
                        @foreach ($cours as $cour)
                          <option value="{{ $cour->id }}">{{ $cour->titre }}</option>
                        @endforeach
                      </select>
                    </div>
                    <div id="lecons-container">
                      <div class="lecon-group border p-2 mb-2">
                        <div class="form-group">
                          <label>Chapitre (Module)</label>
                          <select name="lecons[0][module_id]" class="form-control module-select" required>
                            <option value="">-- Sélectionner un chapitre --</option>
                            @foreach ($modules as $module)
                              <option value="{{ $module->id }}" data-cour="{{ $module->cour_id }}">
                                {{ $module->ordre }} - {{ $module->titre }}
                              </option>
                            @endforeach
                          </select>
                        </div>
                        <div class="form-group">
                          <label>Titre de la leçon</label>
                          <input type="text" name="lecons[0][titre]" class="form-control" required>
                        </div>
                        <div class="form-group">
                          <label>Vidéo (fichier local ou lien externe)</label>
                          <input type="file" name="lecons[0][video_file]" class="form-control video-input" accept="video/mp4,video/avi,video/mov,video/webm">
                          <span>OU</span>
                          <input type="url" name="lecons[0][video_link]" class="form-control mt-2" placeholder="Lien YouTube, Facebook, etc.">
                          <div class="video-preview" style="margin-top:15px;"></div>
                        </div>
                        <div class="form-group">
                          <label>Durée</label>
                          <div class="d-flex align-items-center">
                            <input type="number" min="0" max="99" name="lecons[0][duree][h]" class="form-control" style="width:70px;" value="00" placeholder="hh" required>
                            <span class="mx-1">h</span>
                            <input type="number" min="0" max="59" name="lecons[0][duree][min]" class="form-control" style="width:70px;" value="00" placeholder="mm" required>
                            <span class="mx-1">min</span>
                            <input type="number" min="0" max="59" name="lecons[0][duree][s]" class="form-control" style="width:70px;" value="00" placeholder="ss" required>
                            <span class="mx-1">s</span>
                          </div>
                        </div>
                        <button type="button" class="btn btn-danger btn-sm remove-lecon" style="display:none;">Supprimer</button>
                      </div>
                    </div>
                    <button type="button" class="btn btn-secondary" id="add-lecon">Ajouter une autre leçon</button>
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

  <script>
    const modules = @json($modules);
    let leconIndex = 1;

    // Ajout dynamique de leçon
    document.getElementById('add-lecon').addEventListener('click', function() {
      const courId = document.getElementById('cour_id').value;
      if (!courId) {
        alert('Veuillez d\'abord sélectionner une formation.');
        return;
      }
      const container = document.getElementById('lecons-container');
      const group = document.createElement('div');
      group.className = 'lecon-group border p-2 mb-2';
      // Filtrer les modules selon la formation sélectionnée
      let moduleOptions = '<option value="">-- Sélectionner un chapitre --</option>';
      modules.forEach(module => {
        if (module.cour_id == courId) {
          moduleOptions += `<option value="${module.id}">${module.ordre} - ${module.titre}</option>`;
        }
      });
      group.innerHTML = `
        <div class="form-group">
          <label>Chapitre (Module)</label>
          <select name="lecons[${leconIndex}][module_id]" class="form-control module-select" required>
            ${moduleOptions}
          </select>
        </div>
        <div class="form-group">
          <label>Titre de la leçon</label>
          <input type="text" name="lecons[${leconIndex}][titre]" class="form-control" required>
        </div>
        <div class="form-group">
          <label>Vidéo (fichier local ou lien externe)</label>
          <input type="file" name="lecons[${leconIndex}][video_file]" class="form-control video-input" accept="video/mp4,video/avi,video/mov,video/webm">
          <span>OU</span>
          <input type="url" name="lecons[${leconIndex}][video_link]" class="form-control mt-2" placeholder="Lien YouTube, Facebook, etc.">
          <div class="video-preview" style="margin-top:15px;"></div>
        </div>
        <div class="form-group">
          <label>Durée</label>
          <div class="d-flex align-items-center">
            <input type="number" min="0" max="99" name="lecons[${leconIndex}][duree][h]" class="form-control" style="width:70px;" value="00" placeholder="hh" required>
            <span class="mx-1">h</span>
            <input type="number" min="0" max="59" name="lecons[${leconIndex}][duree][min]" class="form-control" style="width:70px;" value="00" placeholder="mm" required>
            <span class="mx-1">min</span>
            <input type="number" min="0" max="59" name="lecons[${leconIndex}][duree][s]" class="form-control" style="width:70px;" value="00" placeholder="ss" required>
            <span class="mx-1">s</span>
          </div>
        </div>
        <button type="button" class="btn btn-danger btn-sm remove-lecon">Supprimer</button>
      `;
      container.appendChild(group);
      leconIndex++;
      updateRemoveButtons();
    });

    // Filtrer les modules dans chaque select selon la formation choisie
    document.getElementById('cour_id').addEventListener('change', function() {
      const courId = this.value;
      document.querySelectorAll('.module-select').forEach(select => {
        let moduleOptions = '<option value="">-- Sélectionner un chapitre --</option>';
        modules.forEach(module => {
          if (module.cour_id == courId) {
            moduleOptions += `<option value="${module.id}">${module.ordre} - ${module.titre}</option>`;
          }
        });
        select.innerHTML = moduleOptions;
      });
    });

    // Supprimer un groupe de leçon
    document.getElementById('lecons-container').addEventListener('click', function(e) {
      if (e.target.classList.contains('remove-lecon')) {
        e.target.closest('.lecon-group').remove();
        updateRemoveButtons();
      }
    });

    // Aperçu de la vidéo
    document.getElementById('lecons-container').addEventListener('change', function(e) {
      if (e.target.classList.contains('video-input')) {
        const file = e.target.files[0];
        const preview = e.target.closest('.form-group').querySelector('.video-preview');
        preview.innerHTML = '';
        if (!file) return;
        const fileType = file.type;
        const url = URL.createObjectURL(file);
        if (fileType.startsWith('video/')) {
          preview.innerHTML = `<video src="${url}" controls width="320" height="180"></video>`;
        } else {
          preview.innerHTML = `<span style="color:red;">Format non supporté pour l'aperçu.</span>`;
        }
      }
    });

    function updateRemoveButtons() {
      const groups = document.querySelectorAll('.lecon-group');
      groups.forEach((group, idx) => {
        const btn = group.querySelector('.remove-lecon');
        btn.style.display = (groups.length > 1) ? 'inline-block' : 'none';
      });
    }
  </script>
</body>