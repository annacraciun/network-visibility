<template>
    <article v-if="details" class="ip-details-card">
        <header class="ip-details-card__header">
            <h2>IP Details</h2>

            <p>
                {{ details.ip }}
            </p>
        </header>

        <section class="ip-details-card__section">
            <h3>Location</h3>

            <dl>
                <div>
                    <dt>City</dt>
                    <dd>{{ details.location.city ?? 'Unknown' }}</dd>
                </div>

                <div>
                    <dt>Region</dt>
                    <dd>{{ details.location.region ?? 'Unknown' }}</dd>
                </div>

                <div>
                    <dt>Country</dt>
                    <dd>{{ details.location.country ?? 'Unknown' }}</dd>
                </div>
            </dl>
        </section>

        <section class="ip-details-card__section">
            <h3>Network</h3>

            <dl>
                <div>
                    <dt>Connection type</dt>
                    <dd>
                        {{ details.network.connection_type ?? 'Unknown' }}
                    </dd>
                </div>

                <div>
                    <dt>Routing type</dt>
                    <dd>
                        {{ details.network.routing_type ?? 'Unknown' }}
                    </dd>
                </div>
            </dl>
        </section>
    </article>
</template>

<script setup>
defineProps({
    details: {
        type: Object,
        required: true,
    },
})
</script>
