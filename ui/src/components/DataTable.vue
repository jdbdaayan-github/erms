<template>
  <div class="space-y-6">
    <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-sm flex flex-col md:flex-row gap-4 items-center justify-between min-h-[70px]">
      
      <div v-if="selectedIds.length > 0" class="w-full flex items-center justify-between animate-in fade-in zoom-in-95 duration-200">
        <div class="flex items-center gap-3">
          <span class="flex items-center justify-center w-6 h-6 rounded bg-emerald-100 text-emerald-700 font-bold text-xs">
            {{ selectedIds.length }}
          </span>
          <span class="text-sm font-bold text-slate-700">Records Selected</span>
        </div>
        <div class="flex gap-2">
          <slot name="bulk-actions" :selected-ids="selectedIds" :clear-selection="clearSelection"></slot>
        </div>
      </div>

      <template v-else>
        <slot name="toolbar"></slot>
      </template>
    </div>

    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden flex flex-col min-h-[400px]">
      <div class="overflow-x-auto flex-1">
        <table class="w-full text-left border-collapse">
          <thead>
            <tr class="bg-slate-50 text-slate-500 text-[10px] uppercase tracking-widest border-b border-slate-200">
              <th class="px-4 py-3 w-10">
                <input type="checkbox" v-model="isAllSelected" class="rounded border-slate-300 text-emerald-600 focus:ring-emerald-500 cursor-pointer">
              </th>
              <th 
                v-for="col in columns" 
                :key="col.key" 
                class="px-4 py-3 font-bold whitespace-nowrap"
                :class="col.align === 'right' ? 'text-right' : 'text-left'"
              >
                {{ col.label }}
              </th>
            </tr>
          </thead>
          <tbody class="divide-y divide-slate-100">
            <tr 
              v-for="row in paginatedData" 
              :key="row[idKey]" 
              class="hover:bg-slate-50 transition-colors group" 
              :class="{ 'bg-emerald-50/50 hover:bg-emerald-50/80': selectedIds.includes(row[idKey]) }"
            >
              <td class="px-4 py-3">
                <input type="checkbox" :value="row[idKey]" v-model="selectedIds" class="rounded border-slate-300 text-emerald-600 focus:ring-emerald-500 cursor-pointer">
              </td>
              <td 
                v-for="col in columns" 
                :key="col.key" 
                class="px-4 py-3"
                :class="col.align === 'right' ? 'text-right' : 'text-left'"
              >
                <slot :name="`cell-${col.key}`" :row="row">
                  <span class="text-xs text-slate-700">{{ row[col.key] }}</span>
                </slot>
              </td>
            </tr>
            <tr v-if="paginatedData.length === 0">
              <td :colspan="columns.length + 1" class="px-4 py-12 text-center">
                <slot name="empty">
                  <p class="text-slate-600 font-medium text-xs">No records found matching your criteria.</p>
                </slot>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
      
      <div class="p-4 border-t border-slate-100 flex flex-col sm:flex-row items-center justify-between gap-4" v-if="data.length > 0">
        <div class="flex items-center gap-4">
          <p class="text-[10px] text-slate-500 font-medium">
            Showing <span class="font-bold text-slate-900">{{ paginationStart }}</span> to 
            <span class="font-bold text-slate-900">{{ paginationEnd }}</span> of 
            <span class="font-bold text-slate-900">{{ data.length }}</span> results
          </p>
          <div class="flex items-center gap-2 border-l border-slate-200 pl-4">
            <label class="text-[10px] text-slate-500 font-medium">Rows per page:</label>
            <select v-model="itemsPerPage" class="text-[10px] border border-slate-200 rounded px-2 py-1 focus:ring-emerald-500 focus:border-emerald-500 bg-white font-medium text-slate-700 outline-none cursor-pointer">
              <option :value="5">5</option>
              <option :value="10">10</option>
              <option :value="20">20</option>
              <option :value="50">50</option>
            </select>
          </div>
        </div>

        <div class="flex gap-1">
          <button @click="currentPage--" :disabled="currentPage === 1" class="px-2.5 py-1.5 border border-slate-200 rounded text-[10px] font-bold text-slate-600 hover:bg-slate-50 disabled:opacity-50 disabled:cursor-not-allowed transition-colors">Prev</button>
          
          <button 
            v-for="(item, index) in visiblePages" 
            :key="index"
            @click="typeof item === 'number' ? currentPage = item : null"
            :disabled="item === '...'"
            :class="[
              'px-2.5 py-1.5 border rounded text-[10px] font-bold transition-colors',
              item === currentPage 
                ? 'bg-emerald-600 text-white border-emerald-600' 
                : item === '...' 
                  ? 'border-transparent text-slate-400 bg-transparent cursor-default px-1'
                  : 'text-slate-600 border-slate-200 hover:bg-slate-50'
            ]"
          >
            {{ item }}
          </button>
          
          <button @click="currentPage++" :disabled="currentPage === totalPages" class="px-2.5 py-1.5 border border-slate-200 rounded text-[10px] font-bold text-slate-600 hover:bg-slate-50 disabled:opacity-50 disabled:cursor-not-allowed transition-colors">Next</button>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, computed, watch } from 'vue';

