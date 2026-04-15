<script setup>
import { ref, watch } from 'vue'
import { Link, useForm, router } from '@inertiajs/vue3'
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import { usePage } from '@inertiajs/vue3'
const page = usePage()

const props = defineProps({
    students: Object,
    classes: Array,
    filters: Object
})

const search = ref(props.filters?.search || '')
const selectedClass = ref(props.filters?.class || '')
const deleteForm = useForm({})
const importForm = useForm({ file: null })

const showImportModal = ref(false)
const showDeleteModal = ref(false)
const studentToDelete = ref(null)

let searchTimeout
watch(search, (value) => {
    clearTimeout(searchTimeout)
    searchTimeout = setTimeout(() => {
        router.get('/students', { 
            search: value, 
            class: selectedClass.value 
        }, { 
            preserveState: true, 
            replace: true 
        })
    }, 300)
})

watch(selectedClass, (value) => {
    router.get('/students', { 
        search: search.value, 
        class: value 
    }, { 
        preserveState: true, 
        replace: true 
    })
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
</script>

<template>
    <AuthenticatedLayout>
        <div class="py-6">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                
                <!-- Header -->
                <div class="flex justify-between items-center mb-6">
                    <h1 class="text-2xl font-semibold text-gray-900">Manajemen Siswa</h1>
                    <div class="flex space-x-3">
                        <button @click="showImportModal = true" 
                                class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700">
                            📤 Import Excel
                        </button>
                        <Link href="/students/create" 
                              class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700">
                            ➕ Tambah Siswa
                        </Link>
                    </div>
                </div>

                <!-- Flash Messages -->
                <div v-if="page.props.flash?.success" 
                     class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded-lg">
                    {{ $page.props.flash.success }}
                </div>
                <div v-if="$page.props.flash?.error" 
                     class="mb-4 p-4 bg-red-100 border border-red-400 text-red-700 rounded-lg">
                    {{ $page.props.flash.error }}
                </div>

                <!-- Search & Filter -->
                <div class="bg-white rounded-lg shadow-sm p-4 mb-6">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Cari Siswa</label>
                            <input 
                                type="text" 
                                v-model="search" 
                                placeholder="Nama, NISN, atau Email..."
                                class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                            >
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Filter Kelas</label>
                            <select 
                                v-model="selectedClass" 
                                class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                            >
                                <option value="">Semua Kelas</option>
                                <option v-for="kelas in classes" :key="kelas" :value="kelas">{{ kelas }}</option>
                            </select>
                        </div>
                        <div class="flex items-end">
                            <button 
                                @click="() => { search = ''; selectedClass = ''; router.get('/students') }" 
                                class="px-4 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600"
                            >
                                Reset Filter
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Students Table -->
                <div class="bg-white rounded-lg shadow-sm overflow-hidden">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">No</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nama</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">NISN</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Kelas</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Email</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <tr v-for="(student, index) in students?.data || []" :key="student.id">
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    {{ (students?.from || 1) + index }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm font-medium text-gray-900">{{ student.name }}</div>
                                    <div class="text-sm text-gray-500">{{ student.gender === 'L' ? 'Laki-laki' : 'Perempuan' }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ student.nisn }}</td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="px-2 py-1 text-xs rounded-full bg-blue-100 text-blue-800">
                                        {{ student.class }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ student.email }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                    <Link :href="`/students/${student.id}/edit`" 
                                          class="text-indigo-600 hover:text-indigo-900 mr-3">
                                        Edit
                                    </Link>
                                    <button @click="confirmDelete(student)" 
                                            class="text-red-600 hover:text-red-900">
                                        Hapus
                                    </button>
                                </td>
                            </tr>
                            <tr v-if="!students?.data || students.data.length === 0">
                                <td colspan="6" class="px-6 py-12 text-center text-gray-500">
                                    Belum ada data siswa.
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div v-if="students?.data?.length > 0" class="mt-4 flex justify-between items-center">
                    <div class="text-sm text-gray-700">
                        Menampilkan {{ students.from }} - {{ students.to }} dari {{ students.total }} data
                    </div>
                    <div class="flex space-x-1">
                        <Link 
                            v-for="link in students.links" 
                            :key="link.label"
                            :href="link.url || '#'"
                            class="px-3 py-1 border rounded-md text-sm"
                            :class="{
                                'bg-indigo-600 text-white': link.active,
                                'text-gray-700 hover:bg-gray-50': !link.active,
                                'opacity-50 cursor-not-allowed': !link.url
                            }"
                            v-html="link.label"
                        />
                    </div>
                </div>
            </div>
        </div>

        <!-- Delete Modal -->
        <div v-if="showDeleteModal" class="fixed inset-0 bg-gray-500 bg-opacity-75 flex items-center justify-center z-50">
            <div class="bg-white rounded-lg p-6 max-w-md w-full">
                <h3 class="text-lg font-medium mb-4">Konfirmasi Hapus</h3>
                <p class="mb-4">Yakin ingin menghapus siswa "{{ studentToDelete?.name }}"?</p>
                <div class="flex justify-end space-x-3">
                    <button @click="showDeleteModal = false" class="px-4 py-2 bg-gray-300 rounded-lg">
                        Batal
                    </button>
                    <button @click="deleteStudent" class="px-4 py-2 bg-red-600 text-white rounded-lg">
                        Hapus
                    </button>
                </div>
            </div>
        </div>

        <!-- Import Modal -->
        <div v-if="showImportModal" class="fixed inset-0 bg-gray-500 bg-opacity-75 flex items-center justify-center z-50">
            <div class="bg-white rounded-lg p-6 max-w-md w-full">
                <h3 class="text-lg font-medium mb-4">Import Data Siswa</h3>
                <input 
                    type="file" 
                    @change="handleFileUpload" 
                    accept=".xlsx,.xls,.csv"
                    class="w-full border rounded-lg p-2 mb-4"
                >
                <p class="text-sm text-gray-500 mb-4">
                    Format: Nama, Email, NISN, Kelas, Telepon, Alamat, Jenis Kelamin (L/P)
                </p>
                <div class="flex justify-end space-x-3">
                    <button @click="showImportModal = false" class="px-4 py-2 bg-gray-300 rounded-lg">
                        Batal
                    </button>
                    <button 
                        @click="submitImport" 
                        :disabled="!importForm.file"
                        class="px-4 py-2 bg-green-600 text-white rounded-lg disabled:opacity-50"
                    >
                        Import
                    </button>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>