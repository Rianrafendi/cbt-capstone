<script setup>
import { ref, watch, computed } from 'vue'
import { Link, router, usePage } from '@inertiajs/vue3'
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import {
    ChartBarIcon,
    CheckCircleIcon,
    XCircleIcon,
    FunnelIcon,
    BookOpenIcon,
    CalendarIcon,
    ClockIcon,
    DocumentTextIcon,
    ChevronRightIcon,
    ArrowTrendingUpIcon,
    ArrowTrendingDownIcon,
    EyeSlashIcon,
} from '@heroicons/vue/24/outline'

const page = usePage()

const props = defineProps({
    results: Object,
    stats: Object,
    chartData: Array,
    subjects: Array,
    filters: Object
})

const selectedSubject = ref(props.filters?.subject || '')

// Filter
watch(selectedSubject, (value) => {
    router.get('/student/history', {
        subject: value
    }, {
        preserveState: true,
        replace: true
    })
})

// Format tanggal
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

// Hitung persentase kelulusan (hanya untuk ujian yang nilainya ditampilkan)
const passPercentage = computed(() => {
    const visibleResults = props.results?.data?.filter(r => r.exam.show_score) || []
    if (visibleResults.length === 0) return 0
    const passed = visibleResults.filter(r => r.score >= r.exam.passing_score).length
    return Math.round((passed / visibleResults.length) * 100)
})

// Warna berdasarkan nilai
const getScoreColor = (score, passingScore) => {
    if (score >= passingScore) return 'text-green-600'
    if (score >= passingScore - 10) return 'text-yellow-600'
    return 'text-red-600'
}

// Cek apakah ada nilai yang ditampilkan
const hasVisibleScores = computed(() => {
    return props.results?.data?.some(r => r.exam.show_score) || false
})
</script>

