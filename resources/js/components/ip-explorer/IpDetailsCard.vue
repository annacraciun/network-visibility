<template>
    <article class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
        <header class="border-b border-gray-200 pb-5">
            <p class="text-sm font-medium uppercase tracking-wide text-gray-500">
                IP Address
            </p>

            <h2 class="mt-1 text-2xl font-semibold text-gray-900">
                {{ details.ip }}
            </h2>
        </header>

        <section class="pt-5">
            <h3 class="mb-4 text-sm font-semibold uppercase tracking-wide text-gray-500">
                Location
            </h3>

            <dl class="divide-y divide-gray-100">
                <div class="flex justify-between gap-4 py-3">
                    <dt class="text-sm font-medium text-gray-600">
                        City
                    </dt>

                    <dd class="text-right text-sm text-gray-900">
                        {{ details.location.city ?? 'Unknown' }}
                    </dd>
                </div>

                <div class="flex justify-between gap-4 py-3">
                    <dt class="text-sm font-medium text-gray-600">
                        Region
                    </dt>

                    <dd class="text-right text-sm text-gray-900">
                        {{ details.location.region ?? 'Unknown' }}
                    </dd>
                </div>

                <div class="flex justify-between gap-4 py-3">
                    <dt class="text-sm font-medium text-gray-600">
                        Country
                    </dt>

                    <dd class="text-right text-sm text-gray-900">
                        {{ details.location.country ?? 'Unknown' }}
                    </dd>
                </div>

                <div class="flex justify-between gap-4 py-3">
                    <dt class="text-sm font-medium text-gray-600">
                        Coordinates
                    </dt>

                    <dd class="text-right text-sm text-gray-900">
                        {{ Number(details.location.latitude).toFixed(4) }},
                        {{ Number(details.location.longitude).toFixed(4) }}
                    </dd>
                </div>
            </dl>
        </section>

        <section class="border-t border-gray-200 pt-5">
            <h3 class="mb-4 text-sm font-semibold uppercase tracking-wide text-gray-500">
                Network
            </h3>

            <dl class="divide-y divide-gray-100">
                <div class="flex justify-between gap-4 py-3">
                    <dt class="text-sm font-medium text-gray-600">
                        Connection type
                    </dt>

                    <dd class="text-right text-sm capitalize text-gray-900">
                        {{ details.network.connection_type ?? 'Unknown' }}
                    </dd>
                </div>

                <div class="flex justify-between gap-4 py-3">
                    <dt class="text-sm font-medium text-gray-600">
                        Routing type
                    </dt>

                    <dd class="text-right text-sm capitalize text-gray-900">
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
