<template>
  <Teleport to="body">
    <Transition enter-active-class="duration-300 ease-out" enter-from-class="opacity-0" enter-to-class="opacity-100" leave-active-class="duration-200 ease-in" leave-from-class="opacity-100" leave-to-class="opacity-0">
      <div v-if="isOpen" class="fixed inset-0 bg-slate-900/40 backdrop-blur-sm z-[150]" @click="$emit('close')" />
    </Transition>

    <div v-if="isOpen" class="fixed inset-0 z-[160] overflow-y-auto pointer-events-none">
      <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
        <Transition appear enter-active-class="duration-300 ease-out" enter-from-class="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" enter-to-class="opacity-100 translate-y-0 sm:scale-100" leave-active-class="duration-200 ease-in" leave-from-class="opacity-100 translate-y-0 sm:scale-100" leave-to-class="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95">
          <div class="relative transform overflow-hidden rounded-xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-md pointer-events-auto">
            <form @submit.prevent="handleSubmit">
              <div class="bg-white px-6 py-6">
                <div class="flex items-center justify-between mb-6">
                  <div>
                    <h3 class="text-sm font-bold text-slate-900">{{ editingData ? 'Edit User Profile' : 'Create New User' }}</h3>
                    <p class="text-[10px] text-slate-500">Fill in the personnel details and assign a system role.</p>
                  </div>
                  <button type="button" @click="$emit('close')" class="text-slate-400 hover:text-slate-600">
                    <X class="w-4 h-4" />
                  </button>
                </div>

                <div class="space-y-4">
                  <div>
                    <label class="block text-[11px] font-bold text-slate-700 mb-1">Full Name</label>
                    <input v-model="form.name" type="text" required class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-lg text-xs outline-none focus:border-emerald-500" />
                  </div>

                  <div class="grid grid-cols-2 gap-3">
                    <div>
                      <label class="block text-[11px] font-bold text-slate-700 mb-1">Username</label>
                      <input v-model="form.username" type="text" required class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-lg text-xs outline-none focus:border-emerald-500" />
                    </div>
                    <div>
                      <label class="block text-[11px] font-bold text-slate-700 mb-1">Access Role</label>
                      <select v-model="form.access_id" required class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-lg text-xs outline-none focus:border-emerald-500 cursor-pointer">
                        <option value="" disabled>Select Role...</option>
                        <option v-for="role in roles" :key="role.access_id" :value="role.access_id">
                          {{ role.access_name }}
                        </option>
                      </select>
                    </div>
                  </div>

                  <div>
                    <label class="block text-[11px] font-bold text-slate-700 mb-1">Email Address</label>
                    <input v-model="form.email" type="email" required class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-lg text-xs outline-none focus:border-emerald-500" />
                  </div>

                  <div v-if="!editingData">
                    <label class="block text-[11px] font-bold text-slate-700 mb-1">Initial Password</label>
                    <input v-model="form.password" type="password" required minlength="8" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-lg text-xs outline-none focus:border-emerald-500" />
                  </div>
                </div>
              </div>

              <div class="bg-slate-50 px-6 py-4 flex flex-row-reverse gap-2">
                <button type="submit" :disabled="isSubmitting" class="bg-emerald-600 text-white px-4 py-2 rounded-lg text-xs font-bold hover:bg-emerald-700 flex items-center gap-2">
                  <Loader2 v-if="isSubmitting" class="w-3 h-3 animate-spin" />
                  {{ editingData ? 'Save Changes' : 'Create User' }}
                </button>
                <button type="button" @click="$emit('close')" class="bg-white border border-slate-200 text-slate-600 px-4 py-2 rounded-lg text-xs font-bold hover:bg-slate-50">Cancel</button>
              </div>
            </form>
          </div>
        </Transition>
      </div>
    </div>
  </Teleport>
</template>

<script setup lang="ts">
import { ref, watch } from 'vue';
import { X, Loader2 } from 'lucide-vue-next';
import axios from '@/services/axios';

const props = defineProps<{ isOpen: boolean; editingData: any | null; roles: any[] }>();
const emit = defineEmits(['close', 'saved']);

const isSubmitting = ref(false);
const form = ref({ name: '', username: '', email: '', access_id: '', password: '' });

watch(() => props.editingData, (newVal) => {
  if (newVal) {
    form.value = { 
      name: newVal.name, 
      username: newVal.username, 
      email: newVal.email, 
      access_id: newVal.access_id || '', 
      password: '' // Don't populate password on edit
    };
  } else {
    form.value = { name: '', username: '', email: '', access_id: '', password: '' };
  }
}, { immediate: true });

const handleSubmit = async () => {
  isSubmitting.value = true;
  try {
    if (props.editingData) {
      // Create a payload without the password if it's empty
      const payload = { ...form.value };
      delete payload.password; 
      await axios.put(`api/users/${props.editingData.user_id}`, payload);
    } else {
      await axios.post('api/users', form.value);
    }
    emit('saved');
    emit('close');
  } catch (error: any) {
    const msg = error.response?.data?.message || "An error occurred.";
    alert(msg);
  } finally {
    isSubmitting.value = false;
  }
};
</script>