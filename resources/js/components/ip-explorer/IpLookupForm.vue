<template>
    <form
        class="rounded-xl border border-gray-200 bg-white p-4 shadow-sm sm:p-6"
        @submit.prevent="handleSubmit"
    >
        <label
            for="ip-address"
            class="mb-2 block text-sm font-medium text-gray-700"
        >
            IP address
        </label>

        <div class="flex flex-col gap-3 sm:flex-row">
            <input
                id="ip-address"
                v-model="ipAddress"
                type="text"
                placeholder="e.g. 8.8.8.8"
                class="min-w-0 flex-1 rounded-lg border border-gray-300 px-4 py-3 text-gray-900 outline-none transition focus:border-gray-500 focus:ring-2 focus:ring-gray-200"
            />

            <button
                type="submit"
                class="rounded-lg bg-gray-900 px-6 py-3 font-medium text-white transition hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-gray-400 focus:ring-offset-2"
            >
                Look up IP
            </button>
        </div>
    </form>
</template>

<script setup>
import { ref } from 'vue'

const emit = defineEmits(['lookup'])

const ipAddress = ref('')
const errorMessage = ref(null)

const handleSubmit = () => {
    const value = ipAddress.value.trim()

    errorMessage.value = null

    if (!value) {
        errorMessage.value = 'Please enter an IP address.'

        return
    }

    emit('lookup', value)
}
</script>
