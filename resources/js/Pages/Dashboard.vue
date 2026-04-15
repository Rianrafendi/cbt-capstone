<script setup>
import { Link, usePage } from '@inertiajs/vue3'
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import {
    UserGroupIcon,
    DocumentTextIcon,
    ClipboardDocumentListIcon,
    ChartBarIcon,
    AcademicCapIcon,
    PlusIcon,
    BookOpenIcon,
    TrophyIcon,
    ArrowTrendingUpIcon,
    CalendarIcon,
} from '@heroicons/vue/24/outline'

const page = usePage()

const props = defineProps({
    stats: Object,
    recentExams: Array,
    recentStudents: Array,
    upcomingExams: Array,
    completedExams: Array
})

const isAdmin = page.props.auth.user.role === 'admin'

// Format tanggal
const formatDate = (date) => {
    return new Date(date).toLocaleDateString('id-ID', {
        day: 'numeric',
        month: 'short',
        year: 'numeric'
    })
}
</script>

<template>
    <AuthenticatedLayout>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
            
            <!-- Welcome Header -->
            <div class="mb-8">
                <h1 class="text-2xl font-semibold text-gray-900 flex items-center">
                    <AcademicCapIcon class="w-7 h-7 mr-2 text-indigo-600" />
                    Selamat Datang, {{ page.props.auth.user.name }}!
                </h1>
                <p class="mt-2 text-gray-600">
                    {{ isAdmin ? 'Panel Administrator - Kelola semua data CBT' : 'Dashboard Siswa - Lihat ujian dan nilaimu' }}
                </p>
            </div>

            <!-- Admin Dashboard -->
            <div v-if="isAdmin">
                <!-- Stats Cards -->
                <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
                    <!-- Total Siswa -->
                    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm text-gray-500">Total Siswa</p>
                                <p class="text-2xl font-semibold text-gray-900">{{ props.stats?.totalStudents || 0 }}</p>
                            </div>
                            <div class="bg-blue-100 rounded-lg p-3">
                                <UserGroupIcon class="w-6 h-6 text-blue-600" />
                            </div>
                        </div>
                    </div>

                    <!-- Total Soal -->
                    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm text-gray-500">Total Soal</p>
                                <p class="text-2xl font-semibold text-gray-900">{{ props.stats?.totalQuestions || 0 }}</p>
                            </div>
                            <div class="bg-green-100 rounded-lg p-3">
                                <DocumentTextIcon class="w-6 h-6 text-green-600" />
                            </div>
                        </div>
                    </div>

                    <!-- Ujian Aktif -->
                    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm text-gray-500">Ujian Aktif</p>
                                <p class="text-2xl font-semibold text-gray-900">{{ props.stats?.activeExams || 0 }}</p>
                            </div>
                            <div class="bg-yellow-100 rounded-lg p-3">
                                <ClipboardDocumentListIcon class="w-6 h-6 text-yellow-600" />
                            </div>
                        </div>
                    </div>

                    <!-- Rata-rata Nilai -->
                    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm text-gray-500">Rata-rata Nilai</p>
                                <p class="text-2xl font-semibold text-gray-900">{{ props.stats?.averageScore || 0 }}</p>
                            </div>
                            <div class="bg-purple-100 rounded-lg p-3">
                                <ChartBarIcon class="w-6 h-6 text-purple-600" />
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 mb-8">
                    <h2 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                        <PlusIcon class="w-5 h-5 mr-2 text-indigo-600" />
                        Aksi Cepat
                    </h2>
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                        <Link href="/students/create" 
                              class="flex items-center justify-center px-4 py-3 bg-blue-50 text-blue-700 rounded-lg hover:bg-blue-100 transition-colors">
                            <UserGroupIcon class="w-5 h-5 mr-2" />
                            Tambah Siswa
                        </Link>
                        <Link href="/questions/create" 
                              class="flex items-center justify-center px-4 py-3 bg-green-50 text-green-700 rounded-lg hover:bg-green-100 transition-colors">
                            <DocumentTextIcon class="w-5 h-5 mr-2" />
                            Tambah Soal
                        </Link>
                        <Link href="/exams/create" 
                              class="flex items-center justify-center px-4 py-3 bg-yellow-50 text-yellow-700 rounded-lg hover:bg-yellow-100 transition-colors">
                            <ClipboardDocumentListIcon class="w-5 h-5 mr-2" />
                            Buat Ujian
                        </Link>
                        <Link href="/exams/report" 
                              class="flex items-center justify-center px-4 py-3 bg-purple-50 text-purple-700 rounded-lg hover:bg-purple-100 transition-colors">
                            <ChartBarIcon class="w-5 h-5 mr-2" />
                            Laporan Nilai
                        </Link>
                    </div>
                </div>

                <!-- Recent Students & Recent Exams -->
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                    <!-- Recent Students -->
                    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                        <h2 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                            <UserGroupIcon class="w-5 h-5 mr-2 text-indigo-600" />
                            Siswa Terbaru
                        </h2>
                        <div class="space-y-3">
                            <div v-if="!props.recentStudents || props.recentStudents.length === 0" 
                                 class="text-gray-500 text-center py-4">
                                Belum ada data siswa
                            </div>
                            <div v-for="student in props.recentStudents" :key="student.id" 
                                 class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                                <div class="flex items-center">
                                    <div class="w-10 h-10 bg-indigo-100 rounded-full flex items-center justify-center mr-3">
                                        <UserGroupIcon class="w-5 h-5 text-indigo-600" />
                                    </div>
                                    <div>
                                        <p class="font-medium text-gray-900">{{ student.name }}</p>
                                        <p class="text-sm text-gray-600">{{ student.nisn }} • {{ student.class }}</p>
                                    </div>
                                </div>
                                <span class="text-xs text-gray-500">{{ formatDate(student.created_at) }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- Recent Exams -->
                    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                        <h2 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                            <ClipboardDocumentListIcon class="w-5 h-5 mr-2 text-indigo-600" />
                            Ujian Terbaru
                        </h2>
                        <div class="space-y-3">
                            <div v-if="!props.recentExams || props.recentExams.length === 0" 
                                 class="text-gray-500 text-center py-4">
                                Belum ada ujian
                            </div>
                            <div v-for="exam in props.recentExams" :key="exam.id" 
                                 class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                                <div class="flex items-center">
                                    <div class="w-10 h-10 bg-green-100 rounded-full flex items-center justify-center mr-3">
                                        <BookOpenIcon class="w-5 h-5 text-green-600" />
                                    </div>
                                    <div>
                                        <p class="font-medium text-gray-900">{{ exam.title }}</p>
                                        <p class="text-sm text-gray-600">{{ exam.subject?.name || 'Umum' }} • {{ exam.duration }} menit</p>
                                    </div>
                                </div>
                                <span class="px-2 py-1 text-xs rounded-full"
                                      :class="exam.is_active ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800'">
                                    {{ exam.is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Student Dashboard -->
            <div v-else>
                <!-- Stats Cards -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                    <!-- Ujian Diikuti -->
                    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 text-center">
                        <div class="bg-indigo-100 rounded-full w-16 h-16 flex items-center justify-center mx-auto mb-3">
                            <ClipboardDocumentListIcon class="w-8 h-8 text-indigo-600" />
                        </div>
                        <p class="text-sm text-gray-500 mb-1">Ujian Telah Diikuti</p>
                        <p class="text-3xl font-bold text-indigo-600">{{ props.stats?.examsTaken || 0 }}</p>
                    </div>
                    
                    <!-- Rata-rata Nilai -->
                    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 text-center">
                        <div class="bg-green-100 rounded-full w-16 h-16 flex items-center justify-center mx-auto mb-3">
                            <ChartBarIcon class="w-8 h-8 text-green-600" />
                        </div>
                        <p class="text-sm text-gray-500 mb-1">Rata-rata Nilai</p>
                        <p class="text-3xl font-bold text-green-600">{{ props.stats?.averageScore || 0 }}</p>
                    </div>
                    
                    <!-- Nilai Tertinggi -->
                    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 text-center">
                        <div class="bg-purple-100 rounded-full w-16 h-16 flex items-center justify-center mx-auto mb-3">
                            <TrophyIcon class="w-8 h-8 text-purple-600" />
                        </div>
                        <p class="text-sm text-gray-500 mb-1">Nilai Tertinggi</p>
                        <p class="text-3xl font-bold text-purple-600">{{ props.stats?.highestScore || 0 }}</p>
                    </div>
                </div>

                <!-- Upcoming Exams -->
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                    <h2 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                        <CalendarIcon class="w-5 h-5 mr-2 text-indigo-600" />
                        Ujian Mendatang
                    </h2>
                    <div v-if="!props.upcomingExams || props.upcomingExams.length === 0" 
                         class="text-gray-500 text-center py-8">
                        <DocumentTextIcon class="w-16 h-16 mx-auto mb-3 text-gray-400" />
                        <p>Tidak ada ujian yang dijadwalkan</p>
                        <Link href="/student/exams" 
                              class="mt-4 inline-flex items-center px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700">
                            <BookOpenIcon class="w-4 h-4 mr-2" />
                            Lihat Ujian Tersedia
                        </Link>
                    </div>
                    <div v-else class="space-y-3">
                        <div v-for="exam in props.upcomingExams" :key="exam.id" 
                             class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                            <div class="flex items-center">
                                <div class="w-12 h-12 bg-indigo-100 rounded-full flex items-center justify-center mr-4">
                                    <BookOpenIcon class="w-6 h-6 text-indigo-600" />
                                </div>
                                <div>
                                    <p class="font-medium text-gray-900">{{ exam.title }}</p>
                                    <p class="text-sm text-gray-600">{{ exam.subject?.name || 'Umum' }} • {{ exam.duration }} menit</p>
                                    <p class="text-xs text-gray-500 mt-1">
                                        {{ formatDate(exam.start_time) }} - {{ formatDate(exam.end_time) }}
                                    </p>
                                </div>
                            </div>
                            <Link :href="`/student/exams/${exam.id}`" 
                                  class="px-3 py-1.5 bg-indigo-600 text-white text-sm rounded-lg hover:bg-indigo-700">
                                Mulai
                            </Link>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>