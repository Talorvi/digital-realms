<template>
  <div class="p-4">
    <h1 class="text-xl mb-4">Your Digimons</h1>
    <div class="grid grid-cols-2 md:grid-cols-3 gap-4" v-if="digimons.length">
      <router-link
        v-for="d in digimons"
        :key="d.id"
        :to="`/digimons/${d.id}`"
        class="border p-2 flex flex-col items-center hover:bg-gray-100"
      >
        <img :src="d.image" :alt="d.name" class="mb-2 w-16 h-16 digimon-sprite" />
        <span>{{ d.name }}</span>
        <span class="text-sm text-gray-600">{{ d.digimon.stage }}</span>
      </router-link>
    </div>
    <p v-else>No Digimons yet. <router-link to="/eggs" class="text-blue-500">Get one!</router-link></p>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import axios from 'axios';

const digimons = ref([]);

onMounted(async () => {
  try {
    const { data } = await axios.get('/api/user-digimons');
    digimons.value = data;
  } catch (err) {
    console.error(err);
  }
});
</script>
