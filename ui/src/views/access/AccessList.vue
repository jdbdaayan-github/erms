<template>
  <div class="space-y-6 pb-12">
    <header class="flex flex-col md:flex-row md:items-center justify-between gap-4">
      <div>
        <h2 class="text-xl font-bold tracking-tight text-slate-900">Access Control List</h2>
        <p class="text-xs text-slate-500">Define system roles and permission levels for users.</p>
      </div>
      <div class="flex gap-2">
        <button 
          @click="openAddModal" 
          :disabled="isLoading"
          class="bg-emerald-600 text-white px-3 py-1.5 rounded-lg text-[10px] font-bold hover:bg-emerald-700 disabled:opacity-50 transition-colors shadow-sm flex items-center gap-1.5"
        >
          <Plus v-if="!isLoading" class="w-3 h-3" />
          <Loader2 v-else class="w-3 h-3 animate-spin" />
          {{ isLoading ? 'Syncing...' : 'Create New Role' }}
        </button>
      </div>
    </header>

    <DataTable 
      :data="filteredAccesses" 
      :columns="tableColumns" 
      id-key="access_id"
    >
      <template #toolbar>
        <div class="relative w-full md:w-96">
          <Search class="absolute left-3 top-2.5 h-4 w-4 text-slate-400" />
          <input 
            v-model="searchQuery" 
            type="text" 
            placeholder="Search role name or description..." 
            class="block w-full pl-9 pr-3 py-2 border border-slate-200 rounded-lg text-xs focus:ring-emerald-500 focus:border-emerald-500 outline-none transition-colors"
          >
        </div>
      </template>

      <template #cell-access_name="{ row }">
        <div class="flex flex-col">
          <span class="text-xs font-bold text-slate-900">{{ row.access_name }}</span>
          <span class="text-[9px] text-slate-400 font-mono uppercase">ID: ACC-{{ row.access_id }}</span>
        </div>
      </template>

      <template #cell-access_desc="{ row }">
        <p class="text-[11px] text-slate-600 max-w-xs truncate" :title="row.access_desc">
          {{ row.access_desc || 'No description provided.' }}
        </p>
      </template>

      <template #cell-users_count="{ row }">
        <div class="flex items-center gap-1.5">
          <Users class="w-3.5 h-3.5 text-blue-600" />
          <span class="text-xs font-bold text-slate-700">{{ row.users_count || 0 }}</span>
          <span class="text-[10px] text-slate-400">Users</span>
        </div>
      </template>

      <template #cell-audit="{ row }">
        <div class="flex flex-col gap-1">
          <div class="flex items-center gap-1.5 text-[10px] text-slate-500">
            <UserCircle class="w-3 h-3 text-slate-400" />
            <span>By: {{ row.creator?.name || 'System' }}</span>
          </div>
          <div class="flex items-center gap-1.5 text-[9px] text-slate-400">
            <Clock class="w-3 h-3" />
            <span>{{ formatDate(row.created_at) }}</span>
          </div>
        </div>
      </template>

      <template #cell-actions="{ row }">
        <div class="flex items-center justify-end gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
          <button @click="openEditModal(row)" class="p-1.5 text-slate-400 hover:text-blue-600 hover:bg-blue-50 rounded transition-colors" title="Edit Role">
            <Edit2 class="w-3.5 h-3.5" />
          </button>
          <button @click="handleDelete(row)" class="p-1.5 text-slate-400 hover:text-red-600 hover:bg-red-50 rounded transition-colors" title="Delete Role">
            <Trash2 class="w-3.5 h-3.5" />
          </button>
        </div>
      </template>

      <template #empty>
        <div v-if="isLoading" class="flex flex-col items-center justify-center py-12">
          <Loader2 class="w-8 h-8 text-emerald-500 animate-spin mb-3" />
          <p class="text-slate-600 font-medium text-xs">Fetching Access Roles...</p>
        </div>
        <div v-else class="text-center py-12">
          <ShieldAlert class="w-8 h-8 mx-auto text-slate-300 mb-3" />
          <p class="text-slate-600 font-medium text-xs">No access roles found.</p>
        </div>
      </template>
    </DataTable>

    <AccessModal 
      :is-open="isModalOpen" 
      :editing-data="selectedAccess"
      @close="closeModal"
      @saved="fetchData" 
    />

    <Transition
      enter-active-class="transform ease-out duration-300 transition"
      enter-from-class="translate-y-2 opacity-0"
      enter-to-class="translate-y-0 opacity-100"
      leave-active-class="transition ease-in duration-100"
      leave-from-class="opacity-100"
      leave-to-class="opacity-0"
    >
      <div v-if="toast.show" class="fixed bottom-5 right-5 z-[200] bg-slate-900 text-white px-4 py-3 rounded-lg shadow-xl flex items-center gap-3 border border-slate-700">
        <CheckCircle2 class="w-4 h-4 text-emerald-400" />
        <span class="text-xs font-medium">{{ toast.message }}</span>
      </div>
    </Transition>
  </div>
