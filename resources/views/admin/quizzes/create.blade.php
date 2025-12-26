@extends($layout ?? 'layout_trainer.layout')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                    <h4 class="card-title mb-0">
                        <i class="ti-plus"></i> Créer un nouveau quiz
                    </h4>
                    <a href="{{ route('admin.quizzes.index') }}" class="btn btn-light btn-sm">
                        <i class="ti-arrow-left"></i> Retour à la liste
                    </a>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.quizzes.store') }}" method="POST" id="quizForm">
                        @csrf

                        <!-- Informations générales -->
                        <div class="form-section">
                            <h5 class="section-title">
                                <i class="ti-info-alt"></i> Informations générales
                            </h5>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="cour_id" class="font-weight-bold">
                                            <i class="ti-book"></i> Cours associé <span class="text-danger">*</span>
                                        </label>
                                        <select class="form-control @error('cour_id') is-invalid @enderror" id="cour_id" name="cour_id" required>
                                            <option value="">Sélectionnez un cours...</option>
                                            @foreach($cours as $cour)
                                                <option value="{{ $cour->id }}" {{ old('cour_id') == $cour->id ? 'selected' : '' }}>
                                                    {{ $cour->titre }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('cour_id')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="module_id" class="font-weight-bold">
                                            <i class="ti-layers"></i> Module (optionnel)
                                        </label>
                                        <select class="form-control @error('module_id') is-invalid @enderror" id="module_id" name="module_id">
                                            <option value="">Tous les modules du cours</option>
                                        </select>
                                        @error('module_id')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Configuration du quiz -->
                        <div class="form-section">
                            <h5 class="section-title">
                                <i class="ti-settings"></i> Configuration du quiz
                            </h5>
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="time_limit" class="font-weight-bold">
                                            <i class="ti-time"></i> Limite de temps (minutes)
                                        </label>
                                        <input type="number" class="form-control @error('time_limit') is-invalid @enderror" id="time_limit" name="time_limit" value="{{ old('time_limit', 30) }}" min="1" max="300">
                                        @error('time_limit')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                        <small class="form-text text-muted">Laisser vide pour 30 minutes par défaut</small>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="passing_score" class="font-weight-bold">
                                            <i class="ti-target"></i> Score de réussite (%)
                                        </label>
                                        <input type="number" class="form-control @error('passing_score') is-invalid @enderror" id="passing_score" name="passing_score" value="{{ old('passing_score', 70) }}" min="0" max="100">
                                        @error('passing_score')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                        <small class="form-text text-muted">Laisser vide pour 70% par défaut</small>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="max_attempts" class="font-weight-bold">
                                            <i class="ti-reload"></i> Nombre maximum de tentatives
                                        </label>
                                        <input type="number" class="form-control @error('max_attempts') is-invalid @enderror" id="max_attempts" name="max_attempts" value="{{ old('max_attempts', 3) }}" min="1" max="10">
                                        @error('max_attempts')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                        <small class="form-text text-muted">Laisser vide pour 3 tentatives par défaut</small>
                                    </div>
                                </div>
                            </div>
                            <div class="form-check">
                                <input type="checkbox" class="form-check-input" id="is_active" name="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }}>
                                <label class="form-check-label font-weight-bold" for="is_active">
                                    <i class="ti-check-box"></i> Activer le quiz immédiatement
                                </label>
                            </div>
                        </div>

                        <!-- Question et options -->
                        <div class="form-section">
                            <h5 class="section-title">
                                <i class="ti-help-alt"></i> Question et réponses
                            </h5>
                            <div class="form-group">
                                <label for="question" class="font-weight-bold">
                                    <i class="ti-help"></i> Question <span class="text-danger">*</span>
                                </label>
                                <textarea class="form-control @error('question') is-invalid @enderror" id="question" name="question" rows="3" required placeholder="Posez votre question ici...">{{ old('question') }}</textarea>
                                @error('question')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div id="options-container">
                                <label class="font-weight-bold">
                                    <i class="ti-list"></i> Options de réponse <span class="text-danger">*</span>
                                    <small class="text-muted">(Au moins 2 options requises)</small>
                                </label>
                                @if(old('options'))
                                    @foreach(old('options') as $index => $option)
                                        <div class="option-item mb-3">
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <div class="input-group-text">
                                                        <input type="checkbox" name="correct_answers[]" value="{{ $index }}" {{ in_array($index, old('correct_answers', [])) ? 'checked' : '' }}>
                                                    </div>
                                                </div>
                                                <input type="text" class="form-control" name="options[{{ $index }}]" value="{{ $option }}" placeholder="Option {{ $index + 1 }}" required>
                                                <div class="input-group-append">
                                                    <button type="button" class="btn btn-outline-danger remove-option" {{ count(old('options')) <= 2 ? 'disabled' : '' }}>
                                                        <i class="ti-trash"></i>
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                @else
                                    <div class="option-item mb-3">
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <div class="input-group-text">
                                                    <input type="checkbox" name="correct_answers[]" value="0">
                                                </div>
                                            </div>
                                            <input type="text" class="form-control" name="options[0]" placeholder="Option 1" required>
                                            <div class="input-group-append">
                                                <button type="button" class="btn btn-outline-danger remove-option" disabled>
                                                    <i class="ti-trash"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="option-item mb-3">
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <div class="input-group-text">
                                                    <input type="checkbox" name="correct_answers[]" value="1">
                                                </div>
                                            </div>
                                            <input type="text" class="form-control" name="options[1]" placeholder="Option 2" required>
                                            <div class="input-group-append">
                                                <button type="button" class="btn btn-outline-danger remove-option" disabled>
                                                    <i class="ti-trash"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                                <button type="button" class="btn btn-outline-primary btn-sm" id="add-option">
                                    <i class="ti-plus"></i> Ajouter une option
                                </button>
                            </div>
                            @error('options')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                            @error('correct_answers')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Actions -->
                        <div class="form-actions mt-4">
                            <button type="submit" class="btn btn-success btn-lg">
                                <i class="ti-save"></i> Créer le quiz
                            </button>
                            <a href="{{ route('admin.quizzes.index') }}" class="btn btn-secondary btn-lg ml-2">
                                <i class="ti-close"></i> Annuler
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    let optionIndex = {{ old('options') ? count(old('options')) : 2 }};

    // Charger les modules quand un cours est sélectionné
    document.getElementById('cour_id').addEventListener('change', function() {
        const courId = this.value;
        const moduleSelect = document.getElementById('module_id');

        if (courId) {
            fetch(`/api/admin/cours/${courId}/modules`)
                .then(response => response.json())
                .then(data => {
                    moduleSelect.innerHTML = '<option value="">Tous les modules du cours</option>';
                    data.forEach(module => {
                        const option = document.createElement('option');
                        option.value = module.id;
                        option.textContent = module.titre;
                        if ({{ old('module_id') }} == module.id) {
                            option.selected = true;
                        }
                        moduleSelect.appendChild(option);
                    });
                })
                .catch(error => console.error('Erreur:', error));
        } else {
            moduleSelect.innerHTML = '<option value="">Tous les modules du cours</option>';
        }
    });

    // Déclencher le chargement des modules si un cours est présélectionné
    if (document.getElementById('cour_id').value) {
        document.getElementById('cour_id').dispatchEvent(new Event('change'));
    }

    // Ajouter une option
    document.getElementById('add-option').addEventListener('click', function() {
        const container = document.getElementById('options-container');
        const newOption = document.createElement('div');
        newOption.className = 'option-item mb-3';
        newOption.innerHTML = `
            <div class="input-group">
                <div class="input-group-prepend">
                    <div class="input-group-text">
                        <input type="checkbox" name="correct_answers[]" value="${optionIndex}">
                    </div>
                </div>
                <input type="text" class="form-control" name="options[${optionIndex}]" placeholder="Option ${optionIndex + 1}" required>
                <div class="input-group-append">
                    <button type="button" class="btn btn-outline-danger remove-option">
                        <i class="ti-trash"></i>
                    </button>
                </div>
            </div>
        `;
        container.insertBefore(newOption, this);
        optionIndex++;
        updateRemoveButtons();
    });

    // Supprimer une option
    document.addEventListener('click', function(e) {
        if (e.target.classList.contains('remove-option') || e.target.parentElement.classList.contains('remove-option')) {
            const optionItem = e.target.closest('.option-item');
            if (optionItem && document.querySelectorAll('.option-item').length > 2) {
                optionItem.remove();
                updateRemoveButtons();
            }
        }
    });

    function updateRemoveButtons() {
        const options = document.querySelectorAll('.option-item');
        const removeButtons = document.querySelectorAll('.remove-option');

        removeButtons.forEach(button => {
            button.disabled = options.length <= 2;
        });
    }
});
</script>

<style>
.card-header {
    border-bottom: none;
}

.form-section {
    background: #f8f9fa;
    padding: 20px;
    border-radius: 8px;
    margin-bottom: 20px;
}

.section-title {
    color: #495057;
    border-bottom: 2px solid #e9ecef;
    padding-bottom: 10px;
    margin-bottom: 20px;
    font-weight: 600;
}

.form-group label {
    margin-bottom: 8px;
}

.form-control, .form-control:focus {
    border-radius: 6px;
}

.input-group-text {
    background: #e9ecef;
    border: 1px solid #ced4da;
}

.option-item {
    transition: all 0.2s;
}

.option-item:hover {
    transform: translateY(-1px);
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.form-actions {
    text-align: center;
    padding: 20px 0;
}

.btn-lg {
    padding: 12px 30px;
    font-weight: 600;
}

.alert {
    border-radius: 8px;
}

@media (max-width: 768px) {
    .form-section {
        padding: 15px;
    }

    .btn-lg {
        width: 100%;
        margin-bottom: 10px;
    }

    .form-actions {
        text-align: left;
    }
}
</style>
@endsection
