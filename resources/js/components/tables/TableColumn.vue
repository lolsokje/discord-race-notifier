<template>
    <th
        class="text-md h-12 font-bold uppercase first-of-type:ps-4"
        :class="{
            'text-start': textStart,
            'text-end': textEnd,
            'w-30': narrow,
            'w-15': narrowest,
        }"
    >
        <slot />
    </th>
</template>

<script setup lang="ts">
type Props = {
    textStart?: boolean;
    textEnd?: boolean;
    narrow?: boolean;
    narrowest?: boolean;
};

withDefaults(defineProps<Props>(), {
    textStart: true,
    textEnd: false,
    narrow: false,
    narrowest: false,
});
</script>
