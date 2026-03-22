<template>
  <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-[500] flex items-center justify-center p-4">
    
    <div class="bg-white w-full max-w-7xl h-[85vh] rounded shadow-2xl flex flex-col overflow-hidden border border-slate-200 animate-in zoom-in-95 duration-300">
      
      <div class="px-5 py-3 border-b border-slate-100 flex items-center justify-between bg-white shrink-0">
        <div class="flex items-center gap-3">
          <div class="bg-emerald-600 p-2 rounded text-white shadow-sm">
            <UploadCloud :size="18" />
          </div>
          <div>
            <h3 class="text-base font-bold text-slate-900 tracking-tight">Upload & Index Electronic Record</h3>
            <p class="text-[9px] text-slate-500 font-bold uppercase tracking-widest">NAP ERMS Compliance Standard</p>
          </div>
        </div>
        <button @click="$emit('close')" class="p-1.5 hover:bg-slate-100 rounded-full transition-colors text-slate-400 group">
          <X :size="18" class="group-hover:rotate-90 transition-transform" />
        </button>
      </div>

      <div class="flex-1 flex overflow-hidden bg-slate-50/50">
        
        <div class="w-1/2 overflow-y-auto p-5 custom-scrollbar border-r border-slate-100 bg-white space-y-5">
          
          <section class="space-y-2.5">
            <h2 class="text-[9px] font-bold text-slate-400 uppercase tracking-widest border-b border-slate-100 pb-1.5">1. Document Capture</h2>
            
            <div 
              v-if="!selectedFile"
              @dragover.prevent="isDragging = true"
              @dragleave.prevent="isDragging = false"
              @drop.prevent="onDrop"
              @click="fileInput?.click()"
              :class="[
                'border-2 border-dashed rounded p-6 flex flex-col items-center justify-center cursor-pointer transition-all',
                isDragging ? 'border-emerald-500 bg-emerald-50' : 'border-slate-200 hover:border-emerald-300 bg-slate-50/50'
              ]"
            >
              <input type="file" ref="fileInput" class="hidden" accept="application/pdf" @change="handleFileSelect" />
              <div class="w-10 h-10 bg-white rounded-full shadow-sm flex items-center justify-center text-slate-300 mb-2 border border-slate-100">
                <UploadCloud :size="20" />
              </div>
              <p class="text-xs font-semibold text-slate-700">Click to upload or drag and drop</p>
              <p class="text-[9px] text-slate-500 mt-0.5">Accepting PDF only (max. 50MB)</p>
            </div>

            <div v-else class="flex items-center justify-between p-2 bg-emerald-50 border border-emerald-100 rounded">
              <div class="flex items-center min-w-0 px-1">
                <div class="w-8 h-8 bg-emerald-600 rounded flex items-center justify-center text-white mr-3 shrink-0 shadow-sm">
                  <FileText :size="16" />
                </div>
                <div class="min-w-0">
                  <p class="text-xs font-bold text-slate-800 truncate">{{ selectedFile.name }}</p>
                  <p class="text-[9px] text-emerald-600 font-bold uppercase">{{ (selectedFile.size / 1024 / 1024).toFixed(2) }} MB</p>
                </div>
              </div>
              <button @click="removeFile" class="p-1.5 hover:bg-white rounded-full text-emerald-400 transition-colors shadow-sm">
                <X :size="14" />
              </button>
            </div>
          </section>

          <section class="space-y-3.5">
            <h2 class="text-[9px] font-bold text-slate-400 uppercase tracking-widest border-b border-slate-100 pb-1.5">2. Basic Details</h2>
            <div class="space-y-3">
              <div>
                <label class="block text-[9px] font-bold text-slate-500 uppercase mb-1 tracking-wider">Document Title</label>
                <div class="relative">
                  <Type class="absolute left-3 top-2.5 text-slate-400" :size="14" />
                  <input v-model="docName" type="text" class="form-input text-xs" placeholder="Record name..." />
                </div>
              </div>
              <div>
                <label class="block text-[9px] font-bold text-slate-500 uppercase mb-1 tracking-wider">Abstract / Description</label>
                <div class="relative">
                  <AlignLeft class="absolute left-3 top-2.5 text-slate-400" :size="14" />
                  <textarea v-model="description" rows="2" class="form-input pl-9 text-xs resize-none" placeholder="Brief summary of the record..."></textarea>
                </div>
              </div>
            </div>
          </section>

          <section class="space-y-3.5">
            <h2 class="text-[9px] font-bold text-emerald-600 uppercase tracking-widest border-b border-emerald-100 pb-1.5">3. Classification & Record Series</h2>
            <div class="grid grid-cols-2 gap-3.5">
              <div>
                <label class="block text-[9px] font-bold text-emerald-600 uppercase mb-1 tracking-wider flex items-center justify-between">
                  Classification
                  <Loader2 v-if="isLoadingHierarchy" class="animate-spin text-emerald-500 w-3 h-3" />
                </label>
                <div class="relative">
                  <Briefcase class="absolute left-3 top-2.5 text-emerald-500" :size="14" />
                  <select 
                    v-model="selectedClassification" 
                    :disabled="isLoadingHierarchy"
                    class="form-input pl-9 bg-emerald-50/20 border-emerald-100 cursor-pointer text-xs font-medium disabled:opacity-60"
                  >
                    <option value="" disabled>{{ isLoadingHierarchy ? 'Loading Classifications...' : 'Select...' }}</option>
                    <option v-for="(_, key) in recordHierarchy" :key="key" :value="key">{{ key }}</option>
                  </select>
                </div>
              </div>
              <div>
                <label class="block text-[9px] font-bold text-emerald-600 uppercase mb-1 tracking-wider">Record Series (RDA)</label>
                <div class="relative">
                  <FolderArchive class="absolute left-3 top-2.5" :class="selectedClassification ? 'text-emerald-500' : 'text-slate-300'" :size="14" />
                  <select v-model="selectedSeries" :disabled="!selectedClassification" class="form-input pl-9 text-xs font-medium disabled:bg-slate-50 disabled:text-slate-400">
                    <option value="" disabled>Select Series...</option>
                    <option v-for="series in availableRecordSeries" :key="series" :value="series">{{ series }}</option>
                  </select>
                </div>
              </div>
            </div>

            <div v-if="selectedSeries" class="p-3 bg-slate-50 border border-slate-200 rounded space-y-3 animate-in fade-in slide-in-from-top-1">
              <div class="flex items-center gap-1.5 border-b border-slate-200 pb-1.5">
                <Database class="text-slate-400" :size="12" />
                <h3 class="text-[9px] font-bold text-slate-600 uppercase tracking-wider">Index Fields: {{ selectedSeries }}</h3>
              </div>
              <div class="grid grid-cols-2 gap-3">
                <div v-for="field in currentDataTemplate" :key="field.key">
                  <label class="block text-[9px] font-bold text-slate-500 uppercase mb-1">{{ field.label }}</label>
                  <div class="relative">
                    <component :is="field.icon" class="absolute left-3 top-2.5 text-slate-400" :size="14" />
                    <input v-model="manualIndices[field.key]" :type="field.type" class="form-input pl-9 text-xs py-1.5" />
                  </div>
                </div>
              </div>
            </div>
          </section>

          <section class="space-y-3.5 pb-4">
            <h2 class="text-[9px] font-bold text-slate-400 uppercase tracking-widest border-b border-slate-100 pb-1.5">4. NAP ERMS Compliance Metadata</h2>
            <div class="grid grid-cols-2 gap-3.5">
              <div>
                <label class="block text-[9px] font-bold text-slate-500 uppercase mb-1 tracking-wider">Originating Office</label>
                <div class="relative">
                  <Building2 class="absolute left-3 top-2.5 text-slate-400" :size="14" />
                  <input v-model="originatingOffice" type="text" class="form-input text-xs pl-9" placeholder="Department/Unit" />
                </div>
              </div>
              <div>
                <label class="block text-[9px] font-bold text-slate-500 uppercase mb-1 tracking-wider">Author / Creator</label>
                <div class="relative">
                  <User class="absolute left-3 top-2.5 text-slate-400" :size="14" />
                  <input v-model="author" type="text" class="form-input text-xs pl-9" placeholder="Person/Position" />
                </div>
              </div>
            </div>
            <div class="grid grid-cols-2 gap-3.5">
              <div>
                <label class="block text-[9px] font-bold text-slate-500 uppercase mb-1 tracking-wider">Creation Date</label>
                <div class="relative">
                  <Calendar class="absolute left-3 top-2.5 text-slate-400" :size="14" />
                  <input v-model="creationDate" type="date" class="form-input text-xs pl-9 cursor-pointer" />
                </div>
              </div>
              <div>
                <label class="block text-[9px] font-bold text-slate-500 uppercase mb-1 tracking-wider">Language</label>
                <div class="relative">
                  <Globe class="absolute left-3 top-2.5 text-slate-400" :size="14" />
                  <select v-model="language" class="form-input text-xs pl-9 cursor-pointer">
                    <option>English</option>
                    <option>Filipino</option>
                    <option>Bilingual (Eng/Fil)</option>
                  </select>
                </div>
              </div>
            </div>
            <div class="grid grid-cols-2 gap-3.5">
              <div>
                <label class="block text-[9px] font-bold text-slate-500 uppercase mb-1 tracking-wider">Security Classification</label>
                <div class="relative">
                  <ShieldAlert class="absolute left-3 top-2.5 text-slate-400" :size="14" />
                  <select v-model="securityClassification" class="form-input text-xs pl-9 cursor-pointer">
                    <option>Unclassified</option>
                    <option>Confidential</option>
                    <option>Secret</option>
                    <option>Top Secret</option>
                  </select>
                </div>
              </div>
              <div>
                <label class="block text-[9px] font-bold text-amber-600 uppercase mb-1 tracking-wider">Vital Record</label>
                <div class="relative">
                  <AlertOctagon class="absolute left-3 top-2.5 text-amber-500" :size="14" />
                  <select v-model="isVital" class="form-input text-xs pl-9 cursor-pointer border-amber-200 focus:border-amber-500 bg-amber-50/30 text-amber-900 font-medium">
                    <option value="No">No - Non-Vital</option>
                    <option value="Yes">Yes - Vital Record</option>
                  </select>
                </div>
              </div>
            </div>
            <div class="grid grid-cols-2 gap-3.5">
              <div>
                <label class="block text-[9px] font-bold text-slate-500 uppercase mb-1 tracking-wider">Retention Period (GRDS)</label>
                <div class="relative">
                  <Clock class="absolute left-3 top-2.5 text-slate-400" :size="14" />
                  <select v-model="retentionPeriod" class="form-input text-xs pl-9 cursor-pointer">
                    <option>1 Year</option>
                    <option>3 Years</option>
                    <option>5 Years</option>
                    <option>10 Years</option>
                    <option>Permanent</option>
                  </select>
                </div>
              </div>
              <div>
                <label class="block text-[9px] font-bold text-slate-500 uppercase mb-1 tracking-wider">Disposal Action</label>
                <div class="relative">
                  <Trash2 class="absolute left-3 top-2.5 text-slate-400" :size="14" />
                  <select v-model="disposalAction" class="form-input text-xs pl-9 cursor-pointer">
                    <option>Archival (Transfer to NAP)</option>
                    <option>Destruction</option>
                    <option>Permanent In-House</option>
                  </select>
                </div>
              </div>
            </div>
          </section>
        </div>

        <div class="w-1/2 flex flex-col bg-slate-100/70">
          <div class="px-4 py-2 border-b border-slate-200 flex items-center justify-between bg-white shrink-0">
            <span class="text-[9px] font-bold text-slate-500 uppercase flex items-center">
              <Eye :size="13" class="mr-1.5 text-emerald-600" /> Live Content Preview
            </span>
          </div>
          <div class="flex-1 relative flex items-center justify-center">
            <iframe v-if="previewUrl" :src="previewUrl" class="w-full h-full border-none shadow-inner"></iframe>
            <div v-else class="text-center opacity-40">
              <FileText :size="32" class="mx-auto text-slate-300 mb-2" />
              <p class="text-[10px] text-slate-500 font-bold uppercase tracking-wider">No document uploaded</p>
            </div>
          </div>
        </div>
      </div>

      <div class="px-5 py-3 border-t border-slate-200 flex justify-end gap-2 shrink-0 bg-slate-50">
        <button @click="$emit('close')" class="px-5 py-1.5 text-[11px] font-bold text-slate-500 hover:text-slate-800 transition-all">Cancel</button>
        <button 
          @click="saveRecord" 
          :disabled="!selectedFile || isLoadingHierarchy" 
          class="px-8 py-1.5 bg-emerald-600 text-white rounded shadow-lg shadow-emerald-200 font-bold text-[11px] hover:bg-emerald-700 disabled:bg-slate-300 disabled:shadow-none transition-all flex items-center gap-1.5"
        >
          <CheckCircle2 :size="14" />
          Save ERMS Record
        </button>
      </div>

    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, watch, computed, reactive, onMounted } from 'vue';
