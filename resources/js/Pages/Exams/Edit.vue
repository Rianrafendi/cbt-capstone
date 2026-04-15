<script setup>
import { ref, computed } from 'vue'
import { useForm, Link, router } from '@inertiajs/vue3'
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import {
    PencilSquareIcon,
    TrashIcon,
    PlusIcon,
    XMarkIcon,
    CheckCircleIcon,
    MagnifyingGlassIcon,
    ChevronUpIcon,
    ChevronDownIcon,
    BookOpenIcon,
    DocumentTextIcon,
} from '@heroicons/vue/24/outline'

const props = defineProps({
    exam: Object,
    subjects: Array,
    availableQuestions: Array
})

// ============================================
// HELPER FUNCTIONS UNTUK TIMEZONE
// ============================================

// Konversi UTC ke WIB untuk input datetime-local (tambah 7 jam)
const utcToWIBForInput = (utcString) => {
    if (!utcString) return ''
    const date = new Date(utcString)
    date.setHours(date.getHours() + 7)
    return date.toISOString().slice(0, 16)
}

// Konversi WIB ke UTC untuk dikirim ke server (kurangi 7 jam)
const wibToUTC = (wibString) => {
    if (!wibString) return ''
    const date = new Date(wibString)
    date.setHours(date.getHours() - 7)
    return date.toISOString().slice(0, 16)
}

// Format ke WIB untuk tampilan label (24 jam) - PARSING MANUAL
const formatToWIB = (dateString) => {
    if (!dateString) return '-'
    
    const [datePart, timePart] = dateString.split('T')
    if (!datePart || !timePart) return dateString
    
    const [year, month, day] = datePart.split('-')
    const [hour, minute] = timePart.split(':')
    
    return `${day}/${month}/${year}, ${hour}.${minute}`
}

// ============================================
// STATE & FORM
// ============================================

// Tab aktif (info / questions)
const activeTab = ref('questions')

// Form untuk update info ujian
const infoForm = useForm({
    title: props.exam.title,
    description: props.exam.description || '',
    subject_id: props.exam.subject_id,
    class_level: props.exam.class_level || 'X',
    major: props.exam.major || 'Umum',
    duration: props.exam.duration,
    start_time: utcToWIBForInput(props.exam.start_time),
    end_time: utcToWIBForInput(props.exam.end_time),
    passing_score: props.exam.passing_score,
    show_score: props.exam.show_score,
    randomize_questions: props.exam.randomize_questions,
    is_active: props.exam.is_active,
})

// Form untuk tambah soal
const questionForm = useForm({
    question_ids: [],
    replace: false
})

// State untuk UI
const showAddQuestionModal = ref(false)
const selectedQuestions = ref([])
const searchQuestion = ref('')
// Set filter default sesuai dengan kelas & jurusan ujian
const filterClassLevel = ref(props.exam.class_level || '')
const filterMajor = ref(props.exam.major || '')

// Computed: Soal yang sudah dipilih (untuk cek duplikat)
const selectedQuestionIds = computed(() => {
    return props.exam.questions?.map(q => q.id) || []
})

// Computed: Soal yang tersedia (belum dipilih)
const availableFilteredQuestions = computed(() => {
    let filtered = props.availableQuestions.filter(q => !selectedQuestionIds.value.includes(q.id))
    
    if (searchQuestion.value) {
        filtered = filtered.filter(q => 
            q.question.toLowerCase().includes(searchQuestion.value.toLowerCase())
        )
    }
    
    if (filterClassLevel.value) {
        filtered = filtered.filter(q => q.class_level === filterClassLevel.value)
    }
    
    if (filterMajor.value) {
        filtered = filtered.filter(q => q.major === filterMajor.value)
    }
    
    return filtered
})