<template>
    <AuthenticatedLayout>
        <div class="py-6">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                
                <!-- Header -->
                <div class="mb-8">
                    <h1 class="text-2xl font-semibold text-gray-900 flex items-center">
                        <ClockIcon class="w-7 h-7 mr-2 text-indigo-600" />
                        Riwayat Nilai
                    </h1>
                    <p class="mt-2 text-gray-600">Lihat semua nilai ujian yang telah Anda ikuti</p>
                </div>

                <!-- Stats Cards -->
                <div class="grid grid-cols-2 md:grid-cols-6 gap-4 mb-6">
                    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-xs text-gray-500">Total Ujian</p>
                                <p class="text-xl font-semibold text-gray-900">{{ stats.totalExams }}</p>
                            </div>
                            <div class="bg-indigo-100 rounded-lg p-2">
                                <DocumentTextIcon class="w-4 h-4 text-indigo-600" />
                            </div>
                        </div>
                    </div>
                    
                    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-xs text-gray-500">Rata-rata</p>
                                <p class="text-xl font-semibold text-gray-900">
                                    {{ hasVisibleScores ? stats.averageScore : '-' }}
                                </p>
                            </div>
                            <div class="bg-blue-100 rounded-lg p-2">
                                <ChartBarIcon class="w-4 h-4 text-blue-600" />
                            </div>
                        </div>
                    </div>
                    
                    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-xs text-gray-500">Tertinggi</p>
                                <p class="text-xl font-semibold text-green-600">
                                    {{ hasVisibleScores ? stats.highestScore : '-' }}
                                </p>
                            </div>
                            <div class="bg-green-100 rounded-lg p-2">
                                <ArrowTrendingUpIcon class="w-4 h-4 text-green-600" />
                            </div>
                        </div>
                    </div>
                    
                    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-xs text-gray-500">Terendah</p>
                                <p class="text-xl font-semibold text-red-600">
                                    {{ hasVisibleScores ? stats.lowestScore : '-' }}
                                </p>
                            </div>
                            <div class="bg-red-100 rounded-lg p-2">
                                <ArrowTrendingDownIcon class="w-4 h-4 text-red-600" />
                            </div>
                        </div>
                    </div>
                    
                    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-xs text-gray-500">Lulus</p>
                                <p class="text-xl font-semibold text-green-600">{{ stats.passedCount }}</p>
                            </div>
                            <div class="bg-green-100 rounded-lg p-2">
                                <CheckCircleIcon class="w-4 h-4 text-green-600" />
                            </div>
                        </div>
                    </div>
                    
                    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-xs text-gray-500">Belum Lulus</p>
                                <p class="text-xl font-semibold text-red-600">{{ stats.failedCount }}</p>
                            </div>
                            <div class="bg-red-100 rounded-lg p-2">
                                <XCircleIcon class="w-4 h-4 text-red-600" />
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Kelulusan Progress -->
                <div v-if="stats.totalExams > 0 && hasVisibleScores" class="bg-white rounded-lg shadow-sm border border-gray-200 p-4 mb-6">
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

                <!-- Info Nilai Disembunyikan -->
                <div v-if="!hasVisibleScores && stats.totalExams > 0" class="bg-yellow-50 border border-yellow-200 rounded-lg p-4 mb-6">
                    <div class="flex items-center">
                        <EyeSlashIcon class="w-5 h-5 mr-2 text-yellow-600" />
                        <p class="text-sm text-yellow-700">
                            Beberapa nilai ujian disembunyikan oleh admin. Statistik hanya menampilkan ujian yang nilainya dipublikasikan.
                        </p>
                    </div>
                </div>

                <!-- Filter -->
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4 mb-6">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-4">
                            <FunnelIcon class="w-5 h-5 text-gray-400" />
                            <select v-model="selectedSubject" 
                                    class="rounded-lg border-gray-300 text-sm focus:border-indigo-500 focus:ring-indigo-500 min-w-[200px]">
                                <option value="">Semua Mata Pelajaran</option>
                                <option v-for="subject in subjects" :key="subject.id" :value="subject.id">
                                    {{ subject.name }}
                                </option>
                            </select>
                        </div>
                        <div class="text-sm text-gray-500">
                            {{ results.total }} hasil ditemukan
                        </div>
                    </div>
                </div>

                <!-- Results Table -->
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Ujian
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Mapel
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Nilai
                                </th>
                                <th class="px-6 py-3 text17-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Status
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Tanggal
                                </th>
                                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Aksi
                                </th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <tr v-for="result in results.data" :key="result.id" 
                                class="hover:bg-gray-50 transition-colors">
                                <td class="px-6 py-4">
                                    <div class="font-medium text-gray-900">{{ result.exam.title }}</div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center">
                                        <BookOpenIcon class="w-4 h-4 mr-2 text-gray-400" />
                                        <span class="text-sm text-gray-600">{{ result.exam.subject?.name || 'Umum' }}</span>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <!-- Cek show_score -->
                                    <div v-if="result.exam.show_score">
                                        <div class="flex items-center">
                                            <span class="text-lg font-semibold" 
                                                  :class="getScoreColor(result.score, result.exam.passing_score)">
                                                {{ result.score }}
                                            </span>
                                            <span class="text-gray-400 text-sm ml-1">/ 100</span>
                                        </div>
                                        <div class="text-xs text-gray-500">
                                            Benar: {{ result.correct_answers }}/{{ result.total_questions }}
                                        </div>
                                    </div>
                                    <div v-else class="text-gray-400 italic text-sm flex items-center">
                                        <EyeSlashIcon class="w-4 h-4 mr-1" />
                                        Nilai disembunyikan
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <!-- Cek show_score untuk status -->
                                    <span v-if="result.exam.show_score">
                                        <span v-if="result.score >= result.exam.passing_score"
                                              class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-800 flex items-center w-fit">
                                            <CheckCircleIcon class="w-3 h-3 mr-1" />
                                            Lulus
                                        </span>
                                        <span v-else
                                              class="px-2 py-1 text-xs rounded-full bg-red-100 text-red-800 flex items-center w-fit">
                                            <XCircleIcon class="w-3 h-3 mr-1" />
                                            Belum Lulus
                                        </span>
                                    </span>
                                    <span v-else class="text-gray-400 italic text-sm">
                                        -
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-500">
                                    <div class="flex items-center">
                                        <CalendarIcon class="w-4 h-4 mr-2 text-gray-400" />
                                        {{ formatDate(result.submitted_at) }}
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <Link :href="`/student/exams/${result.exam_id}/result`"
                                          class="text-indigo-600 hover:text-indigo-900 text-sm font-medium flex items-center justify-end">
                                        Detail
                                        <ChevronRightIcon class="w-4 h-4 ml-1" />
                                    </Link>
                                </td>
                            </tr>
                            
                            <!-- Empty State -->
                            <tr v-if="results.data.length === 0">
                                <td colspan="6" class="px-6 py-12 text-center text-gray-500">
                                    <DocumentTextIcon class="w-12 h-12 mx-auto mb-3 text-gray-400" />
                                    <p class="text-lg font-medium mb-1">Belum ada riwayat ujian</p>
                                    <p class="text-sm">Ikuti ujian untuk melihat nilaimu di sini</p>
                                    <Link href="/student/exams" 
                                          class="mt-4 inline-flex items-center px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700">
                                        <BookOpenIcon class="w-4 h-4 mr-2" />
                                        Lihat Ujian Tersedia
                                    </Link>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div v-if="results.data.length > 0" class="mt-6 flex justify-between items-center">
                    <div class="text-sm text-gray-700">
                        Menampilkan {{ results.from }} - {{ results.to }} dari {{ results.total }} data
                    </div>
                    <div class="flex space-x-1">
                        <Link 
                            v-for="link in results.links" 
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
    </AuthenticatedLayout>
</template>