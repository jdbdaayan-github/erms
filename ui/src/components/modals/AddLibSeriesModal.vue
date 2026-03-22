<template>
  <div v-if="isOpen" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 backdrop-blur-sm">
    <div class="bg-white rounded-xl shadow-xl w-full max-w-md overflow-hidden border border-slate-200">
      <div class="px-6 py-4 border-b border-slate-100 flex justify-between items-center bg-slate-50/50">
        <h3 class="text-sm font-bold text-slate-900">Add New Record Series</h3>
        <button @click="$emit('close')" class="text-slate-400 hover:text-slate-600">
          <X class="w-4 h-4" />
        </button>
      </div>

      <form @submit.prevent="handleSubmit" class="p-6 space-y-4">
        <div class="space-y-1.5">
          <label class="text-[11px] font-bold text-slate-700 uppercase tracking-wider">Series Name</label>
          <input 
            v-model="form.series_name"
            type="text"
            required
            placeholder="e.g., Financial Statements"
            class="w-full px-3 py-2 bg-white border border-slate-200 rounded-lg text-xs focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 outline-none transition-all"
          />
        </div>

        <div class="space-y-1.5">
          <label class="text-[11px] font-bold text-slate-700 uppercase tracking-wider">Classification</label>
          <select 
            v-model="form.class_id"
            required
            class="w-full px-3 py-2 bg-white border border-slate-200 rounded-lg text-xs focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 outline-none transition-all appearance-none"
          >
            <option value="" disabled>Select a Classification...</option>
            <option v-for="cls in classifications" :key="cls.class_id" :value="cls.class_id">
              {{ cls.class_code }} - {{ cls.class_name }}
            </option>
          </select>
        </div>

        <div class="pt-4 flex items-center gap-3">
          <button 
            type="button" 
            @click="$emit('close')"
            class="flex-1 px-4 py-2 text-xs font-bold text-slate-600 bg-white border border-slate-200 rounded-lg hover:bg-slate-50 transition-colors"
          >
            Cancel
          </button>
          <button 
            type="submit"
            :disabled="isSubmitting"
            class="flex-1 px-4 py-2 text-xs font-bold text-white bg-emerald-600 rounded-lg hover:bg-emerald-700 disabled:opacity-50 disabled:cursor-not-allowed transition-colors flex items-center justify-center gap-2"
          >
            <Loader2 v-if="isSubmitting" class="w-3 h-3 animate-spin" />
            Save Series
          </button>
        </div>
      </form>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, reactive } from 'vue';
import { X, Loader2 } from 'lucide-vue-next';
import axios from '@/services/axios';

const props = defineProps<{
  isOpen: boolean;
  classifications: any[];
}>();

const emit = defineEmits(['close', 'saved']);

const isSubmitting = ref(false);
const form = reactive({
  series_name: '',
  class_id: ''
});

const handleSubmit = async () => {
  isSubmitting.value = true;
  try {
    const { data } = await axios.post('api/record-series', form);
    emit('saved', data);
    form.series_name = '';
    form.class_id = '';
    emit('close');
  } catch (error: any) {
    alert(error.response?.data?.message || "Failed to save record series.");
  } finally {
    isSubmitting.value = false;
  }
};
</script>