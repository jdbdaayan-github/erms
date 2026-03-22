<script setup lang="ts">
import { ref, onMounted } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import { 
  FileText, Library, History, Settings, Database, 
  LayoutDashboard, ChevronDown, ChevronRight, Activity, Tags, 
  Layers, Hash, User, Users, LogOut, ShieldCheck,
  MapPin, Building2 // <-- Added new icons here
} from 'lucide-vue-next';

import axios from '@/services/axios';

const route = useRoute();
const router = useRouter();

// State for the expandable Libraries menu
const isLibrariesOpen = ref(route.path.startsWith('/libraries'));

const userName = ref('');
const userRole = ref('');

onMounted(() => {
  fetchUserSession();
});

const handleLogout = async () => {
  if (confirm('Are you sure you want to logout?')) {
    try {
      // Assuming you have a logout route in Laravel
      await axios.post('/api/logout');
      window.location.href = '/login';
    } catch (error) {
      console.error('Logout failed', error);
    }
  }
};

const fetchUserSession = async () => {
  try {
    const { data } = await axios.get('/api/user');
    
    // Assign the real data to your variables
    userName.value = data.name;
    userRole.value = data.access?.access_name || 'No Role Assigned';
    
  } catch (error) {
    console.error('Failed to fetch user session. Are you logged in?');
    // Optional: Redirect to login if session is dead
    // router.push('/login'); 
  }
};
</script>

