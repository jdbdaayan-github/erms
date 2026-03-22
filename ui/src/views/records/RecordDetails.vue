<template>
  <div class="space-y-6 pb-12 animate-in fade-in duration-300">
    
    <header class="bg-white px-6 py-5 rounded-2xl shadow-sm border border-slate-200 flex flex-col md:flex-row md:items-start justify-between gap-4">
      <div class="flex items-start gap-4">
        <button @click="router.push('/records')" class="mt-1 p-2 bg-slate-50 text-slate-500 hover:text-slate-900 hover:bg-slate-100 rounded-xl border border-slate-200 transition-colors">
          <ArrowLeft class="w-5 h-5" />
        </button>
        
        <div>
          <div class="flex items-center gap-3 mb-1.5">
            <span class="text-xs px-2.5 py-1 bg-slate-100 text-slate-600 rounded-md font-mono font-bold tracking-tight border border-slate-200">
              {{ record?.referenceNo || 'Loading...' }}
            </span>
            <span v-if="record" class="inline-flex items-center gap-1.5 text-[10px] font-bold uppercase tracking-wider px-2 py-1 rounded-md border" :class="statusColors[record.status]">
              <span class="w-1.5 h-1.5 rounded-full" :class="statusDotColors[record.status]"></span>
              {{ record.status }}
            </span>
          </div>
          <h2 class="text-2xl font-bold tracking-tight text-slate-900">{{ record?.title || 'Loading Record...' }}</h2>
          <div class="flex items-center gap-2 mt-2 text-xs text-slate-500 font-medium">
            <span class="flex items-center gap-1"><Briefcase class="w-3.5 h-3.5 text-slate-400"/> {{ record?.classification }}</span>
            <span class="text-slate-300">•</span>
            <span class="flex items-center gap-1"><FolderArchive class="w-3.5 h-3.5 text-slate-400"/> {{ record?.recordSeries }}</span>
          </div>
        </div>
      </div>

      <div class="flex items-center gap-2">
        <button class="bg-white border border-slate-200 px-4 py-2 rounded-xl text-xs font-bold text-slate-700 hover:bg-slate-50 transition-colors shadow-sm flex items-center gap-2">
          <Download class="w-4 h-4" /> Download PDF
        </button>
        <button class="bg-emerald-600 text-white px-4 py-2 rounded-xl text-xs font-bold hover:bg-emerald-700 transition-colors shadow-sm flex items-center gap-2">
          <Edit2 class="w-4 h-4" /> Edit Record
        </button>
      </div>
    </header>

    <div v-if="isLoading" class="flex flex-col items-center justify-center py-32 space-y-4">
      <Loader2 class="w-10 h-10 text-emerald-500 animate-spin" />
      <p class="text-sm font-bold text-slate-500 animate-pulse">Retrieving vault data...</p>
    </div>

    <div v-else class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">
      
      <div class="lg:col-span-2 bg-white rounded-2xl shadow-sm border border-slate-200 flex flex-col overflow-hidden h-[85vh] sticky top-6">
        <div class="px-5 py-3 border-b border-slate-200 bg-slate-50 flex items-center justify-between shrink-0">
          <div class="flex items-center gap-2">
            <div class="w-8 h-8 rounded-lg bg-emerald-100 text-emerald-600 flex items-center justify-center">
              <FileText class="w-4 h-4" />
            </div>
            <div>
              <h3 class="text-sm font-bold text-slate-800">Document Viewer</h3>
              <p class="text-[10px] text-slate-500 font-mono">{{ record?.fileSize }}</p>
            </div>
          </div>
          <button class="p-1.5 text-slate-400 hover:text-emerald-600 hover:bg-emerald-50 rounded-lg transition-colors">
            <Maximize2 class="w-4 h-4" />
          </button>
        </div>
        
        <div class="flex-1 bg-slate-100 relative">
          <div class="absolute inset-0 flex flex-col items-center justify-center text-slate-400 space-y-4">
            <FileText class="w-24 h-24 opacity-20" />
            <div class="text-center">
              <p class="font-bold text-slate-600">PDF Rendering Engine</p>
              <p class="text-xs mt-1">{{ record?.title }}.pdf</p>
            </div>
          </div>
        </div>
      </div>

      <div class="space-y-6">
        
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-5">
          <h3 class="text-xs font-bold text-slate-400 uppercase tracking-widest flex items-center gap-1.5 mb-3 border-b border-slate-100 pb-2">
            <AlignLeft class="w-3.5 h-3.5" /> Abstract
          </h3>
          <p class="text-sm text-slate-700 leading-relaxed mb-4">
            {{ record?.description || 'No description provided for this record.' }}
          </p>
          
          <div v-if="record?.tags && record.tags.length > 0" class="flex flex-wrap gap-1.5 mt-4 pt-4 border-t border-slate-100">
            <span v-for="tag in record.tags" :key="tag" class="inline-flex items-center gap-1 px-2 py-1 bg-slate-100 text-slate-600 text-[10px] font-bold uppercase rounded-md border border-slate-200">
              <Tag class="w-3 h-3" /> {{ tag }}
            </span>
          </div>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-5">
          <h3 class="text-xs font-bold text-slate-400 uppercase tracking-widest flex items-center gap-1.5 mb-4 border-b border-slate-100 pb-2">
            <ShieldAlert class="w-3.5 h-3.5" /> Compliance Metadata
          </h3>
          <div class="space-y-4">
            <div>
              <span class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1 flex items-center gap-1.5">
                <Building2 class="w-3.5 h-3.5" /> Originating Office
              </span>
              <span class="text-sm font-bold text-slate-900">{{ record?.originatingOffice }}</span>
            </div>
            
            <div class="grid grid-cols-2 gap-4">
              <div>
                <span class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1 flex items-center gap-1.5">
                  <ShieldAlert class="w-3.5 h-3.5" /> Security Level
                </span>
                <span :class="[
                    'text-[10px] px-2 py-1 rounded-md font-bold uppercase inline-block border',
                    record?.securityClassification === 'Unclassified' ? 'bg-slate-50 text-slate-700 border-slate-200' :
                    record?.securityClassification === 'Confidential' ? 'bg-amber-50 text-amber-700 border-amber-200' :
                    'bg-red-50 text-red-700 border-red-200'
                  ]">
                  {{ record?.securityClassification }}
                </span>
              </div>
              <div>
                <span class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1 flex items-center gap-1.5">
                  <Clock class="w-3.5 h-3.5" /> Retention
                </span>
                <span class="text-sm font-bold text-slate-900">{{ record?.retentionPeriod }}</span>
              </div>
            </div>
          </div>
        </div>

        <div class="bg-emerald-50 rounded-2xl shadow-sm border border-emerald-100 p-5 relative overflow-hidden">
          <div class="absolute -right-6 -top-6 text-emerald-500/5 pointer-events-none">
            <Database class="w-32 h-32" />
          </div>
          <h3 class="text-xs font-bold text-emerald-800 uppercase tracking-widest flex items-center gap-1.5 mb-4 border-b border-emerald-200/60 pb-2 relative z-10">
            <Database class="w-3.5 h-3.5" /> Specific Indexing Fields
          </h3>
          
          <div class="space-y-3 relative z-10">
            <div v-for="(val, key) in record?.indices" :key="key" class="bg-white p-2.5 rounded-lg border border-emerald-100 shadow-sm flex flex-col">
              <span class="text-[9px] font-bold text-emerald-600/80 uppercase tracking-wider mb-0.5">{{ key }}</span>
              <span class="text-sm font-bold text-slate-900">{{ val || 'N/A' }}</span>
            </div>
            
            <div v-if="!record?.indices || Object.keys(record.indices).length === 0" class="text-center py-4 opacity-60">
              <p class="text-xs font-bold text-emerald-800">No indexing fields captured.</p>
            </div>
          </div>
        </div>

        <div class="bg-slate-900 rounded-2xl shadow-sm border border-slate-800 p-5 text-slate-300">
          <h3 class="text-xs font-bold text-slate-500 uppercase tracking-widest flex items-center gap-1.5 mb-4 border-b border-slate-800 pb-2">
            <Activity class="w-3.5 h-3.5" /> Audit Trail
          </h3>
          
          <div class="relative pl-4 space-y-6 before:absolute before:inset-y-0 before:left-[7px] before:w-[2px] before:bg-slate-800">
            
            <div class="relative">
              <div class="absolute -left-[18px] top-1 w-3 h-3 rounded-full bg-emerald-500 border-[3px] border-slate-900"></div>
              <p class="text-[10px] font-bold text-slate-500 uppercase tracking-wider mb-1">{{ record?.creationDate }}</p>
              <p class="text-sm font-medium text-white">Record Captured</p>
              <div class="flex items-center gap-2 mt-1.5">
                <div class="w-5 h-5 rounded-full bg-slate-800 flex items-center justify-center">
                  <UserCircle class="w-3 h-3 text-slate-400" />
                </div>
                <p class="text-xs">by <span class="font-bold text-emerald-400">{{ record?.createdBy }}</span></p>
              </div>
            </div>

            <div class="relative">
              <div class="absolute -left-[18px] top-1 w-3 h-3 rounded-full bg-slate-700 border-[3px] border-slate-900"></div>
              <p class="text-[10px] font-bold text-slate-500 uppercase tracking-wider mb-1">Just Now</p>
              <p class="text-sm font-medium text-white">Viewed Full Details</p>
              <p class="text-xs mt-1 text-slate-400">System generated log.</p>
            </div>

          </div>
        </div>

      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, onMounted } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import { 
  ArrowLeft, Download, Edit2, FileText, Maximize2, 
  Briefcase, FolderArchive, Building2, ShieldAlert, 
  Clock, Database, AlignLeft, Tag, UserCircle, Activity, Loader2 
} from 'lucide-vue-next';

