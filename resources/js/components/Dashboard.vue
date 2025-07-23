<template>
  <div class="p-4">
    <h1 class="text-xl mb-4">Dashboard</h1>
    <div v-if="!user">
      <router-link to="/login" class="text-blue-500">Login</router-link>
      <span class="mx-2">or</span>
      <router-link to="/register" class="text-blue-500">Register</router-link>
    </div>
    <div v-else>
      <p class="mb-4">Welcome, {{ user.name }}!</p>
      <nav class="space-x-4">
        <router-link to="/eggs" class="text-blue-500">Hatch Egg</router-link>
        <router-link to="/digimons" class="text-blue-500">Your Digimons</router-link>
        <router-link to="/battle" class="text-blue-500">Battle</router-link>
        <router-link to="/evolution-tree" class="text-blue-500">Evolution Tree</router-link>
      </nav>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import axios from 'axios';

const user = ref(null);

onMounted(async () => {
  const token = localStorage.getItem('token');
  if (token) {
    axios.defaults.headers.common['Authorization'] = `Bearer ${token}`;
    try {
      const { data } = await axios.get('/api/user');
      user.value = data;
    } catch (err) {
      console.error(err);
      localStorage.removeItem('token');
    }
  }
});
</script>
