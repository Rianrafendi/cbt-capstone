<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3'
import {
    UserIcon,
    EnvelopeIcon,
    LockClosedIcon,
    EyeIcon,
    EyeSlashIcon,
    AcademicCapIcon,
    IdentificationIcon,
    PhoneIcon,
    MapPinIcon,
} from '@heroicons/vue/24/outline'
import { ref } from 'vue'

const form = useForm({
    name: '',
    email: '',
    nisn: '',
    class: '',
    major: '',
    phone: '',
    address: '',
    gender: 'L',
    password: '',
    password_confirmation: '',
})

const showPassword = ref(false)
const showPasswordConfirmation = ref(false)

const submit = () => {
    form.post(route('register'), {
        onFinish: () => form.reset('password', 'password_confirmation'),
    })
}
</script>

<template>
    <Head title="Register" />

    <div class="min-h-screen flex items-center justify-center py-4 px-4 sm:px-6 lg:px-8 bg-gradient-to-br from-indigo-50 via-white to-purple-50">
        <div class="w-full max-w-3xl">
            
            <!-- Logo & Title -->
            <div class="text-center mb-4">
                <div class="inline-flex items-center justify-center w-12 h-12 bg-gradient-to-br from-indigo-600 to-purple-600 rounded-xl shadow-lg mb-2">
                    <AcademicCapIcon class="w-7 h-7 text-white" />
                </div>
                <h1 class="text-xl font-bold text-gray-900">Daftar Akun</h1>
                <p class="text-sm text-gray-600">Buat akun baru untuk mengikuti ujian</p>
            </div>

            <!-- Form -->
            <div class="bg-white rounded-xl shadow-lg p-6">
                <form @submit.prevent="submit" class="space-y-3">
                    
                    <!-- Row 1: Nama & Email -->
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-medium text-gray-700 mb-1">
                                Nama Lengkap <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none">
                                    <UserIcon class="h-4 w-4 text-gray-400" />
                                </div>
                                <input
                                    type="text"
                                    v-model="form.name"
                                    class="block w-full pl-8 pr-2 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
                                    :class="{ 'border-red-500 ring-red-200': form.errors.name }"
                                    placeholder="Nama lengkap"
                                    required
                                />
                            </div>
                            <p v-if="form.errors.name" class="mt-0.5 text-xs text-red-600">{{ form.errors.name }}</p>
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-700 mb-1">
                                Email <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none">
                                    <EnvelopeIcon class="h-4 w-4 text-gray-400" />
                                </div>
                                <input
                                    type="email"
                                    v-model="form.email"
                                    class="block w-full pl-8 pr-2 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
                                    :class="{ 'border-red-500 ring-red-200': form.errors.email }"
                                    placeholder="nama@email.com"
                                    required
                                />
                            </div>
                            <p v-if="form.errors.email" class="mt-0.5 text-xs text-red-600">{{ form.errors.email }}</p>
                        </div>
                    </div>

                    <!-- Row 2: NISN & Telepon -->
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-medium text-gray-700 mb-1">
                                NISN <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none">
                                    <IdentificationIcon class="h-4 w-4 text-gray-400" />
                                </div>
                                <input
                                    type="text"
                                    v-model="form.nisn"
                                    class="block w-full pl-8 pr-2 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
                                    :class="{ 'border-red-500 ring-red-200': form.errors.nisn }"
                                    placeholder="Nomor Induk Siswa"
                                    required
                                />
                            </div>
                            <p v-if="form.errors.nisn" class="mt-0.5 text-xs text-red-600">{{ form.errors.nisn }}</p>
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-700 mb-1">Nomor Telepon</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none">
                                    <PhoneIcon class="h-4 w-4 text-gray-400" />
                                </div>
                                <input
                                    type="text"
                                    v-model="form.phone"
                                    class="block w-full pl-8 pr-2 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
                                    placeholder="08123456789"
                                />
                            </div>
                        </div>
                    </div>

                    <!-- Row 3: Kelas & Jurusan -->
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-medium text-gray-700 mb-1">
                                Kelas <span class="text-red-500">*</span>
                            </label>
                            <select 
                                v-model="form.class" 
                                class="w-full py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
                                :class="{ 'border-red-500': form.errors.class }"
                                required
                            >
                                <option value="">Pilih Kelas</option>
                                <option value="X">Kelas X</option>
                                <option value="XI">Kelas XI</option>
                                <option value="XII">Kelas XII</option>
                            </select>
                            <p v-if="form.errors.class" class="mt-0.5 text-xs text-red-600">{{ form.errors.class }}</p>
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-700 mb-1">
                                Jurusan <span class="text-red-500">*</span>
                            </label>
                            <select 
                                v-model="form.major" 
                                class="w-full py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
                                :class="{ 'border-red-500': form.errors.major }"
                                required
                            >
                                <option value="">Pilih Jurusan</option>
                                <option value="IPA">IPA</option>
                                <option value="IPS">IPS</option>
                                <option value="Bahasa">Bahasa</option>
                            </select>
                            <p v-if="form.errors.major" class="mt-0.5 text-xs text-red-600">{{ form.errors.major }}</p>
                        </div>
                    </div>

                    <!-- Row 4: Alamat (Full Width) -->
                    <div>
                        <label class="block text-xs font-medium text-gray-700 mb-1">Alamat</label>
                        <div class="relative">
                            <div class="absolute top-2 left-0 pl-2.5 flex items-start pointer-events-none">
                                <MapPinIcon class="h-4 w-4 text-gray-400" />
                            </div>
                            <textarea
                                v-model="form.address"
                                rows="2"
                                class="block w-full pl-8 pr-2 py-1.5 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
                                placeholder="Alamat lengkap"
                            ></textarea>
                        </div>
                    </div>

                    <!-- Row 5: Jenis Kelamin -->
                    <div>
                        <label class="block text-xs font-medium text-gray-700 mb-1">
                            Jenis Kelamin <span class="text-red-500">*</span>
                        </label>
                        <div class="flex items-center space-x-6">
                            <label class="flex items-center cursor-pointer">
                                <input
                                    type="radio"
                                    v-model="form.gender"
                                    value="L"
                                    class="w-3.5 h-3.5 text-indigo-600 border-gray-300 focus:ring-indigo-500"
                                />
                                <span class="ml-1.5 text-sm text-gray-700">Laki-laki</span>
                            </label>
                            <label class="flex items-center cursor-pointer">
                                <input
                                    type="radio"
                                    v-model="form.gender"
                                    value="P"
                                    class="w-3.5 h-3.5 text-indigo-600 border-gray-300 focus:ring-indigo-500"
                                />
                                <span class="ml-1.5 text-sm text-gray-700">Perempuan</span>
                            </label>
                        </div>
                    </div>

                    <!-- Row 6: Password & Konfirmasi -->
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-medium text-gray-700 mb-1">
                                Password <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none">
                                    <LockClosedIcon class="h-4 w-4 text-gray-400" />
                                </div>
                                <input
                                    :type="showPassword ? 'text' : 'password'"
                                    v-model="form.password"
                                    class="block w-full pl-8 pr-8 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
                                    :class="{ 'border-red-500 ring-red-200': form.errors.password }"
                                    placeholder="••••••••"
                                    required
                                />
                                <button
                                    type="button"
                                    @click="showPassword = !showPassword"
                                    class="absolute inset-y-0 right-0 pr-2 flex items-center"
                                >
                                    <EyeIcon v-if="!showPassword" class="h-4 w-4 text-gray-400 hover:text-gray-600" />
                                    <EyeSlashIcon v-else class="h-4 w-4 text-gray-400 hover:text-gray-600" />
                                </button>
                            </div>
                            <p v-if="form.errors.password" class="mt-0.5 text-xs text-red-600">{{ form.errors.password }}</p>
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-700 mb-1">
                                Konfirmasi Password <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none">
                                    <LockClosedIcon class="h-4 w-4 text-gray-400" />
                                </div>
                                <input
                                    :type="showPasswordConfirmation ? 'text' : 'password'"
                                    v-model="form.password_confirmation"
                                    class="block w-full pl-8 pr-8 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
                                    placeholder="••••••••"
                                    required
                                />
                                <button
                                    type="button"
                                    @click="showPasswordConfirmation = !showPasswordConfirmation"
                                    class="absolute inset-y-0 right-0 pr-2 flex items-center"
                                >
                                    <EyeIcon v-if="!showPasswordConfirmation" class="h-4 w-4 text-gray-400 hover:text-gray-600" />
                                    <EyeSlashIcon v-else class="h-4 w-4 text-gray-400 hover:text-gray-600" />
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <button
                        type="submit"
                        :disabled="form.processing"
                        class="w-full flex justify-center py-2 px-4 border border-transparent rounded-lg shadow-sm text-sm font-medium text-white bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-700 hover:to-purple-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 disabled:opacity-50 disabled:cursor-not-allowed transition-all duration-200"
                    >
                        <span v-if="!form.processing">Daftar</span>
                        <span v-else class="flex items-center">
                            <svg class="animate-spin -ml-1 mr-2 h-4 w-4 text-white" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                            Memproses...
                        </span>
                    </button>
                </form>

                <!-- Login Link -->
                <div class="mt-3 text-center">
                    <p class="text-xs text-gray-600">
                        Sudah punya akun?
                        <Link :href="route('login')" class="font-medium text-indigo-600 hover:text-indigo-800">
                            Masuk sekarang
                        </Link>
                    </p>
                </div>
            </div>

            <!-- Footer -->
            <p class="mt-3 text-center text-xs text-gray-500">
                &copy; 2026 CBT Application. All rights reserved.
            </p>
        </div>
    </div>
</template>