<template>
  <div class="space-y-6 pb-12">
    <header class="flex flex-col md:flex-row md:items-center justify-between gap-4">
      <div>
        <h2 class="text-xl font-bold tracking-tight text-slate-900">Classifications Library</h2>
        <p class="text-xs text-slate-500">Manage top-level record classifications and categories.</p>
      </div>
      <div class="flex gap-2">
        <button class="bg-white border border-slate-200 px-3 py-1.5 rounded-lg text-[10px] font-bold hover:bg-slate-50 transition-colors shadow-sm flex items-center gap-1.5">
          <Download class="w-3 h-3" /> Export CSV
        </button>
        <button class="bg-emerald-600 text-white px-3 py-1.5 rounded-lg text-[10px] font-bold hover:bg-emerald-700 transition-colors shadow-sm flex items-center gap-1.5">
          <Plus class="w-3 h-3" /> Add Classification
        </button>
      </div>
    </header>

    <DataTable 
      :data="filteredClassifications" 
      :columns="tableColumns" 
      id-key="class_id"
    >
      <template #toolbar>
        <div class="relative w-full md:w-96">
          <Search class="absolute left-3 top-2.5 h-4 w-4 text-slate-400" />
          <input 
            v-model="searchQuery" 
            type="text" 
            placeholder="Search by code or name..." 
            class="block w-full pl-9 pr-3 py-2 border border-slate-200 rounded-lg text-xs focus:ring-emerald-500 focus:border-emerald-500 outline-none transition-colors"
          >
        </div>
        <div class="relative flex-1 md:flex-none">
          <select v-model="filterStatus" class="block w-full pl-3 pr-8 py-2 border border-slate-200 rounded-lg text-xs appearance-none focus:ring-emerald-500 focus:border-emerald-500 bg-white outline-none cursor-pointer">
            <option value="">All Statuses</option>
            <option value="Active">Active</option>
            <option value="Inactive">Inactive</option>
          </select>
          <Filter class="absolute right-2.5 top-2.5 h-3 w-3 text-slate-400 pointer-events-none" />
        </div>
      </template>

      <template #bulk-actions="{ selectedIds, clearSelection }">
        <button @click="handleBulkAction(selectedIds, 'Active', clearSelection)" class="bg-white border border-slate-200 text-slate-700 px-3 py-1.5 rounded-lg text-[10px] font-bold hover:bg-emerald-50 hover:text-emerald-700 transition-colors shadow-sm flex items-center gap-1.5">
          <CheckCircle2 class="w-3 h-3" /> Activate
        </button>
        <button @click="handleBulkAction(selectedIds, 'Inactive', clearSelection)" class="bg-white border border-slate-200 text-slate-700 px-3 py-1.5 rounded-lg text-[10px] font-bold hover:bg-slate-50 hover:text-amber-700 transition-colors shadow-sm flex items-center gap-1.5">
          <XCircle class="w-3 h-3" /> Deactivate
        </button>
        <button @click="handleBulkDelete(selectedIds, clearSelection)" class="bg-red-50 border border-red-100 text-red-600 px-3 py-1.5 rounded-lg text-[10px] font-bold hover:bg-red-100 transition-colors shadow-sm flex items-center gap-1.5">
          <Trash2 class="w-3 h-3" /> Delete
        </button>
        <button @click="clearSelection()" class="bg-white border border-slate-200 text-slate-500 px-3 py-1.5 rounded-lg text-[10px] font-bold hover:bg-slate-50 transition-colors shadow-sm">
          Cancel
        </button>
      </template>

     <template #cell-class_code="{ row }">
  <div class="flex items-center gap-3">
    <div class="px-2 py-1 bg-slate-100 border border-slate-200 rounded text-[10px] font-mono font-bold text-slate-700">
      {{ row.class_code }}
    </div>
    <div class="text-xs font-bold text-slate-900 leading-tight">
      {{ row.class_name }}
    </div>
  </div>
</template>

<template #cell-class_desc="{ row }">
  <div class="text-[11px] text-slate-500 truncate max-w-[250px]" :title="row.class_desc">
    {{ row.class_desc }}
  </div>
</template>

<template #cell-series_count="{ row }">
  <div class="flex items-center gap-1.5">
    <Layers class="w-3.5 h-3.5 text-emerald-600" />
    <span class="text-xs font-bold text-slate-700">{{ row.series_count }}</span>
    <span class="text-[10px] text-slate-400">Series</span>
  </div>
