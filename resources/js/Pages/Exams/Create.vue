<script setup>
import { useForm, Link } from '@inertiajs/vue3'
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import { DocumentTextIcon } from '@heroicons/vue/24/outline'

const props = defineProps({
    subjects: Array,
})

// ============================================
// HELPER FUNCTIONS UNTUK TIMEZONE
// ============================================

// Konversi WIB ke UTC untuk dikirim ke server (kurangi 7 jam)
const wibToUTC = (wibString) => {
    if (!wibString) return ''
    const date = new Date(wibString)
    date.setHours(date.getHours() - 7)
    return date.toISOString().slice(0, 16)
}

// Format ke WIB untuk tampilan label (24 jam) - PARSING MANUAL
const formatToWIB = (dateString) => {
    if (!dateString) return '-'
    
    const [datePart, timePart] = dateString.split('T')
    if (!datePart || !timePart) return dateString
    
    const [year, month, day] = datePart.split('-')
    const [hour, minute] = timePart.split(':')
    
    return `${day}/${month}/${year}, ${hour}.${minute}`
}

// ============================================
// FORM
// ============================================

const form = useForm({
    title: '',
    description: '',
    subject_id: '',
    class_level: 'X',
    major: 'Umum',
    duration: 60,
    start_time: '',
    end_time: '',
    passing_score: 70,
    show_score: true,
    randomize_questions: false,
    is_active: true,
})

// Set default datetime ke waktu lokal (WIB)
const now = new Date()
const tomorrow = new Date(now.getTime() + 24 * 60 * 60 * 1000)

form.start_time = now.toISOString().slice(0, 16)
form.end_time = tomorrow.toISOString().slice(0, 16)

// Submit form
const submit = () => {
    form.transform(data => ({
        ...data,
        start_time: wibToUTC(data.start_time),
        end_time: wibToUTC(data.end_time),
    })).post('/exams', {
        onSuccess: () => {
            form.reset()
        }
    })
}
</script>

