<template>
  <div>
    <div class="flex justify-between items-center mb-4">
      <h2 class="text-2xl font-semibold">Expérience Professionnelle</h2>
      <button 
        @click="showModal = true"
        class="px-4 py-2 bg-green-500 text-white rounded-lg hover:bg-green-600 transition"
      >
        + Ajouter
      </button>
    </div>

    <ul class="space-y-4">
      <li v-for="exp in experiences" :key="exp.id" class="p-4 border-l-4 border-blue-500 bg-gray-50">
        <div class="flex justify-between">
          <div>
            <h3 class="font-bold">{{ exp.role }} - {{ exp.company }}</h3>
            <p class="text-gray-600">{{ exp.period }}</p>
            <p class="mt-2">{{ exp.description }}</p>
          </div>
          <button @click="$emit('delete-experience', exp.id)" class="text-red-500">✕</button>
        </div>
      </li>
    </ul>

    <!-- Modal d'ajout -->
    <div v-if="showModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center p-4">
      <div class="bg-white rounded-lg p-6 w-full max-w-md">
        <h3 class="text-xl font-bold mb-4">Nouvelle Expérience</h3>
        <input v-model="newExp.role" placeholder="Poste" class="w-full p-2 border rounded mb-2">
        <input v-model="newExp.company" placeholder="Entreprise" class="w-full p-2 border rounded mb-2">
        <input v-model="newExp.period" placeholder="Période (ex: 2020-2023)" class="w-full p-2 border rounded mb-2">
        <textarea v-model="newExp.description" placeholder="Description" class="w-full p-2 border rounded h-24"></textarea>
        <div class="flex justify-end gap-2 mt-4">
          <button @click="showModal = false" class="px-4 py-2 bg-gray-300 rounded-lg">Annuler</button>
          <button @click="addNewExp" class="px-4 py-2 bg-blue-500 text-white rounded-lg">Ajouter</button>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref } from 'vue';

const props = defineProps({
  experiences: Array
});
const emit = defineEmits(['add-experience', 'delete-experience']);

const showModal = ref(false);
const newExp = ref({
  role: '',
  company: '',
  period: '',
  description: ''
});

const addNewExp = () => {
  emit('add-experience', { ...newExp.value });
  showModal.value = false;
  newExp.value = { role: '', company: '', period: '', description: '' };
};
</script>