<script setup>
import { Link } from '@inertiajs/vue3'
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import {
    AcademicCapIcon,
    ClockIcon,
    DocumentTextIcon,
    CheckCircleIcon,
    XCircleIcon,
    ChevronRightIcon,
    CalendarIcon,
    BookOpenIcon,
    ChartBarIcon,
    TrophyIcon,
    LockClosedIcon,
    PlayIcon,
    EyeSlashIcon,
} from '@heroicons/vue/24/outline'

defineProps({
    availableExams: Array,
    completedExams: Array
})

const formatDate = (date) => {
    return new Date(date).toLocaleString('id-ID', {
        dateStyle: 'medium',
        timeStyle: 'short'
    })
}

const getStatusBadge = (exam) => {
    const now = new Date()
    const start = new Date(exam.start_time)
    const end = new Date(exam.end_time)
    
    if (exam.is_completed) {
        return { text: 'Selesai', class: 'bg-green-100 text-green-800', icon: CheckCircleIcon }
    } else if (now < start) {
        return { text: 'Akan Datang', class: 'bg-yellow-100 text-yellow-800', icon: ClockIcon }
    } else if (now >= start && now <= end) {
        return { text: 'Sedang Berlangsung', class: 'bg-blue-100 text-blue-800', icon: PlayIcon }
    } else {
        return { text: 'Tertutup', class: 'bg-red-100 text-red-800', icon: LockClosedIcon }
    }
}
</script>

<template>
    <AuthenticatedLayout>
        <div class="py-6">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                
                <!-- Header -->
                <div class="mb-8">
                    <h1 class="text-2xl font-semibold text-gray-900 flex items-center">
                        <AcademicCapIcon class="w-7 h-7 mr-2 text-indigo-600" />
                        Ujian Saya
                    </h1>
                    <p class="mt-2 text-gray-600">Daftar ujian yang tersedia dan riwayat ujian Anda</p>
                </div>

                <!-- Flash Messages -->
                <div v-if="$page.props.flash?.success" 
                     class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded-lg flex items-center">
                    <CheckCircleIcon class="w-5 h-5 mr-2 text-green-600" />
                    {{ $page.props.flash.success }}
                </div>
                <div v-if="$page.props.flash?.error" 
                     class="mb-4 p-4 bg-red-100 border border-red-400 text-red-700 rounded-lg flex items-center">
                    <XCircleIcon class="w-5 h-5 mr-2 text-red-600" />
                    {{ $page.props.flash.error }}
                </div>

                <!-- Available Exams -->
                <div class="mb-10">
                    <h2 class="text-lg font-medium text-gray-900 mb-4 flex items-center">
                        <BookOpenIcon class="w-5 h-5 mr-2 text-indigo-600" />
                        Ujian Tersedia
                    </h2>
                    
                    <div v-if="availableExams.length === 0" 
                         class="bg-white rounded-lg shadow-sm p-8 text-center border border-gray-200">
                        <DocumentTextIcon class="w-16 h-16 mx-auto mb-4 text-gray-400" />
                        <p class="text-gray-600">Tidak ada ujian yang tersedia saat ini</p>
                    </div>
                    
                    <div v-else class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div v-for="exam in availableExams" :key="exam.id" 
                             class="bg-white rounded-lg shadow-sm border border-gray-200 hover:shadow-md transition-shadow">
                            
                            <div class="p-5">
                                <div class="flex justify-between items-start mb-3">
                                    <div class="flex-1">
                                        <h3 class="font-semibold text-gray-900 mb-1">{{ exam.title }}</h3>
                                        <p class="text-sm text-gray-600 line-clamp-2">{{ exam.description || 'Tidak ada deskripsi' }}</p>
                                    </div>
                                    <span class="px-2 py-1 text-xs rounded-full flex items-center ml-2" 
                                          :class="getStatusBadge(exam).class">
                                        <component :is="getStatusBadge(exam).icon" class="w-3 h-3 mr-1" />
                                        {{ getStatusBadge(exam).text }}
                                    </span>
                                </div>
                                
                                <div class="space-y-2 text-sm text-gray-600 mb-4">
                                    <div class="flex items-center">
                                        <BookOpenIcon class="w-4 h-4 mr-2 text-gray-400" />
                                        {{ exam.subject?.name || 'Umum' }}
                                    </div>
                                    <div class="flex items-center">
                                        <ClockIcon class="w-4 h-4 mr-2 text-gray-400" />
                                        {{ exam.duration }} menit
                                    </div>
                                    <div class="flex items-center">
                                        <DocumentTextIcon class="w-4 h-4 mr-2 text-gray-400" />
                                        {{ exam.questions?.length || 0 }} soal
                                    </div>
                                    <div class="flex items-center">
                                        <CalendarIcon class="w-4 h-4 mr-2 text-gray-400" />
                                        {{ formatDate(exam.start_time) }} - {{ formatDate(exam.end_time) }}
                                    </div>
                                </div>
                                
                                <div class="flex justify-end">
                                    <Link v-if="exam.is_completed" 
                                          :href="`/student/exams/${exam.id}/result`"
                                          class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 text-sm flex items-center">
                                        <TrophyIcon class="w-4 h-4 mr-1" />
                                        Lihat Hasil
                                        <ChevronRightIcon class="w-4 h-4 ml-1" />
                                    </Link>
                                    <Link v-else-if="exam.can_access" 
                                          :href="`/student/exams/${exam.id}`"
                                          class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 text-sm flex items-center">
                                        <PlayIcon class="w-4 h-4 mr-1" />
                                        Mulai Ujian
                                        <ChevronRightIcon class="w-4 h-4 ml-1" />
                                    </Link>
                                    <button v-else 
                                            disabled
                                            class="px-4 py-2 bg-gray-300 text-gray-500 rounded-lg text-sm flex items-center cursor-not-allowed">
                                        <LockClosedIcon class="w-4 h-4 mr-1" />
                                        Belum Tersedia
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Completed Exams History -->
                <div v-if="completedExams.length > 0">
                    <h2 class="text-lg font-medium text-gray-900 mb-4 flex items-center">
                        <ChartBarIcon class="w-5 h-5 mr-2 text-indigo-600" />
                        Riwayat Ujian
                    </h2>
                    
                    <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Ujian</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Mapel</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nilai</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tanggal</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase"></th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                <tr v-for="result in completedExams" :key="result.id" class="hover:bg-gray-50">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="font-medium text-gray-900">{{ result.exam.title }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                                        {{ result.exam.subject?.name || 'Umum' }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <!-- Cek show_score -->
                                        <div v-if="result.exam.show_score">
                                            <div class="flex items-center">
                                                <span class="font-medium" :class="result.score >= result.exam.passing_score ? 'text-green-600' : 'text-red-600'">
                                                    {{ result.score }}
                                                </span>
                                                <span class="text-gray-400 text-sm ml-1">/ 100</span>
                                            </div>
                                        </div>
                                        <div v-else class="text-gray-400 italic text-sm flex items-center">
                                            <EyeSlashIcon class="w-4 h-4 mr-1" />
                                            Nilai disembunyikan
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        {{ formatDate(result.submitted_at) }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-right">
                                        <Link :href="`/student/exams/${result.exam_id}/result`"
                                              class="text-indigo-600 hover:text-indigo-900 text-sm flex items-center justify-end">
                                            Detail
                                            <ChevronRightIcon class="w-4 h-4 ml-1" />
                                        </Link>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>