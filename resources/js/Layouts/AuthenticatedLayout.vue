<script setup>
import { ref } from 'vue'
import { Link, usePage, router } from '@inertiajs/vue3'
import { 
    AcademicCapIcon,
    UserGroupIcon, 
    DocumentTextIcon, 
    ClipboardDocumentListIcon,
    ChartBarIcon,
    BookOpenIcon,
    ClockIcon ,
    ArrowRightOnRectangleIcon
} from '@heroicons/vue/24/outline'

const page = usePage()
const user = page.props.auth.user

const showingNavigationDropdown = ref(false)

// Menu untuk Admin
const adminMenu = [
    { name: 'Dashboard', href: '/dashboard', icon: ChartBarIcon },
    { name: 'Manajemen Siswa', href: '/students', icon: UserGroupIcon },
    { name: 'Manajemen Soal', href: '/questions', icon: DocumentTextIcon },
    { name: 'Manajemen Ujian', href: '/exams', icon: ClipboardDocumentListIcon },
    { name: 'Laporan Nilai', href: '/exams/report', icon: AcademicCapIcon },
]

// Menu untuk Siswa
const studentMenu = [
    { name: 'Dashboard', href: '/dashboard', icon: ChartBarIcon },
    { name: 'Ujian Saya', href: '/student/exams', icon: BookOpenIcon },
    { name: 'Riwayat Nilai', href: '/student/history', icon: ClockIcon },
]

const currentMenu = user?.role === 'admin' ? adminMenu : studentMenu
// Fungsi untuk mengecek active state
const isActive = (href) => {
    const currentUrl = page.url
    
    // Untuk halaman report, harus exact match dengan prefix
    if (href === '/exams/report') {
        return currentUrl.startsWith('/exams/report')
    }
    
    // Untuk halaman exams index, jangan aktif jika di report
    if (href === '/exams') {
        return currentUrl === '/exams' || currentUrl.startsWith('/exams?')
    }
    
    // Untuk halaman student history
    if (href === '/student/history') {
        return currentUrl.startsWith('/student/history')
    }
    
    // Untuk halaman student exams
    if (href === '/student/exams') {
        return currentUrl === '/student/exams' || currentUrl.startsWith('/student/exams?')
    }
    
    // Untuk halaman lain, gunakan startsWith
    return currentUrl.startsWith(href)
}

const logout = () => {
    router.post('/logout')
}
</script>

<template>
    <div class="min-h-screen bg-gray-100">
        <!-- Navbar -->
        <nav class="bg-white border-b border-gray-200 shadow-sm">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between h-16">
                    <!-- Logo & Menu -->
                    <div class="flex items-center space-x-8">
                        <Link href="/dashboard" class="flex items-center space-x-2 group">
                            <div class="w-8 h-8 bg-gradient-to-br from-indigo-600 to-purple-600 rounded-lg flex items-center justify-center shadow-md group-hover:shadow-lg transition-shadow">
                                <AcademicCapIcon class="w-5 h-5 text-white" />
                            </div>
                            <span class="text-xl font-bold bg-gradient-to-r from-indigo-600 to-purple-600 bg-clip-text text-transparent">
                                CBT App
                            </span>
                        </Link>
                        
                        <!-- Navigation Links -->
                        <div class="hidden md:flex items-center space-x-2">
                            <Link 
                                v-for="item in currentMenu" 
                                :key="item.href"
                                :href="item.href" 
                                class="inline-flex items-center px-3 py-2 text-sm font-medium rounded-lg transition-all duration-200"
                                :class="{
                                    'bg-indigo-50 text-indigo-700 shadow-sm': isActive(item.href),
                                    'text-gray-600 hover:bg-gray-50 hover:text-gray-900': !isActive(item.href)
                                }"
                            >
                                <component :is="item.icon" class="w-5 h-5 mr-2" />
                                {{ item.name }}
                            </Link>
                        </div>
                    </div>

                    <!-- User Menu -->
                    <div class="flex items-center space-x-4">
                        <div class="flex items-center space-x-3">
                            <div class="w-8 h-8 bg-indigo-100 rounded-full flex items-center justify-center">
                                <span class="text-indigo-700 font-medium text-sm">
                                    {{ user?.name?.charAt(0)?.toUpperCase() || 'U' }}
                                </span>
                            </div>
                            <div class="text-sm hidden sm:block">
                                <div class="font-medium text-gray-900">{{ user?.name }}</div>
                                <div class="text-xs text-gray-500">{{ user?.role === 'admin' ? 'Administrator' : 'Siswa' }}</div>
                            </div>
                        </div>
                        <button 
                            @click="logout"
                            class="p-2 text-gray-500 hover:text-red-600 hover:bg-red-50 rounded-lg transition-colors"
                            title="Logout"
                        >
                            <ArrowRightOnRectangleIcon class="w-5 h-5" />
                        </button>
                    </div>
                </div>
            </div>
        </nav>

        <!-- Mobile Menu -->
        <div class="md:hidden bg-white border-b border-gray-200">
            <div class="px-4 py-2 space-y-1">
                <Link 
                    v-for="item in currentMenu" 
                    :key="item.href"
                    :href="item.href" 
                    class="flex items-center px-3 py-2 text-base font-medium rounded-lg"
                    :class="{
                        'bg-indigo-50 text-indigo-700': isActive(item.href),
                        'text-gray-600 hover:bg-gray-50': !isActive(item.href)
                    }"
                >
                    <component :is="item.icon" class="w-5 h-5 mr-3" />
                    {{ item.name }}
                </Link>
                
                <!-- Mobile Logout -->
                <button 
                    @click="logout"
                    class="w-full flex items-center px-3 py-2 text-base font-medium text-red-600 hover:bg-red-50 rounded-lg"
                >
                    <ArrowRightOnRectangleIcon class="w-5 h-5 mr-3" />
                    Logout
                </button>
            </div>
        </div>

        <!-- Page Content -->
        <main class="py-8">
            <slot />
        </main>
    </div>
</template>