<template>
  <div class="space-y-6 pb-12">
    <header class="flex flex-col md:flex-row md:items-center justify-between gap-4">
      <div>
        <h2 class="text-xl font-bold tracking-tight text-slate-900">User Management</h2>
        <p class="text-xs text-slate-500">Manage system access, roles, and personnel profiles.</p>
      </div>
      <div class="flex gap-2">
        <button class="bg-white border border-slate-200 px-3 py-1.5 rounded-lg text-[10px] font-bold hover:bg-slate-50 transition-colors shadow-sm flex items-center gap-1.5">
          <Download class="w-3 h-3" /> Export CSV
        </button>
        <button @click="openAddModal" class="bg-emerald-600 text-white px-3 py-1.5 rounded-lg text-[10px] font-bold hover:bg-emerald-700 transition-colors shadow-sm flex items-center gap-1.5">
          <Plus class="w-3 h-3" /> Add User
        </button>
      </div>
    </header>

    <DataTable 
      :data="filteredUsers" 
      :columns="tableColumns" 
      id-key="user_id"
    >
      <template #toolbar>
        <div class="relative w-full md:w-96">
          <Search class="absolute left-3 top-2.5 h-4 w-4 text-slate-400" />
          <input 
            v-model="searchQuery" 
            type="text" 
            placeholder="Search by name, username, or email..." 
            class="block w-full pl-9 pr-3 py-2 border border-slate-200 rounded-lg text-xs focus:ring-emerald-500 focus:border-emerald-500 outline-none transition-colors"
          >
        </div>
        <div class="flex gap-2 w-full md:w-auto">
          <div class="relative flex-1 md:flex-none">
            <select v-model="filterVerification" class="block w-full pl-3 pr-8 py-2 border border-slate-200 rounded-lg text-xs appearance-none focus:ring-emerald-500 focus:border-emerald-500 bg-white outline-none cursor-pointer">
              <option value="">All Accounts</option>
              <option value="Verified">Verified</option>
              <option value="Pending">Pending</option>
            </select>
            <Filter class="absolute right-2.5 top-2.5 h-3 w-3 text-slate-400 pointer-events-none" />
          </div>
        </div>
      </template>

      <template #bulk-actions="{ selectedIds, clearSelection }">
        <button @click="handleBulkDelete(selectedIds, clearSelection)" class="bg-red-50 border border-red-100 text-red-600 px-3 py-1.5 rounded-lg text-[10px] font-bold hover:bg-red-100 transition-colors shadow-sm flex items-center gap-1.5">
          <Trash2 class="w-3 h-3" /> Delete Selected
        </button>
        <button @click="clearSelection()" class="bg-white border border-slate-200 text-slate-500 px-3 py-1.5 rounded-lg text-[10px] font-bold hover:bg-slate-50 transition-colors shadow-sm">
          Cancel
        </button>
      </template>

      <template #cell-profile="{ row }">
        <div class="flex items-center gap-3">
          <div class="w-8 h-8 rounded-full bg-emerald-100 text-emerald-700 flex items-center justify-center text-xs font-bold shrink-0 uppercase">
            {{ row.name ? row.name.split(' ').map((n: string) => n[0]).join('').substring(0, 2) : 'US' }}
          </div>
          <div class="min-w-0">
            <div class="text-xs font-bold text-slate-900 leading-tight truncate">{{ row.name }}</div>
            <div class="text-[10px] text-slate-500 truncate">{{ row.email }}</div>
          </div>
        </div>
      </template>

      <template #cell-role="{ row }">
        <div class="text-xs font-bold text-slate-900 leading-tight">
          {{ row.access?.access_name || 'No Access Assigned' }}
        </div>
        <div class="text-[9px] text-slate-500 mt-0.5 flex items-center gap-1">
          <User class="w-3 h-3 text-slate-400" />
          <span>@{{ row.username }}</span>
        </div>
      </template>

      <template #cell-status="{ row }">
        <span class="inline-flex items-center gap-1.5 text-[10px] font-bold uppercase tracking-wider px-2 py-1 rounded-md" 
              :class="row.email_verified_at ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700'">
          <span class="w-1.5 h-1.5 rounded-full" 
                :class="row.email_verified_at ? 'bg-emerald-500' : 'bg-amber-500'"></span>
          {{ row.email_verified_at ? 'Verified' : 'Pending' }}
        </span>
      </template>

      <template #cell-last_login="{ row }">
        <div class="text-[10px] text-slate-900 font-medium">
          {{ row.last_login ? new Date(row.last_login).toLocaleDateString() : 'Never Logged In' }}
        </div>
      </template>

      <template #cell-actions="{ row }">
        <div class="flex items-center justify-end gap-1 opacity-0 group-hover:opacity-100 transition-opacity">
          <button @click="toggleActivation(row)" class="p-1.5 rounded transition-colors" :title="row.email_verified_at ? 'Deactivate User' : 'Activate User'" :class="row.email_verified_at ? 'text-amber-500 hover:bg-amber-50' : 'text-emerald-600 hover:bg-emerald-50'">
            <UserCheck v-if="!row.email_verified_at" class="w-3.5 h-3.5" />
            <UserX v-else class="w-3.5 h-3.5" />
          </button>

          <button @click="resetPassword(row)" class="p-1.5 text-slate-400 hover:text-indigo-600 hover:bg-indigo-50 rounded transition-colors" title="Reset Password">
            <Key class="w-3.5 h-3.5" />
          </button>

          <button @click="openEditModal(row)" class="p-1.5 text-slate-400 hover:text-blue-600 hover:bg-blue-50 rounded transition-colors" title="Edit Profile">
            <Edit2 class="w-3.5 h-3.5" />
          </button>

          <button @click="deleteSingleUser(row.user_id)" class="p-1.5 text-slate-400 hover:text-red-600 hover:bg-red-50 rounded transition-colors" title="Delete User">
            <Trash2 class="w-3.5 h-3.5" />
          </button>
        </div>
      </template>
      
      <template #empty>
        <div v-if="isLoading" class="flex flex-col items-center justify-center py-12">
          <Loader2 class="w-8 h-8 text-emerald-500 animate-spin mb-3" />
          <p class="text-slate-600 font-medium text-xs">Fetching Users...</p>
        </div>
        <div v-else class="text-center py-12">
          <Search class="w-6 h-6 mx-auto text-slate-400 mb-2" />
          <p class="text-slate-600 font-medium text-xs">No users found matching your criteria.</p>
        </div>
      </template>
    </DataTable>
    <Transition
      enter-active-class="transform ease-out duration-300 transition"
      enter-from-class="translate-y-4 opacity-0 sm:translate-y-0 sm:translate-x-4"
      enter-to-class="translate-y-0 opacity-100 sm:translate-x-0"
      leave-active-class="transition ease-in duration-200"
      leave-from-class="opacity-100"
      leave-to-class="opacity-0"
    >
      <div 
        v-if="toast.show" 
        class="fixed bottom-5 right-5 z-[300] flex items-center gap-3 px-4 py-3 rounded-xl shadow-2xl border"
        :class="toast.type === 'success' ? 'bg-emerald-600 border-emerald-500 text-white' : 'bg-red-600 border-red-500 text-white'"
      >
        <CheckCircle2 v-if="toast.type === 'success'" class="w-4 h-4" />
        <AlertTriangle v-else class="w-4 h-4" />
        <span class="text-xs font-bold tracking-wide">{{ toast.message }}</span>
      </div>
    </Transition>

    <UserModal
      :is-open="isModalOpen" 
      :editing-data="selectedUser"
      :roles="accessRoles"
      @close="isModalOpen = false"
      @saved="handleUserSaved" 
    />

    <ConfirmModal 
      :is-open="confirmModal.isOpen"
      :is-loading="confirmModal.isLoading"
      :title="confirmModal.title"
      :message="confirmModal.message"
      :type="confirmModal.type"
      :confirm-text="confirmModal.confirmText"
      @close="closeConfirmModal"
      @confirm="executeConfirmAction"
    />
  </div>
