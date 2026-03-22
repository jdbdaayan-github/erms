<template>
  <div class="space-y-6 overflow-hidden">
    <header class="flex flex-col md:flex-row md:items-center justify-between gap-4">
      <div>
        <h2 class="text-xl font-bold tracking-tight text-slate-900">All Records</h2>
        <p class="text-xs text-slate-500">Manage and browse your complete electronic records inventory.</p>
      </div>
      <div class="flex gap-2">
        <button class="bg-white border border-slate-200 px-3 py-1.5 rounded-lg text-[10px] font-bold hover:bg-slate-50 transition-colors shadow-sm flex items-center gap-1.5">
          <Download class="w-3 h-3" /> Export CSV
        </button>
        <button @click="isAddModalOpen = true" class="bg-emerald-600 text-white px-3 py-1.5 rounded-lg text-[10px] font-bold hover:bg-emerald-700 transition-colors shadow-sm flex items-center gap-1.5">
          <Plus class="w-3 h-3" /> New Record
        </button>
      </div>
    </header>

    <DataTable 
      :data="filteredRecords" 
      :columns="tableColumns" 
      id-key="referenceNo"
    >
      <template #toolbar>
        <div class="relative w-full md:w-96">
          <Search class="absolute left-3 top-2.5 h-4 w-4 text-slate-400" />
          <input v-model="searchQuery" type="text" placeholder="Search by title or Reference No..." class="block w-full pl-9 pr-3 py-2 border border-slate-200 rounded-lg text-xs focus:ring-emerald-500 focus:border-emerald-500 outline-none transition-colors">
        </div>
        <div class="flex gap-2 w-full md:w-auto">
          <div class="relative flex-1 md:flex-none">
            <select v-model="filterClassification" class="block w-full pl-3 pr-8 py-2 border border-slate-200 rounded-lg text-xs appearance-none focus:ring-emerald-500 focus:border-emerald-500 bg-white outline-none cursor-pointer">
              <option value="">All Classifications</option>
              <option value="Administrative">Administrative</option>
              <option value="Finance">Finance</option>
              <option value="Human Resources">Human Resources</option>
            </select>
            <Filter class="absolute right-2.5 top-2.5 h-3 w-3 text-slate-400 pointer-events-none" />
          </div>
          <div class="relative flex-1 md:flex-none">
            <select v-model="filterStatus" class="block w-full pl-3 pr-8 py-2 border border-slate-200 rounded-lg text-xs appearance-none focus:ring-emerald-500 focus:border-emerald-500 bg-white outline-none cursor-pointer">
              <option value="">All Statuses</option>
              <option value="Active">Active</option>
              <option value="Archived">Archived</option>
              <option value="Disposed">Disposed</option>
            </select>
            <Filter class="absolute right-2.5 top-2.5 h-3 w-3 text-slate-400 pointer-events-none" />
          </div>
        </div>
      </template>

      <template #bulk-actions="{ selectedIds, clearSelection }">
        <button @click="handleBulkArchive(selectedIds, clearSelection)" class="bg-white border border-slate-200 text-slate-700 px-3 py-1.5 rounded-lg text-[10px] font-bold hover:bg-slate-50 hover:text-amber-700 transition-colors shadow-sm flex items-center gap-1.5">
          <Archive class="w-3 h-3" /> Archive Selected
        </button>
        <button @click="handleBulkDelete(selectedIds, clearSelection)" class="bg-red-50 border border-red-100 text-red-600 px-3 py-1.5 rounded-lg text-[10px] font-bold hover:bg-red-100 transition-colors shadow-sm flex items-center gap-1.5">
          <Trash2 class="w-3 h-3" /> Delete Selected
        </button>
        <button @click="clearSelection()" class="bg-white border border-slate-200 text-slate-500 px-3 py-1.5 rounded-lg text-[10px] font-bold hover:bg-slate-50 transition-colors shadow-sm">
          Cancel
        </button>
      </template>

      <template #cell-referenceNo="{ row }">
        <div class="text-[10px] text-slate-900 font-mono font-bold">{{ row.referenceNo }}</div>
      </template>

      <template #cell-title="{ row }">
        <div class="text-xs font-bold text-slate-900 leading-tight">{{ row.title }}</div>
        <div class="text-[9px] text-slate-500 mt-1 flex items-center gap-1.5">
          <span class="font-bold uppercase tracking-wider" :class="row.classification === 'Finance' ? 'text-blue-600' : row.classification === 'Human Resources' ? 'text-amber-600' : 'text-emerald-600'">
            {{ row.classification }}
          </span>
          <span class="text-slate-300">•</span>
          <span>{{ row.recordSeries }}</span>
        </div>
      </template>

      <template #cell-status="{ row }">
        <span class="inline-flex items-center gap-1.5 text-[10px] font-bold uppercase tracking-wider px-2 py-1 rounded-md bg-slate-50" :class="statusColors[row.status || 'Active']">
          <span class="w-1.5 h-1.5 rounded-full" :class="statusDotColors[row.status || 'Active']"></span>
          {{ row.status }}
        </span>
      </template>

      <template #cell-dateCreated="{ row }">
        <div class="text-[10px] text-slate-900 font-medium">{{ row.creationDate }}</div>
        <div class="text-[9px] text-slate-400 mt-0.5 font-mono">{{ row.fileSize }}</div>
      </template>

      <template #cell-actions="{ row }">
        <div class="flex items-center justify-end gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
          <button @click="openViewPanel(row)" class="p-1.5 text-slate-400 hover:text-emerald-600 hover:bg-emerald-50 rounded transition-colors" title="View Details">
            <Eye class="w-3.5 h-3.5" />
          </button>
          <button class="p-1.5 text-slate-400 hover:text-blue-600 hover:bg-blue-50 rounded transition-colors" title="Edit Record">
            <Edit2 class="w-3.5 h-3.5" />
          </button>
          <button @click="deleteSingleRecord(row.referenceNo)" class="p-1.5 text-slate-400 hover:text-red-600 hover:bg-red-50 rounded transition-colors" title="Delete Record">
            <Trash2 class="w-3.5 h-3.5" />
          </button>
        </div>
      </template>
      
      <template #empty>
        <Search class="w-6 h-6 mx-auto text-slate-400 mb-2" />
        <p class="text-slate-600 font-medium text-xs">No records found matching your criteria.</p>
      </template>
    </DataTable>

    <Teleport to="body">
      <Transition
        enter-active-class="ease-out duration-200"
        enter-from-class="opacity-0"
        enter-to-class="opacity-100"
        leave-active-class="ease-in duration-150"
        leave-from-class="opacity-100"
        leave-to-class="opacity-0"
      >
        <AddRecordModal v-if="isAddModalOpen" @close="isAddModalOpen = false" />
      </Transition>

      <Transition
        enter-active-class="ease-in-out duration-300"
        enter-from-class="opacity-0"
        enter-to-class="opacity-100"
        leave-active-class="ease-in-out duration-300"
        leave-from-class="opacity-100"
        leave-to-class="opacity-0"
      >
        <div v-if="isViewPanelOpen" class="fixed inset-0 bg-slate-900/40 backdrop-blur-sm z-[200]" @click="closeViewPanel" />
      </Transition>

      <div v-if="isViewPanelOpen" class="fixed inset-0 overflow-hidden z-[210] pointer-events-none">
        <div class="absolute inset-y-0 right-0 flex max-w-full pl-10">
          <Transition
            appear
            enter-active-class="transform transition ease-in-out duration-300"
            enter-from-class="translate-x-full"
            enter-to-class="translate-x-0"
            leave-active-class="transform transition ease-in-out duration-300"
            leave-from-class="translate-x-0"
            leave-to-class="translate-x-full"
          >
            <div class="pointer-events-auto w-screen max-w-xl bg-white shadow-2xl flex flex-col h-full border-l border-slate-200">
              
              <div class="flex items-center justify-between px-6 py-4 border-b border-slate-100 bg-slate-50/50">
                <div>
                  <div class="flex items-center gap-2 mb-1">
                    <span class="text-[10px] px-2 py-0.5 bg-slate-200 text-slate-600 rounded font-mono font-bold tracking-tight">
                      {{ viewedRecord?.referenceNo }}
                    </span>
                    <span class="inline-flex items-center gap-1.5 text-[9px] font-bold uppercase tracking-wider px-1.5 py-0.5 rounded-md border" :class="statusColors[viewedRecord?.status || 'Active']">
                      <span class="w-1.5 h-1.5 rounded-full" :class="statusDotColors[viewedRecord?.status || 'Active']"></span>
                      {{ viewedRecord?.status }}
                    </span>
                  </div>
                  <h3 class="text-base font-bold text-slate-900 leading-tight">{{ viewedRecord?.title }}</h3>
                  
                  <div class="flex items-center gap-1.5 mt-2 text-[10px] text-slate-500">
                    <UserCircle class="w-3.5 h-3.5 text-slate-400" />
                    <span>Created by <span class="font-bold text-slate-700">{{ viewedRecord?.author }}</span> on {{ viewedRecord?.creationDate }}</span>
                  </div>
                </div>
                
                <button @click="closeViewPanel" class="p-2 text-slate-400 hover:text-slate-600 hover:bg-slate-200 rounded-full transition-colors self-start">
                  <X class="w-4 h-4" />
                </button>
              </div>

              <div class="flex-1 overflow-y-auto custom-scrollbar p-6 space-y-6">
                <div v-if="viewedRecord?.description" class="bg-white p-4 rounded-xl border border-slate-100 shadow-sm">
                  <h4 class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-2 flex items-center gap-1.5">
                    <AlignLeft class="w-3 h-3" /> Abstract / Description
                  </h4>
                  <p class="text-xs text-slate-700 leading-relaxed">{{ viewedRecord?.description }}</p>
                </div>

                <div class="grid grid-cols-2 gap-4 p-5 bg-slate-50 rounded-xl border border-slate-100">
                  <div class="col-span-2 border-b border-slate-200 pb-2 mb-1 flex items-center justify-between">
                     <h4 class="text-[10px] font-bold text-slate-500 uppercase tracking-widest">NAP ERMS Metadata</h4>
                     <span v-if="viewedRecord?.isVital === 'Yes'" class="text-[9px] bg-amber-100 text-amber-700 px-2 py-0.5 rounded uppercase font-bold flex items-center gap-1">
                        <AlertOctagon class="w-3 h-3" /> Vital Record
                     </span>
                  </div>
                  <div>
                    <span class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1 flex items-center gap-1"><Briefcase class="w-3 h-3" /> Classification</span>
                    <span class="text-xs font-bold text-slate-900">{{ viewedRecord?.classification }}</span>
                  </div>
                  <div>
                    <span class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1 flex items-center gap-1"><FolderArchive class="w-3 h-3" /> Record Series</span>
                    <span class="text-xs font-bold text-slate-900">{{ viewedRecord?.recordSeries }}</span>
                  </div>
                  <div>
                    <span class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1 flex items-center gap-1"><Building2 class="w-3 h-3" /> Originating Office</span>
                    <span class="text-xs font-bold text-slate-900">{{ viewedRecord?.originatingOffice }}</span>
                  </div>
                  <div>
                    <span class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1 flex items-center gap-1"><Globe class="w-3 h-3" /> Language</span>
                    <span class="text-xs font-bold text-slate-900">{{ viewedRecord?.language }}</span>
                  </div>
                  <div>
                    <span class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1 flex items-center gap-1"><ShieldAlert class="w-3 h-3" /> Security</span>
                    <span :class="['text-[10px] px-2 py-0.5 rounded-md font-bold uppercase inline-block mt-0.5', viewedRecord?.securityClassification === 'Unclassified' ? 'bg-slate-200 text-slate-700' : 'bg-red-100 text-red-700']">
                      {{ viewedRecord?.securityClassification }}
                    </span>
                  </div>
                  <div>
                    <span class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1 flex items-center gap-1"><Clock class="w-3 h-3" /> Retention</span>
                    <span class="text-xs font-bold text-slate-900">{{ viewedRecord?.retentionPeriod }}</span>
                  </div>
                  <div class="col-span-2 pt-2 border-t border-slate-200">
                    <span class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1 flex items-center gap-1"><Trash2 class="w-3 h-3" /> Disposal Action</span>
                    <span class="text-xs font-bold text-slate-900">{{ viewedRecord?.disposalAction }}</span>
                  </div>
                </div>

                <div v-if="viewedRecord?.indices && Object.keys(viewedRecord.indices).length > 0" class="p-5 bg-emerald-50 rounded-xl border border-emerald-100 shadow-sm relative overflow-hidden">
                  <div class="border-b border-emerald-200 pb-2 mb-3">
                     <h4 class="text-[10px] font-bold text-emerald-800 uppercase tracking-widest flex items-center gap-1.5"><Database class="w-3 h-3" /> Specific Indexing Fields</h4>
                  </div>
                  <div class="grid grid-cols-2 gap-4">
                    <div v-for="(val, key) in viewedRecord.indices" :key="key">
                      <span class="block text-[9px] font-bold text-emerald-600/80 uppercase tracking-wider mb-1">{{ key }}</span>
                      <span class="text-xs font-bold text-slate-900 bg-white px-2 py-1 rounded border border-emerald-100 block truncate">{{ val || 'N/A' }}</span>
                    </div>
                  </div>
                </div>

                <div>
                  <div class="flex items-center justify-between mb-2 mt-4">
                    <h4 class="text-[10px] font-bold text-slate-400 uppercase tracking-widest flex items-center gap-1.5"><FileText class="w-3.5 h-3.5" /> Document Preview</h4>
                  </div>
                  <div class="w-full h-[300px] bg-slate-100 border border-slate-200 rounded-xl flex items-center justify-center">
                    <div class="text-center">
                      <FileText class="w-12 h-12 text-slate-300 mx-auto mb-2" />
                      <p class="text-[10px] text-slate-400">PDF Viewer Placeholder</p>
                    </div>
                  </div>
                </div>
              </div>
              
              <div class="p-4 border-t border-slate-200 bg-white flex justify-between gap-2 shrink-0 items-center">
                <button @click="goToFullDetails(viewedRecord?.referenceNo)" class="px-4 py-2 bg-slate-900 text-white rounded-lg text-xs font-bold hover:bg-slate-800 flex items-center gap-1.5 shadow-sm">
                  <ExternalLink class="w-3.5 h-3.5" /> Full Details
                </button>
                <div class="flex gap-2">
                  <button class="px-4 py-2 bg-emerald-600 rounded-lg text-xs font-bold text-white hover:bg-emerald-700">Edit Metadata</button>
                </div>
              </div>

            </div>
          </Transition>
        </div>
      </div>
    </Teleport>
  </div>
