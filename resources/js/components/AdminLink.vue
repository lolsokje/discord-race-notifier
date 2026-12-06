<template>
    <InertiaLink :href="link" class="rounded px-3 py-2 hover:bg-slate-700">
        {{ label }}
    </InertiaLink>
</template>

<script lang="ts" setup>
import type { RouteDefinition } from '@/wayfinder';

type Props = {
    link: RouteDefinition<'get'>;
    label: string;
};

defineProps<Props>();
</script>
