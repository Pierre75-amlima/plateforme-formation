<nav class="sidebar sidebar-offcanvas" id="sidebar">
        <ul class="nav">
          <li class="nav-item">
            <a class="nav-link" href="{{route('setTrainer.dashboard')}}">
              <i class="ti-shield menu-icon"></i>
              <span class="menu-title">Tableau de bord</span>
            </a>
          </li>

          <li class="nav-item">
            <a class="nav-link" href="{{route('cours.index')}}">
              <i class="ti-book menu-icon"></i>
              <span class="menu-title">Formations</span>
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="{{route('modules.index')}}">
              <i class="ti-agenda menu-icon"></i>
              <span class="menu-title">Modules de formation</span>
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link" data-toggle="collapse" href="#ui-basic" aria-expanded="false" aria-controls="ui-basic">
              <i class="ti-blackboard menu-icon"></i>
              <span class="menu-title">Gestion des leçons</span>
              <i class="menu-arrow"></i>
            </a>
            <div class="collapse" id="ui-basic">
              <ul class="nav flex-column sub-menu">
                <li class="nav-item"> <a class="nav-link" href="{{ route('leçons.videos.index') }}">Vidéos</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('leçons.documents.index') }}">Documents</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('leçons.lives.index') }}">Lives</a></li>
              </ul>
            </div>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="{{route('admin.quizzes.index')}}">
              <i class="ti-help-alt menu-icon"></i>
              <span class="menu-title">Gérer les quiz</span>
            </a>
          </li>
        </ul>
      </nav>
