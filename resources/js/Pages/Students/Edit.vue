<script setup>
import { useForm, Link } from '@inertiajs/vue3'
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import {
    UserIcon,
    EnvelopeIcon,
    IdentificationIcon,
    BuildingOfficeIcon,
    PhoneIcon,
    MapPinIcon,
    AcademicCapIcon,
} from '@heroicons/vue/24/outline'

const props = defineProps({
    student: Object
})

const form = useForm({
    name: props.student.name,
    email: props.student.email,
    nisn: props.student.nisn || '',
    class: props.student.class || '',
    major: props.student.major || '',
    phone: props.student.phone || '',
    address: props.student.address || '',
    gender: props.student.gender || 'L',
})

const submit = () => {
    form.put(`/students/${props.student.id}`)
}
</script>

<template>
    <AuthenticatedLayout>
        <div class="py-6">
            <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
                
                <!-- Header -->
                <div class="mb-6">
                    <h1 class="text-2xl font-semibold text-gray-900 flex items-center">
                        <AcademicCapIcon class="w-7 h-7 mr-2 text-indigo-600" />
                        Edit Data Siswa
                    </h1>
                    <p class="mt-2 text-gray-600">Perbarui informasi siswa</p>
                </div>

                <!-- Form -->
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                    <form @submit.prevent="submit">
                        
                        <!-- Nama Lengkap -->
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Nama Lengkap <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <UserIcon class="h-5 w-5 text-gray-400" />
                                </div>
                                <input
                                    type="text"
                                    v-model="form.name"
                                    class="block w-full pl-10 pr-3 py-2.5 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
                                    :class="{ 'border-red-500 ring-red-200': form.errors.name }"
                                    placeholder="Nama lengkap"
                                    required
                                />
                            </div>
                            <p v-if="form.errors.name" class="mt-2 text-sm text-red-600">{{ form.errors.name }}</p>
                        </div>

                        <!-- Email & NISN -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                            <!-- Email -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Email <span class="text-red-500">*</span>
                                </label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <EnvelopeIcon class="h-5 w-5 text-gray-400" />
                                    </div>
                                    <input
                                        type="email"
                                        v-model="form.email"
                                        class="block w-full pl-10 pr-3 py-2.5 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
                                        :class="{ 'border-red-500 ring-red-200': form.errors.email }"
                                        placeholder="nama@email.com"
                                        required
                                    />
                                </div>
                                <p v-if="form.errors.email" class="mt-2 text-sm text-red-600">{{ form.errors.email }}</p>
                            </div>

                            <!-- NISN -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    NISN <span class="text-red-500">*</span>
                                </label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <IdentificationIcon class="h-5 w-5 text-gray-400" />
                                    </div>
                                    <input
                                        type="text"
                                        v-model="form.nisn"
                                        class="block w-full pl-10 pr-3 py-2.5 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
                                        :class="{ 'border-red-500 ring-red-200': form.errors.nisn }"
                                        placeholder="Nomor Induk Siswa"
                                        required
                                    />
                                </div>
                                <p v-if="form.errors.nisn" class="mt-2 text-sm text-red-600">{{ form.errors.nisn }}</p>
                            </div>
                        </div>

                        <!-- Kelas & Jurusan -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                            <!-- Kelas -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Kelas <span class="text-red-500">*</span>
                                </label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <BuildingOfficeIcon class="h-5 w-5 text-gray-400" />
                                    </div>
                                    <select
                                        v-model="form.class"
                                        class="block w-full pl-10 pr-3 py-2.5 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
                                        :class="{ 'border-red-500 ring-red-200': form.errors.class }"
                                        required
                                    >
                                        <option value="">Pilih Kelas</option>
                                        <option value="X">Kelas X</option>
                                        <option value="XI">Kelas XI</option>
                                        <option value="XII">Kelas XII</option>
                                    </select>
                                </div>
                                <p v-if="form.errors.class" class="mt-2 text-sm text-red-600">{{ form.errors.class }}</p>
                            </div>

                            <!-- Jurusan -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Jurusan <span class="text-red-500">*</span>
                                </label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <AcademicCapIcon class="h-5 w-5 text-gray-400" />
                                    </div>
                                    <select
                                        v-model="form.major"
                                        class="block w-full pl-10 pr-3 py-2.5 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
                                        :class="{ 'border-red-500 ring-red-200': form.errors.major }"
                                        required
                                    >
                                        <option value="">Pilih Jurusan</option>
                                        <option value="IPA">IPA</option>
                                        <option value="IPS">IPS</option>
                                        <option value="Bahasa">Bahasa</option>
                                    </select>
                                </div>
                                <p v-if="form.errors.major" class="mt-2 text-sm text-red-600">{{ form.errors.major }}</p>
                            </div>
                        </div>

                        <!-- Telepon & Jenis Kelamin -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                            <!-- Telepon -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Telepon
                                </label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <PhoneIcon class="h-5 w-5 text-gray-400" />
                                    </div>
                                    <input
                                        type="text"
                                        v-model="form.phone"
                                        class="block w-full pl-10 pr-3 py-2.5 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
                                        placeholder="Nomor telepon"
                                    />
                                </div>
                                <p v-if="form.errors.phone" class="mt-2 text-sm text-red-600">{{ form.errors.phone }}</p>
                            </div>

                            <!-- Jenis Kelamin -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Jenis Kelamin <span class="text-red-500">*</span>
                                </label>
                                <div class="flex items-center space-x-6 py-2.5">
                                    <label class="flex items-center cursor-pointer">
                                        <input
                                            type="radio"
                                            v-model="form.gender"
                                            value="L"
                                            class="w-4 h-4 text-indigo-600 border-gray-300 focus:ring-indigo-500"
                                        />
                                        <span class="ml-2 text-sm text-gray-700">Laki-laki</span>
                                    </label>
                                    <label class="flex items-center cursor-pointer">
                                        <input
                                            type="radio"
                                            v-model="form.gender"
                                            value="P"
                                            class="w-4 h-4 text-indigo-600 border-gray-300 focus:ring-indigo-500"
                                        />
                                        <span class="ml-2 text-sm text-gray-700">Perempuan</span>
                                    </label>
                                </div>
                                <p v-if="form.errors.gender" class="mt-2 text-sm text-red-600">{{ form.errors.gender }}</p>
                            </div>
                        </div>

                        <!-- Alamat -->
                        <div class="mb-6">
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Alamat
                            </label>
                            <div class="relative">
                                <div class="absolute top-3 left-0 pl-3 flex items-start pointer-events-none">
                                    <MapPinIcon class="h-5 w-5 text-gray-400" />
                                </div>
                                <textarea
                                    v-model="form.address"
                                    rows="3"
                                    class="block w-full pl-10 pr-3 py-2.5 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
                                    placeholder="Alamat lengkap"
                                ></textarea>
                            </div>
                            <p v-if="form.errors.address" class="mt-2 text-sm text-red-600">{{ form.errors.address }}</p>
                        </div>

                        <!-- Tombol -->
                        <div class="flex justify-end space-x-3">
                            <Link
                                href="/students"
                                class="px-6 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition-colors"
                            >
                                Batal
                            </Link>
                            <button
                                type="submit"
                                :disabled="form.processing"
                                class="px-6 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 disabled:opacity-50 transition-colors"
                            >
                                {{ form.processing ? 'Menyimpan...' : 'Perbarui Data' }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>