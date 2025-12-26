<!-- Modal Détails Leçon Vidéo -->
<div class="modal fade" id="detailsModal-{{ $lecon->id }}" tabindex="-1" aria-labelledby="detailsModalLabel-{{ $lecon->id }}" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header custom-modal-header text-white">
        <h5 class="modal-title" id="detailsModalLabel-{{ $lecon->id }}">Détails de la leçon : {{ $lecon->titre }}</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <p><strong>Formation :</strong> {{ $cour->titre }}</p>
        <p><strong>Chapitre :</strong> {{ $module->ordre }} - {{ $module->titre }}</p>
        <p><strong>Titre de la leçon :</strong> {{ $lecon->titre }}</p>
        <p><strong>Nom de la vidéo :</strong>
          @if(Str::startsWith($lecon->video_url, 'http'))
            {{ $lecon->video_url }}
          @else
            {{ basename($lecon->video_url) }}
          @endif
        </p>
        <p><strong>Durée :</strong> {{ $lecon->duree ?? '-' }}</p>
        <p><strong>Visualisation de la vidéo :</strong></p>
        @if($lecon->video_url)
          @if(Str::startsWith($lecon->video_url, 'http'))
            {{-- Embed YouTube/Facebook/Instagram --}}
            @php
              function getEmbedUrl($url) {
                if (Str::contains($url, 'youtube.com') || Str::contains($url, 'youtu.be')) {
                  // YouTube
                  if (preg_match('/(youtu\.be\/|v=)([A-Za-z0-9_\-]+)/', $url, $matches)) {
                    $videoId = end($matches);
                    return 'https://www.youtube.com/embed/' . $videoId;
                  }
                }
                if (Str::contains($url, 'facebook.com')) {
                  return 'https://www.facebook.com/plugins/video.php?href=' . urlencode($url);
                }
                // Pour Instagram ou autres, afficher le lien
                return $url;
              }
              $embedUrl = getEmbedUrl($lecon->video_url);
            @endphp
            @if(Str::contains($lecon->video_url, ['youtube.com', 'youtu.be']))
              <iframe width="100%" height="400" src="{{ $embedUrl }}" frameborder="0" allowfullscreen></iframe>
            @elseif(Str::contains($lecon->video_url, 'facebook.com'))
              <iframe src="{{ $embedUrl }}" width="100%" height="400" style="border:none;overflow:hidden" scrolling="no" frameborder="0" allowfullscreen></iframe>
            @else
              <a href="{{ $lecon->video_url }}" target="_blank">Voir la vidéo</a>
            @endif
          @else
            <video src="{{ asset('storage/'.$lecon->video_url) }}" controls width="100%" height="400px"></video>
          @endif
        @else
          <span class="text-danger">Aucune vidéo disponible.</span>
        @endif
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
      </div>
    </div>
  </div>
</div>