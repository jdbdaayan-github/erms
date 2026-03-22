<template>
  <div class="space-y-6 pb-12">
    <header class="flex flex-col md:flex-row md:items-center justify-between gap-4">
      <div>
        <h2 class="text-xl font-bold tracking-tight text-slate-900">Record Series Library</h2>
        <p class="text-xs text-slate-500">Define and manage series under specific classifications.</p>
      </div>
      <div class="flex gap-2">
        <button class="bg-white border border-slate-200 px-3 py-1.5 rounded-lg text-[10px] font-bold hover:bg-slate-50 transition-colors shadow-sm flex items-center gap-1.5">
          <Download class="w-3 h-3" /> Export
        </button>
        <button @click="openAddModal" class="bg-emerald-600 text-white px-3 py-1.5 rounded-lg text-[10px] font-bold hover:bg-emerald-700 transition-colors shadow-sm flex items-center gap-1.5">
          <Plus class="w-3 h-3" /> Add Series
        </button>
      </div>
    </header>

    <DataTable 
      :data="filteredSeries" 
      :columns="tableColumns" 
      id-key="series_id"
    >
      <template #toolbar>
        <div class="relative w-full md:w-80">
          <Search class="absolute left-3 top-2.5 h-4 w-4 text-slate-400" />
          <input 
            v-model="searchQuery" 
            type="text" 
            placeholder="Search series name..." 
            class="block w-full pl-9 pr-3 py-2 border border-slate-200 rounded-lg text-xs focus:ring-emerald-500 focus:border-emerald-500 outline-none transition-colors"
          >
        </div>
        
        <div class="relative flex-1 md:flex-none">
          <select v-model="filterClass" class="block w-full pl-3 pr-8 py-2 border border-slate-200 rounded-lg text-xs appearance-none focus:ring-emerald-500 focus:border-emerald-500 bg-white outline-none cursor-pointer min-w-[180px]">
            <option value="">All Classifications</option>
            <option v-for="cls in classifications" :key="cls.class_id" :value="cls.class_id">
              {{ cls.class_name }}
            </option>
          </select>
          <Filter class="absolute right-2.5 top-2.5 h-3 w-3 text-slate-400 pointer-events-none" />
        </div>
      </template>

      <template #cell-series_name="{ row }">
        <div class="flex flex-col">
          <span class="text-xs font-bold text-slate-900">{{ row.series_name }}</span>
          <span class="text-[10px] text-slate-400 font-mono uppercase tracking-tighter">ID: {{ row.series_id }}</span>
        </div>
      </template>

      <template #cell-class_id="{ row }">
        <div class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-medium bg-blue-50 text-blue-700 border border-blue-100">
          {{ getClassName(row.class_id) }}
        </div>
      </template>

      <template #cell-timestamps="{ row }">
        <div class="text-[10px] text-slate-500">
          <div class="flex items-center gap-1">
            <Calendar class="w-3 h-3" /> Updated: {{ formatDate(row.updated_at) }}
          </div>
        </div>
      </template>

      <template #cell-actions="{ row }">
        <div class="flex items-center justify-end gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
          <button @click="openEditModal(row)" class="p-1.5 text-slate-400 hover:text-blue-600 hover:bg-blue-50 rounded transition-colors" title="Edit">
            <Edit2 class="w-3.5 h-3.5" />
          </button>
          <button @click="deleteSeries(row.series_id)" class="p-1.5 text-slate-400 hover:text-red-600 hover:bg-red-50 rounded transition-colors" title="Delete">
            <Trash2 class="w-3.5 h-3.5" />
          </button>
        </div>
      </template>

      <template #empty>
        <div v-if="isLoading" class="flex flex-col items-center justify-center py-12">
          <div class="animate-spin rounded-full h-6 w-6 border-b-2 border-emerald-500 mb-2"></div>
          <p class="text-slate-500 text-[10px]">Syncing with Library...</p>
        </div>
        <div v-else class="text-center py-12">
          <Layers class="w-8 h-8 mx-auto text-slate-300 mb-3" />
          <p class="text-slate-600 font-medium text-xs">No record series found.</p>
        </div>
      </template>
    </DataTable>
    <AddLibSeriesModal 
    :is-open="isModalOpen" 
    :classifications="classifications"
    @close="isModalOpen = false"
    @saved="handleNewSeries"
    />
    <EditLibSeriesModal 
  :is-open="isEditModalOpen" 
  :classifications="classifications"
  :series="selectedSeries"
  @close="isEditModalOpen = false"
  @updated="handleUpdateSuccess"
/>
<Transition 
  enter-active-class="transform ease-out duration-300 transition"
  enter-from-class="translate-y-2 opacity-0 sm:translate-y-0 sm:translate-x-2"
  enter-to-class="translate-y-0 opacity-100 sm:translate-x-0"
  leave-active-class="transition ease-in duration-100"
  leave-from-class="opacity-100"
  leave-to-class="opacity-0"
