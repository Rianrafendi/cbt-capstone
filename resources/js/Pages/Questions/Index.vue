<script setup>
import { ref, watch, computed } from 'vue'
import { Link, useForm, router, usePage } from '@inertiajs/vue3'
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import {
    MagnifyingGlassIcon,
    PencilSquareIcon,
    TrashIcon,
    PlusIcon,
    ArrowDownTrayIcon,
    XMarkIcon,
    CheckCircleIcon,
    BookOpenIcon,
    ChevronLeftIcon,
    ChevronRightIcon,
    EyeIcon,
    EyeSlashIcon,
    DocumentTextIcon,
    ChevronDownIcon,
    ExclamationTriangleIcon,
} from '@heroicons/vue/24/outline'

const page = usePage()

const props = defineProps({
    questions: Object,
    subjects: Array,
    classLevels: Array,
    majors: Array,
    filters: Object
})

// Filter state
const search = ref(props.filters?.search || '')
const selectedSubject = ref(props.filters?.subject || '')
const selectedClassLevel = ref(props.filters?.class_level || '')
const selectedMajor = ref(props.filters?.major || '')

// Delete form
const deleteForm = useForm({})
const importForm = useForm({ file: null })

// Modal state
const showImportModal = ref(false)
const showDeleteModal = ref(false)
const questionToDelete = ref(null)
const fileInput = ref(null)

// Bulk delete state
const selectedQuestions = ref([])
const showBulkDeleteModal = ref(false)
const showDeleteBySubjectModal = ref(false)
const showDeleteAllModal = ref(false)
const showDeleteMenu = ref(false)
const selectedSubjectForDelete = ref('')
const bulkDeleteForm = useForm({})

// Computed
const hasSelectedQuestions = computed(() => selectedQuestions.value.length > 0)

// Watch untuk filter dengan debounce
let searchTimeout
watch([search, selectedSubject, selectedClassLevel, selectedMajor], () => {
    clearTimeout(searchTimeout)
    searchTimeout = setTimeout(() => {
        router.get('/questions', {
            search: search.value,
            subject: selectedSubject.value,
            class_level: selectedClassLevel.value,
            major: selectedMajor.value
        }, { preserveState: true, replace: true })
    }, 300)
})

// Tutup dropdown saat klik di luar
const closeDropdown = (event) => {
    const dropdown = document.getElementById('delete-dropdown')
    const button = document.getElementById('delete-dropdown-button')
    if (dropdown && button && !dropdown.contains(event.target) && !button.contains(event.target)) {
        showDeleteMenu.value = false
    }
}

watch(showDeleteMenu, (val) => {
    if (val) {
        document.addEventListener('click', closeDropdown)
    } else {
        document.removeEventListener('click', closeDropdown)
    }
})

// Single delete
const confirmDelete = (question) => {
    questionToDelete.value = question
    showDeleteModal.value = true
}

const deleteQuestion = () => {
    deleteForm.delete(route('questions.destroy', questionToDelete.value.id), {
        onSuccess: () => {
            showDeleteModal.value = false
            questionToDelete.value = null
        }
    })
}

// Import
const handleFileUpload = (event) => {
    importForm.file = event.target.files[0]
}

const submitImport = () => {
    importForm.post(route('questions.import'), {
        onSuccess: () => {
            showImportModal.value = false
            importForm.reset()
            if (fileInput.value) {
                fileInput.value.value = ''
            }
        }
    })
}

// Bulk delete functions
const toggleSelectAll = () => {
    if (selectedQuestions.value.length === props.questions?.data?.length) {
        selectedQuestions.value = []
    } else {
        selectedQuestions.value = props.questions?.data?.map(q => q.id) || []
    }
}

const toggleSelect = (id) => {
    if (selectedQuestions.value.includes(id)) {
        selectedQuestions.value = selectedQuestions.value.filter(i => i !== id)
    } else {
        selectedQuestions.value.push(id)
    }
}