</template>

<script setup lang="ts">
import { ref, computed, onMounted } from 'vue';
import { Plus, Download, Search, Filter, Edit2, Trash2, User, Loader2, Key, UserCheck, UserX, CheckCircle2, AlertTriangle } from 'lucide-vue-next';
import axios from '@/services/axios';
import DataTable from '@/components/DataTable.vue'; 
import UserModal from '@/components/modals/UserModal.vue';
import ConfirmModal from '@/components/modals/ConfirmModal.vue'; // <-- Make sure to import it!

// --- State ---
const tableColumns = [
  { key: 'profile', label: 'User Profile' },
  { key: 'role', label: 'Role & Username' },
  { key: 'status', label: 'Account Status' },
  { key: 'last_login', label: 'Last Login' },
  { key: 'actions', label: 'Actions', align: 'right' as const }
];

const allUsers = ref<any[]>([]);
const isLoading = ref(false);
const searchQuery = ref('');
const filterVerification = ref('');
const isModalOpen = ref(false);
const selectedUser = ref<any>(null);
const accessRoles = ref<any[]>([]); 

// --- Confirm Modal State ---
const confirmModal = ref({
  isOpen: false,
  isLoading: false,
  title: '',
  message: '',
  type: 'warning' as 'activate' | 'deactivate' | 'reset' | 'delete',
  confirmText: '',
  action: null as Function | null
});
// --- Toast State ---
const toast = ref({
  show: false,
  message: '',
  type: 'success' as 'success' | 'error'
});

const showToast = (message: string, type: 'success' | 'error' = 'success') => {
  toast.value = { show: true, message, type };
  setTimeout(() => { toast.value.show = false; }, 3500); // Auto-hide after 3.5s
};

// --- Data Fetching ---
const fetchUsers = async () => {
  isLoading.value = true;
  try {
    const { data } = await axios.get('api/users'); 
    allUsers.value = data;
  } catch (error) {
    console.error("Failed to load users:", error);
  } finally {
    isLoading.value = false;
  }
};

