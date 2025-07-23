<template>
  <div class="flex flex-col items-center justify-center min-h-screen p-4">
    <h1 class="text-2xl mb-4">Login</h1>
    <form @submit.prevent="submit" class="w-full max-w-sm">
      <input v-model="email" type="email" placeholder="Email" class="mb-2 w-full p-2 border rounded" />
      <input v-model="password" type="password" placeholder="Password" class="mb-4 w-full p-2 border rounded" />
      <button class="w-full bg-blue-500 text-white p-2 rounded" type="submit">Login</button>
    </form>
    <router-link to="/register" class="mt-2 text-blue-500">Register</router-link>
  </div>
</template>

<script setup>
import { ref } from 'vue';
import axios from 'axios';
import { useRouter } from 'vue-router';

const router = useRouter();
const email = ref('');
const password = ref('');

async function submit() {
  try {
    const { data } = await axios.post('/api/login', { email: email.value, password: password.value });
    localStorage.setItem('token', data.token);
    axios.defaults.headers.common['Authorization'] = `Bearer ${data.token}`;
    router.push('/');
  } catch (err) {
    console.error(err);
  }
}
</script>