const deleteSelected = () => {
    if (selectedQuestions.value.length === 0) return
    
    router.post(route('questions.bulk-delete'), {
        ids: selectedQuestions.value
    }, {
        onSuccess: () => {
            showBulkDeleteModal.value = false
            selectedQuestions.value = []
            showDeleteMenu.value = false
        },
        onError: (errors) => {
            console.error('Error:', errors)
            alert('Gagal menghapus soal')
        }
    })
}

const deleteBySubject = () => {
    if (!selectedSubjectForDelete.value) return
    
    router.post(route('questions.bulk-delete'), {
        subject_id: selectedSubjectForDelete.value
    }, {
        onSuccess: () => {
            showDeleteBySubjectModal.value = false
            selectedSubjectForDelete.value = ''
            showDeleteMenu.value = false
        },
        onError: (errors) => {
            console.error('Error:', errors)
            alert('Gagal menghapus soal')
        }
    })
}

const deleteAll = () => {
    router.post(route('questions.bulk-delete'), {
        delete_all: true
    }, {
        onSuccess: () => {
            showDeleteAllModal.value = false
            showDeleteMenu.value = false
        },
        onError: (errors) => {
            console.error('Error:', errors)
            alert('Gagal menghapus semua soal')
        }
    })
}

// Helper functions
const getSubjectName = (subjectId) => {
    const subject = props.subjects?.find(s => s.id === subjectId)
    return subject?.name || 'Tanpa Mapel'
}

const getMajorClass = (major) => {
    return {
        'IPA': 'bg-purple-100 text-purple-800',
        'IPS': 'bg-orange-100 text-orange-800',
        'Bahasa': 'bg-pink-100 text-pink-800',
        'Umum': 'bg-gray-100 text-gray-800'
    }[major] || 'bg-gray-100 text-gray-800'
}

const getClassLevelClass = (classLevel) => {
    return {
        'X': 'bg-emerald-100 text-emerald-800',
        'XI': 'bg-amber-100 text-amber-800',
        'XII': 'bg-rose-100 text-rose-800'
    }[classLevel] || 'bg-gray-100 text-gray-800'
}
</script>