</template>

      <template #cell-actions="{ row }">
        <div class="flex items-center justify-end gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
          <button class="p-1.5 text-slate-400 hover:text-blue-600 hover:bg-blue-50 rounded transition-colors" title="Edit">
            <Edit2 class="w-3.5 h-3.5" />
          </button>
          <button @click="deleteSingleClassification(row.id)" class="p-1.5 text-slate-400 hover:text-red-600 hover:bg-red-50 rounded transition-colors" title="Delete">
            <Trash2 class="w-3.5 h-3.5" />
          </button>
        </div>
      </template>

      <template #empty>
        <div v-if="isLoading" class="flex flex-col items-center justify-center py-8">
          <div class="animate-spin rounded-full h-6 w-6 border-b-2 border-emerald-500 mb-2"></div>
          <p class="text-slate-500 text-[10px]">Loading library...</p>
        </div>
        <div v-else class="text-center py-4">
          <Tags class="w-6 h-6 mx-auto text-slate-400 mb-2" />
          <p class="text-slate-600 font-medium text-xs">No classifications found.</p>
        </div>
      </template>
    </DataTable>
  </div>
</template>

<script setup lang="ts">
import { ref, computed, onMounted } from 'vue';
import { 
  Plus, Download, Search, Filter, Edit2, Trash2, 
  CheckCircle2, XCircle, Layers, Tags 
} from 'lucide-vue-next';
import axios from '@/services/axios';
import DataTable from '@/components/DataTable.vue';

// --- State ---
const allClassifications = ref<any[]>([]);
const isLoading = ref(false);
const searchQuery = ref('');
const filterStatus = ref('');

// Table Definition - kailangang mag-match sa keys ng JSON mo
const tableColumns = [
  { key: 'class_code', label: 'Classification Code & Name' }, // dati: 'classification'
  { key: 'class_desc', label: 'Description' },              // dati: 'description'
  { key: 'series_count', label: 'Linked Series' },
  { key: 'actions', label: 'Actions', align: 'right' as const }
];

// --- Data Fetching ---
const fetchClassifications = async () => {
  isLoading.value = true;
  try {
    const { data } = await axios.get('api/classifications');
    allClassifications.value = data;
  } catch (error) {
    console.error("Fetch Error:", error);
    // Add toast notification here if available
  } finally {
    isLoading.value = false;
  }
};

onMounted(() => {
  fetchClassifications();
});

// --- Computed Filtering ---
const filteredClassifications = computed(() => {
  // Siguraduhin na array ito bago i-filter
  if (!Array.isArray(allClassifications.value)) return [];

  return allClassifications.value.filter(item => {
    const searchLower = searchQuery.value.toLowerCase();
    
    // GAMITIN ANG TAMA NA KEYS MULA SA JSON MO:
    const matchesSearch = 
      (item.class_name?.toLowerCase().includes(searchLower)) || 
      (item.class_code?.toLowerCase().includes(searchLower));
    
    // Dahil walang "status" field sa JSON na binigay mo, 
    // pansamantala nating i-bypass ang status filter o gumamit ng default
    const matchesStatus = filterStatus.value === '' || (item.status || 'Active') === filterStatus.value;
    
    return matchesSearch && matchesStatus;
  });
});

// --- Actions ---

// Bulk Update Status
const handleBulkAction = async (selectedIds: string[], newStatus: string, clearCb: () => void) => {
  try {
    // API Call: PATCH /classifications/bulk-status
    await axios.patch('/classifications/bulk-status', { ids: selectedIds, status: newStatus });
    
    // Update local state
    allClassifications.value = allClassifications.value.map(item => {
      if (selectedIds.includes(item.id)) return { ...item, status: newStatus };
      return item;
    });
    clearCb();
  } catch (error) {
    alert("Failed to update classifications.");
  }
};

// Bulk Delete
const handleBulkDelete = async (selectedIds: string[], clearCb: () => void) => {
  const itemsToDelete = allClassifications.value.filter(i => selectedIds.includes(i.id));
  const hasLinkedSeries = itemsToDelete.some(i => i.seriesCount > 0);

  if (hasLinkedSeries) {
    alert("Cannot delete items with linked Record Series. Please reassign them first.");
    return;
  }

  if (confirm(`Delete ${selectedIds.length} items permanently?`)) {
    try {
      await axios.delete('/classifications/bulk', { data: { ids: selectedIds } });
      allClassifications.value = allClassifications.value.filter(i => !selectedIds.includes(i.id));
      clearCb();
    } catch (error) {
      alert("Error deleting records.");
    }
  }
};

// Single Delete
const deleteSingleClassification = async (id: string) => {
  const item = allClassifications.value.find(i => i.id === id);
  if (item?.seriesCount > 0) {
    alert("Cannot delete: Item has linked Record Series.");
    return;
  }

  if (confirm(`Delete classification ${item?.code}?`)) {
    try {
      await axios.delete(`/classifications/${id}`);
      allClassifications.value = allClassifications.value.filter(i => i.id !== id);
    } catch (error) {
      alert("Error deleting record.");
    }
  }
};
</script>