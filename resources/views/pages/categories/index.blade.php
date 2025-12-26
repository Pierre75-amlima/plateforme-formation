@include('layout_admin.css')

<body>
  <div class="container-scroller">
    <!-- partial:../../partials/_navbar.html -->
    @include('layout_admin.nav')
    <!-- partial -->
    <div class="container-fluid page-body-wrapper">
      <!-- partial:../../partials/_sidebar.html -->
      
      @include('layout_admin.side')
      
      <!-- partial -->
      <div class="main-panel">
        <div class="content-wrapper">
          <div class="row">
            <div class="col-lg-12 grid-margin stretch-card">
              <div class="card">
                <div class="card-body">
                  <h4 class="card-title">Striped Table</h4>
                  <div>
                    <a class="nav-link" href="{{route('categories.create')}}">
                        <button type="button" class="btn btn-primary btn-icon-text btn-rounded">
                            <i class="ti-plus btn-icon-prepend"></i>Ajouter une catégorie
                        </button>
                    </a>
                  </div>
                  <div class="table-responsive">
                    <table class="table table-striped">
                      <thead>
                        <tr>
                          <th>
                            N°
                          </th>
                          <th>
                            Categories
                          </th>
                          <th>
                            Actions
                          </th>
                        </tr>
                      </thead>
                      <tbody>
                      @foreach ($categories as $categorie)
                        <tr data-item-id="1">
                          <td class="py-1">
                            {{$categorie->id}}
                          </td>
                          <td>
                            {{$categorie->nom}}
                          </td>
                          <td class="actions-column">
                            <div class="actions-container">
                                <!-- Icône Modifier -->
                                <a href="{{route('categories.edit', $categorie->id)}}" class="icon-btn edit-btn">
                                    <i class="ti-pencil"></i>
                                </a>
                                <!-- Icône Supprimer -->
                                <form id="delete-form-{{ $categorie->id }}" action="{{ route('categories.destroy', $categorie->id) }}" method="POST" class="d-inline-block">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button" class="icon-btn delete-btn" onclick="confirmDelete({{ $categorie->id }})">
                                        <i class="ti-trash"></i>
                                    </button>
                                </form>
                            </div>
                          </td>
                        </tr>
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
</body>

</html>
