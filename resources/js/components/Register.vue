<template>
  <div class="flex flex-col items-center justify-center min-h-screen p-4">
    <h1 class="text-2xl mb-4">Register</h1>
    <form @submit.prevent="submit" class="w-full max-w-sm">
      <input v-model="name" type="text" placeholder="Name" class="mb-2 w-full p-2 border rounded" />
      <input v-model="email" type="email" placeholder="Email" class="mb-2 w-full p-2 border rounded" />
      <input v-model="password" type="password" placeholder="Password" class="mb-4 w-full p-2 border rounded" />
      <button class="w-full bg-blue-500 text-white p-2 rounded" type="submit">Register</button>
    </form>
    <router-link to="/login" class="mt-2 text-blue-500">Login</router-link>
  </div>
</template>

<script setup>
import { ref } from 'vue';
import axios from 'axios';
import { useRouter } from 'vue-router';

const router = useRouter();
const name = ref('');
const email = ref('');
const password = ref('');

async function submit() {
  try {
    await axios.post('/api/register', { name: name.value, email: email.value, password: password.value });
    router.push('/login');
  } catch (err) {
    console.error(err);
  }
}
</script>
