@include('layout_admin.css')

<body>
  @include('layout_admin.alerts')
  <div class="container-scroller">
    @include('layout_admin.nav')
    <div class="container-fluid page-body-wrapper">
      @include('layout_admin.side')
      <div class="main-panel">
        <div class="content-wrapper">
          <div class="row">
            <div class="col-lg-12 grid-margin stretch-card">
              <div class="card">
                <div class="card-body">
                  <h4 class="card-title">Demandes de Formateur</h4>
                  <div class="table-responsive">
                    <table class="table table-striped">
                      <thead>
                        <tr>
                          <th>Nom</th>
                          <th>Prénoms</th>
                          <th>Email</th>
                          <th>Téléphone</th>
                          <th>Domaine de formation</th>
                          <th>CV</th>
                          <th>Photo</th>
                          <th>Actions</th>
                        </tr>
                      </thead>
                      <tbody>
                        @foreach ($formateurs as $formateur)
                        <tr>
                          <td>{{ $formateur->nom }}</td>
                          <td>{{ $formateur->prenom }}</td>
                          <td>{{ $formateur->email }}</td>
                          <td>{{ $formateur->telephone }}</td>
                          <td>{{ $formateur->domaine_formation }}</td>
                          <td>
                            @if ($formateur->cv)
                            <a href="{{ route('formateurs.download', $formateur->id) }}"
                              class="btn btn-primary btn-sm"
                              target="_blank"
                              onclick="event.preventDefault(); window.open('{{ route('formateurs.download', $formateur->id) }}', '_blank');">
                              <i class="ti-download"></i> Télécharger CV
                            </a>
                            @else
                            <span>Aucun CV</span>
                            @endif
                          </td>
                          <td>
                            <a href="#" data-bs-toggle="modal" data-bs-target="#detailsModal-{{ $formateur->id }}" title="Voir les détails">
                              <img
                                src="{{ $formateur->photo_url }}"
                                alt="Photo"
                                class="img-thumbnail rounded-circle"
                                style="width: 60px; height: 60px; object-fit: cover;">
                            </a>
                          </td>
                          <td class="actions-column">
                            <div class="actions-container">
                              <!-- Icône Statut -->
                              @if ($formateur->formateur_status === 'pending')
                              <span title="En attente" style="color: orange;">
                                <i class="ti-timer"></i>
                              </span>
                              @elseif ($formateur->formateur_status === 'approved')
                              <span title="Approuvé" style="color: green;">
                                <i class="ti-check-box"></i>
                              </span>
                              @elseif ($formateur->formateur_status === 'rejected')
                              <span title="Refusé" style="color: red;">
                                <i class="ti-close"></i>
                              </span>
                              @endif
                              <!-- Icône Détails -->
                              <button type="button" class="icon-btn details-btn" data-bs-toggle="modal" data-bs-target="#detailsModal-{{ $formateur->id }}">
                                <i class="ti-eye"></i>
                              </button>
                              <!-- Icône Supprimer -->
                              <form id="delete-form-{{ $formateur->id }}" action="{{ route('formateurs.destroy', $formateur->id) }}" method="POST" class="d-inline-block">
                                @csrf
                                @method('DELETE')
                                <button type="button" class="icon-btn delete-btn" onclick="confirmDelete({{ $formateur->id }})">
                                  <i class="ti-trash"></i>
                                </button>
                              </form>
                            </div>
                          </td>
                        </tr>
                        <!-- Modal pour afficher les détails -->
                        @include('pages.formateurs.modal')
                        @endforeach
                      </tbody>
                    </table>
                    @if($formateurs->isEmpty())
                    <div class="text-center mt-4">
                      <em>Aucune demande de formateur en attente.</em>
                    </div>
                    @endif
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
</body>

</html>