const route = useRoute();
const router = useRouter();

const isLoading = ref(true);
const record = ref<any>(null);

// Colors matching the table design
const statusColors: Record<string, string> = { 
  'Active': 'text-emerald-700 bg-emerald-50 border-emerald-200', 
  'Archived': 'text-amber-700 bg-amber-50 border-amber-200', 
  'Disposed': 'text-slate-600 bg-slate-100 border-slate-200' 
};
const statusDotColors: Record<string, string> = { 
  'Active': 'bg-emerald-500', 
  'Archived': 'bg-amber-500', 
  'Disposed': 'bg-slate-400' 
};

// Simulate fetching record details from an API based on route.params.id
const fetchRecordDetails = async () => {
  isLoading.value = true;
  const recordId = route.params.id as string;
  
  try {
    // IN REALITY: await axios.get(`/api/records/${recordId}`);
    
    // MOCK DELAY & DATA
    await new Promise(resolve => setTimeout(resolve, 800));
    
    record.value = {
      referenceNo: recordId || 'REF-2024-0152',
      title: 'Annual Audit Report 2024',
      description: 'This document contains the comprehensive annual financial and operational audit. It includes annexes for regional offices and executive summaries for the board of directors. Handle with strict compliance to the data privacy act.',
      classification: 'Finance',
      recordSeries: 'Disbursement Vouchers',
      originatingOffice: 'Internal Audit Department',
      creationDate: '2024-03-22',
      securityClassification: 'Confidential',
      retentionPeriod: '10 Years',
      fileSize: '4.2 MB',
      status: 'Active',
      tags: ['Audit', 'Financials', 'Q1-Q4', 'Confidential'],
      createdBy: 'Juan Dela Cruz',
      indices: {
        'Voucher Number': 'DV-2024-00991',
        'Amount (PHP)': '₱1,450,000.00',
        'Payee Name': 'Tech Solutions Inc.'
      }
    };

  } catch (error) {
    alert("Error fetching record details.");
    router.push('/records'); // send back if not found
  } finally {
    isLoading.value = false;
  }
};

onMounted(() => {
  fetchRecordDetails();
});
</script>

<style scoped>
/* Ensures the sidebar can scroll independently if it gets too long on desktop */
</style>