</template>

<script setup lang="ts">
import { ref, computed } from 'vue';
import { useRouter } from 'vue-router';
import { 
  Plus, Download, Search, Filter, Eye, Edit2, Trash2, Archive, 
  X, FileText, Building2, Calendar, ShieldAlert, Clock, 
  Briefcase, FolderArchive, Database, AlignLeft, UserCircle, 
  ExternalLink, Globe, AlertOctagon 
} from 'lucide-vue-next';
import AddRecordModal from '@/components/modals/AddRecordModal.vue';
import DataTable from '@/components/DataTable.vue'; 

const router = useRouter();
const isAddModalOpen = ref(false);
const isViewPanelOpen = ref(false);
const viewedRecord = ref<any>(null);

const searchQuery = ref('');
const filterClassification = ref('');
const filterStatus = ref('');

const openViewPanel = (record: any) => {
  viewedRecord.value = record;
  isViewPanelOpen.value = true;
};

const closeViewPanel = () => {
  isViewPanelOpen.value = false;
  setTimeout(() => viewedRecord.value = null, 300); 
};

const goToFullDetails = (referenceNo: string) => {
  router.push(`/records/${referenceNo}`);
};

const tableColumns = [
  { key: 'referenceNo', label: 'Reference No.' },
  { key: 'title', label: 'Title & Classification' },
  { key: 'status', label: 'Status' },
  { key: 'dateCreated', label: 'Date & Size' },
  { key: 'actions', label: 'Actions', align: 'right' as const }
];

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

