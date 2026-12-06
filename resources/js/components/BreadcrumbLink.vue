<template>
    <InertiaLink :href="link" class="font-semibold">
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
