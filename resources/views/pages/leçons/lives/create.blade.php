@include('layout_admin.css')

<body>
  <div class="container-scroller">
    @include('layout_admin.nav')
    <div class="container-fluid page-body-wrapper">
      @include('layout_trainer.side')
      <div class="main-panel">
        <div class="content-wrapper">
          <div class="row">
            <div class="col-lg-8 mx-auto grid-margin stretch-card">
              <div class="card">
                <div class="card-body">
                  <h4 class="card-title">Créer une Leçon Live</h4>
                  <form action="{{ route('leçons.lives.store') }}" method="POST">
                    @csrf
                    <div class="form-group">
                      <label for="titre">Titre du live</label>
                      <input type="text" name="titre" id="titre" class="form-control" required>
                    </div>
                    <div class="form-group">
                      <label for="description">Description</label>
                      <textarea name="description" id="description" class="form-control" rows="3" placeholder="Description du live"></textarea>
                    </div>
                    <div class="form-group">
                      <label for="live_link">Lien Google Meet</label>
                      <input type="url" name="live_link" id="live_link" class="form-control" placeholder="https://meet.google.com/..." required>
                    </div>
                    <div class="form-group">
                      <label for="start_time">Date et heure du live</label>
                      <input type="datetime-local" name="start_time" id="start_time" class="form-control" required>
                    </div>
                    <button type="submit" class="btn btn-primary">Créer le live</button>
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