import { 
  X, UploadCloud, FileText, Type, CheckCircle2, 
  FolderArchive, Building2, Calendar, ShieldAlert, Clock, AlignLeft,
  Database, Hash, Briefcase, Eye, User, Globe, AlertOctagon, Trash2,
  Loader2 // Imported Loader icon
} from 'lucide-vue-next';

const emit = defineEmits(['close', 'saved']);

// --- ICON MAPPER ---
// Since Database will return strings like "Hash" or "Type", we need to map them back to actual Vue components
const iconMap: Record<string, any> = {
  'Hash': Hash,
  'Type': Type,
  'FileText': FileText,
  'Database': Database,
  'Building2': Building2,
  'Calendar': Calendar
};

// File State
const fileInput = ref<HTMLInputElement | null>(null);
const selectedFile = ref<File | null>(null);
const previewUrl = ref<string | null>(null);
const isDragging = ref(false);

// Metadata State
const docName = ref('');
const description = ref('');
const originatingOffice = ref('');
const author = ref('');
const creationDate = ref('');
const language = ref('English');
const securityClassification = ref('Unclassified');
const isVital = ref('No');
const retentionPeriod = ref('1 Year');
const disposalAction = ref('Destruction');

// --- DATABASE FETCHING LOGIC ---
const recordHierarchy = ref<any>({});
const isLoadingHierarchy = ref(true);