>
  <div v-if="notification.show" class="fixed bottom-5 right-5 z-[100] flex items-center gap-3 bg-emerald-600 text-white px-4 py-3 rounded-lg shadow-lg border border-emerald-500">
    <CheckCircle2 class="w-5 h-5" />
    <div class="flex flex-col">
      <span class="text-xs font-bold">{{ notification.title }}</span>
      <span class="text-[10px] opacity-90">{{ notification.message }}</span>
    </div>
  </div>
</Transition>
  </div>
</template>

<script setup lang="ts">
import { ref, computed, onMounted } from 'vue';
import { 
  Plus, Download, Search, Filter, Edit2, Trash2, 
  Layers, Calendar 
} from 'lucide-vue-next';
import axios from '@/services/axios';
import DataTable from '@/components/DataTable.vue';
import AddLibSeriesModal from '@/components/modals/AddLibSeriesModal.vue';
import EditLibSeriesModal from '@/components/modals/EditLibSeriesModal.vue';

const isModalOpen = ref(false);
const isEditModalOpen = ref(false);
const selectedSeries = ref(null);

const handleNewSeries = (newRecord: any) => {
  // Push the new record to the top of the list
  allSeries.value.unshift(newRecord);
  showSuccess('Created!', 'New record series added to the library.');
};

// --- State ---
const allSeries = ref<any[]>([]);
const classifications = ref<any[]>([]);
const isLoading = ref(false);
const searchQuery = ref('');
const filterClass = ref('');

const tableColumns = [
  { key: 'series_name', label: 'Series Name' },
  { key: 'class_id', label: 'Classification' },
  { key: 'timestamps', label: 'Last Activity' },
  { key: 'actions', label: 'Actions', align: 'right' as const }
];

// --- Data Fetching ---
const fetchData = async () => {
  isLoading.value = true;
  try {
    const [seriesRes, classRes] = await Promise.all([
      axios.get('api/record-series'),
      axios.get('api/classifications') // To get names for the class_id
    ]);
    // Filter out logically deleted records if not handled by backend
    allSeries.value = seriesRes.data.filter((s: any) => !s.deleted);
    classifications.value = classRes.data;
  } catch (error) {
    console.error("Fetch Error:", error);
  } finally {
    isLoading.value = false;
  }
};

onMounted(() => fetchData());

// --- Helper Functions ---
const getClassName = (id: number) => {
  const cls = classifications.value.find(c => c.class_id === id);
  return cls ? cls.class_name : 'Unknown Classification';
};

const formatDate = (dateStr: string) => {
  if (!dateStr) return 'N/A';
  return new Date(dateStr).toLocaleDateString('en-US', {
    month: 'short', day: 'numeric', year: 'numeric'
  });
};

// --- Filtering Logic ---
const filteredSeries = computed(() => {
  if (!Array.isArray(allSeries.value)) return [];

  return allSeries.value.filter(item => {
    const matchesSearch = item.series_name?.toLowerCase().includes(searchQuery.value.toLowerCase());
    const matchesClass = filterClass.value === '' || item.class_id === Number(filterClass.value);
    return matchesSearch && matchesClass;
  });
});

const notification = ref({
  show: false,
  title: '',
  message: ''
});

const showSuccess = (title: string, message: string) => {
  notification.value = { show: true, title, message };
  setTimeout(() => {
    notification.value.show = false;
  }, 3000); // Hide after 3 seconds
};

// --- Actions ---
const deleteSeries = async (id: number) => {
  // Find the item for the confirmation message
  const item = allSeries.value.find(s => s.series_id === id);
  const seriesName = item ? item.series_name : 'this series';

  if (confirm(`Are you sure you want to delete "${seriesName}"?`)) {
    try {
      // 1. Call the API
      await axios.delete(`api/record-series/${id}`);
      
      // 2. Update local state immediately for a snappy UI
      allSeries.value = allSeries.value.filter(s => s.series_id !== id);

      showSuccess('Deleted!', 'The record series has been removed.');
      
      // 3. Optional: Add a success toast here
      console.log("Deleted successfully");
    } catch (error: any) {
      const errorMsg = error.response?.data?.message || "Error deleting record.";
      alert(errorMsg);
    }
  }
};

const openAddModal = () => {
  isModalOpen.value = true;
};
const openEditModal = (row: any) => {
  selectedSeries.value = row; // Ipasa ang buong object sa modal
  isEditModalOpen.value = true;
};

const handleUpdateSuccess = (updatedRecord: any) => {
  // Hanapin ang index sa array at palitan ang data
  const index = allSeries.value.findIndex(s => s.series_id === updatedRecord.series_id);
  if (index !== -1) {
    allSeries.value[index] = updatedRecord;
  }
  showSuccess('Updated!', 'Changes have been saved.');
};
</script>