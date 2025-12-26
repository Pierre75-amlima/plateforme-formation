<template>
  <div class="file-upload-container">
    <label class="file-selector">
      <input 
        type="file" 
        :accept="acceptType === 'pdf' ? '.pdf' : '.jpg, .jpeg, .png, .svg'" 
        @change="handleFileSelect"
        style="display: none;"
      >
      <span class="file-selector-text">
        {{ acceptType === 'pdf' ? 'Cliquez pour sélectionner un fichier PDF' : 'Cliquez pour sélectionner une image' }}
      </span>
    </label>

    <p class="file-requirements">
      Formats acceptés : {{ acceptType === 'pdf' ? 'PDF' : 'JPG, JPEG, PNG, SVG' }}
    </p>

    <div v-if="selectedFile" class="selected-file">
      <i :class="fileIcon"></i>
      <span>{{ selectedFile.name }}</span>
      <button @click="removeFile" class="remove-btn">
        <i class="fas fa-times"></i> Annuler
      </button>
    </div>

    <div v-if="fileType === 'pdf'" class="file-preview">
      <iframe :src="fileUrl" class="pdf-preview" frameborder="0"></iframe>
    </div>
    <div v-if="fileType === 'image'" class="file-preview">
      <img :src="fileUrl" class="image-preview" alt="Aperçu de l'image" />
    </div>
  </div>
</template>

<script>
export default {
  name: 'PdfViewer',
  props: {
    acceptType: {
      type: String,
      required: true,
      validator: (value) => ['pdf', 'image'].includes(value),
    },
  },
  data() {
    return {
      selectedFile: null,
      fileUrl: null,
      fileType: null, // 'pdf' ou 'image'
    };
  },
  computed: {
    fileIcon() {
      if (this.fileType === 'pdf') {
        return 'fas fa-file-pdf';
      } else if (this.fileType === 'image') {
        return 'fas fa-file-image';
      }
      return '';
    },
  },
  methods: {
    handleFileSelect(event) {
      const file = event.target.files[0];
      if (file) {
        this.$emit('file-selected', file); // Émet le fichier sélectionné
      }

      const fileType = file.type;

      // Validation stricte des types de fichiers
      if (this.acceptType === 'pdf' && fileType === 'application/pdf') {
        this.fileType = 'pdf';
        this.selectedFile = file;
        this.fileUrl = URL.createObjectURL(file);
        this.$emit('file-selected', file); // Émettre l'événement uniquement si le fichier est valide
      } else if (this.acceptType === 'image' && fileType.startsWith('image/')) {
        this.fileType = 'image';
        this.selectedFile = file;
        this.fileUrl = URL.createObjectURL(file);
        this.$emit('file-selected', file); // Émettre l'événement uniquement si le fichier est valide
      } else {
        alert(`Veuillez sélectionner un fichier valide (${this.acceptType === 'pdf' ? 'PDF' : 'image'}).`);
        this.removeFile(); // Réinitialiser si le fichier est invalide
      }
    },
    removeFile() {
      if (this.fileUrl) {
        URL.revokeObjectURL(this.fileUrl);
      }
      this.selectedFile = null;
      this.fileUrl = null;
      this.fileType = null;

      // Réinitialiser l'input file
      const input = this.$el.querySelector('input[type="file"]');
      if (input) input.value = '';
    },
  },
  beforeUnmount() {
    if (this.fileUrl) {
      URL.revokeObjectURL(this.fileUrl);
    }
  },
};
</script>

<style scoped>
.file-upload-container {
  max-width: 600px;
  margin: 0 auto;
  padding: 20px;
  font-family: 'Arial', sans-serif;
  color: #333;
}

.file-selector {
  display: block;
  padding: 15px;
  border: 2px dashed #ccc;
  border-radius: 5px;
  text-align: center;
  cursor: pointer;
  transition: all 0.3s;
  margin-bottom: 10px;
}

.file-selector:hover {
  border-color: #999;
  background-color: #f9f9f9;
}

.file-selector-text {
  font-size: 16px;
  color: #555;
}

.file-requirements {
  font-size: 13px;
  color: #777;
  margin: 5px 0 15px;
  text-align: center;
}

.selected-file {
  display: flex;
  align-items: center;
  padding: 10px;
  background-color: #f5f5f5;
  border-radius: 5px;
  margin-bottom: 15px;
}

.selected-file i {
  color: #e74c3c;
  margin-right: 10px;
}

.selected-file span {
  flex-grow: 1;
  overflow: hidden;
  text-overflow: ellipsis;
  white-space: nowrap;
}

.remove-btn {
  background: none;
  border: none;
  color: #777;
  cursor: pointer;
  padding: 5px;
}

.remove-btn:hover {
  color: #e74c3c;
}

.file-preview {
  margin-top: 10px;
}

.pdf-preview {
  width: 100%;
  height: 500px;
  border: 1px solid #eee;
  border-radius: 5px;
}

.image-preview {
  width: 100%;
  max-height: 500px;
  object-fit: contain;
  border: 1px solid #eee;
  border-radius: 5px;
}
</style>