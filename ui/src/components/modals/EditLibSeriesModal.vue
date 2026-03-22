<template>
  <div v-if="isOpen" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 backdrop-blur-sm">
    <div class="bg-white rounded-xl shadow-xl w-full max-w-md border border-slate-200">
      <div class="px-6 py-4 border-b border-slate-100 flex justify-between items-center bg-slate-50/50">
        <h3 class="text-sm font-bold text-slate-900">Edit Record Series</h3>
        <button @click="$emit('close')" class="text-slate-400 hover:text-slate-600"><X class="w-4 h-4" /></button>
      </div>

      <form @submit.prevent="handleUpdate" class="p-6 space-y-4">
        <div class="space-y-1.5">
          <label class="text-[11px] font-bold text-slate-700 uppercase">Series Name</label>
          <input v-model="form.series_name" type="text" required class="w-full px-3 py-2 border border-slate-200 rounded-lg text-xs outline-none focus:border-emerald-500" />
        </div>

        <div class="space-y-1.5">
          <label class="text-[11px] font-bold text-slate-700 uppercase">Classification</label>
          <select v-model="form.class_id" required class="w-full px-3 py-2 border border-slate-200 rounded-lg text-xs outline-none focus:border-emerald-500">
            <option v-for="cls in classifications" :key="cls.class_id" :value="cls.class_id">
              {{ cls.class_name }}
            </option>
          </select>
        </div>

        <div class="pt-4 flex gap-3">
          <button type="button" @click="$emit('close')" class="flex-1 py-2 text-xs font-bold border rounded-lg">Cancel</button>
          <button type="submit" :disabled="isSubmitting" class="flex-1 py-2 text-xs font-bold text-white bg-blue-600 rounded-lg hover:bg-blue-700">
            {{ isSubmitting ? 'Updating...' : 'Update Series' }}
          </button>
        </div>
      </form>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, reactive, watch } from 'vue';
import { X } from 'lucide-vue-next';
import axios from '@/services/axios';

const props = defineProps<{ isOpen: boolean; classifications: any[]; series: any; }>();
const emit = defineEmits(['close', 'updated']);

const isSubmitting = ref(false);
const form = reactive({ series_name: '', class_id: '' });

// I-populate ang form kapag binuksan ang modal
watch(() => props.series, (newVal) => {
  if (newVal) {
    form.series_name = newVal.series_name;
    form.class_id = newVal.class_id;
  }
}, { immediate: true });

const handleUpdate = async () => {
  isSubmitting.value = true;
  try {
    const { data } = await axios.patch(`api/record-series/${props.series.series_id}`, form);
    emit('updated', data);
    emit('close');
  } catch (error) {
    alert("Failed to update.");
  } finally { isSubmitting.value = false; }
};
</script>