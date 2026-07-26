<template>
    <main class="min-h-screen bg-gray-100 px-4 py-8 sm:px-6 lg:px-8">
        <div class="mx-auto max-w-7xl">
            <header class="mb-8">
                <p class="mb-2 text-sm font-semibold uppercase tracking-wider text-gray-500">
                    Network Visibility
                </p>

                <h1 class="text-3xl font-bold tracking-tight text-gray-900 sm:text-4xl">
                    IP Address Explorer
                </h1>

                <p class="mt-4 max-w-2xl text-gray-600">
                    Look up an IP address and explore its approximate
                    geographic and network information.
                </p>
            </header>

            <section class="mb-6">
                <IpLookupForm @lookup="handleLookup" />
            </section>

            <p
                v-if="isLoading"
                class="mb-6 text-gray-600"
            >
                Loading IP information...
            </p>

            <p
                v-if="errorMessage"
                class="mb-6 rounded-lg border border-red-200 bg-red-50 p-4 text-red-700"
                role="alert"
            >
                {{ errorMessage }}
            </p>

            <section
                v-if="ipDetails"
                class="grid gap-6 lg:grid-cols-[360px_minmax(0,1fr)]"
            >
                <IpDetailsCard
                    :details="ipDetails"
                />

                <IpLocationMap
                    v-if="
                        ipDetails?.location?.latitude != null &&
                        ipDetails?.location?.longitude != null
                    "
                    :latitude="ipDetails.location.latitude"
                    :longitude="ipDetails.location.longitude"
                />
            </section>
        </div>
    </main>
</template>

<script setup>
import { ref } from 'vue'
import IpDetailsCard from './components/ip-explorer/IpDetailsCard.vue'
import IpLocationMap from './components/ip-explorer/IpLocationMap.vue'
import IpLookupForm from './components/ip-explorer/IpLookupForm.vue'
import { lookupIpAddress } from './services/api.js'

const ipDetails = ref(null)
const isLoading = ref(false)
const errorMessage = ref(null)

const handleLookup = async (ipAddress) => {
    isLoading.value = true
    errorMessage.value = null

    try {
        ipDetails.value = await lookupIpAddress(ipAddress)
    } catch (error) {
        errorMessage.value = error.message
    } finally {
        isLoading.value = false
    }
}
</script>