<template>
    <AuthenticatedLayout>
        <div class="py-6">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                
                <!-- Header -->
                <div class="flex justify-between items-center mb-6">
                    <div>
                        <h1 class="text-2xl font-semibold text-gray-900 flex items-center">
                            <DocumentTextIcon class="w-7 h-7 mr-2 text-indigo-600" />
                            Bank Soal
                        </h1>
                        <p class="mt-2 text-gray-600">Kelola soal ujian CBT</p>
                    </div>
                    <div class="flex space-x-3">
                        <!-- Dropdown Hapus Massal -->
                        <div class="relative">
                            <button id="delete-dropdown-button"
                                    @click.stop="showDeleteMenu = !showDeleteMenu" 
                                    class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 flex items-center shadow-sm">
                                <TrashIcon class="w-5 h-5 mr-2" />
                                Hapus
                                <ChevronDownIcon class="w-4 h-4 ml-1" />
                            </button>
                            
                            <div v-if="showDeleteMenu" 
                                 id="delete-dropdown"
                                 class="absolute right-0 mt-2 w-64 bg-white rounded-lg shadow-lg border border-gray-200 z-[100]">
                                <button @click.stop="showBulkDeleteModal = true; showDeleteMenu = false"
                                        :disabled="!hasSelectedQuestions"
                                        class="w-full px-4 py-3 text-left hover:bg-gray-50 flex items-center disabled:opacity-50 disabled:cursor-not-allowed rounded-t-lg">
                                    <CheckCircleIcon class="w-5 h-5 mr-2 text-red-600 flex-shrink-0" />
                                    <div>
                                        <p class="font-medium text-sm">Hapus yang Dipilih</p>
                                        <p class="text-xs text-gray-500">{{ selectedQuestions.length }} soal dipilih</p>
                                    </div>
                                </button>
                                <button @click.stop="showDeleteBySubjectModal = true; showDeleteMenu = false"
                                        class="w-full px-4 py-3 text-left hover:bg-gray-50 flex items-center border-t">
                                    <BookOpenIcon class="w-5 h-5 mr-2 text-red-600 flex-shrink-0" />
                                    <div>
                                        <p class="font-medium text-sm">Hapus per Mapel</p>
                                        <p class="text-xs text-gray-500">Pilih mata pelajaran</p>
                                    </div>
                                </button>
                                <button @click.stop="showDeleteAllModal = true; showDeleteMenu = false"
                                        class="w-full px-4 py-3 text-left hover:bg-gray-50 flex items-center border-t text-red-600 rounded-b-lg">
                                    <ExclamationTriangleIcon class="w-5 h-5 mr-2 text-red-600 flex-shrink-0" />
                                    <div>
                                        <p class="font-medium text-sm">Hapus Semua Soal</p>
                                        <p class="text-xs text-red-500">Tindakan permanen!</p>
                                    </div>
                                </button>
                            </div>
                        </div>

                        <button @click="showImportModal = true" 
                                class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 flex items-center shadow-sm">
                            <ArrowDownTrayIcon class="w-5 h-5 mr-2" />
                            Import Excel
                        </button>
                        <Link href="/questions/create" 
                              class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 flex items-center shadow-sm">
                            <PlusIcon class="w-5 h-5 mr-2" />
                            Tambah Soal
                        </Link>
                    </div>
                </div>

                <!-- Flash Messages -->
                <div v-if="page.props.flash?.success" 
                     class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded-lg flex items-center">
                    <CheckCircleIcon class="w-5 h-5 mr-2 text-green-600" />
                    {{ page.props.flash.success }}
                </div>
                <div v-if="page.props.flash?.error" 
                     class="mb-4 p-4 bg-red-100 border border-red-400 text-red-700 rounded-lg flex items-center">
                    <XMarkIcon class="w-5 h-5 mr-2 text-red-600" />
                    {{ page.props.flash.error }}
                </div>

                <!-- Filter Section -->
                <div class="bg-white rounded-lg shadow-sm p-4 mb-6 border border-gray-200">
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2 flex items-center">
                                <MagnifyingGlassIcon class="w-4 h-4 mr-1 text-gray-500" />
                                Cari Soal
                            </label>
                            <input 
                                type="text" 
                                v-model="search" 
                                placeholder="Cari pertanyaan..."
                                class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                            >
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2 flex items-center">
                                <BookOpenIcon class="w-4 h-4 mr-1 text-gray-500" />
                                Mata Pelajaran
                            </label>
                            <select v-model="selectedSubject" class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                <option value="">Semua Mapel</option>
                                <option v-for="subject in subjects" :key="subject.id" :value="subject.id">
                                    {{ subject.name }}
                                </option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Kelas</label>
                            <select v-model="selectedClassLevel" class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                <option value="">Semua Kelas</option>
                                <option v-for="level in classLevels" :key="level" :value="level">
                                    Kelas {{ level }}
                                </option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Jurusan</label>
                            <select v-model="selectedMajor" class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                <option value="">Semua Jurusan</option>
                                <option v-for="major in majors" :key="major" :value="major">
                                    {{ major }}
                                </option>
                            </select>
                        </div>
                    </div>
                    <div class="mt-4 flex justify-end">
                        <button 
                            @click="() => { search = ''; selectedSubject = ''; selectedClassLevel = ''; selectedMajor = '' }" 
                            class="px-4 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600 text-sm"
                        >
                            Reset Filter
                        </button>
                    </div>
                </div>

                <!-- Select All Bar -->
                <div v-if="questions?.data?.length > 0" class="mb-3 flex items-center justify-between">
                    <label class="flex items-center cursor-pointer">
                        <input type="checkbox" 
                               :checked="selectedQuestions.length === questions.data.length"
                               @change="toggleSelectAll"
                               class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500" />
                        <span class="ml-2 text-sm text-gray-700">
                            Pilih Semua ({{ questions.data.length }} soal)
                        </span>
                    </label>
                    <button v-if="hasSelectedQuestions" 
                            @click="selectedQuestions = []"
                            class="text-sm text-red-600 hover:text-red-800">
                        Batal Pilih
                    </button>
                </div>

                <!-- Questions List -->
                <div class="space-y-4">
                    <div v-for="question in questions?.data || []" :key="question.id" 
                         class="bg-white rounded-lg shadow-sm p-5 hover:shadow-md transition-shadow border"
                         :class="{ 'border-indigo-500 bg-indigo-50/30': selectedQuestions.includes(question.id), 'border-gray-200': !selectedQuestions.includes(question.id) }">
                        
                        <!-- Header Question -->
                        <div class="flex justify-between items-start mb-3">
                            <div class="flex items-start space-x-3 flex-1">
                                <input type="checkbox" 
                                       :checked="selectedQuestions.includes(question.id)"
                                       @change="toggleSelect(question.id)"
                                       class="mt-1 rounded border-gray-300 text-indigo-600 focus:ring-indigo-500" />
                                
                                <div class="flex-1">
                                    <div class="flex flex-wrap items-center gap-2 mb-2">
                                        <span class="px-2 py-1 text-xs rounded-full bg-blue-100 text-blue-800 flex items-center">
                                            <BookOpenIcon class="w-3 h-3 mr-1" />
                                            {{ getSubjectName(question.subject_id) }}
                                        </span>
                                        <span class="px-2 py-1 text-xs rounded-full flex items-center" :class="getClassLevelClass(question.class_level)">
                                            Kelas {{ question.class_level || '-' }}
                                        </span>
                                        <span class="px-2 py-1 text-xs rounded-full flex items-center" :class="getMajorClass(question.major)">
                                            {{ question.major || '-' }}
                                        </span>
                                    </div>
                                    <p class="text-gray-900 font-medium">{{ question.question }}</p>
                                </div>
                            </div>
                            <div class="flex space-x-3 ml-4">
                                <Link :href="`/questions/${question.id}/edit`" 
                                      class="text-indigo-600 hover:text-indigo-900 text-sm font-medium flex items-center">
                                    <PencilSquareIcon class="w-4 h-4 mr-1" />
                                    Edit
                                </Link>
                                <button @click="confirmDelete(question)" 
                                        class="text-red-600 hover:text-red-900 text-sm font-medium flex items-center">
                                    <TrashIcon class="w-4 h-4 mr-1" />
                                    Hapus
                                </button>
                            </div>
                        </div>
                        
                        <!-- Options -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-2 text-sm mt-3 pl-4 border-l-2 border-gray-200 ml-8">
                            <div :class="question.answer_key === 'A' ? 'text-green-600 font-medium' : 'text-gray-600'">
                                <span class="font-medium">A.</span> {{ question.option_a }}
                                <CheckCircleIcon v-if="question.answer_key === 'A'" class="w-4 h-4 inline ml-1 text-green-600" />
                            </div>
                            <div :class="question.answer_key === 'B' ? 'text-green-600 font-medium' : 'text-gray-600'">
                                <span class="font-medium">B.</span> {{ question.option_b }}
                                <CheckCircleIcon v-if="question.answer_key === 'B'" class="w-4 h-4 inline ml-1 text-green-600" />
                            </div>
                            <div :class="question.answer_key === 'C' ? 'text-green-600 font-medium' : 'text-gray-600'">
                                <span class="font-medium">C.</span> {{ question.option_c }}
                                <CheckCircleIcon v-if="question.answer_key === 'C'" class="w-4 h-4 inline ml-1 text-green-600" />
                            </div>
                            <div :class="question.answer_key === 'D' ? 'text-green-600 font-medium' : 'text-gray-600'">
                                <span class="font-medium">D.</span> {{ question.option_d }}
                                <CheckCircleIcon v-if="question.answer_key === 'D'" class="w-4 h-4 inline ml-1 text-green-600" />
                            </div>
                            <div v-if="question.option_e" 
                                 :class="question.answer_key === 'E' ? 'text-green-600 font-medium' : 'text-gray-600'">
                                <span class="font-medium">E.</span> {{ question.option_e }}
                                <CheckCircleIcon v-if="question.answer_key === 'E'" class="w-4 h-4 inline ml-1 text-green-600" />
                            </div>
                        </div>
                        
                        <!-- Answer Key & Explanation Preview -->
                        <div class="mt-3 pt-3 border-t border-gray-100 flex justify-between items-center ml-8">
                            <div class="flex items-center">
                                <span class="text-xs text-gray-500">Kunci Jawaban:</span>
                                <span class="ml-2 px-2 py-0.5 bg-green-100 text-green-800 rounded text-xs font-medium flex items-center">
                                    <CheckCircleIcon class="w-3 h-3 mr-1" />
                                    {{ question.answer_key }}
                                </span>
                            </div>
                            <button v-if="question.explanation" 
                                    @click="question.showExplanation = !question.showExplanation"
                                    class="text-xs text-indigo-600 hover:text-indigo-800 flex items-center">
                                <EyeIcon v-if="!question.showExplanation" class="w-4 h-4 mr-1" />
                                <EyeSlashIcon v-else class="w-4 h-4 mr-1" />
                                {{ question.showExplanation ? 'Sembunyikan' : 'Lihat' }} Pembahasan
                            </button>
                        </div>
                        
                        <!-- Explanation (Toggle) -->
                        <div v-if="question.showExplanation && question.explanation" 
                             class="mt-3 p-3 bg-gray-50 rounded-lg text-sm text-gray-700 ml-8">
                            <span class="font-medium block mb-1 flex items-center">
                                <DocumentTextIcon class="w-4 h-4 mr-1 text-indigo-600" />
                                Pembahasan:
                            </span>
                            {{ question.explanation }}
                        </div>
                    </div>

                    <!-- Empty State -->
                    <div v-if="!questions?.data || questions.data.length === 0" 
                         class="bg-white rounded-lg shadow-sm p-12 text-center border border-gray-200">
                        <DocumentTextIcon class="w-16 h-16 mx-auto mb-4 text-gray-400" />
                        <h3 class="text-lg font-medium text-gray-900 mb-2">Belum Ada Soal</h3>
                        <p class="text-gray-600 mb-4">Mulai tambahkan soal ke bank soal</p>
                        <Link href="/questions/create" 
                              class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700">
                            <PlusIcon class="w-5 h-5 mr-2" />
                            Tambah Soal Pertama
                        </Link>
                    </div>
                </div>

                <!-- Pagination -->
                <div v-if="questions?.data?.length > 0" class="mt-6 flex justify-between items-center">
                    <div class="text-sm text-gray-700">
                        Menampilkan {{ questions.from }} - {{ questions.to }} dari {{ questions.total }} soal
                    </div>
                    <div class="flex space-x-1">
                        <Link 
                            v-for="link in questions.links" 
                            :key="link.label"
                            :href="link.url || '#'"
                            class="px-3 py-1 border rounded-md text-sm flex items-center"
                            :class="{
                                'bg-indigo-600 text-white': link.active,
                                'text-gray-700 hover:bg-gray-50': !link.active,
                                'opacity-50 cursor-not-allowed': !link.url
                            }"
                        >
                            <ChevronLeftIcon v-if="link.label.includes('Previous')" class="w-4 h-4" />
                            <ChevronRightIcon v-else-if="link.label.includes('Next')" class="w-4 h-4" />
                            <span v-else v-html="link.label"></span>
                        </Link>
                    </div>
                </div>
            </div>
        </div>

        <!-- Delete Single Modal -->
        <div v-if="showDeleteModal" class="fixed inset-0 bg-gray-500 bg-opacity-75 flex items-center justify-center z-50 p-4">
            <div class="bg-white rounded-lg p-6 max-w-md w-full">
                <div class="flex items-center mb-4">
                    <div class="bg-red-100 rounded-full p-2 mr-3">
                        <TrashIcon class="w-6 h-6 text-red-600" />
                    </div>
                    <h3 class="text-lg font-medium text-gray-900">Konfirmasi Hapus</h3>
                </div>
                <p class="text-gray-600 mb-4">
                    Apakah Anda yakin ingin menghapus soal ini?
                </p>
                <p class="text-sm text-gray-500 mb-4 truncate bg-gray-50 p-3 rounded">
                    "{{ questionToDelete?.question?.substring(0, 100) }}..."
                </p>
                <div class="flex justify-end space-x-3">
                    <button @click="showDeleteModal = false" 
                            class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 flex items-center">
                        <XMarkIcon class="w-4 h-4 mr-1" />
                        Batal
                    </button>
                    <button @click="deleteQuestion" 
                            :disabled="deleteForm.processing"
                            class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 disabled:opacity-50 flex items-center">
                        <TrashIcon class="w-4 h-4 mr-1" />
                        {{ deleteForm.processing ? 'Menghapus...' : 'Hapus' }}
                    </button>
                </div>
            </div>
        </div>

        <!-- Bulk Delete Modal -->
        <div v-if="showBulkDeleteModal" class="fixed inset-0 bg-gray-500 bg-opacity-75 flex items-center justify-center z-50 p-4">
            <div class="bg-white rounded-lg max-w-md w-full p-6">
                <div class="flex items-center mb-4">
                    <div class="bg-red-100 rounded-full p-2 mr-3">
                        <TrashIcon class="w-6 h-6 text-red-600" />
                    </div>
                    <h3 class="text-lg font-medium text-gray-900">Hapus Soal Terpilih</h3>
                </div>
                <p class="text-gray-600 mb-4">
                    Apakah Anda yakin ingin menghapus <strong>{{ selectedQuestions.length }}</strong> soal yang dipilih?
                </p>
                <div class="flex justify-end space-x-3">
                    <button @click="showBulkDeleteModal = false" 
                            class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 flex items-center">
                        <XMarkIcon class="w-4 h-4 mr-1" />
                        Batal
                    </button>
                    <button @click="deleteSelected" 
                            :disabled="bulkDeleteForm.processing"
                            class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 disabled:opacity-50 flex items-center">
                        <TrashIcon class="w-4 h-4 mr-1" />
                        {{ bulkDeleteForm.processing ? 'Menghapus...' : 'Hapus' }}
                    </button>
                </div>
            </div>
        </div>

        <!-- Delete by Subject Modal -->
        <div v-if="showDeleteBySubjectModal" class="fixed inset-0 bg-gray-500 bg-opacity-75 flex items-center justify-center z-50 p-4">
            <div class="bg-white rounded-lg max-w-md w-full p-6">
                <div class="flex items-center mb-4">
                    <div class="bg-red-100 rounded-full p-2 mr-3">
                        <BookOpenIcon class="w-6 h-6 text-red-600" />
                    </div>
                    <h3 class="text-lg font-medium text-gray-900">Hapus Soal per Mata Pelajaran</h3>
                </div>
                <p class="text-gray-600 mb-4">Pilih mata pelajaran yang soalnya ingin dihapus:</p>
                <select v-model="selectedSubjectForDelete" 
                        class="w-full rounded-lg border-gray-300 mb-4">
                    <option value="">Pilih Mata Pelajaran</option>
                    <option v-for="subject in subjects" :key="subject.id" :value="subject.id">
                        {{ subject.name }}
                    </option>
                </select>
                <div class="flex justify-end space-x-3">
                    <button @click="showDeleteBySubjectModal = false" 
                            class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 flex items-center">
                        <XMarkIcon class="w-4 h-4 mr-1" />
                        Batal
                    </button>
                    <button @click="deleteBySubject" 
                            :disabled="!selectedSubjectForDelete || bulkDeleteForm.processing"
                            class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 disabled:opacity-50 flex items-center">
                        <TrashIcon class="w-4 h-4 mr-1" />
                        {{ bulkDeleteForm.processing ? 'Menghapus...' : 'Hapus' }}
                    </button>
                </div>
            </div>
        </div>

        <!-- Delete All Modal -->
        <div v-if="showDeleteAllModal" class="fixed inset-0 bg-gray-500 bg-opacity-75 flex items-center justify-center z-50 p-4">
            <div class="bg-white rounded-lg max-w2 w-full p-6">
                <div class="flex items-center mb-4">
                    <div class="bg-red-100 rounded-full p-2 mr-3">
                        <ExclamationTriangleIcon class="w-6 h-6 text-red-600" />
                    </div>
                    <h3 class="text-lg font-medium text-gray-900">Hapus Semua Soal</h3>
                </div>
                <p class="text-gray-600 mb-4">
                    <strong class="text-red-600">Peringatan!</strong> Tindakan ini akan menghapus <strong>SEMUA</strong> soal dari bank soal. Data yang dihapus tidak dapat dikembalikan!
                </p>
                <div class="bg-yellow-50 p-3 rounded-lg mb-4 text-sm text-yellow-800">
                    Pastikan Anda telah mem-backup data jika diperlukan.
                </div>
                <div class="flex justify-end space-x-3">
                    <button @click="showDeleteAllModal = false" 
                            class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 flex items-center">
                        <XMarkIcon class="w-4 h-4 mr-1" />
                        Batal
                    </button>
                    <button @click="deleteAll" 
                            :disabled="bulkDeleteForm.processing"
                            class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 disabled:opacity-50 flex items-center">
                        <TrashIcon class="w-4 h-4 mr-1" />
                        {{ bulkDeleteForm.processing ? 'Menghapus...' : 'Hapus Semua' }}
                    </button>
                </div>
            </div>
        </div>

        <!-- Import Modal -->
        <div v-if="showImportModal" class="fixed inset-0 bg-gray-500 bg-opacity-75 flex items-center justify-center z-50 p-4">
            <div class="bg-white rounded-lg max-w-3xl w-full max-h-[90vh] overflow-y-auto">
                <div class="p-6">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-lg font-medium text-gray-900 flex items-center">
                            <ArrowDownTrayIcon class="w-6 h-6 mr-2 text-green-600" />
                            Import Soal dari Excel
                        </h3>
                        <button @click="showImportModal = false" class="text-gray-400 hover:text-gray-600">
                            <XMarkIcon class="w-6 h-6" />
                        </button>
                    </div>
                    
                    <div class="mb-4 p-4 bg-blue-50 rounded-lg">
                        <h4 class="font-medium text-blue-800 mb-2">Format Kolom Excel:</h4>
                        <p class="text-xs text-blue-700 mb-2">kode_mapel, pertanyaan, opsi_a, opsi_b, opsi_c, opsi_d, opsi_e, kunci_jawaban, kelas, jurusan, pembahasan</p>
                        <p class="text-xs text-gray-600">Kode mapel: MTK, BIN, BIG, FIS, KIM, BIO, SEJ</p>
                        <p class="text-xs text-gray-600">Kelas: X, XI, XII | Jurusan: IPA, IPS, Bahasa, Umum</p>
                    </div>
                    
                    <div class="mb-4 flex justify-center">
                        <a :href="route('questions.template.download')" 
                           class="inline-flex items-center px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700">
                            <ArrowDownTrayIcon class="w-5 h-5 mr-2" />
                            Download Template Excel
                        </a>
                    </div>
                    
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Pilih File Excel</label>
                        <input type="file" @change="handleFileUpload" accept=".xlsx,.xls,.csv" ref="fileInput"
                               class="w-full border border-gray-300 rounded-lg p-2">
                        <p v-if="importForm.file" class="mt-1 text-sm text-gray-600">
                            File: {{ importForm.file.name }} ({{ (importForm.file.size / 1024).toFixed(2) }} KB)
                        </p>
                    </div>

                    <div class="flex justify-end space-x-3">
                        <button @click="showImportModal = false" 
                                class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 flex items-center">
                            <XMarkIcon class="w-4 h-4 mr-1" />
                            Batal
                        </button>
                        <button @click="submitImport" 
                                :disabled="!importForm.file || importForm.processing"
                                class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 disabled:opacity-50 flex items-center">
                            <ArrowDownTrayIcon class="w-4 h-4 mr-1" />
                            {{ importForm.processing ? 'Mengimport...' : 'Import Sekarang' }}
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>