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
                  <div class="table-responsive">
                    <table class="table table-striped">
                      <thead>
                        <tr>
                          <th>
                            Nom
                          </th>
                          <th>
                            Prénoms
                          </th>
                          <th>
                            Email
                          </th>
                          <th>
                            Téléphone
                          </th>
                        </tr>
                      </thead>
                      <tbody>
                      @foreach ($apprenants as $apprenant)
                        <tr data-item-id="1">
                          <td>
                            {{$apprenant->nom}}
                          </td>
                          <td>
                            {{$apprenant->prenom}}
                          </td>
                          <td>
                            {{$apprenant->email}}
                          </td>
                          <td>
                            {{$apprenant->telephone}}
                          </td>
                          <td class="actions-column">
                            <div class="actions-container">
                                <!-- Icône Supprimer -->
                                <form id="" action="" method="POST" class="d-inline-block">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button" class="icon-btn delete-btn" >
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
