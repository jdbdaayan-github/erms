<template>
  <div class="space-y-6 pb-12">
    <header class="flex flex-col md:flex-row md:items-center justify-between gap-4">
      <div>
        <h2 class="text-xl font-bold tracking-tight text-slate-900">Regions Directory</h2>
        <p class="text-xs text-slate-500">Manage regional offices and their designated codes.</p>
      </div>
      <div class="flex gap-2">
        <button class="bg-white border border-slate-200 px-3 py-1.5 rounded-lg text-[10px] font-bold hover:bg-slate-50 transition-colors shadow-sm flex items-center gap-1.5">
          <Download class="w-3 h-3" /> Export CSV
        </button>
        <button class="bg-emerald-600 text-white px-3 py-1.5 rounded-lg text-[10px] font-bold hover:bg-emerald-700 transition-colors shadow-sm flex items-center gap-1.5">
          <Plus class="w-3 h-3" /> Add Region
        </button>
      </div>
    </header>

    <DataTable 
      :data="filteredRegions" 
      :columns="tableColumns" 
      id-key="region_id"
    >
      <template #toolbar>
        <div class="relative w-full md:w-96">
          <Search class="absolute left-3 top-2.5 h-4 w-4 text-slate-400" />
          <input 
            v-model="searchQuery" 
            type="text" 
            placeholder="Search by region code or name..." 
            class="block w-full pl-9 pr-3 py-2 border border-slate-200 rounded-lg text-xs focus:ring-emerald-500 focus:border-emerald-500 outline-none transition-colors"
          >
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

      <template #cell-region_code="{ row }">
        <div class="px-2 py-1 bg-slate-100 border border-slate-200 rounded text-[10px] font-mono font-bold text-slate-700 w-fit">
          {{ row.region_code }}
        </div>
      </template>

      <template #cell-region_name="{ row }">
        <div class="text-xs font-bold text-slate-900 leading-tight">
          {{ row.region_name }}
        </div>
      </template>

      <template #cell-offices_count="{ row }">
        <div class="flex items-center gap-1.5">
          <Building2 class="w-3.5 h-3.5 text-emerald-600" />
          <span class="text-xs font-bold text-slate-700">{{ row.offices_count || 0 }}</span>
          <span class="text-[10px] text-slate-400">Offices</span>
        </div>
      </template>

      <template #cell-actions="{ row }">
        <div class="flex items-center justify-end gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
          <button class="p-1.5 text-slate-400 hover:text-blue-600 hover:bg-blue-50 rounded transition-colors" title="Edit">
            <Edit2 class="w-3.5 h-3.5" />
          </button>
          <button @click="deleteSingleRegion(row.region_id)" class="p-1.5 text-slate-400 hover:text-red-600 hover:bg-red-50 rounded transition-colors" title="Delete">
            <Trash2 class="w-3.5 h-3.5" />
          </button>
        </div>
      </template>

      <template #empty>
        <div v-if="isLoading" class="flex flex-col items-center justify-center py-8">
          <div class="animate-spin rounded-full h-6 w-6 border-b-2 border-emerald-500 mb-2"></div>
          <p class="text-slate-500 text-[10px]">Loading regions...</p>
        </div>
        <div v-else class="text-center py-4">
          <MapPin class="w-6 h-6 mx-auto text-slate-400 mb-2" />
          <p class="text-slate-600 font-medium text-xs">No regions found.</p>
        </div>
      </template>
    </DataTable>
  </div>
</template>

<script setup lang="ts">
import { ref, computed, onMounted } from 'vue';
import { Plus, Download, Search, Edit2, Trash2, MapPin, Building2 } from 'lucide-vue-next';
import axios from '@/services/axios'; 
import DataTable from '@/components/DataTable.vue'; 

const allRegions = ref<any[]>([]);
const isLoading = ref(false);
const searchQuery = ref('');

// Updated Table Definition: Removed ID, separated Code and Name
const tableColumns = [
  { key: 'region_code', label: 'Code' },
  { key: 'region_name', label: 'Region Name' },
  { key: 'offices_count', label: 'Linked Offices' },
  { key: 'actions', label: 'Actions', align: 'right' as const }
];

const fetchRegions = async () => {
  isLoading.value = true;
  try {
    const { data } = await axios.get('/api/regions'); 
    allRegions.value = data.data || data; 
  } catch (error) {
    console.error("Fetch Error:", error);
  } finally {
    isLoading.value = false;
  }
};

onMounted(() => fetchRegions());

const filteredRegions = computed(() => {
  if (!Array.isArray(allRegions.value)) return [];
  return allRegions.value.filter(item => {
    const searchLower = searchQuery.value.toLowerCase();
    const nameMatch = item.region_name?.toLowerCase().includes(searchLower) ?? false;
    const codeMatch = item.region_code?.toLowerCase().includes(searchLower) ?? false;
    return nameMatch || codeMatch;
  });
});

const handleBulkDelete = async (selectedIds: any[], clearCb: () => void) => {
  const numericIds = selectedIds.map(id => Number(id));
  const itemsToDelete = allRegions.value.filter(i => numericIds.includes(Number(i.region_id)));
  const hasLinkedOffices = itemsToDelete.some(i => (i.offices_count || 0) > 0);

  if (hasLinkedOffices) {
    alert("Cannot delete: One or more selected regions have linked Offices.");
    return;
  }

  if (confirm(`Delete ${numericIds.length} regions permanently?`)) {
    try {
      await axios.delete('/api/regions/bulk', { data: { ids: numericIds } });
      allRegions.value = allRegions.value.filter(i => !numericIds.includes(Number(i.region_id)));
      clearCb();
    } catch (error) {
      console.error(error);
    }
  }
};

const deleteSingleRegion = async (id: string | number) => {
  const numericId = Number(id);
  const item = allRegions.value.find(i => Number(i.region_id) === numericId);
  
  if ((item?.offices_count || 0) > 0) {
    alert("Cannot delete: This region has linked Offices.");
    return;
  }

  if (confirm(`Delete region ${item?.region_code}?`)) {
    try {
      await axios.delete(`/api/regions/${numericId}`);
      allRegions.value = allRegions.value.filter(i => Number(i.region_id) !== numericId);
    } catch (error) {
      console.error(error);
    }
  }
};
</script>