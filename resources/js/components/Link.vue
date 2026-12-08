<template>
    <InertiaLink class="cursor-pointer text-blue-500 transition-colors duration-150 ease-in-out hover:text-blue-700" :href="link">
        <slot />
    </InertiaLink>
</template>

<script lang="ts" setup>
import type { RouteDefinition } from '@/wayfinder';

type Props = {
    link: RouteDefinition<'get'>;
};

defineProps<Props>();
</script>
