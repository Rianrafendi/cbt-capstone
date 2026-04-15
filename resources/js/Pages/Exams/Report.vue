<script setup>
import { ref, computed } from 'vue'
import { Link, router } from '@inertiajs/vue3'
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import {
    AcademicCapIcon,
    ChartBarIcon,
    CheckCircleIcon,
    XCircleIcon,
    BookOpenIcon,
    UserGroupIcon,
    ArrowDownTrayIcon,
    DocumentTextIcon,
    CalendarIcon,
} from '@heroicons/vue/24/outline'

const props = defineProps({
    exams: Array,
    selectedExam: Object,
    results: Array,
    stats: Object,
    classes: Array,
    filters: Object
})

const selectedExamId = ref(props.selectedExam?.id || '')
const selectedClass = ref(props.filters?.class || '')

const applyFilter = () => {
    if (!selectedExamId.value) return
    router.get(`/exams/${selectedExamId.value}/report`, {
        class: selectedClass.value
    }, {
        preserveState: true,
        replace: true
    })
}

const onExamChange = () => {
    if (selectedExamId.value) {
        router.get(`/exams/${selectedExamId.value}/report`, {
            class: selectedClass.value
        }, {
            preserveState: true,
            replace: true
        })
    } else {
        router.get('/exams/report', {}, {
            preserveState: true,
            replace: true
        })
    }
}

const formatDate = (date) => {
    if (!date) return '-'
    return new Date(date).toLocaleDateString('id-ID', {
        day: 'numeric',
        month: 'short',
        year: 'numeric',
        hour: '2-digit',
        minute: '2-digit'
    })
}

const passPercentage = computed(() => {
    if (!props.stats || props.stats.totalStudents === 0) return 0
    return Math.round((props.stats.passedCount / props.stats.totalStudents) * 100)
})

const getScoreColor = (score, passingScore) => {
    if (score >= passingScore) return 'text-green-600'
    if (score >= passingScore - 10) return 'text-yellow-600'
    return 'text-red-600'
}

