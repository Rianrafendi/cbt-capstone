<script setup>
import { ref, computed, onMounted, onUnmounted } from 'vue'
import { router } from '@inertiajs/vue3'
import axios from 'axios'
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import {
    ClockIcon,
    ChevronLeftIcon,
    ChevronRightIcon,
    CheckCircleIcon,
    XCircleIcon,
    DocumentTextIcon,
    ExclamationTriangleIcon,
    PaperAirplaneIcon,
} from '@heroicons/vue/24/outline'

const props = defineProps({
    exam: Object,
    questions: Array,
    resultId: Number,
    savedAnswers: Object,
    timeRemaining: Number
})

// State
const currentIndex = ref(0)
const timeLeft = ref(Math.floor(props.timeRemaining))
const showSubmitModal = ref(false)
const isSubmitting = ref(false)
const staticQuestions = ref([])

// Anti-Cheat State
const fullscreenWarningCount = ref(0)
const tabWarningCount = ref(0)
const showWarning = ref(false)
const warningMessage = ref('')
const isFullscreenActive = ref(false)
const isTabFocused = ref(true)

// Interval IDs
let fullscreenCheckInterval = null
let focusCheckInterval = null

// Inisialisasi answers
const initAnswers = () => {
    const saved = props.savedAnswers || {}
    const newAnswers = {}
    
    staticQuestions.value.forEach((q, index) => {
        if (saved[q.id] !== undefined) {
            newAnswers[index] = saved[q.id]
        }
    })
    
    return newAnswers
}

const answers = ref({})

// Computed
const currentQuestion = computed(() => {
    return staticQuestions.value[currentIndex.value] || null
})

const totalQuestions = computed(() => staticQuestions.value.length)
const answeredCount = computed(() => Object.keys(answers.value).length)
const unansweredCount = computed(() => totalQuestions.value - answeredCount.value)
const progress = computed(() => totalQuestions.value > 0 ? (answeredCount.value / totalQuestions.value) * 100 : 0)

// Format waktu
const formatTime = (seconds) => {
    if (seconds < 0) return '00:00:00'
    const totalSeconds = Math.floor(seconds)
    const hours = Math.floor(totalSeconds / 3600)
    const minutes = Math.floor((totalSeconds % 3600) / 60)
    const secs = totalSeconds % 60
    return `${hours.toString().padStart(2, '0')}:${minutes.toString().padStart(2, '0')}:${secs.toString().padStart(2, '0')}`
}

const timeWarning = computed(() => {
    if (timeLeft.value <= 60) return 'text-red-600 animate-pulse'
    if (timeLeft.value <= 300) return 'text-orange-600'
    return 'text-gray-700'
})

// ============================================
// ANTI-KECURANGAN FEATURES (INTERVAL CHECKER)
// ============================================

// Fullscreen
const enterFullscreen = () => {
    const elem = document.documentElement
    if (elem.requestFullscreen) {
        elem.requestFullscreen()
    } else if (elem.webkitRequestFullscreen) {
        elem.webkitRequestFullscreen()
    } else if (elem.msRequestFullscreen) {
        elem.msRequestFullscreen()
    }
    isFullscreenActive.value = true
}

const exitFullscreen = () => {
    if (document.exitFullscreen) {
        document.exitFullscreen()
    } else if (document.webkitExitFullscreen) {
        document.webkitExitFullscreen()
    } else if (document.msExitFullscreen) {
        document.msExitFullscreen()
    }
    isFullscreenActive.value = false
}

const isFullscreen = () => {
    return !!(document.fullscreenElement ||
              document.webkitFullscreenElement ||
              document.msFullscreenElement)
}

// Disable Right Click
const disableRightClick = (e) => {
    e.preventDefault()
    showWarningMessage('Klik kanan dinonaktifkan selama ujian!')
}

