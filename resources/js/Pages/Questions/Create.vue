<script setup>
import { useForm, Link } from '@inertiajs/vue3'
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import { DocumentTextIcon } from '@heroicons/vue/24/outline'

const props = defineProps({
    subjects: Array,
    classLevels: Array,
    majors: Array,
})

const form = useForm({
    subject_id: '',
    question: '',
    option_a: '',
    option_b: '',
    option_c: '',
    option_d: '',
    option_e: '',
    answer_key: 'A',
    class_level: 'X',
    major: 'Umum',
    explanation: ''
})

const submit = () => {
    form.post('/questions', {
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
                        Tambah Soal Baru
                    </h1>
                    <p class="mt-2 text-gray-600">Isi formulir berikut untuk menambahkan soal ke bank soal</p>
                </div>

                <!-- Form -->
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                    <form @submit.prevent="submit">
                        
                        <!-- Mata Pelajaran, Kelas & Jurusan -->
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Mata Pelajaran <span class="text-red-500">*</span>
                                </label>
                                <select v-model="form.subject_id" 
                                        class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                        :class="{ 'border-red-500': form.errors.subject_id }">
                                    <option value="">Pilih Mapel</option>
                                    <option v-for="subject in subjects" :key="subject.id" :value="subject.id">
                                        {{ subject.name }} ({{ subject.code }})
                                    </option>
                                </select>
                                <p v-if="form.errors.subject_id" class="mt-1 text-sm text-red-600">{{ form.errors.subject_id }}</p>
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Kelas <span class="text-red-500">*</span>
                                </label>
                                <select v-model="form.class_level" 
                                        class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                        :class="{ 'border-red-500': form.errors.class_level }">
                                    <option v-for="level in classLevels" :key="level" :value="level">
                                        Kelas {{ level }}
                                    </option>
                                </select>
                                <p v-if="form.errors.class_level" class="mt-1 text-sm text-red-600">{{ form.errors.class_level }}</p>
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Jurusan <span class="text-red-500">*</span>
                                </label>
                                <select v-model="form.major" 
                                        class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                        :class="{ 'border-red-500': form.errors.major }">
                                    <option v-for="major in majors" :key="major" :value="major">
                                        {{ major }}
                                    </option>
                                </select>
                                <p v-if="form.errors.major" class="mt-1 text-sm text-red-600">{{ form.errors.major }}</p>
                            </div>
                        </div>

                        <!-- Pertanyaan -->
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Pertanyaan <span class="text-red-500">*</span>
                            </label>
                            <textarea 
                                v-model="form.question" 
                                rows="3"
                                class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                :class="{ 'border-red-500': form.errors.question }"
                                placeholder="Tulis pertanyaan di sini..."
                            ></textarea>
                            <p v-if="form.errors.question" class="mt-1 text-sm text-red-600">{{ form.errors.question }}</p>
                        </div>

                        <!-- Opsi Jawaban -->
                        <div class="space-y-3 mb-4">
                            <label class="block text-sm font-medium text-gray-700">
                                Opsi Jawaban <span class="text-red-500">*</span>
                            </label>
                            
                            <div class="flex items-start space-x-3">
                                <span class="w-8 h-8 flex items-center justify-center bg-gray-100 rounded-full text-sm font-medium">A</span>
                                <input 
                                    type="text" 
                                    v-model="form.option_a" 
                                    class="flex-1 rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                    :class="{ 'border-red-500': form.errors.option_a }"
                                    placeholder="Opsi A"
                                >
                            </div>
                            <p v-if="form.errors.option_a" class="ml-11 text-sm text-red-600">{{ form.errors.option_a }}</p>
                            
                            <div class="flex items-start space-x-3">
                                <span class="w-8 h-8 flex items-center justify-center bg-gray-100 rounded-full text-sm font-medium">B</span>
                                <input 
                                    type="text" 
                                    v-model="form.option_b" 
                                    class="flex-1 rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                    :class="{ 'border-red-500': form.errors.option_b }"
                                    placeholder="Opsi B"
                                >
                            </div>
                            <p v-if="form.errors.option_b" class="ml-11 text-sm text-red-600">{{ form.errors.option_b }}</p>
                            
                            <div class="flex items-start space-x-3">
                                <span class="w-8 h-8 flex items-center justify-center bg-gray-100 rounded-full text-sm font-medium">C</span>
                                <input 
                                    type="text" 
                                    v-model="form.option_c" 
                                    class="flex-1 rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                    :class="{ 'border-red-500': form.errors.option_c }"
                                    placeholder="Opsi C"
                                >
                            </div>
                            <p v-if="form.errors.option_c" class="ml-11 text-sm text-red-600">{{ form.errors.option_c }}</p>
                            
                            <div class="flex items-start space-x-3">
                                <span class="w-8 h-8 flex items-center justify-center bg-gray-100 rounded-full text-sm font-medium">D</span>
                                <input 
                                    type="text" 
                                    v-model="form.option_d" 
                                    class="flex-1 rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                    :class="{ 'border-red-500': form.errors.option_d }"
                                    placeholder="Opsi D"
                                >
                            </div>
                            <p v-if="form.errors.option_d" class="ml-11 text-sm text-red-600">{{ form.errors.option_d }}</p>
                            
                            <div class="flex items-start space-x-3">
                                <span class="w-8 h-8 flex items-center justify-center bg-gray-100 rounded-full text-sm font-medium">E</span>
                                <input 
                                    type="text" 
                                    v-model="form.option_e" 
                                    class="flex-1 rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                    placeholder="Opsi E (Opsional)"
                                >
                            </div>
                        </div>

                        <!-- Kunci Jawaban -->
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Kunci Jawaban <span class="text-red-500">*</span>
                            </label>
                            <div class="flex space-x-4">
                                <label v-for="opt in ['A', 'B', 'C', 'D', 'E']" :key="opt" class="inline-flex items-center cursor-pointer">
                                    <input 
                                        type="radio" 
                                        v-model="form.answer_key" 
                                        :value="opt" 
                                        class="form-radio text-indigo-600 focus:ring-indigo-500"
                                    >
                                    <span class="ml-2">{{ opt }}</span>
                                </label>
                            </div>
                            <p v-if="form.errors.answer_key" class="mt-1 text-sm text-red-600">{{ form.errors.answer_key }}</p>
                        </div>

                        <!-- Pembahasan -->
                        <div class="mb-6">
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Pembahasan (Opsional)
                            </label>
                            <textarea 
                                v-model="form.explanation" 
                                rows="3"
                                class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                placeholder="Tulis pembahasan jawaban di sini..."
                            ></textarea>
                        </div>

                        <!-- Tombol -->
                        <div class="flex justify-end space-x-3">
                            <Link 
                                href="/questions" 
                                class="px-6 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition-colors"
                            >
                                Batal
                            </Link>
                            <button 
                                type="submit" 
                                :disabled="form.processing"
                                class="px-6 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 disabled:opacity-50 transition-colors"
                            >
                                {{ form.processing ? 'Menyimpan...' : 'Simpan Soal' }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>