// Statistik soal
const questionStats = computed(() => {
    const questions = props.exam.questions || []
    return {
        total: questions.length,
        kelasX: questions.filter(q => q.class_level === 'X').length,
        kelasXI: questions.filter(q => q.class_level === 'XI').length,
        kelasXII: questions.filter(q => q.class_level === 'XII').length,
    }
})

// ============================================
// METHODS
// ============================================

// Update info ujian
const updateInfo = () => {
    const dataToSend = {
        ...infoForm.data(),
        start_time: wibToUTC(infoForm.start_time),
        end_time: wibToUTC(infoForm.end_time),
    }
    
    infoForm.put(`/exams/${props.exam.id}`, dataToSend, {
        preserveScroll: true,
    })
}

// Toggle pilih semua soal
const toggleSelectAll = () => {
    if (selectedQuestions.value.length === availableFilteredQuestions.value.length) {
        selectedQuestions.value = []
    } else {
        selectedQuestions.value = availableFilteredQuestions.value.map(q => q.id)
    }
}

// Tambah soal yang dipilih
const addSelectedQuestions = () => {
    if (selectedQuestions.value.length === 0) {
        alert('Pilih minimal satu soal')
        return
    }
    
    questionForm.question_ids = selectedQuestions.value
    questionForm.post(`/exams/${props.exam.id}/questions`, {
        preserveScroll: true,
        onSuccess: () => {
            showAddQuestionModal.value = false
            selectedQuestions.value = []
            questionForm.reset()
        }
    })
}

// Hapus soal dari ujian
const removeQuestion = (questionId) => {
    if (confirm('Hapus soal ini dari ujian?')) {
        router.delete(`/exams/${props.exam.id}/questions/${questionId}`, {
            preserveScroll: true
        })
    }
}

// Pindah urutan soal
const moveQuestion = (questionId, direction) => {
    const questions = [...props.exam.questions]
    const index = questions.findIndex(q => q.id === questionId)
    
    if (direction === 'up' && index > 0) {
        [questions[index - 1], questions[index]] = [questions[index], questions[index - 1]]
    } else if (direction === 'down' && index < questions.length - 1) {
        [questions[index], questions[index + 1]] = [questions[index + 1], questions[index]]
    } else {
        return
    }
    
    const reorderedQuestions = questions.map((q, i) => ({
        id: q.id,
        order: i + 1
    }))
    
    router.post(`/exams/${props.exam.id}/questions/reorder`, {
        questions: reorderedQuestions
    }, {
        preserveScroll: true
    })
}

// Helper functions untuk styling
const getClassLevelClass = (classLevel) => {
    return {
        'X': 'bg-emerald-100 text-emerald-800',
        'XI': 'bg-amber-100 text-amber-800',
        'XII': 'bg-rose-100 text-rose-800'
    }[classLevel] || 'bg-gray-100 text-gray-800'
}

const getMajorClass = (major) => {
    return {
        'IPA': 'bg-purple-100 text-purple-800',
        'IPS': 'bg-orange-100 text-orange-800',
        'Bahasa': 'bg-pink-100 text-pink-800',
        'Umum': 'bg-gray-100 text-gray-800'
    }[major] || 'bg-gray-100 text-gray-800'
}

const getStatusBadge = (exam) => {
    const now = new Date()
    const start = new Date(exam.start_time)
    const end = new Date(exam.end_time)
    
    if (!exam.is_active) {
        return { text: 'Nonaktif', class: 'bg-gray-100 text-gray-800' }
    } else if (now < start) {
        return { text: 'Terjadwal', class: 'bg-blue-100 text-blue-800' }
    } else if (now >= start && now <= end) {
        return { text: 'Sedang Berlangsung', class: 'bg-green-100 text-green-800' }
    } else {
        return { text: 'Selesai', class: 'bg-yellow-100 text-yellow-800' }
    }
}
</script>

