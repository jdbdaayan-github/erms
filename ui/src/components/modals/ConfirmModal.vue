<template>
  <Teleport to="body">
    <Transition enter-active-class="duration-300 ease-out" enter-from-class="opacity-0" enter-to-class="opacity-100" leave-active-class="duration-200 ease-in" leave-from-class="opacity-100" leave-to-class="opacity-0">
      <div v-if="isOpen" class="fixed inset-0 bg-slate-900/40 backdrop-blur-sm z-[200]" @click="$emit('close')" />
    </Transition>

    <div v-if="isOpen" class="fixed inset-0 z-[210] overflow-y-auto pointer-events-none">
      <div class="flex min-h-full items-center justify-center p-4 text-center">
        <Transition appear enter-active-class="duration-300 ease-out" enter-from-class="opacity-0 scale-95 translate-y-4" enter-to-class="opacity-100 scale-100 translate-y-0" leave-active-class="duration-200 ease-in" leave-from-class="opacity-100 scale-100 translate-y-0" leave-to-class="opacity-0 scale-95 translate-y-4">
          <div class="relative transform overflow-hidden rounded-2xl bg-white text-left shadow-2xl transition-all w-full max-w-sm pointer-events-auto p-6">
            
            <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-full mb-4" :class="theme.bgLight">
              <component :is="icon" class="h-6 w-6" :class="theme.text" aria-hidden="true" />
            </div>
            
            <div class="text-center">
              <h3 class="text-lg font-bold text-slate-900 mb-2">{{ title }}</h3>
              <p class="text-xs text-slate-500 leading-relaxed">{{ message }}</p>
            </div>

            <div class="mt-8 flex gap-3">
              <button 
                type="button" 
                @click="$emit('close')" 
                class="flex-1 bg-white border border-slate-200 text-slate-700 px-4 py-2 rounded-xl text-xs font-bold hover:bg-slate-50 transition-colors"
                :disabled="isLoading"
              >
                Cancel
              </button>
              <button 
                type="button" 
                @click="$emit('confirm')" 
                class="flex-1 text-white px-4 py-2 rounded-xl text-xs font-bold transition-colors flex items-center justify-center gap-2 shadow-sm"
                :class="[theme.bgMain, theme.hover]"
                :disabled="isLoading"
              >
                <Loader2 v-if="isLoading" class="w-4 h-4 animate-spin" />
                <span v-else>{{ confirmText }}</span>
              </button>
            </div>

          </div>
        </Transition>
      </div>
    </div>
  </Teleport>
</template>

<script setup lang="ts">
import { computed } from 'vue';
import { Loader2, Key, UserCheck, UserX, Trash2, AlertTriangle } from 'lucide-vue-next';

const props = defineProps<{
  isOpen: boolean;
  isLoading?: boolean;
  title: string;
  message: string;
  confirmText: string;
  type: 'activate' | 'deactivate' | 'reset' | 'delete' | 'warning';
}>();

defineEmits(['close', 'confirm']);

// Dynamic styling and icons based on the 'type' prop
const theme = computed(() => {
  switch (props.type) {
    case 'activate':
      return { bgLight: 'bg-emerald-100', text: 'text-emerald-600', bgMain: 'bg-emerald-600', hover: 'hover:bg-emerald-700' };
    case 'deactivate':
    case 'warning':
      return { bgLight: 'bg-amber-100', text: 'text-amber-600', bgMain: 'bg-amber-500', hover: 'hover:bg-amber-600' };
    case 'reset':
      return { bgLight: 'bg-indigo-100', text: 'text-indigo-600', bgMain: 'bg-indigo-600', hover: 'hover:bg-indigo-700' };
    case 'delete':
      return { bgLight: 'bg-red-100', text: 'text-red-600', bgMain: 'bg-red-600', hover: 'hover:bg-red-700' };
    default:
      return { bgLight: 'bg-slate-100', text: 'text-slate-600', bgMain: 'bg-slate-600', hover: 'hover:bg-slate-700' };
  }
});

const icon = computed(() => {
  switch (props.type) {
    case 'activate': return UserCheck;
    case 'deactivate': return UserX;
    case 'reset': return Key;
    case 'delete': return Trash2;
    default: return AlertTriangle;
  }
});
</script>