// Disable Keyboard Shortcuts
const disableKeyboardShortcuts = (e) => {
    // Blokir ESC (keluar fullscreen)
    if (e.key === 'Escape') {
        e.preventDefault()
        showWarningMessage('Tombol ESC dinonaktifkan! Gunakan tombol "Selesai Ujian".')
        return false
    }
    
    // Blokir F11 (fullscreen)
    if (e.key === 'F11') {
        e.preventDefault()
        return false
    }
    
    // Blokir F12, Ctrl+Shift+I, Ctrl+Shift+J, Ctrl+U, Ctrl+P, Ctrl+C, Ctrl+V, Ctrl+A
    if (
        e.key === 'F12' ||
        (e.ctrlKey && e.shiftKey && (e.key === 'I' || e.key === 'J' || e.key === 'C')) ||
        (e.ctrlKey && e.key === 'U') ||
        (e.ctrlKey && (e.key === 'p' || e.key === 'P')) ||
        (e.ctrlKey && (e.key === 'c' || e.key === 'C')) ||
        (e.ctrlKey && (e.key === 'v' || e.key === 'V')) ||
        (e.ctrlKey && (e.key === 'a' || e.key === 'A')) ||
        (e.ctrlKey && (e.key === 'w' || e.key === 'W')) ||
        (e.ctrlKey && (e.key === 't' || e.key === 'T')) ||
        (e.ctrlKey && (e.key === 'n' || e.key === 'N'))
    ) {
        e.preventDefault()
        showWarningMessage('Shortcut keyboard dinonaktifkan selama ujian!')
        return false
    }
}

// ============================================
// INTERVAL CHECKERS (Memastikan Deteksi Akurat)
// ============================================

// Check Fullscreen setiap 1 detik
const startFullscreenChecker = () => {
    fullscreenCheckInterval = setInterval(() => {
        const currentlyFullscreen = isFullscreen()
        
        if (!currentlyFullscreen && isFullscreenActive.value) {
            // User keluar dari fullscreen
            isFullscreenActive.value = false
            fullscreenWarningCount.value++
            console.log(`[FULLSCREEN] Warning ${fullscreenWarningCount.value}/3`)
            
            if (fullscreenWarningCount.value === 1) {
                showWarningMessage('⚠️ Peringatan 1/3! Ujian harus dalam mode fullscreen.')
                setTimeout(() => enterFullscreen(), 300)
            } else if (fullscreenWarningCount.value === 2) {
                showWarningMessage('⚠️ Peringatan 2/3! 1x lagi ujian akan diakhiri!')
                setTimeout(() => enterFullscreen(), 300)
            } else if (fullscreenWarningCount.value >= 3) {
                showWarningMessage('❌ Anda keluar fullscreen 3x. Ujian diakhiri!')
                clearInterval(fullscreenCheckInterval)
                setTimeout(() => {
                    alert('Anda telah melanggar aturan ujian (keluar fullscreen 3x). Ujian akan diakhiri.')
                    submitExam(true)
                }, 500)
            }
        } else if (currentlyFullscreen && !isFullscreenActive.value) {
            // User masuk fullscreen
            isFullscreenActive.value = true
        }
    }, 1000)
}

// Check Tab Focus setiap 1 detik
const startFocusChecker = () => {
    focusCheckInterval = setInterval(() => {
        const hasFocus = document.hasFocus()
        const isVisible = !document.hidden
        
        if (!hasFocus || !isVisible) {
            if (isTabFocused.value) {
                // Baru saja kehilangan fokus
                isTabFocused.value = false
                tabWarningCount.value++
                console.log(`[TAB] Warning ${tabWarningCount.value}/3`)
                
                if (tabWarningCount.value === 1) {
                    showWarningMessage('⚠️ Peringatan 1/3! Jangan pindah tab/aplikasi!')
                } else if (tabWarningCount.value === 2) {
                    showWarningMessage('⚠️ Peringatan 2/3! 1x lagi ujian akan diakhiri!')
                } else if (tabWarningCount.value >= 3) {
                    showWarningMessage('❌ Anda pindah tab 3x. Ujian diakhiri!')
                    clearInterval(focusCheckInterval)
                    setTimeout(() => {
                        alert('Anda telah melanggar aturan ujian (pindah tab 3x). Ujian akan diakhiri.')
                        submitExam(true)
                    }, 500)
                }
            }
        } else {
            isTabFocused.value = true
        }
    }, 1000)
}

