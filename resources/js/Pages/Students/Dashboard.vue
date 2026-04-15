<script setup>
import { Link } from '@inertiajs/vue3'
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'

defineProps({
    upcomingExams: Array,
    completedExams: Array,
    stats: Object
})
</script>

<template>
    <AuthenticatedLayout>
        <div class="py-6">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <h1 class="text-2xl font-semibold text-gray-900">Dashboard Siswa</h1>
                <p class="mt-2 text-gray-600">Selamat datang, {{ $page.props.auth.user.name }}!</p>
            </div>

            <!-- Student Stats -->
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-8">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="bg-white overflow-hidden shadow-sm rounded-lg">
                        <div class="p-6">
                            <div class="text-center">
                                <p class="text-sm font-medium text-gray-500">Ujian Telah Diikuti</p>
                                <p class="text-3xl font-bold text-indigo-600">{{ stats.examsTaken }}</p>
                            </div>
                        </div>
                    </div>
                    <div class="bg-white overflow-hidden shadow-sm rounded-lg">
                        <div class="p-6">
                            <div class="text-center">
                                <p class="text-sm font-medium text-gray-500">Rata-rata Nilai</p>
                                <p class="text-3xl font-bold text-green-600">{{ stats.averageScore }}</p>
                            </div>
                        </div>
                    </div>
                    <div class="bg-white overflow-hidden shadow-sm rounded-lg">
                        <div class="p-6">
                            <div class="text-center">
                                <p class="text-sm font-medium text-gray-500">Nilai Tertinggi</p>
                                <p class="text-3xl font-bold text-purple-600">{{ stats.highestScore }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Upcoming Exams -->
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-8">
                <div class="bg-white overflow-hidden shadow-sm rounded-lg">
                    <div class="p-6">
                        <h3 class="text-lg font-medium text-gray-900 mb-4">Ujian Mendatang</h3>
                        <div v-if="upcomingExams.length === 0" class="text-center py-8 text-gray-500">
                            📝 Tidak ada ujian yang dijadwalkan saat ini
                        </div>
                        <div v-else class="space-y-3">
                            <!-- List upcoming exams -->
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>