// --- REALISTIC ERMS MOCK DATA GENERATOR ---
const generateMockData = (count: number) => {
  const records = [];
  
  const hierarchyConfig: any = {
    'Administrative': {
      'Memoranda': { titles: ['Memo on Health Protocols', 'Notice of Mancom Meeting', 'Internal Audit Guidelines', 'Holiday Work Schedule'], idxNames: ['Memo Number', 'Subject Matter'] },
      'Agency Issuances': { titles: ['Department Order No. 12', 'Office Circular 2026', 'Advisory on Procurement', 'Policy on Remote Work'], idxNames: ['Issuance Number', 'Issuance Type'] }
    },
    'Finance': {
      'Disbursement Vouchers': { titles: ['Payment for IT Equipment', 'Travel Reimbursement - March', 'Utility Bills Payment', 'Consultancy Fee Payment'], idxNames: ['Voucher Number', 'Amount (PHP)', 'Payee Name'] },
      'Purchase Orders': { titles: ['PO for Lenovo Laptops', 'PO for Office Chairs', 'PO for Printer Ink', 'PO for Network Switch'], idxNames: ['PO Number', 'Supplier / Vendor'] }
    },
    'Human Resources': {
      '201 Files (Personnel)': { titles: ['201 File - Santos, Maria', '201 File - Reyes, Juan', '201 File - Cruz, Pedro', '201 File - Aquino, Jose'], idxNames: ['Employee ID Number', 'Employee Full Name'] },
      'Leave Applications': { titles: ['Sick Leave - Santos, M.', 'Vacation Leave - Reyes, J.', 'Maternity Leave - Cruz, A.', 'Emergency Leave - Lim, R.'], idxNames: ['Type of Leave', 'Dates Covered'] }
    }
  };

  const statuses = ['Active', 'Archived'];
  const securityClasses = ['Unclassified', 'Confidential', 'Secret'];
  const retentions = ['1 Year', '3 Years', '5 Years', '10 Years', 'Permanent'];
  const disposals = ['Archival (Transfer to NAP)', 'Destruction', 'Permanent In-House'];
  const offices = ['Office of the Director', 'Finance Division', 'HR Department', 'Admin Service', 'IT Unit'];
  const authors = ['Juan Dela Cruz', 'Maria Santos', 'Pedro Penduko', 'System Admin'];

  for (let i = 1; i <= count; i++) {
    const year = 2025 + Math.floor(Math.random() * 2);
    
    const classes = Object.keys(hierarchyConfig);
    const selectedClass = classes[Math.floor(Math.random() * classes.length)] as string;
    
    const seriesKeys = Object.keys(hierarchyConfig[selectedClass]);
    const selectedSeries = seriesKeys[Math.floor(Math.random() * seriesKeys.length)] as string;
    
    const titleOptions = hierarchyConfig[selectedClass][selectedSeries].titles;
    const docTitle = titleOptions[Math.floor(Math.random() * titleOptions.length)] as string;

    const indicesConfig = hierarchyConfig[selectedClass][selectedSeries].idxNames;
    const generatedIndices: any = {};
    
    indicesConfig.forEach((idxName: string) => {
      if (idxName.includes('Number') || idxName.includes('ID')) {
        generatedIndices[idxName] = `${year}-${String(Math.floor(Math.random() * 9999)).padStart(4, '0')}`;
      } else if (idxName.includes('Amount')) {
        generatedIndices[idxName] = (Math.random() * 50000 + 1000).toFixed(2);
      } else if (idxName.includes('Name') || idxName.includes('Supplier')) {
        generatedIndices[idxName] = ['Tech Corp Inc.', 'Office Supplies Co.', 'Juan Dela Cruz', 'Maria Santos'][Math.floor(Math.random() * 4)] as string;
      } else if (idxName.includes('Type') || idxName.includes('Subject')) {
        generatedIndices[idxName] = 'Standard Routine Document';
      } else if (idxName.includes('Date')) {
        generatedIndices[idxName] = `March ${Math.floor(Math.random() * 30) + 1}, ${year}`;
      } else {
        generatedIndices[idxName] = `Data for ${idxName}`;
      }
    });

    records.push({
      referenceNo: `REF-${year}-${String(i).padStart(4, '0')}`,
      title: docTitle,
      description: `This is an official electronic record pertaining to the ${selectedSeries.toLowerCase()} under the ${selectedClass} classification. Scanned and verified for archival.`,
      classification: selectedClass,
      recordSeries: selectedSeries,
      originatingOffice: offices[Math.floor(Math.random() * offices.length)] as string,
      author: authors[Math.floor(Math.random() * authors.length)] as string,
      creationDate: `${year}-03-${String(Math.floor(Math.random() * 28) + 1).padStart(2, '0')}`,
      language: Math.random() > 0.8 ? 'Filipino' : 'English',
      securityClassification: securityClasses[Math.floor(Math.random() * securityClasses.length)] as string,
      isVital: Math.random() > 0.85 ? 'Yes' : 'No',
      retentionPeriod: retentions[Math.floor(Math.random() * retentions.length)] as string,
      disposalAction: disposals[Math.floor(Math.random() * disposals.length)] as string,
      fileSize: `${(Math.random() * 15 + 0.1).toFixed(1)} MB`,
      status: statuses[Math.floor(Math.random() * statuses.length)] as string,
      indices: generatedIndices
    });
  }
  return records;
};

