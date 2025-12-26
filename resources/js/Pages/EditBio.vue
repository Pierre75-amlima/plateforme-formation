<template>
  <div>
    <h2 class="text-2xl font-semibold mb-4">À Propos</h2>
    <p v-if="!isEditing" class="whitespace-pre-line">{{ bio }}</p>
    <textarea 
      v-else 
      v-model="editedBio" 
      class="w-full p-3 border rounded-lg h-40"
    ></textarea>
    <button 
      @click="toggleEdit"
      class="mt-3 px-4 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600 transition"
    >
      {{ isEditing ? 'Enregistrer' : 'Modifier la bio' }}
    </button>
  </div>
</template>

<script setup>
import { ref, watch } from 'vue';

const props = defineProps({
  bio: String
});
const emit = defineEmits(['update:bio']);

const isEditing = ref(false);
const editedBio = ref(props.bio);

const toggleEdit = () => {
  if (isEditing.value) {
    emit('update:bio', editedBio.value);
  }
  isEditing.value = !isEditing.value;
};

watch(() => props.bio, (newVal) => {
  editedBio.value = newVal;
});
</script>