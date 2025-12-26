
<!-- Ajoute ceci AVANT tous tes scripts qui utilisent jQuery -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script><script src="{{ asset('vendors/base/vendor.bundle.base.js') }}"></script>
<!-- endinject -->
<!-- Plugin js for this page-->
<script src="{{ asset('vendors/chart.js/Chart.min.js') }}"></script>
<!-- End plugin js for this page-->
<!-- inject:js -->
<script src="{{ asset('js/off-canvas.js') }}"></script>
<script src="{{ asset('js/hoverable-collapse.js') }}"></script>
<script src="{{ asset('js/template.js') }}"></script>
<script src="{{ asset('js/todolist.js') }}"></script>
<!-- endinject -->
<!-- Custom js for this page-->
<script src="{{ asset('js/dashboard.js') }}"></script>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<!-- Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>

<script>
  function confirmDelete(id) {
      Swal.fire({
          title: 'Êtes-vous sûr ?',
          text: "Cette action est irréversible !",
          icon: 'warning',
          showCancelButton: true,
          confirmButtonColor: '#3085d6',
          cancelButtonColor: '#d33',
          confirmButtonText: 'Oui, supprimer !',
          cancelButtonText: 'Annuler'
      }).then((result) => {
          if (result.isConfirmed) {
              document.getElementById(`delete-form-${id}`).submit();
          }
      });
  }
</script>

<script>
  function validateAndPreviewImage(event) {
    const input = event.target;
    const preview = document.getElementById('imagePreview');
    const error = document.getElementById('imageError');
    const file = input.files[0];

    if (file) {
      const validTypes = ['image/png', 'image/jpeg', 'image/jpg', 'image/svg+xml'];
      if (!validTypes.includes(file.type)) {
        error.style.display = 'block';
        preview.style.display = 'none';
        input.value = '';
      } else {
        error.style.display = 'none';
        const reader = new FileReader();
        reader.onload = function(e) {
          preview.src = e.target.result;
          preview.style.display = 'block';
        };
        reader.readAsDataURL(file);
      }
    }
  }
</script>

<script>
    // Utilise une seule déclaration, adapte selon le contexte
    let chapterCount = {{ isset($existingModules) ? count($existingModules) : 1 }};
    let nextOrder = {{ $nextOrder ?? 1 }};

    // Pour le premier bouton
    const addChapterBtn1 = document.getElementById('add-chapter-btn');
    const newChaptersContainer = document.getElementById('new-chapters-container');
    if (addChapterBtn1 && newChaptersContainer) {
        addChapterBtn1.addEventListener('click', function () {
            const newChapter = document.createElement('div');
            newChapter.classList.add('form-group');
            newChapter.innerHTML = `
                <label for="modules[${chapterCount}][titre]">Titre du Chapitre</label>
                <input type="text" name="modules[${chapterCount}][titre]" class="form-control" required>
                <label for="modules[${chapterCount}][ordre]">Ordre</label>
                <input type="number" name="modules[${chapterCount}][ordre]" class="form-control" value="${nextOrder}" readonly>
            `;
            newChaptersContainer.appendChild(newChapter);
            chapterCount++;
            nextOrder++;
        });
    }

    // Pour le second bouton (si besoin)
    const modulesContainer = document.getElementById('modules-container');
    if (addChapterBtn1 && modulesContainer) {
        addChapterBtn1.addEventListener('click', function () {
            const newChapter = document.createElement('div');
            newChapter.classList.add('module-item');
            newChapter.innerHTML = `
                <div class="form-group">
                  <label for="modules[${chapterCount}][titre]">Titre du Chapitre</label>
                  <input type="text" name="modules[${chapterCount}][titre]" class="form-control" required>
                </div>
                <div class="form-group">
                  <label for="modules[${chapterCount}][ordre]">Ordre</label>
                  <input type="number" name="modules[${chapterCount}][ordre]" class="form-control" value="${chapterCount + 1}" readonly>
                </div>
            `;
            modulesContainer.appendChild(newChapter);
            chapterCount++;
        });
    }
</script>

  <script>
document.addEventListener('DOMContentLoaded', function () {
    const prixInput = document.getElementById('prix');
    const isFreeSelect = document.getElementById('is_free');

    prixInput.addEventListener('input', function () {
        if (prixInput.value && prixInput.value > 0) {
            isFreeSelect.value = "0"; // Non
        } else {
            isFreeSelect.value = "1"; // Oui
        }
    });
});
</script>
