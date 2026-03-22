import { createWebHistory, createRouter } from 'vue-router';
import Dashboard from '@/views/Dashboard.vue';
import Lib_ClassificationLists from '@/views/libraries/Lib_ClassificationLists.vue';
import Lib_RecordSeriesList from '@/views/libraries/Lib_RecordSeriesList.vue';
import Records from '@/views/records/Records.vue';
import Users from '@/views/users/Users.vue';
import Login from '@/views/auth/Login.vue'; // Siguraduhing gawa na ang view na ito
import AccessList from '@/views/access/AccessList.vue';
import RecordDetails from '@/views/records/RecordDetails.vue';
import Lib_RegionList from '@/views/libraries/Lib_RegionList.vue';
import Lib_OfficeList from '@/views/libraries/Lib_OfficeList.vue';

const routes = [
  { 
    path: '/login', 
    name: 'Login', 
    component: Login,
    meta: { requiresAuth: false } 
  },
  { 
    path: '/register', 
    name: 'Register', 
    component: () => import('@/views/auth/Register.vue'),
    meta: { requiresAuth: false } 
  },
  { 
    path: '/', 
    component: Dashboard, 
    meta: { requiresAuth: true } 
  },
  { 
    path: '/records', 
    component: Records, 
    meta: { requiresAuth: true } 
  },
  { 
    path: '/records/:id', 
    component: RecordDetails, 
    meta: { requiresAuth: true } 
  },
  { 
    path: '/users', 
    component: Users, 
    meta: { requiresAuth: true } 
  },
  { 
    path: '/libraries/classifications', 
    component: Lib_ClassificationLists, 
    meta: { requiresAuth: true } 
  },
  { 
    path: '/libraries/record-series', 
    component: Lib_RecordSeriesList, 
    meta: { requiresAuth: true } 
  },
  { 
    path: '/access', 
    component: AccessList, 
    meta: { requiresAuth: true } 
  },
  { 
    path: '/libraries/regions', 
    component: Lib_RegionList, 
    meta: { requiresAuth: true } 
  },
  { 
    path: '/libraries/offices', 
    component: Lib_OfficeList, 
    meta: { requiresAuth: true } 
  },
]

const router = createRouter({
  history: createWebHistory(),
  routes,
})

// --- Navigation Guard ---
router.beforeEach((to, from, next) => {
  // Check kung may valid token sa localStorage
  const token = localStorage.getItem('auth_token');
  const isAuthenticated = !!token;

  // 1. Kung ang page ay kailangan ng login (requiresAuth: true) pero walang token
  if (to.meta.requiresAuth && !isAuthenticated) {
    next({ name: 'Login' });
  } 
  // 2. Kung naka-login na pero gustong pumunta sa Login page, i-redirect sa Dashboard
  else if (to.name === 'Login' && isAuthenticated) {
    next({ path: '/' });
  } 
  // 3. Ituloy ang request kung walang problema
  else {
    next();
  }
});

export default router;