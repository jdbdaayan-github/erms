<template>
  <div class="space-y-6 pb-12">
    <header class="flex flex-col md:flex-row md:items-center justify-between gap-4">
      <div>
        <h2 class="text-xl font-bold tracking-tight text-slate-900">Offices Directory</h2>
        <p class="text-xs text-slate-500">Manage central, regional, and branch offices.</p>
      </div>
      <div class="flex gap-2">
        <button class="bg-white border border-slate-200 px-3 py-1.5 rounded-lg text-[10px] font-bold hover:bg-slate-50 transition-colors shadow-sm flex items-center gap-1.5">
          <Download class="w-3 h-3" /> Export CSV
        </button>
        <button class="bg-emerald-600 text-white px-3 py-1.5 rounded-lg text-[10px] font-bold hover:bg-emerald-700 transition-colors shadow-sm flex items-center gap-1.5">
          <Plus class="w-3 h-3" /> Add Office
        </button>
      </div>
    </header>

    <DataTable 
      :data="filteredOffices" 
      :columns="tableColumns" 
      id-key="office_id"
    >
      <template #toolbar>
        <div class="relative w-full md:w-96">
          <Search class="absolute left-3 top-2.5 h-4 w-4 text-slate-400" />
          <input 
            v-model="searchQuery" 
            type="text" 
            placeholder="Search by office code or name..." 
            class="block w-full pl-9 pr-3 py-2 border border-slate-200 rounded-lg text-xs focus:ring-emerald-500 focus:border-emerald-500 outline-none transition-colors"
          >
        </div>
        
        <div class="relative flex-1 md:flex-none">
          <select v-model="filterRegion" class="block w-full pl-3 pr-8 py-2 border border-slate-200 rounded-lg text-xs appearance-none focus:ring-emerald-500 focus:border-emerald-500 bg-white outline-none cursor-pointer">
            <option value="">All Regions</option>
            <option v-for="region in regionsList" :key="region.region_id" :value="region.region_id">
              {{ region.region_code }}
            </option>
          </select>
          <Filter class="absolute right-2.5 top-2.5 h-3 w-3 text-slate-400 pointer-events-none" />
        </div>
      </template>

      <template #bulk-actions="{ selectedIds, clearSelection }">
        <button @click="handleBulkDelete(selectedIds, clearSelection)" class="bg-red-50 border border-red-100 text-red-600 px-3 py-1.5 rounded-lg text-[10px] font-bold hover:bg-red-100 transition-colors shadow-sm flex items-center gap-1.5">
          <Trash2 class="w-3 h-3" /> Delete
        </button>
        <button @click="clearSelection()" class="bg-white border border-slate-200 text-slate-500 px-3 py-1.5 rounded-lg text-[10px] font-bold hover:bg-slate-50 transition-colors shadow-sm">
          Cancel
        </button>
      </template>

      <template #cell-office_code="{ row }">
        <div class="px-2 py-1 bg-slate-100 border border-slate-200 rounded text-[10px] font-mono font-bold text-slate-700 w-fit whitespace-nowrap">
          {{ row.office_code }}
        </div>
      </template>

      <template #cell-office_name="{ row }">
        <div class="text-xs font-bold text-slate-900 leading-tight">
          {{ row.office_name }}
        </div>
      </template>

      <template #cell-region="{ row }">
        <div class="flex items-center gap-1.5" v-if="row.region">
          <Map class="w-3.5 h-3.5 text-emerald-600" />
          <span class="text-[11px] font-medium text-slate-700">{{ row.region.region_name }}</span>
        </div>
        <span v-else class="text-[11px] text-slate-400 italic">Unassigned</span>
      </template>

      <template #cell-actions="{ row }">
        <div class="flex items-center justify-end gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
          <button class="p-1.5 text-slate-400 hover:text-blue-600 hover:bg-blue-50 rounded transition-colors" title="Edit">
            <Edit2 class="w-3.5 h-3.5" />
          </button>
          <button @click="deleteSingleOffice(row.office_id)" class="p-1.5 text-slate-400 hover:text-red-600 hover:bg-red-50 rounded transition-colors" title="Delete">
            <Trash2 class="w-3.5 h-3.5" />
          </button>
        </div>
      </template>

      <template #empty>
        <div v-if="isLoading" class="flex flex-col items-center justify-center py-8">
          <div class="animate-spin rounded-full h-6 w-6 border-b-2 border-emerald-500 mb-2"></div>
          <p class="text-slate-500 text-[10px]">Loading offices...</p>
        </div>
        <div v-else class="text-center py-4">
          <Building2 class="w-6 h-6 mx-auto text-slate-400 mb-2" />
          <p class="text-slate-600 font-medium text-xs">No offices found.</p>
        </div>
      </template>
    </DataTable>
  </div>
