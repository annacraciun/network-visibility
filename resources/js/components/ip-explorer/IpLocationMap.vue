<template>
    <section class="ip-location-map">
        <h2>IP Location</h2>

        <p>
            Latitude: {{ latitude }}
        </p>

        <p>
            Longitude: {{ longitude }}
        </p>
    </section>
</template>

<script setup>
defineProps({
    latitude: {
        type: Number,
        required: true,
    },

    longitude: {
        type: Number,
        required: true,
    },
})
</script>
