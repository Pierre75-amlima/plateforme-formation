<nav class="sidebar sidebar-offcanvas" id="sidebar">
        <ul class="nav">
          <li class="nav-item">
            <a class="nav-link" href="{{route('setAdmin.dashboard')}}">
              <i class="ti-shield menu-icon"></i>
              <span class="menu-title">Tableau de bord</span>
            </a>
          </li>
            <li class="nav-item">
              <a class="nav-link" data-toggle="collapse" href="#ui-basic" aria-expanded="false" aria-controls="ui-basic">
                <i class="ti-user menu-icon"></i>
                <span class="menu-title">Gérer les utilisateurs</span>
                <i class="menu-arrow"></i>
              </a>
              <div class="collapse" id="ui-basic">
                <ul class="nav flex-column sub-menu">
                  <li class="nav-item"> <a class="nav-link" href="{{ route('formateurs.index') }}">Gérer les formateurs</a></li>
                  <li class="nav-item"> <a class="nav-link" href="{{ route('apprenants.index') }}">Liste des apprenants</a></li>
                </ul>
              </div>
            </li>
          <li class="nav-item">
            <a class="nav-link" href="{{route('categories.index')}}">
              <i class="ti-layers-alt menu-icon"></i>
              <span class="menu-title">Gérer les catégories de cours</span>
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="{{route('admin.courses.pending')}}">
              <i class="ti-layers-alt menu-icon"></i>
              <span class="menu-title">Gérer les publications</span>
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="{{route('admin.progress')}}">
              <i class="ti-bar-chart menu-icon"></i>
              <span class="menu-title">Suivi des progrès</span>
            </a>
          </li>

        </ul>
      </nav>
