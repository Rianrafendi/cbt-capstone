<script setup>
import { useForm, Link } from '@inertiajs/vue3'
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'

const props = defineProps({
    question: Object,
    subjects: Array,
    levels: Array
})

const form = useForm({
    subject_id: props.question.subject_id,
    question: props.question.question,
    option_a: props.question.option_a,
    option_b: props.question.option_b,
    option_c: props.question.option_c,
    option_d: props.question.option_d,
    option_e: props.question.option_e || '',
    answer_key: props.question.answer_key,
    level: props.question.level,
    explanation: props.question.explanation || ''
})

const submit = () => {
    form.put(`/questions/${props.question.id}`)
}
</script>

<template>
    <AuthenticatedLayout>
        <div class="py-6">
            <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
                
                <!-- Header -->
                <div class="mb-6">
                    <h1 class="text-2xl font-semibold text-gray-900">Edit Soal</h1>
                    <p class="mt-2 text-gray-600">Perbarui informasi soal</p>
                </div>

                <!-- Form -->
                <div class="bg-white rounded-lg shadow-sm p-6">
                    <form @submit.prevent="submit">
                        
                        <!-- Mata Pelajaran & Tingkat Kesulitan -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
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
                                        {{ subject.name }} ({{ subject.code }})
                                    </option>
                                </select>
                                <p v-if="form.errors.subject_id" class="mt-1 text-sm text-red-600">{{ form.errors.subject_id }}</p>
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Tingkat Kesulitan <span class="text-red-500">*</span>
                                </label>
                                <select 
                                    v-model="form.level" 
                                    class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                >
                                    <option v-for="level in levels" :key="level" :value="level">
                                        {{ level }}
                                    </option>
                                </select>
                                <p v-if="form.errors.level" class="mt-1 text-sm text-red-600">{{ form.errors.level }}</p>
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
                            
                            <div class="grid grid-cols-1 gap-3">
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
                        </div>

                        <!-- Kunci Jawaban -->
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Kunci Jawaban <span class="text-red-500">*</span>
                            </label>
                            <div class="flex space-x-4">
                                <label v-for="option in ['A', 'B', 'C', 'D', 'E']" :key="option" class="inline-flex items-center">
                                    <input 
                                        type="radio" 
                                        v-model="form.answer_key" 
                                        :value="option" 
                                        class="form-radio text-indigo-600"
                                    >
                                    <span class="ml-2">{{ option }}</span>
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
                                class="px-6 py-2 bg-gray-300 text-gray-700 rounded-lg hover:bg-gray-400 transition-colors"
                            >
                                Batal
                            </Link>
                            <button 
                                type="submit" 
                                :disabled="form.processing"
                                class="px-6 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 disabled:opacity-50 transition-colors"
                            >
                                {{ form.processing ? 'Menyimpan...' : 'Perbarui Soal' }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>