</template>

<script setup lang="ts">
import { ref, computed, onMounted } from 'vue';
import { 
  Plus, Download, Search, Filter, Edit2, Trash2, Building2, Map 
} from 'lucide-vue-next';
import axios from '@/services/axios';
import DataTable from '@/components/DataTable.vue';

// --- State ---
const allOffices = ref<any[]>([]);
const regionsList = ref<any[]>([]); 
const isLoading = ref(false);
const searchQuery = ref('');
const filterRegion = ref<number | ''>('');

// Updated Table Definition: Separated Code and Name, Removed ID
const tableColumns = [
  { key: 'office_code', label: 'Code' },
  { key: 'office_name', label: 'Office Name' },
  { key: 'region', label: 'Assigned Region' },
  { key: 'actions', label: 'Actions', align: 'right' as const }
];

// --- Data Fetching ---
const fetchData = async () => {
  isLoading.value = true;
  try {
    const [officesRes, regionsRes] = await Promise.all([
      axios.get('/api/offices'), 
      axios.get('/api/regions')
    ]);
    
    allOffices.value = officesRes.data.data || officesRes.data;
    regionsList.value = regionsRes.data.data || regionsRes.data;
  } catch (error) {
    console.error("Fetch Error:", error);
    alert("Failed to load data.");
  } finally {
    isLoading.value = false;
  }
};

onMounted(() => {
  fetchData();
});

// --- Computed Filtering ---
const filteredOffices = computed(() => {
  if (!Array.isArray(allOffices.value)) return [];

  return allOffices.value.filter(item => {
    const searchLower = searchQuery.value.toLowerCase();
    const nameMatch = item.office_name?.toLowerCase().includes(searchLower) ?? false;
    const codeMatch = item.office_code?.toLowerCase().includes(searchLower) ?? false;
    const matchesSearch = nameMatch || codeMatch;

    const matchesRegion = filterRegion.value === '' || Number(item.region_id) === Number(filterRegion.value);

    return matchesSearch && matchesRegion;
  });
});

// --- Actions ---
const handleBulkDelete = async (selectedIds: any[], clearCb: () => void) => {
  const numericIds = selectedIds.map(id => Number(id));

  if (confirm(`Delete ${numericIds.length} offices permanently?`)) {
    try {
      await axios.delete('/api/offices/bulk', { data: { ids: numericIds } });
      allOffices.value = allOffices.value.filter(i => !numericIds.includes(Number(i.office_id)));
      clearCb();
    } catch (error) {
      console.error(error);
      alert("Error deleting offices.");
    }
  }
};

const deleteSingleOffice = async (id: string | number) => {
  const numericId = Number(id);
  const item = allOffices.value.find(i => Number(i.office_id) === numericId);
  
  if (confirm(`Delete office ${item?.office_code}?`)) {
    try {
      await axios.delete(`/api/offices/${numericId}`);
      allOffices.value = allOffices.value.filter(i => Number(i.office_id) !== numericId);
    } catch (error) {
      console.error(error);
      alert("Error deleting record.");
    }
  }
};
</script>