<script setup>
import { ref, watch } from 'vue'
import { Link, useForm, router, usePage } from '@inertiajs/vue3'
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'

const page = usePage()

const props = defineProps({
    exams: Object,
    subjects: Array,
    filters: Object
})

const search = ref(props.filters?.search || '')
const selectedSubject = ref(props.filters?.subject || '')
const selectedStatus = ref(props.filters?.status || '')

const deleteForm = useForm({})
const showDeleteModal = ref(false)
const examToDelete = ref(null)

// Watch untuk filter dengan debounce
let searchTimeout
watch([search, selectedSubject, selectedStatus], () => {
    clearTimeout(searchTimeout)
    searchTimeout = setTimeout(() => {
        router.get('/exams', {
            search: search.value,
            subject: selectedSubject.value,
            status: selectedStatus.value
        }, { preserveState: true, replace: true })
    }, 300)
})

const confirmDelete = (exam) => {
    examToDelete.value = exam
    showDeleteModal.value = true
}

const deleteExam = () => {
    deleteForm.delete(route('exams.destroy', examToDelete.value.id), {
        onSuccess: () => {
            showDeleteModal.value = false
            examToDelete.value = null
        }
    })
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

const formatDate = (date) => {
    return new Date(date).toLocaleString('id-ID', {
        dateStyle: 'medium',
        timeStyle: 'short'
    })
}

const getSubjectName = (subjectId) => {
    const subject = props.subjects?.find(s => s.id === subjectId)
    return subject?.name || 'Umum'
}
</script>

<template>
    <AuthenticatedLayout>
        <div class="py-6">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                
                <!-- Header -->
                <div class="flex justify-between items-center mb-6">
                    <div>
                        <h1 class="text-2xl font-semibold text-gray-900">Manajemen Ujian</h1>
                        <p class="mt-2 text-gray-600">Kelola ujian CBT</p>
                    </div>
                    <Link href="/exams/create" 
                          class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 flex items-center">
                        <span class="mr-2">➕</span> Buat Ujian
                    </Link>
                </div>

                <!-- Flash Messages -->
                <div v-if="page.props.flash?.success" 
                     class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded-lg">
                    {{ page.props.flash.success }}
                </div>
                <div v-if="page.props.flash?.error" 
                     class="mb-4 p-4 bg-red-100 border border-red-400 text-red-700 rounded-lg">
                    {{ page.props.flash.error }}
                </div>

                <!-- Filter Section -->
                <div class="bg-white rounded-lg shadow-sm p-4 mb-6">
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Cari Ujian</label>
                            <input 
                                type="text" 
                                v-model="search" 
                                placeholder="Judul ujian..."
                                class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                            >
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Mata Pelajaran</label>
                            <select v-model="selectedSubject" class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                <option value="">Semua Mapel</option>
                                <option v-for="subject in subjects" :key="subject.id" :value="subject.id">
                                    {{ subject.name }}
                                </option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                            <select v-model="selectedStatus" class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                <option value="">Semua Status</option>
                                <option value="active">Aktif</option>
                                <option value="inactive">Nonaktif</option>
                            </select>
                        </div>
                        <div class="flex items-end">
                            <button 
                                @click="() => { search = ''; selectedSubject = ''; selectedStatus = '' }" 
                                class="px-4 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600 w-full"
                            >
                                Reset Filter
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Exams Grid -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    <div v-for="exam in exams?.data || []" :key="exam.id" 
                         class="bg-white rounded-lg shadow-sm hover:shadow-md transition-shadow overflow-hidden">
                        
                        <!-- Card Header -->
                        <div class="p-5 border-b border-gray-100">
                            <div class="flex justify-between items-start mb-2">
                                <h3 class="text-lg font-semibold text-gray-900 line-clamp-1">
                                    {{ exam.title }}
                                </h3>
                                <span class="px-2 py-1 text-xs rounded-full" :class="getStatusBadge(exam).class">
                                    {{ getStatusBadge(exam).text }}
                                </span>
                            </div>
                            <p class="text-sm text-gray-600 mb-3 line-clamp-2">
                                {{ exam.description || 'Tidak ada deskripsi' }}
                            </p>
                            <div class="flex items-center text-sm text-gray-500">
                                <span class="px-2 py-1 bg-blue-100 text-blue-800 rounded text-xs">
                                    {{ getSubjectName(exam.subject_id) }}
                                </span>
                            </div>
                        </div>
                        
                        <!-- Card Body -->
                        <div class="p-5 space-y-2 text-sm">
                            <div class="flex justify-between">
                                <span class="text-gray-500">⏱️ Durasi:</span>
                                <span class="font-medium">{{ exam.duration }} menit</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-500">📅 Mulai:</span>
                                <span class="font-medium">{{ formatDate(exam.start_time) }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-500">🏁 Selesai:</span>
                                <span class="font-medium">{{ formatDate(exam.end_time) }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-500">📝 Soal:</span>
                                <span class="font-medium">{{ exam.questions?.length || 0 }} soal</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-500">🎯 KKM:</span>
                                <span class="font-medium">{{ exam.passing_score }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-500">👁️ Tampil Nilai:</span>
                                <span :class="exam.show_score ? 'text-green-600' : 'text-red-600'">
                                    {{ exam.show_score ? 'Ya' : 'Tidak' }}
                                </span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-500">🔄 Acak Soal:</span>
                                <span :class="exam.randomize_questions ? 'text-green-600' : 'text-gray-600'">
                                    {{ exam.randomize_questions ? 'Ya' : 'Tidak' }}
                                </span>
                            </div>
                        </div>
                        
                        <!-- Card Footer -->
                        <div class="p-5 bg-gray-50 border-t border-gray-100 flex justify-between">
                            <Link :href="`/exams/${exam.id}/edit`" 
                                  class="text-indigo-600 hover:text-indigo-800 text-sm font-medium">
                                ✏️ Edit & Pilih Soal
                            </Link>
                            <button @click="confirmDelete(exam)" 
                                    class="text-red-600 hover:text-red-800 text-sm font-medium">
                                🗑️ Hapus
                            </button>
                        </div>
                    </div>

                    <!-- Empty State -->
                    <div v-if="!exams?.data || exams.data.length === 0" 
                         class="col-span-full bg-white rounded-lg shadow-sm p-12 text-center">
                        <div class="text-6xl mb-4">📋</div>
                        <h3 class="text-lg font-medium text-gray-900 mb-2">Belum Ada Ujian</h3>
                        <p class="text-gray-600 mb-4">Buat ujian pertama Anda untuk memulai</p>
                        <Link href="/exams/create" 
                              class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700">
                            ➕ Buat Ujian Pertama
                        </Link>
                    </div>
                </div>

                <!-- Pagination -->
                <div v-if="exams?.data?.length > 0" class="mt-6 flex justify-between items-center">
                    <div class="text-sm text-gray-700">
                        Menampilkan {{ exams.from }} - {{ exams.to }} dari {{ exams.total }} ujian
                    </div>
                    <div class="flex space-x-1">
                        <Link 
                            v-for="link in exams.links" 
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

        <!-- Delete Confirmation Modal -->
        <div v-if="showDeleteModal" class="fixed inset-0 bg-gray-500 bg-opacity-75 flex items-center justify-center z-50">
            <div class="bg-white rounded-lg p-6 max-w-md w-full">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Konfirmasi Hapus</h3>
                <p class="text-gray-600 mb-4">
                    Apakah Anda yakin ingin menghapus ujian "<strong>{{ examToDelete?.title }}</strong>"?
                    <br><br>
                    <span class="text-red-600 text-sm">⚠️ Semua hasil ujian siswa juga akan dihapus!</span>
                </p>
                <div class="flex justify-end space-x-3">
                    <button @click="showDeleteModal = false" 
                            class="px-4 py-2 bg-gray-300 text-gray-700 rounded-lg hover:bg-gray-400">
                        Batal
                    </button>
                    <button @click="deleteExam" 
                            :disabled="deleteForm.processing"
                            class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 disabled:opacity-50">
                        {{ deleteForm.processing ? 'Menghapus...' : 'Hapus Ujian' }}
                    </button>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>