const fetchRoles = async () => {
  try {
    const { data } = await axios.get('api/accesses');
    accessRoles.value = data.filter((role: any) => !role.deleted);
  } catch (error) {
    console.error("Failed to load roles:", error);
  }
};

onMounted(() => {
  fetchUsers();
  fetchRoles();
});

// --- User Modal Controls ---
const openAddModal = () => {
  selectedUser.value = null;
  isModalOpen.value = true;
};

const openEditModal = (row: any) => {
  selectedUser.value = row;
  isModalOpen.value = true;
};

// --- Filters ---
const filteredUsers = computed(() => {
  if (!Array.isArray(allUsers.value)) return [];

  return allUsers.value.filter(user => {
    const searchLower = searchQuery.value.toLowerCase();
    
    const matchesSearch = 
      (user.name || '').toLowerCase().includes(searchLower) || 
      (user.email || '').toLowerCase().includes(searchLower) ||
      (user.username || '').toLowerCase().includes(searchLower);
                          
    let matchesStatus = true;
    if (filterVerification.value === 'Verified') {
      matchesStatus = user.email_verified_at !== null;
    } else if (filterVerification.value === 'Pending') {
      matchesStatus = user.email_verified_at === null;
    }
    
    return matchesSearch && matchesStatus;
  });
});

const handleUserSaved = () => {
  // 1. Refresh the table data
  fetchUsers(); 
  
  // 2. Show the correct toast message
  if (selectedUser.value) {
    showToast('User profile updated successfully.');
  } else {
    showToast('New user created successfully.');
  }
};

// --- Confirm Modal Core Functions ---
const closeConfirmModal = () => {
  if (!confirmModal.value.isLoading) {
    confirmModal.value.isOpen = false;
    setTimeout(() => { confirmModal.value.action = null; }, 300);
  }
};

const executeConfirmAction = async () => {
  if (confirmModal.value.action) {
    confirmModal.value.isLoading = true;
    await confirmModal.value.action();
    confirmModal.value.isLoading = false;
    closeConfirmModal();
  }
};

// --- Action Handlers (Wired to Confirm Modal) ---
const toggleActivation = (row: any) => {
  const isActivating = !row.email_verified_at;
  confirmModal.value = {
    isOpen: true,
    isLoading: false,
    title: isActivating ? 'Activate Account' : 'Deactivate Account',
    message: isActivating 
      ? `Are you sure you want to activate ${row.name}? They will be granted access to the system.` 
      : `Are you sure you want to suspend ${row.name}? They will immediately lose access to the system.`,
    type: isActivating ? 'activate' : 'deactivate',
    confirmText: isActivating ? 'Yes, Activate' : 'Yes, Suspend',
    action: async () => {
      try {
        const { data } = await axios.patch(`api/users/${row.user_id}/toggle-status`);
        row.email_verified_at = data.email_verified_at;
        showToast(isActivating ? 'User account activated.' : 'User account suspended.');
      } catch (error) {
        showToast('Failed to update user status.', 'error');
      }
    }
  };
};

const resetPassword = (row: any) => {
  confirmModal.value = {
    isOpen: true,
    isLoading: false,
    title: 'Reset Password',
    message: `You are about to reset the password for ${row.name} (@${row.username}). Their new password will be set to "password123".`,
    type: 'reset',
    confirmText: 'Reset Password',
    action: async () => {
      try {
        await axios.post(`api/users/${row.user_id}/reset-password`);
        showToast(`Password for ${row.name} has been reset.`);
      } catch (error) {
        showToast('Failed to reset password.', 'error');
      }
    }
  };
};

const handleBulkDelete = (selectedIds: (string | number)[], clearCb: () => void) => {
  const numericIds = selectedIds.map(id => Number(id));
  confirmModal.value = {
    isOpen: true,
    isLoading: false,
    title: 'Delete Multiple Users',
    message: `You are about to permanently delete ${numericIds.length} users. This action cannot be undone.`,
    type: 'delete',
    confirmText: 'Delete Users',
    action: async () => {
      try {
        await axios.delete('api/users/bulk', { data: { ids: numericIds } });
        allUsers.value = allUsers.value.filter(u => !numericIds.includes(Number(u.user_id)));
        clearCb();
        showToast(`${numericIds.length} users deleted successfully.`);
      } catch (error) {
        showToast('Failed to delete users.', 'error');
      }
    }
  };
};

const deleteSingleUser = (id: string | number) => {
  const numericId = Number(id);
  const user = allUsers.value.find(u => Number(u.user_id) === numericId);
  confirmModal.value = {
    isOpen: true,
    isLoading: false,
    title: 'Delete User Permanently',
    message: `Are you sure you want to completely remove ${user?.name || 'this user'} from the system?`,
    type: 'delete',
    confirmText: 'Delete User',
    action: async () => {
      try {
        await axios.delete(`api/users/${numericId}`);
        allUsers.value = allUsers.value.filter(u => Number(u.user_id) !== numericId);
        showToast('User deleted successfully.');
      } catch (error) {
        showToast('Failed to delete user.', 'error');
      }
    }
  };
};
</script>