<script setup>
import { ref, watch } from 'vue'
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
    UserGroupIcon,
    AcademicCapIcon,
    ChevronLeftIcon,
    ChevronRightIcon,
    FunnelIcon,
} from '@heroicons/vue/24/outline'

const page = usePage()

const props = defineProps({
    students: Object,
    classes: Array,
    majors: Array,
    filters: Object
})

const search = ref(props.filters?.search || '')
const selectedClass = ref(props.filters?.class || '')
const selectedMajor = ref(props.filters?.major || '')

const deleteForm = useForm({})
const importForm = useForm({ file: null })

const showImportModal = ref(false)
const showDeleteModal = ref(false)
const studentToDelete = ref(null)

let searchTimeout
watch([search, selectedClass, selectedMajor], () => {
    clearTimeout(searchTimeout)
    searchTimeout = setTimeout(() => {
        router.get('/students', { 
            search: search.value, 
            class: selectedClass.value,
            major: selectedMajor.value
        }, { 
            preserveState: true, 
            replace: true 
        })
    }, 300)
})

const confirmDelete = (student) => {
    studentToDelete.value = student
    showDeleteModal.value = true
}

const deleteStudent = () => {
    deleteForm.delete(route('students.destroy', studentToDelete.value.id), {
        onSuccess: () => {
            showDeleteModal.value = false
            studentToDelete.value = null
        }
    })
}

const handleFileUpload = (event) => {
    importForm.file = event.target.files[0]
}

const submitImport = () => {
    importForm.post(route('students.import'), {
        onSuccess: () => {
            showImportModal.value = false
            importForm.reset()
        }
    })
}

// Helper untuk warna jurusan
const getMajorClass = (major) => {
    return {
        'IPA': 'bg-purple-100 text-purple-800',
        'IPS': 'bg-orange-100 text-orange-800',
        'Bahasa': 'bg-pink-100 text-pink-800',
        'Umum': 'bg-gray-100 text-gray-800'
    }[major] || 'bg-gray-100 text-gray-800'
}

