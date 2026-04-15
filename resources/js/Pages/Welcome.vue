<script setup>
import { Head, Link } from '@inertiajs/vue3'
import { AcademicCapIcon } from '@heroicons/vue/24/outline'

defineProps({
    canLogin: Boolean,
    canRegister: Boolean,
})
</script>

<template>
    <Head title="Welcome" />

    <div class="min-h-screen bg-gradient-to-br from-indigo-50 via-white to-purple-50">
        <div class="relative min-h-screen flex flex-col items-center justify-center">
            <!-- Logo -->
            <div class="text-center mb-8">
                <div class="inline-flex items-center justify-center w-24 h-24 bg-gradient-to-br from-indigo-600 to-purple-600 rounded-3xl shadow-xl mb-6">
                    <AcademicCapIcon class="w-16 h-16 text-white" />
                </div>
                <h1 class="text-4xl font-bold text-gray-900 mb-2">CBT Application</h1>
                <p class="text-lg text-gray-600">Computer Based Test Platform</p>
            </div>

            <!-- Buttons -->
            <div v-if="canLogin" class="flex space-x-4">
                <Link
                    v-if="$page.props.auth.user"
                    :href="route('dashboard')"
                    class="px-6 py-3 bg-gradient-to-r from-indigo-600 to-purple-600 text-white rounded-xl shadow-lg hover:shadow-xl transition-all duration-200 font-medium"
                >
                    Dashboard
                </Link>

                <template v-else>
                    <Link
                        :href="route('login')"
                        class="px-6 py-3 bg-white text-indigo-600 rounded-xl shadow-lg hover:shadow-xl transition-all duration-200 font-medium border border-gray-200"
                    >
                        Login
                    </Link>

                    <Link
                        v-if="canRegister"
                        :href="route('register')"
                        class="px-6 py-3 bg-gradient-to-r from-indigo-600 to-purple-600 text-white rounded-xl shadow-lg hover:shadow-xl transition-all duration-200 font-medium"
                    >
                        Register
                    </Link>
                </template>
            </div>

            <!-- Footer -->
            <p class="absolute bottom-8 text-sm text-gray-500">
                &copy; 2026 CBT Application. All rights reserved.
            </p>
        </div>
    </div>
</template>