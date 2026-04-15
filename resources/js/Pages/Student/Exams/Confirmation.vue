<script setup>
import { Link } from '@inertiajs/vue3'
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import {
    AcademicCapIcon,
    ClockIcon,
    DocumentTextIcon,
    ExclamationTriangleIcon,
    PlayIcon,
    ArrowLeftIcon,
    BookOpenIcon,
    CheckCircleIcon,
    CalendarIcon
} from '@heroicons/vue/24/outline'

defineProps({
    exam: Object,
    totalQuestions: Number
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
                <div class="mb-6">
                    <h1 class="text-2xl font-semibold text-gray-900 flex items-center">
                        <AcademicCapIcon class="w-7 h-7 mr-2 text-indigo-600" />
                        {{ exam.title }}
                    </h1>
                    <p class="mt-2 text-gray-600">{{ exam.subject?.name || 'Umum' }}</p>
                </div>

                <!-- Info Ujian -->
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 mb-6">
                    <h2 class="text-lg font-medium text-gray-900 mb-4 flex items-center">
                        <DocumentTextIcon class="w-5 h-5 mr-2 text-indigo-600" />
                        Informasi Ujian
                    </h2>
                    
                    <div class="space-y-3 text-gray-700">
                        <div class="flex items-start">
                            <BookOpenIcon class="w-5 h-5 mr-3 text-gray-400 mt-0.5" />
                            <div>
                                <span class="font-medium">Deskripsi:</span>
                                <p class="mt-1">{{ exam.description || 'Tidak ada deskripsi' }}</p>
                            </div>
                        </div>
                        
                        <div class="flex items-center">
                            <ClockIcon class="w-5 h-5 mr-3 text-gray-400" />
                            <span><span class="font-medium">Durasi:</span> {{ exam.duration }} menit</span>
                        </div>
                        
                        <div class="flex items-center">
                            <DocumentTextIcon class="w-5 h-5 mr-3 text-gray-400" />
                            <span><span class="font-medium">Jumlah Soal:</span> {{ totalQuestions }} soal</span>
                        </div>
                        
                        <div class="flex items-center">
                            <CalendarIcon class="w-5 h-5 mr-3 text-gray-400" />
                            <span><span class="font-medium">Batas Waktu:</span> {{ formatDate(exam.end_time) }}</span>
                        </div>
                        
                        <div class="flex items-center">
                            <CheckCircleIcon class="w-5 h-5 mr-3 text-gray-400" />
                            <span><span class="font-medium">KKM:</span> {{ exam.passing_score }}</span>
                        </div>
                    </div>
                </div>

                <!-- Aturan Ujian -->
                <div class="bg-yellow-50 rounded-lg border border-yellow-200 p-6 mb-6">
                    <h3 class="font-medium text-yellow-800 mb-3 flex items-center">
                        <ExclamationTriangleIcon class="w-5 h-5 mr-2" />
                        Peraturan Ujian
                    </h3>
                    <ul class="space-y-2 text-sm text-yellow-700 list-disc list-inside">
                        <li>Pastikan Anda memiliki koneksi internet yang stabil</li>
                        <li>Jangan menutup atau me-refresh halaman selama ujian</li>
                        <li>Waktu akan terus berjalan meskipun Anda menutup browser</li>
                        <li>Jawaban akan otomatis tersimpan saat Anda berpindah soal</li>
                        <li>Ujian akan otomatis terkumpul jika waktu habis</li>
                        <li v-if="!exam.show_score">Nilai akan diumumkan oleh admin kemudian</li>
                    </ul>
                </div>

                <!-- Tombol Mulai -->
                <div class="flex justify-center">
                    <Link :href="`/student/exams/${exam.id}/start`" 
                          class="px-8 py-3 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 text-lg font-medium flex items-center shadow-sm">
                        <PlayIcon class="w-6 h-6 mr-2" />
                        Mulai Ujian Sekarang
                    </Link>
                </div>
                
                <p class="text-center text-sm text-gray-500 mt-4">
                    Klik "Mulai Ujian" untuk memulai. Timer akan mulai berjalan!
                </p>
            </div>
        </div>
    </AuthenticatedLayout>
</template>