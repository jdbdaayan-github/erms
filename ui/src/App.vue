<script setup lang="ts">
import { computed, ref, onMounted, onUnmounted, watch } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import Layout from './layouts/Layout.vue';
import { AlertCircle } from 'lucide-vue-next'; // Optional icon

const route = useRoute();
const router = useRouter();
const showLayout = computed(() => route.meta.requiresAuth === true);

// --- Session States ---
const INACTIVITY_LIMIT = 15 * 60 * 1000; // 15 mins
const isExpiredModalOpen = ref(false);
let logoutTimer: ReturnType<typeof setTimeout> | null = null;

const triggerExpiry = () => {
  isExpiredModalOpen.value = true;
  // CHANGE THIS: Match your axios config
  localStorage.removeItem('auth_token'); 
  stopMonitoring();
};

const goToLogin = () => {
  isExpiredModalOpen.value = false;
  // CHANGE THIS: Match your axios config
  localStorage.removeItem('auth_token');
  
  // Use replace and force a reload to be 100% sure
  router.replace('/login').then(() => {
    window.location.reload(); 
  });
};

const resetTimer = () => {
  if (isExpiredModalOpen.value) return; // Don't reset if already expired
  if (logoutTimer) clearTimeout(logoutTimer);
  if (showLayout.value) {
    logoutTimer = setTimeout(triggerExpiry, INACTIVITY_LIMIT);
  }
};

// ... (keep startMonitoring and stopMonitoring from previous code) ...

watch(showLayout, (isLoggedIn) => {
  if (isLoggedIn) startMonitoring();
  else stopMonitoring();
});

const startMonitoring = () => {
  window.addEventListener('mousemove', resetTimer);
  window.addEventListener('keydown', resetTimer);
  resetTimer();
};

const stopMonitoring = () => {
  window.removeEventListener('mousemove', resetTimer);
  window.removeEventListener('keydown', resetTimer);
  if (logoutTimer) clearTimeout(logoutTimer);
};

onMounted(() => { if (showLayout.value) startMonitoring(); });
</script>

<template>
  <div class="min-h-screen bg-slate-50">
    
    <div v-if="isExpiredModalOpen" class="fixed inset-0 z-[100] flex items-center justify-center bg-slate-900/60 backdrop-blur-sm p-4">
      <div class="bg-white rounded-2xl shadow-2xl max-w-sm w-full p-6 text-center border border-slate-200">
        <div class="w-16 h-16 bg-red-100 text-red-600 rounded-full flex items-center justify-center mx-auto mb-4">
          <AlertCircle class="w-8 h-8" />
        </div>
        <h3 class="text-xl font-bold text-slate-900 mb-2">Session Expired</h3>
        <p class="text-slate-500 mb-6 text-sm">
          You have been inactive for over 15 minutes. For your security, you have been logged out.
        </p>
        <button 
          @click="goToLogin"
          class="w-full py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl font-bold transition-colors shadow-lg shadow-emerald-200"
        >
          Return to Login
        </button>
      </div>
    </div>

    <Layout v-if="showLayout">
       <router-view v-slot="{ Component }">
        <transition name="fade" mode="out-in">
          <component :is="Component" />
        </transition>
      </router-view>
    </Layout>

    <router-view v-else />
  </div>
</template>