const fetchHierarchyFromDB = async () => {
  isLoadingHierarchy.value = true;
  try {
    // SIMULATE DATABASE API CALL (1.5 seconds delay)
    await new Promise(resolve => setTimeout(resolve, 1500));
    
    // MOCK RESPONSE FROM DATABASE
    // Note how "icon" is now a string name (iconName) just like JSON in a real DB
    recordHierarchy.value = {
      'Administrative': {
        'Memoranda': [{ key: 'memoNo', label: 'Memo Number', type: 'text', iconName: 'Hash' }],
        'Agency Issuances': [{ key: 'issuanceNo', label: 'Issuance Number', type: 'text', iconName: 'Hash' }]
      },
      'Finance': {
        'Disbursement Vouchers': [{ key: 'voucherNo', label: 'DV Number', type: 'text', iconName: 'Hash' }],
        'Purchase Orders': [{ key: 'poNo', label: 'PO Number', type: 'text', iconName: 'Hash' }]
      },
      'Human Resources': {
        '201 Files (Personnel)': [
          { key: 'employeeId', label: 'Employee ID Number', type: 'text', iconName: 'Hash' },
          { key: 'employeeName', label: 'Employee Full Name', type: 'text', iconName: 'Type' }
        ],
        'Leave Applications': [
          { key: 'leaveType', label: 'Type of Leave', type: 'text', iconName: 'FileText' },
          { key: 'datesCovered', label: 'Dates Covered', type: 'text', iconName: 'Calendar' }
        ]
      }
    };
  } catch (error) {
    console.error("Failed to load hierarchy from database:", error);
    alert("Error fetching database classifications.");
  } finally {
    isLoadingHierarchy.value = false;
  }
};