<template>
  <aside class="fixed left-0 top-0 h-full w-56 bg-slate-900 text-white p-4 z-10 hidden md:flex flex-col border-r border-slate-800 shadow-2xl">
    <div class="flex items-center gap-2.5 mb-8 px-2">
      <div class="bg-emerald-600 p-1.5 rounded-lg shadow-lg shadow-emerald-900/20">
        <Database class="w-4 h-4 text-white" />
      </div>
      <div>
        <h1 class="text-sm font-black tracking-tight leading-none">NAP ERMS</h1>
        <p class="text-[9px] text-slate-500 font-bold uppercase tracking-tighter">Enterprise Records</p>
      </div>
    </div>
    
    <nav class="flex-1 space-y-1 overflow-y-auto pr-2 custom-scrollbar">
      <router-link to="/" class="nav-item" :class="{ 'active': route.path === '/' }">
        <LayoutDashboard class="w-4 h-4" />
        <span>Dashboard</span>
      </router-link>
      
      <div class="nav-label">Main</div>
      
      <router-link to="/records" class="nav-item" :class="{ 'active': route.path === '/records' }">
        <FileText class="w-4 h-4" />
        <span>All Records</span>
      </router-link>

      <div class="nav-label">Administration</div>
      
      <router-link to="/users" class="nav-item" :class="{ 'active': route.path === '/users' }">
        <Users class="w-4 h-4" />
        <span>User Management</span>
      </router-link>

      <router-link to="/access" class="nav-item" :class="{ 'active': route.path === '/access' }">
        <ShieldCheck class="w-4 h-4" />
        <span>Access Control</span>
      </router-link>
      
      <div class="space-y-1">
        <button 
          @click="isLibrariesOpen = !isLibrariesOpen" 
          class="w-full nav-item justify-between"
          :class="{ 'active': route.path.startsWith('/libraries') }"
        >
          <div class="flex items-center gap-2.5">
            <Library class="w-4 h-4" />
            <span>Library Master</span>
          </div>
          <ChevronDown v-if="isLibrariesOpen" class="w-3 h-3 text-slate-500" />
          <ChevronRight v-else class="w-3 h-3 text-slate-500" />
        </button>
        
        <div v-show="isLibrariesOpen" class="pl-4 space-y-1 mt-1 animate-in slide-in-from-top-2 fade-in duration-200">
          <router-link to="/libraries/status" class="sub-nav-item" :class="{ 'sub-active': route.path === '/libraries/status' }">
            <Activity class="w-3.5 h-3.5" />
            <span>Status Codes</span>
          </router-link>
          
          <router-link to="/libraries/classifications" class="sub-nav-item" :class="{ 'sub-active': route.path === '/libraries/classifications' }">
            <Tags class="w-3.5 h-3.5" />
            <span>Classifications</span>
          </router-link>
          
          <router-link to="/libraries/record-series" class="sub-nav-item" :class="{ 'sub-active': route.path === '/libraries/record-series' }">
            <Layers class="w-3.5 h-3.5" />
            <span>Record Series</span>
          </router-link>

          <router-link to="/libraries/index" class="sub-nav-item" :class="{ 'sub-active': route.path === '/libraries/index' }">
            <Hash class="w-3.5 h-3.5" />
            <span>Index Registry</span>
          </router-link>

          <router-link to="/libraries/regions" class="sub-nav-item" :class="{ 'sub-active': route.path === '/libraries/regions' }">
            <MapPin class="w-3.5 h-3.5" />
            <span>Regions</span>
          </router-link>

          <router-link to="/libraries/offices" class="sub-nav-item" :class="{ 'sub-active': route.path === '/libraries/offices' }">
            <Building2 class="w-3.5 h-3.5" />
            <span>Offices</span>
          </router-link>
          </div>
      </div>

      <div class="nav-label">System</div>
      
      <router-link to="/audit" class="nav-item" :class="{ 'active': route.path === '/audit' }">
        <History class="w-4 h-4" />
        <span>Audit Trail</span>
      </router-link>
      
      <router-link to="/admin" class="nav-item" :class="{ 'active': route.path === '/admin' }">
        <Settings class="w-4 h-4" />
        <span>Configuration</span>
      </router-link>
    </nav>
    
    <div class="mt-auto pt-6 space-y-3">
      <div class="flex items-center gap-3 px-2 py-3 border-t border-slate-800/50">
        <div class="h-8 w-8 rounded-lg bg-emerald-500/10 flex items-center justify-center border border-emerald-500/20">
          <User class="w-4 h-4 text-emerald-400" />
        </div>
        <div class="flex-1 min-w-0">
          <p class="text-[11px] font-bold truncate text-slate-200 uppercase tracking-wide">{{ userName }}</p>
          <p class="text-[9px] text-slate-500 truncate font-semibold uppercase tracking-tighter">{{ userRole }}</p>
        </div>
      </div>

      <button 
        @click="handleLogout"
        class="w-full flex items-center justify-between p-3 bg-red-500/5 hover:bg-red-500/10 rounded-xl border border-red-500/10 hover:border-red-500/40 transition-all group"
      >
        <div class="text-left">
          <p class="text-[9px] text-red-400/60 group-hover:text-red-400 mb-0.5 uppercase tracking-widest font-black">End Session</p>
          <p class="text-[10px] text-slate-400 group-hover:text-slate-200 font-medium leading-tight">Secure Logout</p>
        </div>
        <LogOut class="w-4 h-4 text-slate-600 group-hover:text-red-500 transition-colors" />
      </button>
    </div>
  </aside>
</template>

<style scoped>
@import "tailwindcss";

.nav-label {
  @apply pt-5 pb-1.5 px-3 text-[9px] font-black text-slate-600 uppercase tracking-[0.15em];
}

.nav-item {
  @apply flex items-center gap-3 px-3 py-2.5 rounded-xl transition-all duration-200 text-xs font-semibold text-slate-400 hover:bg-slate-800 hover:text-slate-100 cursor-pointer;
}

.nav-item.active {
  @apply bg-emerald-600/10 text-emerald-400 shadow-sm border border-emerald-500/20;
}

.sub-nav-item {
  @apply flex items-center gap-3 px-3 py-2 rounded-lg transition-colors text-[11px] font-medium text-slate-500 hover:bg-slate-800 hover:text-slate-200;
}

.sub-active {
  @apply bg-slate-800/50 text-emerald-400 font-bold border-l-2 border-emerald-500 rounded-l-none;
}

/* Custom Scrollbar */
.custom-scrollbar::-webkit-scrollbar {
  width: 4px;
}
.custom-scrollbar::-webkit-scrollbar-track {
  @apply bg-transparent;
}
.custom-scrollbar::-webkit-scrollbar-thumb {
  @apply bg-slate-800 rounded-full;
}
</style>