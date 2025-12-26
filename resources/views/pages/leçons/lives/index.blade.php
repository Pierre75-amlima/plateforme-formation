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
                  <h4 class="card-title">Liste des Leçons Lives</h4>
                  <div>
                    <a class="nav-link" href="{{ route('leçons.lives.create') }}">
                      <button type="button" class="btn btn-primary btn-icon-text btn-rounded">
                        <i class="ti-plus btn-icon-prepend"></i>Ajouter une leçon live
                      </button>
                    </a>
                  </div>
                  <div class="table-responsive">
                    <table class="table table-striped">
                      <thead>
                        <tr>
                          <th>Titre</th>
                          <th>Description</th>
                          <th>Lien du live</th>
                          <th>Durée</th>
                          <th>Publié</th>
                          <th>Actions</th>
                        </tr>
                      </thead>
                      <tbody>
                        @forelse ($lecons as $lecon)
                          <tr>
                            <td>{{ $lecon->titre }}</td>
                            <td>{{ $lecon->description }}</td>
                            <td>
                              @if($lecon->live_link)
                                <a href="{{ $lecon->live_link }}" target="_blank">{{ $lecon->live_link }}</a>
                              @else
                                -
                              @endif
                            </td>
                            <td>
                              {{ $lecon->start_time ? \Carbon\Carbon::parse($lecon->start_time)->format('d/m/Y H:i') : '-' }}
                            </td>
                            <td>
                              @if (!$lecon->is_publie)
                                <form action="{{ route('leçons.lives.publish', $lecon->id) }}" method="POST">
                                  @csrf
                                  @method('PATCH')
                                  <button type="submit" class="lock">Publier</button>
                                </form>
                              @else
                                <span class="success">Publié</span>
                              @endif
                            </td>
                            <td>
                              <form id="delete-form-{{ $lecon->id }}" action="{{ route('leçons.lives.destroy', $lecon->id) }}" method="POST" class="d-inline-block">
                                @csrf
                                @method('DELETE')
                                <button type="button" class="icon-btn delete-btn" onclick="confirmDelete({{ $lecon->id }})">
                                  <i class="ti-trash"></i>
                                </button>
                              </form>
                            </td>
                          </tr>
                        @empty
                          <tr>
                            <td colspan="6" class="text-center">Aucune leçon live pour le moment.</td>
                          </tr>
                        @endforelse
                      </tbody>
                    </table>
                  </div>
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
  <style>
    
.lock {
  position: relative;
  padding: 10px 20px;
  border-radius: 7px;
  border: 1px solid rgb(61, 106, 255);
  font-size: 14px;
  text-transform: uppercase;
  font-weight: 600;
  letter-spacing: 2px;
  background: rgb(61, 106, 255);
  color: #E1E1D6;
  overflow: hidden;
  box-shadow: 0 0 0 0 transparent;
  -webkit-transition: all 0.2s ease-in;
  -moz-transition: all 0.2s ease-in;
  transition: all 0.2s ease-in;
}

.lock:hover {
  background: rgb(61, 106, 255);
  box-shadow: 0 0 30px 5px rgba(0, 142, 236, 0.815);
  -webkit-transition: all 0.2s ease-out;
  -moz-transition: all 0.2s ease-out;
  transition: all 0.2s ease-out;
}

.lock:hover::before {
  -webkit-animation: sh02 0.5s 0s linear;
  -moz-animation: sh02 0.5s 0s linear;
  animation: sh02 0.5s 0s linear;
}

.lock::before {
  content: '';
  display: block;
  width: 0px;
  height: 86%;
  position: absolute;
  top: 7%;
  left: 0%;
  opacity: 0;
  background: #fff;
  box-shadow: 0 0 50px 30px #fff;
  -webkit-transform: skewX(-20deg);
  -moz-transform: skewX(-20deg);
  -ms-transform: skewX(-20deg);
  -o-transform: skewX(-20deg);
  transform: skewX(-20deg);
}

@keyframes sh02 {
  from {
    opacity: 0;
    left: 0%;
  }

  50% {
    opacity: 1;
  }

  to {
    opacity: 0;
    left: 100%;
  }
}

.lock:active {
  box-shadow: 0 0 0 0 transparent;
  -webkit-transition: box-shadow 0.2s ease-in;
  -moz-transition: box-shadow 0.2s ease-in;
  transition: box-shadow 0.2s ease-in;
}

.success {
  position: relative;
  padding: 10px 20px;
  border-radius: 7px;
  border: 1px solid #006633;
  font-size: 14px;
  text-transform: uppercase;
  font-weight: 600;
  letter-spacing: 2px;
  background: #006633;
  color: #E1E1D6;
  overflow: hidden;
  box-shadow: 0 0 0 0 transparent;
  -webkit-transition: all 0.2s ease-in;
  -moz-transition: all 0.2s ease-in;
  transition: all 0.2s ease-in;
}

  </style>
</body>