// Helper untuk warna kelas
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
                            <UserGroupIcon class="w-7 h-7 mr-2 text-indigo-600" />
                            Manajemen Siswa
                        </h1>
                        <p class="mt-2 text-gray-600">Kelola data siswa CBT Application</p>
                    </div>
                    <div class="flex space-x-3">
                        <button @click="showImportModal = true" 
                                class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 flex items-center">
                            <ArrowDownTrayIcon class="w-5 h-5 mr-2" />
                            Import Excel
                        </button>
                        <Link href="/students/create" 
                              class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 flex items-center">
                            <PlusIcon class="w-5 h-5 mr-2" />
                            Tambah Siswa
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

                <!-- Filter & Search -->
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4 mb-6">
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Cari Siswa</label>
                            <div class="relative">
                                <MagnifyingGlassIcon class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400" />
                                <input 
                                    type="text" 
                                    v-model="search" 
                                    placeholder="Nama, NISN, atau Email..."
                                    class="w-full pl-9 pr-3 py-2 rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                >
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Filter Kelas</label>
                            <select v-model="selectedClass" 
                                    class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                <option value="">Semua Kelas</option>
                                <option value="X">Kelas X</option>
                                <option value="XI">Kelas XI</option>
                                <option value="XII">Kelas XII</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Filter Jurusan</label>
                            <select v-model="selectedMajor" 
                                    class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                <option value="">Semua Jurusan</option>
                                <option value="IPA">IPA</option>
                                <option value="IPS">IPS</option>
                                <option value="Bahasa">Bahasa</option>
                                <option value="Umum">Umum</option>
                            </select>
                        </div>
                        <div class="flex items-end">
                            <button @click="() => { search = ''; selectedClass = ''; selectedMajor = ''; router.get('/students') }" 
                                    class="px-4 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600 w-full flex items-center justify-center">
                                <FunnelIcon class="w-4 h-4 mr-2" />
                                Reset Filter
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Students Table -->
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama / NISN</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kelas</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Jurusan</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Telepon</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <tr v-for="(student, index) in students.data" :key="student.id" class="hover:bg-gray-50">
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    {{ students.from + index }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div class="flex-shrink-0 h-10 w-10">
                                            <div class="h-10 w-10 rounded-full bg-indigo-100 flex items-center justify-center">
                                                <span class="text-indigo-800 font-medium">{{ student.name.charAt(0) }}</span>
                                            </div>
                                        </div>
                                        <div class="ml-4">
                                            <div class="text-sm font-medium text-gray-900">{{ student.name }}</div>
                                            <div class="text-xs text-gray-500">NISN: {{ student.nisn || '-' }}</div>
                                            <div class="text-xs text-gray-500">{{ student.gender === 'L' ? '👨 Laki-laki' : '👩 Perempuan' }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="px-2 py-1 text-xs rounded-full" :class="getClassLevelClass(student.class)">
                                        Kelas {{ student.class || '-' }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="px-2 py-1 text-xs rounded-full" :class="getMajorClass(student.major)">
                                        {{ student.major || '-' }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ student.email }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ student.phone || '-' }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                    <div class="flex space-x-2">
                                        <Link :href="`/students/${student.id}/edit`" 
                                              class="text-indigo-600 hover:text-indigo-900 flex items-center">
                                            <PencilSquareIcon class="w-4 h-4 mr-1" />
                                            Edit
                                        </Link>
                                        <button @click="confirmDelete(student)" 
                                                class="text-red-600 hover:text-red-900 flex items-center">
                                            <TrashIcon class="w-4 h-4 mr-1" />
                                            Hapus
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            <tr v-if="students.data.length === 0">
                                <td colspan="7" class="px-6 py-12 text-center text-gray-500">
                                    <UserGroupIcon class="w-12 h-12 mx-auto mb-3 text-gray-400" />
                                    Belum ada data siswa. Klik "Tambah Siswa" untuk memulai.
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div v-if="students.data.length > 0" class="mt-4">
                    <div class="flex items-center justify-between">
                        <div class="text-sm text-gray-700">
                            Menampilkan {{ students.from }} - {{ students.to }} dari {{ students.total }} data
                        </div>
                        <div class="flex space-x-1">
                            <Link v-for="link in students.links" 
                                  :key="link.label"
                                  :href="link.url || '#'"
                                  class="px-3 py-1 border rounded-md"
                                  :class="{
                                    'bg-indigo-600 text-white': link.active,
                                    'text-gray-700 hover:bg-gray-50': !link.active,
                                    'opacity-50 cursor-not-allowed': !link.url
                                  }"
                                  v-html="link.label">
                            </Link>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Delete Confirmation Modal -->
        <div v-if="showDeleteModal" class="fixed inset-0 bg-gray-500 bg-opacity-75 flex items-center justify-center z-50">
            <div class="bg-white rounded-lg max-w-md w-full p-6">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Konfirmasi Hapus</h3>
                <p class="text-gray-600 mb-4">
                    Apakah Anda yakin ingin menghapus siswa "{{ studentToDelete?.name }}"?
                    Data yang sudah dihapus tidak dapat dikembalikan.
                </p>
                <div class="flex justify-end space-x-3">
                    <button @click="showDeleteModal = false" 
                            class="px-4 py-2 bg-gray-300 text-gray-700 rounded-lg hover:bg-gray-400">
                        Batal
                    </button>
                    <button @click="deleteStudent" 
                            class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700">
                        Hapus
                    </button>
                </div>
            </div>
        </div>

        <!-- Import Modal -->
        <div v-if="showImportModal" class="fixed inset-0 bg-gray-500 bg-opacity-75 flex items-center justify-center z-50">
            <div class="bg-white rounded-lg max-w-md w-full p-6">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Import Data Siswa</h3>
                
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Pilih File Excel</label>
                    <input type="file" 
                           @change="handleFileUpload" 
                           accept=".xlsx,.xls,.csv"
                           class="w-full border border-gray-300 rounded-lg p-2">
                    <p class="mt-2 text-sm text-gray-500">
                        Format: Nama, Email, NISN, Kelas, Jurusan, Telepon, Alamat, Jenis Kelamin (L/P)
                    </p>
                </div>

                <div class="mb-4">
                    <a href="/students/template/download" 
                       class="text-indigo-600 hover:text-indigo-800 text-sm">
                        📥 Download Template Excel
                    </a>
                </div>

                <div class="flex justify-end space-x-3">
                    <button @click="showImportModal = false" 
                            class="px-4 py-2 bg-gray-300 text-gray-700 rounded-lg hover:bg-gray-400">
                        Batal
                    </button>
                    <button @click="submitImport" 
                            :disabled="!importForm.file || importForm.processing"
                            class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 disabled:opacity-50">
                        {{ importForm.processing ? 'Mengimport...' : 'Import' }}
                    </button>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>