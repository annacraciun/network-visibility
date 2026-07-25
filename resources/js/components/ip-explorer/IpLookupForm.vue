<template>
    <form @submit.prevent="handleSubmit">
        <label for="ip-address">
            IP address
        </label>

        <input
            id="ip-address"
            v-model="ipAddress"
            type="text"
            placeholder="e.g. 8.8.8.8"
            :aria-invalid="Boolean(errorMessage)"
        />

        <button type="submit">
            Look up
        </button>

        <p v-if="errorMessage" role="alert">
            {{ errorMessage }}
        </p>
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