const exportToCSV = () => {
    if (!props.results || props.results.length === 0) {
        alert('Tidak ada data untuk diexport')
        return
    }
    
    let csv = 'Nama,NISN,Kelas,Nilai,Status,Tanggal\n'
    
    props.results.forEach(r => {
        const row = [
            `"${r.user?.name || '-'}"`,
            r.user?.nisn || '-',
            r.user?.class || '-',
            r.score || 0,
            r.score >= props.selectedExam.passing_score ? 'Lulus' : 'Belum Lulus',
            formatDate(r.submitted_at)
        ]
        csv += row.join(',') + '\n'
    })
    
    const blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' })
    const link = document.createElement('a')
    link.href = URL.createObjectURL(blob)
    link.download = `laporan_nilai_${props.selectedExam?.title || 'ujian'}.csv`
    link.click()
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
                            <ChartBarIcon class="w-7 h-7 mr-2 text-indigo-600" />
                            Laporan Nilai Ujian
                        </h1>
                        <p class="mt-2 text-gray-600">Lihat dan analisis nilai siswa per ujian</p>
                    </div>
                    <div class="flex space-x-3">
                        <button @click="exportToCSV" 
                                :disabled="!results || results.length === 0"
                                class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 flex items-center disabled:opacity-50 disabled:cursor-not-allowed">
                            <ArrowDownTrayIcon class="w-5 h-5 mr-2" />
                            Export CSV
                        </button>
                        <Link href="/exams" 
                              class="px-4 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600 flex items-center">
                            Kembali
                        </Link>
                    </div>
                </div>

                <!-- Filter Section -->
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4 mb-6">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Pilih Ujian</label>
                            <select v-model="selectedExamId" @change="onExamChange"
                                    class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                <option value="">Pilih Ujian</option>
                                <option v-for="exam in exams" :key="exam.id" :value="exam.id">
                                    {{ exam.title }} ({{ exam.subject?.name || 'Umum' }})
                                </option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Filter Kelas</label>
                            <select v-model="selectedClass" @change="applyFilter"
                                    :disabled="!selectedExamId"
                                    class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 disabled:opacity-50">
                                <option value="">Semua Kelas</option>
                                <option v-for="kelas in classes" :key="kelas" :value="kelas">
                                    {{ kelas }}
                                </option>
                            </select>
                        </div>
                        <div class="flex items-end">
                            <button @click="() => { selectedClass = ''; applyFilter() }"
                                    :disabled="!selectedExamId"
                                    class="px-4 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600 w-full disabled:opacity-50">
                                Reset Filter
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Jika Belum Pilih Ujian -->
                <div v-if="!selectedExam" class="bg-white rounded-lg shadow-sm border border-gray-200 p-12 text-center">
                    <DocumentTextIcon class="w-16 h-16 mx-auto mb-4 text-gray-400" />
                    <h3 class="text-lg font-medium text-gray-900 mb-2">Pilih Ujian</h3>
                    <p class="text-gray-600">Pilih ujian dari dropdown di atas untuk melihat laporan nilai</p>
                </div>

                <!-- Jika Ada Ujian Terpilih -->
                <template v-else>
                    
                    <!-- Info Ujian -->
                    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-5 mb-6">
                        <h2 class="font-semibold text-gray-900 mb-3">{{ selectedExam.title }}</h2>
                        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 text-sm">
                            <div class="flex items-center">
                                <BookOpenIcon class="w-4 h-4 mr-2 text-gray-400" />
                                <span class="text-gray-600">{{ selectedExam.subject?.name || 'Umum' }}</span>
                            </div>
                            <div class="flex items-center">
                                <AcademicCapIcon class="w-4 h-4 mr-2 text-gray-400" />
                                <span class="text-gray-600">KKM: {{ selectedExam.passing_score }}</span>
                            </div>
                            <div class="flex items-center">
                                <CalendarIcon class="w-4 h-4 mr-2 text-gray-400" />
                                <span class="text-gray-600">{{ selectedExam.duration }} Menit</span>
                            </div>
                            <div class="flex items-center">
                                <UserGroupIcon class="w-4 h-4 mr-2 text-gray-400" />
                                <span class="text-gray-600">{{ stats?.totalStudents || 0 }} Peserta</span>
                            </div>
                        </div>
                    </div>

                    <!-- Stats Cards -->
                    <div class="grid grid-cols-2 md:grid-cols-5 gap-4 mb-6">
                        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4">
                            <p class="text-xs text-gray-500">Rata-rata</p>
                            <p class="text-xl font-semibold text-gray-900">{{ stats?.averageScore || 0 }}</p>
                        </div>
                        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4">
                            <p class="text-xs text-gray-500">Nilai Tertinggi</p>
                            <p class="text-xl font-semibold text-green-600">{{ stats?.highestScore || 0 }}</p>
                        </div>
                        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4">
                            <p class="text-xs text-gray-500">Nilai Terendah</p>
                            <p class="text-xl font-semibold text-red-600">{{ stats?.lowestScore || 0 }}</p>
                        </div>
                        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4">
                            <p class="text-xs text-gray-500">Lulus</p>
                            <p class="text-xl font-semibold text-green-600">{{ stats?.passedCount || 0 }}</p>
                        </div>
                        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4">
                            <p class="text-xs text-gray-500">Belum Lulus</p>
                            <p class="text-xl font-semibold text-red-600">{{ stats?.failedCount || 0 }}</p>
                        </div>
                    </div>

                    <!-- Progress Kelulusan -->
                    <div v-if="stats && stats.totalStudents > 0" class="bg-white rounded-lg shadow-sm border border-gray-200 p-4 mb-6">
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-sm font-medium text-gray-700">Tingkat Kelulusan</span>
                            <span class="text-sm font-medium" :class="passPercentage >= 70 ? 'text-green-600' : 'text-yellow-600'">
                                {{ passPercentage }}%
                            </span>
                        </div>
                        <div class="w-full bg-gray-200 rounded-full h-3">
                            <div class="h-3 rounded-full transition-all duration-500"
                                 :class="passPercentage >= 70 ? 'bg-green-500' : 'bg-yellow-500'"
                                 :style="{ width: passPercentage + '%' }">
                            </div>
                        </div>
                    </div>

                    <!-- Results Table -->
                    <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">No</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nama</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">NISN</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Kelas</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nilai</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tanggal</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                <tr v-for="(result, index) in results" :key="result.id" class="hover:bg-gray-50">
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ index + 1 }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap font-medium text-gray-900">{{ result.user?.name || '-' }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">{{ result.user?.nisn || '-' }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">{{ result.user?.class || '-' }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="font-semibold" :class="getScoreColor(result.score, selectedExam.passing_score)">
                                            {{ result.score }}
                                        </span>
                                        <span class="text-gray-400 text-xs ml-1">/ 100</span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span v-if="result.score >= selectedExam.passing_score"
                                              class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-800 flex items-center w-fit">
                                            <CheckCircleIcon class="w-3 h-3 mr-1" />
                                            Lulus
                                        </span>
                                        <span v-else
                                              class="px-2 py-1 text-xs rounded-full bg-red-100 text-red-800 flex items-center w-fit">
                                            <XCircleIcon class="w-3 h-3 mr-1" />
                                            Belum Lulus
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ formatDate(result.submitted_at) }}</td>
                                </tr>
                                <tr v-if="results.length === 0">
                                    <td colspan="7" class="px-6 py-12 text-center text-gray-500">
                                        <DocumentTextIcon class="w-12 h-12 mx-auto mb-3 text-gray-400" />
                                        <p>Belum ada siswa yang mengerjakan ujian ini</p>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </template>
            </div>
        </div>
    </AuthenticatedLayout>
</template>