<template>
  <div class="min-h-screen flex items-center justify-center bg-slate-50 p-4">
    <div class="w-full max-w-sm">
      <div class="text-center mb-8">
        <div class="inline-flex items-center justify-center w-12 h-12 rounded-xl bg-emerald-600 text-white mb-4 shadow-lg shadow-emerald-200">
          <UserPlus class="w-6 h-6" />
        </div>
        <h1 class="text-2xl font-bold text-slate-900">Create Account</h1>
        <p class="text-xs text-slate-500 mt-1">Join the Records Library system.</p>
      </div>

      <form @submit.prevent="handleRegister" class="bg-white p-8 rounded-2xl shadow-sm border border-slate-200 space-y-4">
        <div class="space-y-1.5">
          <label class="text-[11px] font-bold text-slate-700 uppercase tracking-wider">Full Name</label>
          <input v-model="form.name" type="text" required placeholder="Juan Dela Cruz"
            class="w-full px-3 py-2.5 bg-slate-50 border border-slate-200 rounded-lg text-xs focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 outline-none transition-all" />
        </div>

        <div class="space-y-1.5">
          <label class="text-[11px] font-bold text-slate-700 uppercase tracking-wider">Username</label>
          <input v-model="form.username" type="text" required placeholder="jdelacruz"
            class="w-full px-3 py-2.5 bg-slate-50 border border-slate-200 rounded-lg text-xs focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 outline-none transition-all" />
        </div>

        <div class="space-y-1.5">
            <label class="text-[11px] font-bold text-slate-700 uppercase tracking-wider">Email Address</label>
            <input v-model="form.email" type="email" required placeholder="juan@example.com"
            class="w-full px-3 py-2.5 bg-slate-50 border border-slate-200 rounded-lg text-xs focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 outline-none transition-all" />
        </div>

        <div class="space-y-1.5">
          <label class="text-[11px] font-bold text-slate-700 uppercase tracking-wider">Password</label>
          <input v-model="form.password" type="password" required placeholder="••••••••"
            class="w-full px-3 py-2.5 bg-slate-50 border border-slate-200 rounded-lg text-xs focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 outline-none transition-all" />
        </div>

        <button type="submit" :disabled="loading"
          class="w-full py-3 bg-slate-900 text-white rounded-lg text-xs font-bold hover:bg-slate-800 transition-colors flex items-center justify-center gap-2 disabled:opacity-50 mt-2">
          <Loader2 v-if="loading" class="w-3 h-3 animate-spin" />
          Register Account
        </button>

        <p v-if="error" class="text-[10px] text-center text-red-500 font-medium bg-red-50 py-2 rounded border border-red-100">
          {{ error }}
        </p>

        <div class="text-center mt-4 pt-4 border-t border-slate-100">
          <p class="text-[11px] text-slate-500">
            Already have an account? 
            <router-link to="/login" class="text-emerald-600 font-bold hover:underline">
              Sign In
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
import { UserPlus, Loader2 } from 'lucide-vue-next';
import axios from '@/services/axios';

const router = useRouter();
const loading = ref(false);
const error = ref('');

const form = reactive({
  name: '',
  email: '',
  username: '',
  password: ''
});

const handleRegister = async () => {
  loading.value = true;
  error.value = '';
  try {
    // API Call to Laravel
    await axios.post('api/register', form);
    
    // Success! Redirect to login
    alert('Registration successful! Please login.');
    router.push('/login');
  } catch (err: any) {
    error.value = err.response?.data?.message || 'Registration failed. Username might be taken.';
  } finally {
    loading.value = false;
  }
};
</script>