<script setup>
import { Link } from '@inertiajs/vue3'
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import {
    AcademicCapIcon,
    CheckCircleIcon,
    XCircleIcon,
    TrophyIcon,
    ArrowLeftIcon,
    BookOpenIcon,
    ClockIcon,
    DocumentTextIcon,
    ChartBarIcon,
    HomeIcon,
    EyeSlashIcon
} from '@heroicons/vue/24/outline'

defineProps({
    result: Object,
    exam: Object,
    showScore: Boolean,
    passed: Boolean
})

const formatDate = (date) => {
    return new Date(date).toLocaleString('id-ID', {
        dateStyle: 'full',
        timeStyle: 'short'
    })
}
</script>

<template>
    <AuthenticatedLayout>
        <div class="py-6">
            <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
                
                <!-- Back Button -->
                <Link href="/student/exams" class="inline-flex items-center text-gray-600 hover:text-gray-900 mb-6">
                    <ArrowLeftIcon class="w-4 h-4 mr-1" />
                    Kembali ke Daftar Ujian
                </Link>
                
                <!-- Header -->
                <div class="text-center mb-8">
                    <div class="inline-flex items-center justify-center w-20 h-20 rounded-full mb-4"
                         :class="passed ? 'bg-green-100' : 'bg-red-100'">
                        <TrophyIcon v-if="passed" class="w-10 h-10 text-green-600" />
                        <XCircleIcon v-else class="w-10 h-10 text-red-600" />
                    </div>
                    <h1 class="text-2xl font-semibold text-gray-900 mb-2">
                        {{ exam.title }}
                    </h1>
                    <p class="text-gray-600">{{ exam.subject?.name || 'Umum' }}</p>
                </div>

                <!-- Nilai Card -->
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 mb-6">
                    <h2 class="text-lg font-medium text-gray-900 mb-4 flex items-center justify-center">
                        <ChartBarIcon class="w-5 h-5 mr-2 text-indigo-600" />
                        Hasil Ujian
                    </h2>
                    
                    <div v-if="showScore" class="text-center">
                        <div class="text-6xl font-bold mb-2" :class="passed ? 'text-green-600' : 'text-red-600'">
                            {{ result.score }}
                        </div>
                        <p class="text-gray-600 mb-4">dari 100</p>
                        
                        <div class="flex justify-center space-x-8 mb-6">
                            <div class="text-center">
                                <p class="text-sm text-gray-500">Benar</p>
                                <p class="text-2xl font-semibold text-green-600">{{ result.correct_answers }}</p>
                            </div>
                            <div class="text-center">
                                <p class="text-sm text-gray-500">Salah</p>
                                <p class="text-2xl font-semibold text-red-600">{{ result.total_questions - result.correct_answers }}</p>
                            </div>
                            <div class="text-center">
                                <p class="text-sm text-gray-500">Total Soal</p>
                                <p class="text-2xl font-semibold text-gray-900">{{ result.total_questions }}</p>
                            </div>
                        </div>
                        
                        <div class="border-t pt-4">
                            <p class="text-sm text-gray-600">
                                <span class="font-medium">KKM:</span> {{ exam.passing_score }}
                            </p>
                            <p class="mt-2 font-medium" :class="passed ? 'text-green-600' : 'text-red-600'">
                                <CheckCircleIcon v-if="passed" class="w-5 h-5 inline mr-1" />
                                <XCircleIcon v-else class="w-5 h-5 inline mr-1" />
                                Status: {{ passed ? 'LULUS' : 'BELUM LULUS' }}
                            </p>
                        </div>
                    </div>
                    
                    <div v-else class="text-center py-8">
                        <EyeSlashIcon class="w-16 h-16 mx-auto text-gray-400 mb-4" />
                        <h3 class="text-lg font-medium text-gray-900 mb-2">Nilai Belum Ditampilkan</h3>
                        <p class="text-gray-600">Nilai ujian ini akan diumumkan oleh admin kemudian.</p>
                        <p class="text-gray-500 text-sm mt-4">Terima kasih telah mengikuti ujian!</p>
                    </div>
                </div>

                <!-- Info Ujian -->
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 mb-6">
                    <h3 class="font-medium text-gray-900 mb-4 flex items-center">
                        <DocumentTextIcon class="w-5 h-5 mr-2 text-indigo-600" />
                        Informasi Ujian
                    </h3>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                        <div class="flex items-center">
                            <ClockIcon class="w-4 h-4 mr-2 text-gray-400" />
                            <span class="text-gray-600">Waktu Mulai:</span>
                            <span class="ml-2 font-medium">{{ formatDate(result.started_at) }}</span>
                        </div>
                        <div class="flex items-center">
                            <ClockIcon class="w-4 h-4 mr-2 text-gray-400" />
                            <span class="text-gray-600">Waktu Selesai:</span>
                            <span class="ml-2 font-medium">{{ formatDate(result.submitted_at) }}</span>
                        </div>
                        <div class="flex items-center">
                            <BookOpenIcon class="w-4 h-4 mr-2 text-gray-400" />
                            <span class="text-gray-600">Mata Pelajaran:</span>
                            <span class="ml-2 font-medium">{{ exam.subject?.name || 'Umum' }}</span>
                        </div>
                        <div class="flex items-center">
                            <AcademicCapIcon class="w-4 h-4 mr-2 text-gray-400" />
                            <span class="text-gray-600">Durasi:</span>
                            <span class="ml-2 font-medium">{{ exam.duration }} menit</span>
                        </div>
                    </div>
                </div>

                <!-- Tombol Kembali -->
                <div class="flex justify-center">
                    <Link href="/student/exams" 
                          class="px-6 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 flex items-center">
                        <HomeIcon class="w-4 h-4 mr-2" />
                        Kembali ke Dashboard
                    </Link>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>