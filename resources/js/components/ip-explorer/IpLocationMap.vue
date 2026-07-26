<template>
    <section
        class="h-[500px] overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm"
    >
        <GMapMap
            :center="center"
            :zoom="10"
            map-type-id="terrain"
            class="h-full w-full"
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
