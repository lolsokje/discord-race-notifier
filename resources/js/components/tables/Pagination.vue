<template>
    <div class="mt-6 flex items-center justify-between" v-if="meta.last_page > 1">
        <p class="text-sm">
            Showing
            <span class="font-bold">{{ meta.per_page }}</span>
            of
            <span class="font-bold">{{ meta.total }}</span>
            results
        </p>
        <nav class="relative flex">
            <template v-for="link in meta.links" :key="link.label">
                <InertiaLink
                    preserve-scroll
                    :href="link.url ?? ''"
                    class="flex items-center justify-center rounded-lg px-3 py-2 text-sm"
                    :class="{
                        'bg-slate-100': link.active,
                        'text-slate-600': link.url,
                        'text-slate-300': !link.url,
                        'cursor-default': !link.url,
                    }"
                    :disabled="!link.url"
                >
                    <span v-html="link.label"></span>
                </InertiaLink>
            </template>
        </nav>
    </div>
</template>

<script lang="ts" setup>
import type { Meta } from '@/types/pagination';

type Props = {
    meta: Meta;
};

defineProps<Props>();
</script>