// Call the DB fetch when the modal mounts
onMounted(() => {
  fetchHierarchyFromDB();
});

const selectedClassification = ref('');
const selectedSeries = ref('');
const manualIndices = reactive<Record<string, string | number>>({});

// Update Computeds to use reactive recordHierarchy
const availableRecordSeries = computed(() => {
  if (!selectedClassification.value || !recordHierarchy.value) return [];
  return Object.keys(recordHierarchy.value[selectedClassification.value] || {});
});

const currentDataTemplate = computed(() => {
  if (!selectedClassification.value || !selectedSeries.value || !recordHierarchy.value) return [];
  
  const rawFields = recordHierarchy.value[selectedClassification.value][selectedSeries.value] || [];
  
  // Map the string iconName from DB back into actual Lucide Vue components
  return rawFields.map((field: any) => ({
    ...field,
    icon: iconMap[field.iconName] || FileText // Fallback to FileText if name is missing/wrong
  }));
});

watch(selectedClassification, () => { selectedSeries.value = ''; });
watch(selectedSeries, (newSeries) => {
  if (newSeries) {
    currentDataTemplate.value.forEach((field: any) => { manualIndices[field.key] = ''; });
  }
});

const handleFileSelect = (e: any) => { if (e.target.files[0]) processFile(e.target.files[0]); };
const onDrop = (e: DragEvent) => {
  isDragging.value = false;
  if (e.dataTransfer?.files[0]) processFile(e.dataTransfer.files[0]);
};

