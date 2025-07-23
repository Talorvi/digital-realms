<template>
  <div class="p-4">
    <h1 class="text-xl mb-4">Evolution Tree</h1>
    <div class="mb-4">
      <input v-model="root" class="border p-1 mr-2" placeholder="Root Digimon"/>
      <button class="bg-blue-500 text-white px-2 py-1 rounded" @click="load">Load</button>
    </div>
    <pre v-if="tree" class="bg-gray-100 p-2 overflow-x-auto">{{ tree }}</pre>
  </div>
</template>

<script setup>
import { ref } from 'vue';
import axios from 'axios';

const root = ref('Botamon');
const tree = ref('');

async function load() {
  try {
    const { data } = await axios.get('/api/digimon/evolution-tree', { params: { root: root.value } });
    tree.value = JSON.stringify(data, null, 2);
  } catch (err) {
    console.error(err);
  }
}

load();
</script>
