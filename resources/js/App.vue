<template>
    <main class="ip-explorer">
        <header class="ip-explorer__header">
            <h1>Network Visibility</h1>
            <p>Explore location and network information for an IP address.</p>
        </header>

        <section class="ip-explorer__content">
            <IpLookupForm @lookup="handleLookup" />
            <p v-if="isLoading">
                Loading...
            </p>

            <p v-if="errorMessage" role="alert">
                {{ errorMessage }}
            </p>

            <IpDetailsCard
                v-if="ipDetails"
                :details="ipDetails"
            />

            <IpLocationMap
                v-if="ipDetails?.location?.latitude != null && ipDetails?.location?.longitude != null"
                :latitude="ipDetails.location.latitude"
                :longitude="ipDetails.location.longitude"
            />

        </section>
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
