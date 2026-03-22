<template>
  <div class="space-y-6">
    <header class="flex flex-col md:flex-row md:items-center justify-between gap-4">
      <div>
        <h2 class="text-xl font-bold tracking-tight text-slate-900">Records Dashboard</h2>
        <p class="text-xs text-slate-500">Overview of your electronic records management system.</p>
      </div>
      <div class="flex gap-2">
        <button class="bg-white border border-slate-200 px-3 py-1.5 rounded-lg text-[10px] font-bold hover:bg-slate-50 transition-colors shadow-sm">
          Export Report
        </button>
        <router-link to="/add-record" class="bg-emerald-600 text-white px-3 py-1.5 rounded-lg text-[10px] font-bold hover:bg-emerald-700 transition-colors shadow-sm flex items-center gap-1.5">
          <Plus class="w-3 h-3" />
          New Record
        </router-link>
      </div>
    </header>

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
      <div v-for="stat in stats" :key="stat.label" class="bg-white p-4 rounded-xl border border-slate-200 shadow-sm hover:shadow-md transition-shadow">
        <div class="flex items-center justify-between mb-3">
          <div :class="stat.iconBg" class="p-1.5 rounded-md">
            <component :is="stat.icon" class="w-4 h-4" :class="stat.iconColor" />
          </div>
          <span class="text-[9px] font-bold text-slate-400 uppercase tracking-widest">{{ stat.trend }}</span>
        </div>
        <h3 class="text-xl font-bold text-slate-900">{{ stat.value }}</h3>
        <p class="text-[10px] text-slate-500 font-medium">{{ stat.label }}</p>
      </div>
    </div>

    <!-- Recent Records & Retention Alert -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
      <div class="lg:col-span-2 bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="p-4 border-b border-slate-100 flex items-center justify-between">
          <h3 class="font-bold text-sm text-slate-900">Recently Added Records</h3>
          <router-link to="/records" class="text-emerald-600 text-[10px] font-bold hover:underline uppercase tracking-wider">View All</router-link>
        </div>
        <div class="overflow-x-auto">
          <table class="w-full text-left border-collapse">
            <thead>
              <tr class="bg-slate-50 text-slate-500 text-[10px] uppercase tracking-widest">
                <th class="px-4 py-3 font-bold">Title</th>
                <th class="px-4 py-3 font-bold">Classification</th>
                <th class="px-4 py-3 font-bold">Date Created</th>
                <th class="px-4 py-3 font-bold">Status</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
              <tr v-for="record in recentRecords" :key="record.id" class="hover:bg-slate-50 transition-colors cursor-pointer">
                <td class="px-4 py-3">
                  <div class="text-xs font-bold text-slate-900">{{ record.title }}</div>
                  <div class="text-[9px] text-slate-400 font-mono">{{ record.id }}</div>
                </td>
                <td class="px-4 py-3">
                  <span class="px-1.5 py-0.5 rounded text-[9px] font-bold uppercase tracking-wider" 
                    :class="record.classification === 'Functional' ? 'bg-blue-50 text-blue-600' : 'bg-purple-50 text-purple-600'">
                    {{ record.classification }}
                  </span>
                </td>
                <td class="px-4 py-3 text-[10px] text-slate-600">{{ record.dateCreated }}</td>
                <td class="px-4 py-3">
                  <span class="flex items-center gap-1 text-[10px] font-bold uppercase" :class="record.status === 'Active' ? 'text-emerald-600' : 'text-slate-400'">
                    <span class="w-1 h-1 rounded-full" :class="record.status === 'Active' ? 'bg-emerald-500' : 'bg-slate-300'"></span>
                    {{ record.status }}
                  </span>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>

      <div class="space-y-6">
        <div class="bg-slate-900 text-white p-5 rounded-xl shadow-lg relative overflow-hidden">
          <div class="relative z-10">
            <h3 class="font-bold text-base mb-1">Retention Alert</h3>
            <p class="text-slate-400 text-[10px] mb-4 leading-relaxed">12 records are scheduled for disposal this month based on NAP policy.</p>
            <button class="w-full bg-emerald-500 text-white py-2 rounded-lg text-[10px] font-bold hover:bg-emerald-600 transition-colors uppercase tracking-wider">
              Review Disposal List
            </button>
          </div>
          <div class="absolute -right-2 -bottom-2 opacity-10">
            <AlertTriangle class="w-20 h-20" />
          </div>
        </div>

        <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm">
          <h3 class="font-bold text-sm text-slate-900 mb-4">Classification Mix</h3>
          <div class="space-y-4">
            <div v-for="item in mix" :key="item.label">
              <div class="flex justify-between text-[10px] mb-1">
                <span class="text-slate-500 font-medium">{{ item.label }}</span>
                <span class="font-bold text-slate-900">{{ item.value }}%</span>
              </div>
              <div class="h-1.5 bg-slate-100 rounded-full overflow-hidden">
                <div class="h-full rounded-full transition-all duration-500" :class="item.color" :style="{ width: item.value + '%' }"></div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { Plus, FileText, ShieldCheck, Clock, Trash2, AlertTriangle } from 'lucide-vue-next';

const stats = [
  { label: 'Total Records', value: '2,840', icon: FileText, iconBg: 'bg-emerald-50', iconColor: 'text-emerald-600', trend: '+12%' },
  { label: 'Active Files', value: '1,420', icon: ShieldCheck, iconBg: 'bg-blue-50', iconColor: 'text-blue-600', trend: 'Stable' },
  { label: 'Pending Disposal', value: '48', icon: Clock, iconBg: 'bg-amber-50', iconColor: 'text-amber-600', trend: 'Due soon' },
  { label: 'Disposed Records', value: '890', icon: Trash2, iconBg: 'bg-slate-100', iconColor: 'text-slate-600', trend: 'NAP Compliant' },
];

const recentRecords = [
  { id: 'REC-2024-001', title: 'Annual Financial Report 2023', classification: 'Functional', dateCreated: '2024-01-15', status: 'Active' },
  { id: 'REC-2024-002', title: 'Personnel Training Records', classification: 'General', dateCreated: '2024-02-10', status: 'Active' },
  { id: 'REC-2024-003', title: 'Procurement Guidelines v3', classification: 'Functional', dateCreated: '2024-02-28', status: 'Active' },
  { id: 'REC-2024-004', title: 'Office Memo: Holiday Schedule', classification: 'General', dateCreated: '2024-03-05', status: 'Active' },
];

const mix = [
  { label: 'Functional Records', value: 65, color: 'bg-blue-500' },
  { label: 'General Records', value: 35, color: 'bg-purple-500' },
];
</script>