// Define Props Structure
interface Column {
  key: string;
  label: string;
  align?: 'left' | 'center' | 'right';
}

const props = defineProps<{
  data: any[];
  columns: Column[];
  idKey: string; 
}>();

// State
const selectedIds = ref<string[]>([]);
const currentPage = ref(1);
const itemsPerPage = ref(10);

// Computed Pagination
const totalPages = computed(() => Math.ceil(props.data.length / itemsPerPage.value) || 1);
const paginationStart = computed(() => (currentPage.value - 1) * itemsPerPage.value + 1);
const paginationEnd = computed(() => Math.min(currentPage.value * itemsPerPage.value, props.data.length));

const paginatedData = computed(() => {
  const start = (currentPage.value - 1) * itemsPerPage.value;
  return props.data.slice(start, start + itemsPerPage.value);
});

// --- SMART PAGINATION LOGIC ---
const visiblePages = computed(() => {
  const t = totalPages.value;
  const c = currentPage.value;

  // Kapag 5 or pababa yung total pages, ipakita na lang lahat (1 2 3 4 5)
  if (t <= 5) {
    return Array.from({ length: t }, (_, i) => i + 1);
  }

  // Kapag nasa unahan (e.g., active page is 1, 2, o 3)
  // Output: 1 2 3 ... 50
  if (c <= 3) {
    return [1, 2, 3, '...', t];
  } 
  // Kapag nasa dulo na (e.g., active page is 48, 49, o 50)
  // Output: 1 ... 48 49 50
  else if (c >= t - 2) {
    return [1, '...', t - 2, t - 1, t];
  } 
  // Kapag nasa gitna (e.g., active page is 25)
  // Output: 1 ... 25 ... 50
  else {
    return [1, '...', c, '...', t];
  }
});
// ------------------------------

// Select All Logic
const isAllSelected = computed({
  get: () => {
    if (paginatedData.value.length === 0) return false;
    return paginatedData.value.every(row => selectedIds.value.includes(row[props.idKey]));
  },
  set: (value) => {
    if (value) {
      const newSelections = paginatedData.value.map(r => r[props.idKey]);
      selectedIds.value = [...new Set([...selectedIds.value, ...newSelections])];
    } else {
      const currentPageIds = paginatedData.value.map(r => r[props.idKey]);
      selectedIds.value = selectedIds.value.filter(id => !currentPageIds.includes(id));
    }
  }
});

// Watchers to reset state cleanly
watch(() => props.data, () => {
  currentPage.value = 1;
  selectedIds.value = [];
});

watch(itemsPerPage, () => {
  currentPage.value = 1;
});

watch(totalPages, (newTotal) => {
  if (currentPage.value > newTotal) {
    currentPage.value = newTotal || 1;
  }
});

// Method to expose to parent
const clearSelection = () => {
  selectedIds.value = [];
};
</script>