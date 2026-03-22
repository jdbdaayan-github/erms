<template>
  <div class="min-h-screen flex items-center justify-center bg-slate-50 p-4">
    <div class="w-full max-w-sm">
      <div class="text-center mb-8">
        <div class="inline-flex items-center justify-center w-12 h-12 rounded-xl bg-emerald-600 text-white mb-4 shadow-lg shadow-emerald-200">
          <LockKeyhole class="w-6 h-6" />
        </div>
        <h1 class="text-2xl font-bold text-slate-900">Records Library</h1>
        <p class="text-xs text-slate-500 mt-1">Please sign in to manage classifications.</p>
      </div>

      <form @submit.prevent="handleLogin" class="bg-white p-8 rounded-2xl shadow-sm border border-slate-200 space-y-5">
        
        <div class="space-y-1.5">
          <label class="text-[11px] font-bold text-slate-700 uppercase tracking-wider">Username</label>
          <input 
            v-model="form.username" 
            type="text" 
            required
            class="w-full px-3 py-2.5 bg-slate-50 border border-slate-200 rounded-lg text-xs focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 outline-none transition-all"
            placeholder="Enter your username"
          />
        </div>

        <div class="space-y-1.5">
          <label class="text-[11px] font-bold text-slate-700 uppercase tracking-wider">Password</label>
          <input 
            v-model="form.password" 
            type="password" 
            required
            class="w-full px-3 py-2.5 bg-slate-50 border border-slate-200 rounded-lg text-xs focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 outline-none transition-all"
            placeholder="••••••••"
          />
        </div>

        <button 
          type="submit" 
          :disabled="loading"
          class="w-full py-3 bg-slate-900 text-white rounded-lg text-xs font-bold hover:bg-slate-800 transition-colors flex items-center justify-center gap-2 disabled:opacity-50"
        >
          <Loader2 v-if="loading" class="w-3 h-3 animate-spin" />
          {{ loading ? 'Signing in...' : 'Sign In' }}
        </button>

        <Transition
          enter-active-class="transition duration-200 ease-out"
          enter-from-class="transform scale-95 opacity-0"
          enter-to-class="transform scale-100 opacity-100"
        >
          <p v-if="error" class="text-[10px] text-center text-red-500 font-medium bg-red-50 py-2 rounded border border-red-100">
            {{ error }}
          </p>
        </Transition>

        <div class="text-center mt-6 pt-6 border-t border-slate-100">
          <p class="text-[11px] text-slate-500">
            Don't have an account? 
            <router-link to="/register" class="text-emerald-600 font-bold hover:underline">
              Create an account
            </router-link>
          </p>
        </div>
      </form>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, reactive } from 'vue';
import { useRouter } from 'vue-router';
import { LockKeyhole, Loader2 } from 'lucide-vue-next';
import axios from '@/services/axios'; // Import ng custom axios instance mo

const router = useRouter();
const loading = ref(false);
const error = ref('');

const form = reactive({
  username: '',
  password: ''
});

const handleLogin = async () => {
  loading.value = true;
  error.value = '';
  
  try {
    // Siguraduhin na ang '/api/login' ay match sa routes/api.php mo
    const response = await axios.post('/api/login', form);
    
    // 1. I-save ang Token sa LocalStorage
    const token = response.data.access_token;
    localStorage.setItem('auth_token', token);
    
    // 2. I-set ang Authorization header para sa mga susunod na request
    axios.defaults.headers.common['Authorization'] = `Bearer ${token}`;
    
    // 3. I-redirect sa Dashboard o Home
    await router.push('/');
    
  } catch (err: any) {
    // Dito mahuhuli ang 401 Unauthorized o 422 Validation errors
    console.error("Login Error:", err);
    error.value = err.response?.data?.message || 'Invalid username or password. Please try again.';
  } finally {
    loading.value = false;
  }
};
</script>

<style scoped>
/* Custom transitions o styles kung kailangan */
</style>