// Show warning message
const showWarningMessage = (message) => {
    warningMessage.value = message
    showWarning.value = true
    setTimeout(() => {
        showWarning.value = false
    }, 4000)
}

// Timer
let timerInterval = null

const startTimer = () => {
    timerInterval = setInterval(() => {
        if (timeLeft.value > 0) {
            timeLeft.value--
        } else {
            submitExam(true)
        }
    }, 1000)
}

onMounted(() => {
    staticQuestions.value = JSON.parse(JSON.stringify(props.questions))
    answers.value = initAnswers()
    startTimer()
    
    // Reset warning counts
    fullscreenWarningCount.value = 0
    tabWarningCount.value = 0
    
    // Anti-Kecurangan
    setTimeout(() => enterFullscreen(), 200)
    startFullscreenChecker()
    startFocusChecker()
    
    document.addEventListener('contextmenu', disableRightClick)
    document.addEventListener('keydown', disableKeyboardShortcuts)
    window.addEventListener('beforeunload', handleBeforeUnload)
})

onUnmounted(() => {
    if (timerInterval) clearInterval(timerInterval)
    if (fullscreenCheckInterval) clearInterval(fullscreenCheckInterval)
    if (focusCheckInterval) clearInterval(focusCheckInterval)
    
    // Cleanup
    document.removeEventListener('contextmenu', disableRightClick)
    document.removeEventListener('keydown', disableKeyboardShortcuts)
    window.removeEventListener('beforeunload', handleBeforeUnload)
})

const handleBeforeUnload = (e) => {
    e.preventDefault()
    e.returnValue = 'Anda memiliki ujian yang sedang berlangsung. Yakin ingin meninggalkan halaman?'
}

// Navigasi
const goToQuestion = (index) => {
    if (index >= 0 && index < totalQuestions.value) {
        currentIndex.value = index
    }
}

const nextQuestion = () => {
    if (currentIndex.value < totalQuestions.value - 1) {
        currentIndex.value++
    }
}

const prevQuestion = () => {
    if (currentIndex.value > 0) {
        currentIndex.value--
    }
}

// Simpan jawaban
const saveAnswer = (questionIndex, answer) => {
    answers.value = {
        ...answers.value,
        [questionIndex]: answer
    }
    
    const question = staticQuestions.value[questionIndex]
    if (!question) return
    
    axios.post(`/student/results/${props.resultId}/answer`, {
        question_id: question.id,
        answer: answer
    }).catch(error => {
        console.error('Gagal menyimpan:', error)
        const newAnswers = { ...answers.value }
        delete newAnswers[questionIndex]
        answers.value = newAnswers
    })
}

const selectAnswer = (opt) => {
    if (currentQuestion.value === null) return
    saveAnswer(currentIndex.value, opt)
}

// Submit ujian
const submitExam = (autoSubmit = false) => {
    if (isSubmitting.value) return
    isSubmitting.value = true
    
    if (timerInterval) clearInterval(timerInterval)
    if (fullscreenCheckInterval) clearInterval(fullscreenCheckInterval)
    if (focusCheckInterval) clearInterval(focusCheckInterval)
    
    if (isFullscreen()) {
        exitFullscreen()
    }
    
    router.post(`/student/exams/${props.exam.id}/submit`, {}, {
        onSuccess: () => {
            window.removeEventListener('beforeunload', handleBeforeUnload)
        },
        onError: () => {
            isSubmitting.value = false
            startTimer()
            startFullscreenChecker()
            startFocusChecker()
            enterFullscreen()
        },
        onFinish: () => {
            isSubmitting.value = false
        }
    })
}
</script>

