<template>
  <Teleport to="body">
    <Transition
      enter-active-class="duration-300 ease-out"
      enter-from-class="opacity-0"
      enter-to-class="opacity-100"
      leave-active-class="duration-200 ease-in"
      leave-from-class="opacity-100"
      leave-to-class="opacity-0"
    >
      <div v-if="isOpen" class="fixed inset-0 bg-slate-900/40 backdrop-blur-sm z-[150]" @click="$emit('close')" />
    </Transition>

    <div v-if="isOpen" class="fixed inset-0 z-[160] overflow-y-auto pointer-events-none">
      <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
        <Transition
          appear
          enter-active-class="duration-300 ease-out"
          enter-from-class="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
          enter-to-class="opacity-100 translate-y-0 sm:scale-100"
          leave-active-class="duration-200 ease-in"
          leave-from-class="opacity-100 translate-y-0 sm:scale-100"
          leave-to-class="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
        >
          <div class="relative transform overflow-hidden rounded-xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-md pointer-events-auto">
            <form @submit.prevent="handleSubmit">
              <div class="bg-white px-6 py-6">
                <div class="flex items-center justify-between mb-6">
                  <div class="flex items-center gap-3">
                    <div class="p-2 bg-emerald-50 rounded-lg">
                      <ShieldCheck class="w-5 h-5 text-emerald-600" />
                    </div>
                    <div>
                      <h3 class="text-sm font-bold text-slate-900">
                        {{ editingData ? 'Update Access Role' : 'Create Access Role' }}
                      </h3>
                      <p class="text-[10px] text-slate-500">Define system permissions and labels.</p>
                    </div>
                  </div>
                  <button type="button" @click="$emit('close')" class="text-slate-400 hover:text-slate-600 transition-colors">
                    <X class="w-4 h-4" />
                  </button>
                </div>

                <div class="space-y-4">
                  <div>
                    <label class="block text-[11px] font-bold text-slate-700 mb-1.5 uppercase tracking-wider">Role Name</label>
                    <input 
                      v-model="form.access_name"
                      type="text" 
                      required
                      placeholder="e.g., Records Officer"
                      class="block w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-lg text-xs focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 outline-none transition-all"
                    />
                  </div>

                  <div>
                    <label class="block text-[11px] font-bold text-slate-700 mb-1.5 uppercase tracking-wider">Description</label>
                    <textarea 
                      v-model="form.access_desc"
                      rows="3"
                      placeholder="Describe what this role can do..."
                      class="block w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-lg text-xs focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 outline-none transition-all resize-none"
                    ></textarea>
                  </div>
                </div>
              </div>

              <div class="bg-slate-50 px-6 py-4 flex flex-row-reverse gap-2">
                <button 
                  type="submit" 
                  :disabled="isSubmitting"
                  class="bg-emerald-600 text-white px-4 py-2 rounded-lg text-xs font-bold hover:bg-emerald-700 disabled:opacity-50 disabled:cursor-not-allowed transition-colors shadow-sm flex items-center gap-2"
                >
                  <Loader2 v-if="isSubmitting" class="w-3 h-3 animate-spin" />
                  {{ editingData ? 'Save Changes' : 'Create Role' }}
                </button>
                <button 
                  type="button" 
                  @click="$emit('close')"
                  class="bg-white border border-slate-200 text-slate-600 px-4 py-2 rounded-lg text-xs font-bold hover:bg-slate-50 transition-colors"
                >
                  Cancel
                </button>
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
import { X, ShieldCheck, Loader2 } from 'lucide-vue-next';
import axios from '@/services/axios';

const props = defineProps<{
  isOpen: boolean;
  editingData: any | null;
}>();

const emit = defineEmits(['close', 'saved']);

const isSubmitting = ref(false);
const form = ref({
  access_name: '',
  access_desc: ''
});

watch(() => props.editingData, (newVal) => {
  if (newVal) {
    form.value = { 
      access_name: newVal.access_name, 
      access_desc: newVal.access_desc 
    };
  } else {
    form.value = { access_name: '', access_desc: '' };
  }
}, { immediate: true });

const handleSubmit = async () => {
  isSubmitting.value = true;
  try {
    if (props.editingData) {
      await axios.put(`api/accesses/${props.editingData.access_id}`, form.value);
    } else {
      await axios.post('api/accesses', form.value);
    }
    emit('saved');
    emit('close');
  } catch (error: any) {
    alert(error.response?.data?.message || "An error occurred.");
  } finally {
    isSubmitting.value = false;
  }
};
</script>