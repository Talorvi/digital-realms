<template>
  <div class="p-4">
    <h1 class="text-xl mb-4">Battle</h1>
    <div v-if="digimons.length >= 2">
      <div class="mb-2">
        <label class="mr-2">Player 1</label>
        <select v-model="digimon1" class="border p-1">
          <option v-for="d in digimons" :key="d.id" :value="d.id">{{ d.name }}</option>
        </select>
      </div>
      <div class="mb-2">
        <label class="mr-2">Player 2</label>
        <select v-model="digimon2" class="border p-1">
          <option v-for="d in digimons" :key="d.id" :value="d.id">{{ d.name }}</option>
        </select>
      </div>
      <button class="bg-red-500 text-white px-2 py-1 rounded" @click="start">Start Battle</button>
      <div class="mt-4" v-if="events.length">
        <p v-for="(e, index) in events" :key="index">{{ e }}</p>
      </div>
    </div>
    <p v-else>You need at least two Digimons to battle.</p>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import axios from 'axios';

const digimons = ref([]);
const digimon1 = ref(null);
const digimon2 = ref(null);
const events = ref([]);

onMounted(async () => {
  try {
    const { data } = await axios.get('/api/user-digimons');
    digimons.value = data;
    if (digimons.value.length >= 2) {
      digimon1.value = digimons.value[0].id;
      digimon2.value = digimons.value[1].id;
    }
  } catch (err) {
    console.error(err);
  }
});

async function start() {
  try {
    const { data } = await axios.post('/api/battle/start', {
      userDigimon1Id: digimon1.value,
      userDigimon2Id: digimon2.value,
    });
    events.value = data.events;
  } catch (err) {
    console.error(err);
  }
}
</script>
