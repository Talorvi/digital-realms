<template>
  <div class="p-4" v-if="digimon">
    <h1 class="text-xl mb-4">{{ digimon.name }}</h1>
    <div class="flex flex-col items-center mb-4">
      <img :src="digimon.image" :alt="digimon.name" class="w-32 h-32 mb-2 digimon-sprite" />
      <span class="text-gray-600 mb-2">Stage: {{ digimon.digimon.stage }}</span>
    </div>
    <div class="space-x-2">
      <button class="bg-green-500 text-white px-2 py-1 rounded" @click="action('feed')">Feed</button>
      <button class="bg-blue-500 text-white px-2 py-1 rounded" @click="action('train')">Train</button>
      <button class="bg-yellow-500 text-white px-2 py-1 rounded" @click="action('clean')">Clean</button>
      <button class="bg-purple-500 text-white px-2 py-1 rounded" @click="action('sleep')">Sleep</button>
      <button class="bg-purple-700 text-white px-2 py-1 rounded" @click="action('wakeup')">Wake Up</button>
    </div>
    <p class="mt-4 text-green-600" v-if="message">{{ message }}</p>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import axios from 'axios';
import { useRoute } from 'vue-router';

const route = useRoute();
const digimon = ref(null);
const message = ref('');

onMounted(async () => {
  await loadDigimon();
});

async function loadDigimon() {
  try {
    const { data } = await axios.get('/api/user-digimons');
    digimon.value = data.find(d => d.id === parseInt(route.params.id));
  } catch (err) {
    console.error(err);
  }
}

async function action(type) {
  try {
    await axios.post(`/api/user-digimons/${digimon.value.id}/${type}`, {});
    message.value = `${type} successful.`;
    setTimeout(() => (message.value = ''), 2000);
  } catch (err) {
    console.error(err);
  }
}
</script>