</template>

<script setup lang="ts">
import { ref, computed, onMounted } from 'vue';
import { Plus, Search, Edit2, Trash2, UserCircle, Clock, ShieldAlert, CheckCircle2, Loader2, Users } from 'lucide-vue-next'; // Added Users icon
import axios from '@/services/axios';
import DataTable from '@/components/DataTable.vue';
import AccessModal from '@/components/modals/AccessModal.vue';

const accesses = ref<any[]>([]);
const isLoading = ref(false);
const searchQuery = ref('');
const isModalOpen = ref(false);
const selectedAccess = ref(null);
const toast = ref({ show: false, message: '' });

// Added users_count to columns
const tableColumns = [
  { key: 'access_name', label: 'Role Name' },
  { key: 'access_desc', label: 'Description' },
  { key: 'users_count', label: 'Assigned Users' }, // Matches Laravel's default withCount output
  { key: 'audit', label: 'Created Info' },
  { key: 'actions', label: 'Actions', align: 'right' as const }
];

const fetchData = async () => {
  isLoading.value = true;
  try {
    const response = await axios.get('api/accesses');
    accesses.value = response.data.filter((item: any) => !item.deleted);
  } catch (error) {
    console.error("Fetch error:", error);
  } finally {
    isLoading.value = false;
  }
};

const filteredAccesses = computed(() => {
  return accesses.value.filter(item => 
    item.access_name.toLowerCase().includes(searchQuery.value.toLowerCase()) ||
    (item.access_desc && item.access_desc.toLowerCase().includes(searchQuery.value.toLowerCase()))
  );
});

// Updated handleDelete to pass the whole row and check user count
const handleDelete = async (row: any) => {
  if (row.users_count > 0) {
    alert(`Cannot delete "${row.access_name}". It is currently assigned to ${row.users_count} user(s). Please reassign them first.`);
    return;
  }

  if (confirm(`Are you sure you want to completely remove the "${row.access_name}" role?`)) {
    try {
      await axios.delete(`api/accesses/${row.access_id}`);
      accesses.value = accesses.value.filter(a => a.access_id !== row.access_id);
      showToast('Role deleted successfully');
    } catch (e) {
      alert('Action failed. Role might be in use.');
    }
  }
};

const openAddModal = () => {
  selectedAccess.value = null;
  isModalOpen.value = true;
};

const openEditModal = (row: any) => {
  selectedAccess.value = row;
  isModalOpen.value = true;
};

const closeModal = () => {
  isModalOpen.value = false;
  selectedAccess.value = null;
};

const showToast = (msg: string) => {
  toast.value = { show: true, message: msg };
  setTimeout(() => toast.value.show = false, 3000);
};

const formatDate = (date: string) => {
  if (!date) return 'N/A';
  return new Date(date).toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' });
};

onMounted(fetchData);
</script>