<template>
    <AuthenticatedLayout>
        <div class="py-6">
            <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
                
                <!-- Header -->
                <div class="mb-6">
                    <h1 class="text-2xl font-semibold text-gray-900 flex items-center">
                        <DocumentTextIcon class="w-7 h-7 mr-2 text-indigo-600" />
                        Buat Ujian Baru
                    </h1>
                    <p class="mt-2 text-gray-600">Isi informasi ujian. Soal dapat dipilih di halaman edit.</p>
                </div>

                <!-- Form -->
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                    <form @submit.prevent="submit">
                        
                        <!-- Judul & Mapel -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Judul Ujian <span class="text-red-500">*</span>
                                </label>
                                <input 
                                    type="text" 
                                    v-model="form.title" 
                                    class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                    :class="{ 'border-red-500': form.errors.title }"
                                    placeholder="Contoh: Ujian Tengah Semester"
                                >
                                <p v-if="form.errors.title" class="mt-1 text-sm text-red-600">{{ form.errors.title }}</p>
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Mata Pelajaran <span class="text-red-500">*</span>
                                </label>
                                <select 
                                    v-model="form.subject_id" 
                                    class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                    :class="{ 'border-red-500': form.errors.subject_id }"
                                >
                                    <option value="">Pilih Mata Pelajaran</option>
                                    <option v-for="subject in subjects" :key="subject.id" :value="subject.id">
                                        {{ subject.name }}
                                    </option>
                                </select>
                                <p v-if="form.errors.subject_id" class="mt-1 text-sm text-red-600">{{ form.errors.subject_id }}</p>
                            </div>
                        </div>

                        <!-- Kelas & Jurusan -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Kelas <span class="text-red-500">*</span>
                                </label>
                                <select 
                                    v-model="form.class_level" 
                                    class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                    :class="{ 'border-red-500': form.errors.class_level }"
                                >
                                    <option value="">Pilih Kelas</option>
                                    <option value="X">Kelas X</option>
                                    <option value="XI">Kelas XI</option>
                                    <option value="XII">Kelas XII</option>
                                </select>
                                <p v-if="form.errors.class_level" class="mt-1 text-sm text-red-600">{{ form.errors.class_level }}</p>
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Jurusan <span class="text-red-500">*</span>
                                </label>
                                <select 
                                    v-model="form.major" 
                                    class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                    :class="{ 'border-red-500': form.errors.major }"
                                >
                                    <option value="">Pilih Jurusan</option>
                                    <option value="IPA">IPA</option>
                                    <option value="IPS">IPS</option>
                                    <option value="Bahasa">Bahasa</option>
                                    <option value="Umum">Umum (Semua Jurusan)</option>
                                </select>
                                <p v-if="form.errors.major" class="mt-1 text-sm text-red-600">{{ form.errors.major }}</p>
                            </div>
                        </div>

                        <!-- Deskripsi -->
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Deskripsi</label>
                            <textarea 
                                v-model="form.description" 
                                rows="3"
                                class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                placeholder="Deskripsi ujian (opsional)"
                            ></textarea>
                        </div>

                        <!-- Durasi & KKM -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Durasi (menit) <span class="text-red-500">*</span>
                                </label>
                                <input 
                                    type="number" 
                                    v-model="form.duration" 
                                    min="1"
                                    class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                    :class="{ 'border-red-500': form.errors.duration }"
                                >
                                <p v-if="form.errors.duration" class="mt-1 text-sm text-red-600">{{ form.errors.duration }}</p>
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Nilai KKM <span class="text-red-500">*</span>
                                </label>
                                <input 
                                    type="number" 
                                    v-model="form.passing_score" 
                                    min="0"
                                    max="100"
                                    class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                    :class="{ 'border-red-500': form.errors.passing_score }"
                                >
                                <p v-if="form.errors.passing_score" class="mt-1 text-sm text-red-600">{{ form.errors.passing_score }}</p>
                            </div>
                        </div>

                        <!-- Waktu Mulai & Selesai -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Waktu Mulai <span class="text-red-500">*</span>
                                </label>
                                <input 
                                    type="datetime-local" 
                                    v-model="form.start_time" 
                                    class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                    :class="{ 'border-red-500': form.errors.start_time }"
                                >
                                <p class="text-xs text-gray-500 mt-1">
                                    WIB: {{ formatToWIB(form.start_time) }}
                                </p>
                                <p v-if="form.errors.start_time" class="mt-1 text-sm text-red-600">{{ form.errors.start_time }}</p>
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Waktu Selesai <span class="text-red-500">*</span>
                                </label>
                                <input 
                                    type="datetime-local" 
                                    v-model="form.end_time" 
                                    class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                    :class="{ 'border-red-500': form.errors.end_time }"
                                >
                                <p class="text-xs text-gray-500 mt-1">
                                    WIB: {{ formatToWIB(form.end_time) }}
                                </p>
                                <p v-if="form.errors.end_time" class="mt-1 text-sm text-red-600">{{ form.errors.end_time }}</p>
                            </div>
                        </div>

                        <!-- Settings -->
                        <div class="space-y-3 mb-6 p-4 bg-gray-50 rounded-lg">
                            <h3 class="text-sm font-medium text-gray-700 mb-3">Pengaturan Ujian</h3>
                            
                            <label class="flex items-center cursor-pointer">
                                <input type="checkbox" v-model="form.show_score" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500">
                                <span class="ml-2 text-sm text-gray-700">Tampilkan nilai setelah ujian selesai</span>
                            </label>
                            
                            <label class="flex items-center cursor-pointer">
                                <input type="checkbox" v-model="form.randomize_questions" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500">
                                <span class="ml-2 text-sm text-gray-700">Acak urutan soal untuk setiap siswa</span>
                            </label>
                            
                            <label class="flex items-center cursor-pointer">
                                <input type="checkbox" v-model="form.is_active" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500">
                                <span class="ml-2 text-sm text-gray-700">Aktifkan ujian (siswa dapat mengakses)</span>
                            </label>
                        </div>

                        <!-- Tombol -->
                        <div class="flex justify-end space-x-3">
                            <Link 
                                href="/exams" 
                                class="px-6 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition-colors"
                            >
                                Batal
                            </Link>
                            <button 
                                type="submit" 
                                :disabled="form.processing"
                                class="px-6 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 disabled:opacity-50 transition-colors"
                            >
                                {{ form.processing ? 'Menyimpan...' : 'Lanjut Pilih Soal →' }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>