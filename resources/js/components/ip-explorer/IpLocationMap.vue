<template>
    <section class="ip-location-map">
        <GMapMap
            :center="center"
            :zoom="10"
            map-type-id="terrain"
            style="width: 100%; height: 400px"
        >
            <GMapMarker
                :position="center"
            />
        </GMapMap>
    </section>
</template>

<script setup>
import { computed } from 'vue'

const props = defineProps({
    latitude: {
        type: Number,
        required: true,
    },

    longitude: {
        type: Number,
        required: true,
    },
})

const center = computed(() => ({
    lat: props.latitude,
    lng: props.longitude,
}))
</script>