<template>
    <AuthenticatedLayout>
        <div class="py-6">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                
                <!-- Header -->
                <div class="flex justify-between items-center mb-6">
                    <div>
                        <div class="flex items-center space-x-3">
                            <h1 class="text-2xl font-semibold text-gray-900">{{ exam.title }}</h1>
                            <span class="px-2 py-1 text-xs rounded-full" :class="getStatusBadge(exam).class">
                                {{ getStatusBadge(exam).text }}
                            </span>
                        </div>
                        <p class="mt-2 text-gray-600">Edit informasi ujian dan pilih soal</p>
                    </div>
                    <Link href="/exams" 
                          class="px-4 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600 flex items-center">
                        ← Kembali
                    </Link>
                </div>

                <!-- Flash Messages -->
                <div v-if="$page.props.flash?.success" 
                     class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded-lg">
                    {{ $page.props.flash.success }}
                </div>

                <!-- Tabs -->
                <div class="border-b border-gray-200 mb-6">
                    <nav class="-mb-px flex space-x-8">
                        <button 
                            @click="activeTab = 'questions'"
                            class="py-4 px-1 border-b-2 font-medium text-sm flex items-center"
                            :class="activeTab === 'questions' 
                                ? 'border-indigo-500 text-indigo-600' 
                                : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'"
                        >
                            <DocumentTextIcon class="w-5 h-5 mr-2" />
                            Soal Ujian ({{ exam.questions?.length || 0 }})
                        </button>
                        <button 
                            @click="activeTab = 'info'"
                            class="py-4 px-1 border-b-2 font-medium text-sm flex items-center"
                            :class="activeTab === 'info' 
                                ? 'border-indigo-500 text-indigo-600' 
                                : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'"
                        >
                            <PencilSquareIcon class="w-5 h-5 mr-2" />
                            Informasi Ujian
                        </button>
                    </nav>
                </div>

                <!-- Tab: Questions -->
                <div v-if="activeTab === 'questions'">
                    
                    <!-- Stats & Add Button -->
                    <div class="flex justify-between items-center mb-4">
                        <div class="flex flex-wrap items-center gap-4 text-sm">
                            <span class="text-gray-600">Total: <strong>{{ questionStats.total }}</strong> soal</span>
                            <span class="text-emerald-600">Kelas X: {{ questionStats.kelasX }}</span>
                            <span class="text-amber-600">Kelas XI: {{ questionStats.kelasXI }}</span>
                            <span class="text-rose-600">Kelas XII: {{ questionStats.kelasXII }}</span>
                        </div>
                        <button 
                            @click="showAddQuestionModal = true"
                            class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 flex items-center"
                        >
                            <PlusIcon class="w-5 h-5 mr-2" />
                            Tambah Soal
                        </button>
                    </div>

                    <!-- Empty State -->
                    <div v-if="!exam.questions || exam.questions.length === 0" 
                         class="bg-white rounded-lg shadow-sm border border-gray-200 p-12 text-center">
                        <DocumentTextIcon class="w-16 h-16 mx-auto mb-4 text-gray-400" />
                        <h3 class="text-lg font-medium text-gray-900 mb-2">Belum Ada Soal</h3>
                        <p class="text-gray-600 mb-4">Tambahkan soal dari bank soal ke ujian ini</p>
                        <button 
                            @click="showAddQuestionModal = true"
                            class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700"
                        >
                            <PlusIcon class="w-5 h-5 mr-2" />
                            Tambah Soal
                        </button>
                    </div>

                    <!-- Questions List -->
                    <div v-else class="space-y-3">
                        <div v-for="(question, index) in exam.questions" :key="question.id" 
                             class="bg-white rounded-lg shadow-sm border border-gray-200 p-5">
                            
                            <div class="flex justify-between items-start">
                                <div class="flex-1">
                                    <div class="flex items-center space-x-3 mb-2">
                                        <span class="text-sm font-medium text-gray-500">#{{ index + 1 }}</span>
                                        <span class="px-2 py-1 text-xs rounded-full" :class="getClassLevelClass(question.class_level)">
                                            Kelas {{ question.class_level || '-' }}
                                        </span>
                                        <span class="px-2 py-1 text-xs rounded-full" :class="getMajorClass(question.major)">
                                            {{ question.major || '-' }}
                                        </span>
                                        <span class="px-2 py-1 text-xs rounded-full bg-blue-100 text-blue-800">
                                            {{ question.subject?.name || 'Umum' }}
                                        </span>
                                    </div>
                                    <p class="text-gray-900 mb-3">{{ question.question }}</p>
                                    
                                    <!-- Preview Options -->
                                    <div class="grid grid-cols-2 gap-2 text-sm text-gray-600">
                                        <div :class="question.answer_key === 'A' ? 'text-green-600 font-medium' : ''">
                                            A. {{ question.option_a }}
                                        </div>
                                        <div :class="question.answer_key === 'B' ? 'text-green-600 font-medium' : ''">
                                            B. {{ question.option_b }}
                                        </div>
                                        <div :class="question.answer_key === 'C' ? 'text-green-600 font-medium' : ''">
                                            C. {{ question.option_c }}
                                        </div>
                                        <div :class="question.answer_key === 'D' ? 'text-green-600 font-medium' : ''">
                                            D. {{ question.option_d }}
                                        </div>
                                        <div v-if="question.option_e" 
                                             :class="question.answer_key === 'E' ? 'text-green-600 font-medium' : ''">
                                            E. {{ question.option_e }}
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Actions -->
                                <div class="flex flex-col items-end space-y-2 ml-4">
                                    <button @click="removeQuestion(question.id)" 
                                            class="text-red-600 hover:text-red-800 text-sm flex items-center">
                                        <TrashIcon class="w-4 h-4 mr-1" />
                                        Hapus
                                    </button>
                                    <div class="flex space-x-1">
                                        <button @click="moveQuestion(question.id, 'up')" 
                                                :disabled="index === 0"
                                                class="p-1 bg-gray-100 rounded hover:bg-gray-200 disabled:opacity-30 disabled:cursor-not-allowed">
                                            <ChevronUpIcon class="w-4 h-4" />
                                        </button>
                                        <button @click="moveQuestion(question.id, 'down')" 
                                                :disabled="index === exam.questions.length - 1"
                                                class="p-1 bg-gray-100 rounded hover:bg-gray-200 disabled:opacity-30 disabled:cursor-not-allowed">
                                            <ChevronDownIcon class="w-4 h-4" />
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Tab: Info -->
                <div v-if="activeTab === 'info'">
                    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                        <form @submit.prevent="updateInfo">
                            
                            <!-- Judul & Mapel -->
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Judul Ujian</label>
                                    <input type="text" v-model="infoForm.title" 
                                           class="w-full rounded-lg border-gray-300">
                                    <p v-if="infoForm.errors.title" class="mt-1 text-sm text-red-600">{{ infoForm.errors.title }}</p>
                                </div>
                                
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Mata Pelajaran</label>
                                    <select v-model="infoForm.subject_id" class="w-full rounded-lg border-gray-300">
                                        <option v-for="subject in subjects" :key="subject.id" :value="subject.id">
                                            {{ subject.name }}
                                        </option>
                                    </select>
                                </div>
                            </div>

                            <!-- Kelas & Jurusan -->
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Kelas</label>
                                    <select v-model="infoForm.class_level" class="w-full rounded-lg border-gray-300">
                                        <option value="X">Kelas X</option>
                                        <option value="XI">Kelas XI</option>
                                        <option value="XII">Kelas XII</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Jurusan</label>
                                    <select v-model="infoForm.major" class="w-full rounded-lg border-gray-300">
                                        <option value="IPA">IPA</option>
                                        <option value="IPS">IPS</option>
                                        <option value="Bahasa">Bahasa</option>
                                        <option value="Umum">Umum (Semua Jurusan)</option>
                                    </select>
                                </div>
                            </div>

                            <!-- Deskripsi -->
                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700 mb-2">Deskripsi</label>
                                <textarea v-model="infoForm.description" rows="3" 
                                          class="w-full rounded-lg border-gray-300"></textarea>
                            </div>

                            <!-- Durasi & KKM -->
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Durasi (menit)</label>
                                    <input type="number" v-model="infoForm.duration" 
                                           class="w-full rounded-lg border-gray-300">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Nilai KKM</label>
                                    <input type="number" v-model="infoForm.passing_score" 
                                           class="w-full rounded-lg border-gray-300">
                                </div>
                            </div>

                            <!-- Waktu -->
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Waktu Mulai</label>
                                    <input type="datetime-local" v-model="infoForm.start_time" 
                                           class="w-full rounded-lg border-gray-300">
                                    <p class="text-xs text-gray-500 mt-1">
                                        WIB: {{ formatToWIB(infoForm.start_time) }}
                                    </p>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Waktu Selesai</label>
                                    <input type="datetime-local" v-model="infoForm.end_time" 
                                           class="w-full rounded-lg border-gray-300">
                                    <p class="text-xs text-gray-500 mt-1">
                                        WIB: {{ formatToWIB(infoForm.end_time) }}
                                    </p>
                                </div>
                            </div>

                            <!-- Settings -->
                            <div class="space-y-3 mb-6 p-4 bg-gray-50 rounded-lg">
                                <label class="flex items-center cursor-pointer">
                                    <input type="checkbox" v-model="infoForm.show_score" 
                                           class="rounded border-gray-300 text-indigo-600">
                                    <span class="ml-2 text-sm text-gray-700">Tampilkan nilai setelah ujian selesai</span>
                                </label>
                                <label class="flex items-center cursor-pointer">
                                    <input type="checkbox" v-model="infoForm.randomize_questions" 
                                           class="rounded border-gray-300 text-indigo-600">
                                    <span class="ml-2 text-sm text-gray-700">Acak urutan soal untuk setiap siswa</span>
                                </label>
                                <label class="flex items-center cursor-pointer">
                                    <input type="checkbox" v-model="infoForm.is_active" 
                                           class="rounded border-gray-300 text-indigo-600">
                                    <span class="ml-2 text-sm text-gray-700">Aktifkan ujian</span>
                                </label>
                            </div>

                            <!-- Tombol -->
                            <div class="flex justify-end">
                                <button type="submit" 
                                        :disabled="infoForm.processing"
                                        class="px-6 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700">
                                    {{ infoForm.processing ? 'Menyimpan...' : 'Simpan Perubahan' }}
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

            </div>
        </div>

        <!-- Modal Tambah Soal -->
        <div v-if="showAddQuestionModal" 
             class="fixed inset-0 bg-gray-500 bg-opacity-75 flex items-center justify-center z-50 p-4">
            <div class="bg-white rounded-lg max-w-4xl w-full max-h-[80vh] overflow-hidden flex flex-col">
                
                <!-- Modal Header -->
                <div class="p-4 border-b flex justify-between items-center">
                    <h3 class="text-lg font-medium text-gray-900 flex items-center">
                        <PlusIcon class="w-5 h-5 mr-2 text-indigo-600" />
                        Tambah Soal dari Bank Soal
                    </h3>
                    <button @click="showAddQuestionModal = false" class="text-gray-400 hover:text-gray-600">
                        <XMarkIcon class="w-6 h-6" />
                    </button>
                </div>
                
                <!-- Filter -->
                <div class="p-4 border-b bg-gray-50">
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-3">
                        <div class="relative">
                            <MagnifyingGlassIcon class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400" />
                            <input 
                                type="text" 
                                v-model="searchQuestion" 
                                placeholder="Cari soal..." 
                                class="w-full pl-9 pr-3 py-2 rounded-lg border-gray-300"
                            >
                        </div>
                        
                        <select v-model="filterClassLevel" class="rounded-lg border-gray-300">
                            <option value="">Semua Kelas</option>
                            <option value="X">Kelas X</option>
                            <option value="XI">Kelas XI</option>
                            <option value="XII">Kelas XII</option>
                        </select>
                        
                        <select v-model="filterMajor" class="rounded-lg border-gray-300">
                            <option value="">Semua Jurusan</option>
                            <option value="IPA">IPA</option>
                            <option value="IPS">IPS</option>
                            <option value="Bahasa">Bahasa</option>
                            <option value="Umum">Umum</option>
                        </select>
                        
                        <button @click="toggleSelectAll" class="text-sm text-indigo-600 hover:text-indigo-800">
                            {{ selectedQuestions.length === availableFilteredQuestions.length ? 'Batal Semua' : 'Pilih Semua' }}
                        </button>
                    </div>
                    <p class="text-xs text-gray-500 mt-2">
                        ⚡ Filter default: Kelas {{ props.exam.class_level || '-' }}, Jurusan {{ props.exam.major || '-' }} (termasuk Umum)
                    </p>
                </div>
                
                <!-- Soal List -->
                <div class="flex-1 overflow-y-auto p-4 space-y-3">
                    <div v-if="availableFilteredQuestions.length === 0" 
                         class="text-center py-8 text-gray-500">
                        <DocumentTextIcon class="w-12 h-12 mx-auto mb-3 text-gray-400" />
                        <p>Tidak ada soal yang tersedia</p>
                    </div>
                    
                    <div v-for="question in availableFilteredQuestions" :key="question.id"
                         class="border rounded-lg p-4 hover:bg-gray-50 cursor-pointer transition-colors"
                         :class="{ 'border-indigo-500 bg-indigo-50': selectedQuestions.includes(question.id) }"
                         @click="selectedQuestions.includes(question.id) 
                             ? selectedQuestions = selectedQuestions.filter(id => id !== question.id)
                             : selectedQuestions.push(question.id)">
                        
                        <div class="flex items-start">
                            <input type="checkbox" 
                                   :checked="selectedQuestions.includes(question.id)" 
                                   class="mt-1 mr-3 rounded border-gray-300 text-indigo-600"
                                   @click.stop>
                            <div class="flex-1">
                                <div class="flex flex-wrap items-center gap-2 mb-2">
                                    <span class="px-2 py-0.5 text-xs rounded-full" :class="getClassLevelClass(question.class_level)">
                                        Kelas {{ question.class_level || '-' }}
                                    </span>
                                    <span class="px-2 py-0.5 text-xs rounded-full" :class="getMajorClass(question.major)">
                                        {{ question.major || '-' }}
                                    </span>
                                    <span class="px-2 py-0.5 text-xs rounded-full bg-blue-100 text-blue-800">
                                        {{ question.subject?.name || 'Umum' }}
                                    </span>
                                </div>
                                <p class="text-sm">{{ question.question?.substring(0, 150) }}{{ question.question?.length > 150 ? '...' : '' }}</p>
                                <div class="mt-2 flex items-center text-xs text-gray-500">
                                    <CheckCircleIcon class="w-3 h-3 mr-1 text-green-600" />
                                    Kunci: {{ question.answer_key }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Modal Footer -->
                <div class="p-4 border-t flex justify-between items-center bg-gray-50">
                    <span class="text-sm text-gray-600">
                        {{ selectedQuestions.length }} soal dipilih
                    </span>
                    <div class="space-x-3">
                        <button @click="showAddQuestionModal = false" 
                                class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300">
                            Batal
                        </button>
                        <button @click="addSelectedQuestions" 
                                :disabled="selectedQuestions.length === 0 || questionForm.processing"
                                class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 disabled:opacity-50">
                            {{ questionForm.processing ? 'Menambah...' : 'Tambah Soal' }}
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>