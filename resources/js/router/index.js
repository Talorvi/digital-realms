import { createRouter, createWebHistory } from 'vue-router';
import Login from '../components/Login.vue';
import Register from '../components/Register.vue';
import Dashboard from '../components/Dashboard.vue';
import EggSelection from '../components/EggSelection.vue';
import UserDigimonList from '../components/UserDigimonList.vue';
import UserDigimonDetail from '../components/UserDigimonDetail.vue';
import Battle from '../components/Battle.vue';
import EvolutionTree from '../components/EvolutionTree.vue';

const routes = [
  { path: '/login', component: Login },
  { path: '/register', component: Register },
  { path: '/', component: Dashboard },
  { path: '/eggs', component: EggSelection },
  { path: '/digimons', component: UserDigimonList },
  { path: '/digimons/:id', component: UserDigimonDetail },
  { path: '/battle', component: Battle },
  { path: '/evolution-tree', component: EvolutionTree },
];

const router = createRouter({
  history: createWebHistory(),
  routes,
});

export default router;
