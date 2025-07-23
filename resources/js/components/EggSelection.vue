<template>
  <div class="p-4">
    <h1 class="text-xl mb-4">Choose Your Egg</h1>
    <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
      <div v-for="egg in eggs" :key="egg.id" class="border p-2 flex flex-col items-center">
        <img :src="egg.image" :alt="'Egg '+egg.id" class="mb-2 w-16 h-16 digimon-sprite"/>
        <button class="bg-blue-500 text-white px-2 py-1 rounded" @click="chooseEgg(egg.id)">Hatch</button>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import axios from 'axios';
import { useRouter } from 'vue-router';

const router = useRouter();
const eggs = ref([]);

onMounted(async () => {
  try {
    const { data } = await axios.get('/api/egg/get');
    eggs.value = data.eggs;
  } catch (err) {
    console.error(err);
  }
});

async function chooseEgg(id) {
  try {
    await axios.post('/api/egg/choose', { egg_id: id });
    router.push('/digimons');
  } catch (err) {
    console.error(err);
  }
}
</script>
