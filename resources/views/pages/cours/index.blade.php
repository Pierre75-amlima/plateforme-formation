@include('layout_admin.css')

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
                  <h4 class="card-title">Striped Table</h4>
                  <div>
                    <a class="nav-link" href="{{route('cours.create')}}">
                        <button type="button" class="btn btn-primary btn-icon-text btn-rounded">
                            <i class="ti-plus btn-icon-prepend"></i>Ajouter une formation
                        </button>
                    </a>
                  </div>
                  <div class="table-responsive">
                    <table class="table table-striped">
                      <thead>
                        <tr>
                          <th>
                            Titre
                          </th>
                          <th>
                            Description
                          </th>
                          <th>
                            Prix
                          </th>
                          <th>
                            Image
                          </th>
                          <th>
                            Gratuit
                          </th>
                          <th>
                            Publié
                          </th>
                          <th>
                            Categorie
                          </th>
                          <th>
                            Actions
                          </th>
                        </tr>
                      </thead>
                      <tbody>
                      @foreach ($cours as $cour)
                      <tr>
                        <td>{{ $cour->titre }}</td>
                        <td>{{ $cour->description }}</td>
                        <td>{{ $cour->prix == 0 ? '0 FCFA' : $cour->prix . ' €' }}</td>
                        <td><img src="{{ asset('storage/' . $cour->image) }}" alt="Image" style="width: 50px; height: 50px;"></td>
                        <td>
                          <form action="{{ route('cours.update', $cour->id) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <label class="switch">
                              <input type="checkbox" onchange="this.form.submit()" {{ $cour->is_free ? 'checked' : '' }}>
                              <span class="check"></span>
                            </label>
                            <input type="hidden" name="is_free" value="{{ $cour->is_free ? 0 : 1 }}">
                          </form>
                        </td>
                      <td>
                        @if (!$cour->is_published)
                          <form action="{{ route('cours.publish', $cour->id) }}" method="POST" onsubmit="publishCourse(event, this)">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="lock">Publier</button>
                          </form>
                        @else
                          <span class="success">Publié</span>
                        @endif
                      </td>
                      <td>{{ $cour->categorie->nom }}</td>
                      <td class="actions-column">
                        <div class="actions-container">
                          <!-- Icône Détails -->
                          <button type="button" class="icon-btn details-btn" data-bs-toggle="modal" data-bs-target="#detailsModal-{{ $cour->id }}">
                            <i class="ti-eye"></i>
                          </button>
                          <!-- Icône Modifier -->
                          <a href="{{route('cours.edit', $cour->id)}}" class="icon-btn edit-btn">
                            <i class="ti-pencil"></i>
                          </a>
                          <!-- Icône Supprimer -->
                          <form id="delete-form-{{ $cour->id }}" action="{{ route('cours.destroy', $cour->id) }}" method="POST" class="d-inline-block">
                            @csrf
                            @method('DELETE')
                            <button type="button" class="icon-btn delete-btn" onclick="confirmDelete({{ $cour->id }})">
                              <i class="ti-trash"></i>
                            </button>
                          </form>
                        </div>
                      </td>
                    </tr>
                    <!-- Modal pour afficher les détails -->
                    @include('pages.cours.modal')
                    @endforeach
                    </tbody>
                    </table>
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
  <!-- End custom js for this page-->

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
  
  <script>
    function publishCourse(event, form) {
      event.preventDefault();
      
      // Soumettre le formulaire via AJAX
      fetch(form.action, {
        method: form.method,
        headers: {
          'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
          'Accept': 'application/json',
        },
        body: new FormData(form)
      })
      .then(response => {
        if (response.ok) {
          // Rafraîchir la page après 500ms pour voir le changement
          setTimeout(() => {
            location.reload();
          }, 500);
        } else {
          alert('Erreur lors de la publication du cours.');
        }
      })
      .catch(error => {
        console.error('Error:', error);
        alert('Erreur lors de la publication.');
      });
    }
  </script>
</body>

</html>
