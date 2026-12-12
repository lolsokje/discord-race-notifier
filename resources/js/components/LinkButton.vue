<template>
    <InertiaLink
        :href="link"
        class="mt-6 inline-block cursor-pointer rounded-md bg-blue-500 px-4 py-2 text-sm font-bold text-white uppercase transition-colors duration-150 ease-in-out hover:bg-blue-700"
    >
        <slot />
    </InertiaLink>
</template>

<script lang="ts" setup>
import type { RouteDefinition } from '@/wayfinder';

type Props = {
    link: RouteDefinition<'get' | 'post'>;
};

defineProps<Props>();
</script>