<template>
    <AuthenticatedLayout>
        <div class="min-h-screen bg-gray-100 select-none">
            
            <!-- Warning Toast -->
            <div v-if="showWarning" 
                 class="fixed top-4 left-1/2 -translate-x-1/2 z-50 px-6 py-3 rounded-lg shadow-lg"
                 :class="warningMessage.includes('❌') ? 'bg-red-600 text-white' : 'bg-yellow-500 text-white'">
                <div class="flex items-center">
                    <ExclamationTriangleIcon class="w-5 h-5 mr-2" />
                    {{ warningMessage }}
                </div>
            </div>
            
            <!-- Header dengan Timer -->
            <div class="bg-white border-b border-gray-200 sticky top-0 z-10 shadow-sm">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
                    <div class="flex justify-between items-center">
                        <div>
                            <h1 class="text-xl font-semibold text-gray-900">{{ exam.title }}</h1>
                            <p class="text-sm text-gray-600">Soal {{ currentIndex + 1 }} dari {{ totalQuestions }}</p>
                        </div>
                        
                        <div class="flex items-center space-x-4">
                            <div class="text-right">
                                <p class="text-xs text-gray-500 uppercase">Sisa Waktu</p>
                                <p class="text-2xl font-mono font-bold" :class="timeWarning">
                                    {{ formatTime(timeLeft) }}
                                </p>
                            </div>
                            
                            <button @click="showSubmitModal = true" 
                                    class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 flex items-center">
                                <PaperAirplaneIcon class="w-4 h-4 mr-2" />
                                Selesai Ujian
                            </button>
                        </div>
                    </div>
                    
                    <!-- Progress Bar -->
                    <div class="mt-3">
                        <div class="flex justify-between text-xs text-gray-600 mb-1">
                            <span>Progress: {{ answeredCount }}/{{ totalQuestions }} soal terjawab</span>
                            <span>{{ Math.round(progress) }}%</span>
                        </div>
                        <div class="w-full bg-gray-200 rounded-full h-2">
                            <div class="bg-indigo-600 h-2 rounded-full transition-all duration-300" 
                                 :style="{ width: progress + '%' }"></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Main Content -->
            <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
                
                <!-- Soal -->
                <div v-if="currentQuestion" class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 mb-6">
                    <div class="mb-4">
                        <span class="px-3 py-1 bg-indigo-100 text-indigo-800 rounded-full text-sm font-medium">
                            Soal No. {{ currentIndex + 1 }}
                        </span>
                    </div>
                    
                    <div class="prose max-w-none mb-6">
                        <p class="text-lg text-gray-900">{{ currentQuestion.question }}</p>
                    </div>
                    
                    <!-- Opsi Jawaban -->
                    <div class="space-y-3">
                        <label v-if="currentQuestion.option_a"
                               class="flex items-start p-4 border rounded-lg cursor-pointer transition-colors hover:bg-gray-50"
                               :class="answers[currentIndex] === 'A' ? 'border-indigo-500 bg-indigo-50' : 'border-gray-200'">
                            <input type="radio" 
                                   :name="`question_${currentIndex}`"
                                   value="A"
                                   :checked="answers[currentIndex] === 'A'"
                                   @change="selectAnswer('A')"
                                   class="mt-1 mr-3">
                            <span class="flex-1">
                                <span class="font-medium mr-2">A.</span>
                                {{ currentQuestion.option_a }}
                            </span>
                            <CheckCircleIcon v-if="answers[currentIndex] === 'A'" 
                                           class="w-5 h-5 text-indigo-600 ml-2" />
                        </label>
                        
                        <label v-if="currentQuestion.option_b"
                               class="flex items-start p-4 border rounded-lg cursor-pointer transition-colors hover:bg-gray-50"
                               :class="answers[currentIndex] === 'B' ? 'border-indigo-500 bg-indigo-50' : 'border-gray-200'">
                            <input type="radio" 
                                   :name="`question_${currentIndex}`"
                                   value="B"
                                   :checked="answers[currentIndex] === 'B'"
                                   @change="selectAnswer('B')"
                                   class="mt-1 mr-3">
                            <span class="flex-1">
                                <span class="font-medium mr-2">B.</span>
                                {{ currentQuestion.option_b }}
                            </span>
                            <CheckCircleIcon v-if="answers[currentIndex] === 'B'" 
                                           class="w-5 h-5 text-indigo-600 ml-2" />
                        </label>
                        
                        <label v-if="currentQuestion.option_c"
                               class="flex items-start p-4 border rounded-lg cursor-pointer transition-colors hover:bg-gray-50"
                               :class="answers[currentIndex] === 'C' ? 'border-indigo-500 bg-indigo-50' : 'border-gray-200'">
                            <input type="radio" 
                                   :name="`question_${currentIndex}`"
                                   value="C"
                                   :checked="answers[currentIndex] === 'C'"
                                   @change="selectAnswer('C')"
                                   class="mt-1 mr-3">
                            <span class="flex-1">
                                <span class="font-medium mr-2">C.</span>
                                {{ currentQuestion.option_c }}
                            </span>
                            <CheckCircleIcon v-if="answers[currentIndex] === 'C'" 
                                           class="w-5 h-5 text-indigo-600 ml-2" />
                        </label>
                        
                        <label v-if="currentQuestion.option_d"
                               class="flex items-start p-4 border rounded-lg cursor-pointer transition-colors hover:bg-gray-50"
                               :class="answers[currentIndex] === 'D' ? 'border-indigo-500 bg-indigo-50' : 'border-gray-200'">
                            <input type="radio" 
                                   :name="`question_${currentIndex}`"
                                   value="D"
                                   :checked="answers[currentIndex] === 'D'"
                                   @change="selectAnswer('D')"
                                   class="mt-1 mr-3">
                            <span class="flex-1">
                                <span class="font-medium mr-2">D.</span>
                                {{ currentQuestion.option_d }}
                            </span>
                            <CheckCircleIcon v-if="answers[currentIndex] === 'D'" 
                                           class="w-5 h-5 text-indigo-600 ml-2" />
                        </label>
                        
                        <label v-if="currentQuestion.option_e"
                               class="flex items-start p-4 border rounded-lg cursor-pointer transition-colors hover:bg-gray-50"
                               :class="answers[currentIndex] === 'E' ? 'border-indigo-500 bg-indigo-50' : 'border-gray-200'">
                            <input type="radio" 
                                   :name="`question_${currentIndex}`"
                                   value="E"
                                   :checked="answers[currentIndex] === 'E'"
                                   @change="selectAnswer('E')"
                                   class="mt-1 mr-3">
                            <span class="flex-1">
                                <span class="font-medium mr-2">E.</span>
                                {{ currentQuestion.option_e }}
                            </span>
                            <CheckCircleIcon v-if="answers[currentIndex] === 'E'" 
                                           class="w-5 h-5 text-indigo-600 ml-2" />
                        </label>
                    </div>
                </div>
                
                <!-- Navigasi -->
                <div class="flex justify-between items-center">
                    <button @click="prevQuestion" 
                            :disabled="currentIndex === 0"
                            class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 disabled:opacity-50 disabled:cursor-not-allowed flex items-center">
                        <ChevronLeftIcon class="w-4 h-4 mr-1" />
                        Sebelumnya
                    </button>
                    
                    <button @click="nextQuestion" 
                            :disabled="currentIndex === totalQuestions - 1"
                            class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 disabled:opacity-50 disabled:cursor-not-allowed flex items-center">
                        Selanjutnya
                        <ChevronRightIcon class="w-4 h-4 ml-1" />
                    </button>
                </div>
                
                <!-- Grid Nomor Soal Lengkap -->
                <div class="mt-8 p-4 bg-white rounded-lg border border-gray-200">
                    <h3 class="font-medium text-gray-900 mb-3 flex items-center">
                        <DocumentTextIcon class="w-4 h-4 mr-1" />
                        Daftar Soal
                    </h3>
                    <div class="grid grid-cols-10 gap-2">
                        <button v-for="(q, index) in staticQuestions" :key="'grid-' + index"
                                @click="goToQuestion(index)"
                                class="w-10 h-10 rounded-lg text-sm font-medium flex items-center justify-center transition-colors"
                                :class="{
                                    'bg-indigo-600 text-white': currentIndex === index,
                                    'bg-green-500 text-white': answers[index] !== undefined && currentIndex !== index,
                                    'bg-gray-100 text-gray-600 hover:bg-gray-200': answers[index] === undefined && currentIndex !== index
                                }">
                            {{ index + 1 }}
                        </button>
                    </div>
                    <div class="flex items-center space-x-4 mt-4 text-xs">
                        <div class="flex items-center">
                            <span class="w-4 h-4 bg-green-500 rounded mr-1"></span>
                            <span class="text-gray-600">Terjawab ({{ answeredCount }})</span>
                        </div>
                        <div class="flex items-center">
                            <span class="w-4 h-4 bg-gray-100 border border-gray-300 rounded mr-1"></span>
                            <span class="text-gray-600">Belum ({{ unansweredCount }})</span>
                        </div>
                        <div class="flex items-center">
                            <span class="w-4 h-4 bg-indigo-600 rounded mr-1"></span>
                            <span class="text-gray-600">Sedang Dikerjakan</span>
                        </div>
                    </div>
                </div>
                
                <!-- Anti-Cheat Notice -->
                <div class="mt-4 p-3 bg-yellow-50 border border-yellow-200 rounded-lg">
                    <p class="text-xs text-yellow-700 flex items-center">
                        <ExclamationTriangleIcon class="w-4 h-4 mr-1" />
                        Ujian dalam mode pengawasan. Keluar fullscreen atau pindah tab 3x akan mengakhiri ujian.
                        <span class="ml-2 font-medium">
                            (Fullscreen: {{ fullscreenWarningCount }}/3 | Tab: {{ tabWarningCount }}/3)
                        </span>
                    </p>
                </div>
            </div>
        </div>

        <!-- Modal Konfirmasi Submit -->
        <div v-if="showSubmitModal" class="fixed inset-0 bg-gray-500 bg-opacity-75 flex items-center justify-center z-50 p-4">
            <div class="bg-white rounded-lg max-w-md w-full p-6">
                <div class="flex items-center mb-4">
                    <div class="bg-yellow-100 rounded-full p-2 mr-3">
                        <ExclamationTriangleIcon class="w-6 h-6 text-yellow-600" />
                    </div>
                    <h3 class="text-lg font-medium text-gray-900">Konfirmasi Selesai Ujian</h3>
                </div>
                
                <p class="text-gray-600 mb-4">
                    Apakah Anda yakin ingin menyelesaikan ujian ini?
                </p>
                
                <div class="bg-gray-50 rounded-lg p-4 mb-4">
                    <p class="text-sm text-gray-700">
                        <span class="font-medium">Total Soal:</span> {{ totalQuestions }}<br>
                        <span class="font-medium">Terjawab:</span> {{ answeredCount }}<br>
                        <span class="font-medium">Belum Terjawab:</span> {{ unansweredCount }}
                    </p>
                </div>
                
                <div v-if="unansweredCount > 0" class="mb-4 p-3 bg-yellow-50 rounded-lg text-sm text-yellow-800">
                    <ExclamationTriangleIcon class="w-4 h-4 inline mr-1" />
                    Masih ada {{ unansweredCount }} soal yang belum dijawab!
                </div>
                
                <div class="flex justify-end space-x-3">
                    <button @click="showSubmitModal = false" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg">
                        Batal
                    </button>
                    <button @click="submitExam(false)" class="px-4 py-2 bg-indigo-600 text-white rounded-lg">
                        Ya, Selesai Ujian
                    </button>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>

<style scoped>
.prose {
    max-width: 100%;
}
.select-none {
    user-select: none;
}
</style>