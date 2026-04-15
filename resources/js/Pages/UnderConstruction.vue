<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'

defineProps({
    title: String
})
</script>

<template>
    <AuthenticatedLayout>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white rounded-lg shadow-sm p-12 text-center">
                <div class="text-6xl mb-4">🚧</div>
                <h1 class="text-2xl font-bold text-gray-900 mb-2">{{ title }}</h1>
                <p class="text-gray-600">Halaman ini sedang dalam pengembangan</p>
                <p class="text-gray-500 text-sm mt-4">Fitur akan segera hadir!</p>
            </div>
        </div>
    </AuthenticatedLayout>
</template>