const processFile = (file: File) => {
  selectedFile.value = file;
  docName.value = file.name.replace(/\.[^/.]+$/, "");
  if (previewUrl.value) URL.revokeObjectURL(previewUrl.value);
  previewUrl.value = URL.createObjectURL(file);
};
const removeFile = () => { 
  selectedFile.value = null; 
  if (previewUrl.value) URL.revokeObjectURL(previewUrl.value);
  previewUrl.value = null; 
};

const saveRecord = () => { 
  const payload = {
    file: selectedFile.value,
    title: docName.value,
    description: description.value,
    classification: selectedClassification.value,
    series: selectedSeries.value,
    indices: { ...manualIndices },
    ermsCompliance: {
      originatingOffice: originatingOffice.value,
      author: author.value,
      creationDate: creationDate.value,
      language: language.value,
      security: securityClassification.value,
      vitalRecord: isVital.value,
      retention: retentionPeriod.value,
      disposal: disposalAction.value
    }
  };
  console.log("NAP ERMS Payload (to Database):", payload);
  alert('ERMS Record Indexed Successfully!'); 
  emit('saved', payload);
  emit('close'); 
};
</script>

<style scoped>
.form-input {
  @apply w-full pl-9 pr-3 py-1.5 bg-white border border-slate-200 rounded text-xs text-slate-800 focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500/10 outline-none transition-all placeholder:text-slate-300;
}
.custom-scrollbar::-webkit-scrollbar { width: 4px; }
.custom-scrollbar::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 10px; }
.animate-in { animation: 0.2s ease-out both; }
@keyframes zoomIn95 { from { opacity: 0; transform: scale(0.95); } to { opacity: 1; transform: scale(1); } }
</style>