const allRecords = ref(generateMockData(25));

const filteredRecords = computed(() => {
  return allRecords.value.filter(record => {
    const matchesSearch = record.title.toLowerCase().includes(searchQuery.value.toLowerCase()) || 
                          record.referenceNo.toLowerCase().includes(searchQuery.value.toLowerCase());
    const matchesClass = filterClassification.value === '' || record.classification === filterClassification.value;
    const matchesStatus = filterStatus.value === '' || record.status === filterStatus.value;
    return matchesSearch && matchesClass && matchesStatus;
  });
});

const handleBulkArchive = (selectedIds: string[], clearCb: () => void) => {
  allRecords.value = allRecords.value.map(record => {
    if (selectedIds.includes(record.referenceNo)) return { ...record, status: 'Archived' };
    return record;
  });
  clearCb(); 
};

const handleBulkDelete = (selectedIds: string[], clearCb: () => void) => {
  if (confirm(`Delete ${selectedIds.length} records?`)) {
    allRecords.value = allRecords.value.filter(r => !selectedIds.includes(r.referenceNo));
    clearCb();
  }
};

const deleteSingleRecord = (id: string) => {
  if (confirm(`Delete ${id}?`)) {
    allRecords.value = allRecords.value.filter(r => r.referenceNo !== id);
  }
};
</script>

<style scoped>
.custom-scrollbar::-webkit-scrollbar { width: 4px; }
.custom-scrollbar::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 10px; }
</style>