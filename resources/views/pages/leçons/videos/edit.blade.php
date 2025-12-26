{{-- filepath: c:\xampp\htdocs\agrivision\resources\views\pages\leçons\videos\edit.blade.php --}}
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
                  <h4 class="card-title">Modifier les Leçons Vidéo</h4>
                  <form id="update-form" action="{{ route('leçons.videos.update', $lecon->id) }}" method="POST" enctype="multipart/form-data">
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
                      <h5>Leçons vidéos existantes pour ce chapitre</h5>
                      @foreach ($module->lecons->where('contenu', 'video') as $index => $existingLecon)
                        <div class="lecon-group border p-2 mb-2">
                          <input type="hidden" name="lecons[{{ $index }}][id]" value="{{ $existingLecon->id }}">
                          <div class="form-group">
                            <label>Titre de la leçon</label>
                            <input type="text" name="lecons[{{ $index }}][titre]" class="form-control" value="{{ $existingLecon->titre }}" required>
                          </div>
                          <div class="form-group">
                            <label>Vidéo actuelle :
                              @if($existingLecon->video_url)
                                @if(Str::startsWith($existingLecon->video_url, 'http'))
                                  <a href="{{ $existingLecon->video_url }}" target="_blank">{{ $existingLecon->video_url }}</a>
                                @else
                                  <a href="{{ asset('storage/' . $existingLecon->video_url) }}" target="_blank">{{ basename($existingLecon->video_url) }}</a>
                                @endif
                              @else
                                -
                              @endif
                            </label><br>
                            <label>Remplacer la vidéo (optionnel)</label>
                            <input type="file" name="lecons[{{ $index }}][video_file]" class="form-control" accept="video/mp4,video/avi,video/mov,video/webm">
                            <span>OU</span>
                            <input type="url" name="lecons[{{ $index }}][video_link]" class="form-control mt-2" placeholder="Lien YouTube, Facebook, etc.">
                          </div>
                          <div class="form-group">
                            <label>Durée</label>
                            @php
                              $duree = ['h'=>'00','min'=>'00','s'=>'00'];
                              if(preg_match('/(\d{2})h(\d{2})min(\d{2})s/', $existingLecon->duree, $matches)) {
                                $duree = ['h'=>$matches[1],'min'=>$matches[2],'s'=>$matches[3]];
                              }
                            @endphp
                            <div class="d-flex align-items-center">
                              <input type="number" min="0" max="99" name="lecons[{{ $index }}][duree][h]" class="form-control" style="width:70px;" value="{{ $duree['h'] }}" placeholder="hh" required>
                              <span class="mx-1">h</span>
                              <input type="number" min="0" max="59" name="lecons[{{ $index }}][duree][min]" class="form-control" style="width:70px;" value="{{ $duree['min'] }}" placeholder="mm" required>
                              <span class="mx-1">min</span>
                              <input type="number" min="0" max="59" name="lecons[{{ $index }}][duree][s]" class="form-control" style="width:70px;" value="{{ $duree['s'] }}" placeholder="ss" required>
                              <span class="mx-1">s</span>
                            </div>
                          </div>
                          <button type="button" class="btn btn-danger btn-sm remove-lecon" onclick="removeLeconExistante({{ $existingLecon->id }})">Supprimer</button>
                        </div>
                      @endforeach
                    </div>

                    <div id="new-lecons-container">
                      <h5>Ajouter de nouvelles leçons vidéos à ce chapitre</h5>
                    </div>
                    <button type="button" id="add-lecon-btn" class="btn btn-secondary">Ajouter une leçon vidéo</button>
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
          <label>Vidéo (fichier local ou lien externe)</label>
          <input type="file" name="new_lecons[${newLeconIndex}][video_file]" class="form-control" accept="video/mp4,video/avi,video/mov,video/webm">
          <span>OU</span>
          <input type="url" name="new_lecons[${newLeconIndex}][video_link]" class="form-control mt-2" placeholder="Lien YouTube, Facebook, etc.">
        </div>
        <div class="form-group">
          <label>Durée</label>
          <div class="d-flex align-items-center">
            <input type="number" min="0" max="99" name="new_lecons[${newLeconIndex}][duree][h]" class="form-control" style="width:70px;" value="00" placeholder="hh" required>
            <span class="mx-1">h</span>
            <input type="number" min="0" max="59" name="new_lecons[${newLeconIndex}][duree][min]" class="form-control" style="width:70px;" value="00" placeholder="mm" required>
            <span class="mx-1">min</span>
            <input type="number" min="0" max="59" name="new_lecons[${newLeconIndex}][duree][s]" class="form-control" style="width:70px;" value="00" placeholder="ss" required>
            <span class="mx-1">s</span>
          </div>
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
        form.action = '/lecons/videos/' + leconId;
        form.submit();
      }
    }
  </script>
</body>