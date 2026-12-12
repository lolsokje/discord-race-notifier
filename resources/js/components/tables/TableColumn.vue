<template>
    <th
        class="text-md h-12 font-bold uppercase first-of-type:ps-4"
        :class="{
            'text-start': textStart,
            'text-center!': textCenter,
            'text-end!': textEnd,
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
    textCenter?: boolean;
    textEnd?: boolean;
    narrow?: boolean;
    narrowest?: boolean;
};

withDefaults(defineProps<Props>(), {
    textStart: true,
    textCenter: false,
    textEnd: false,
    narrow: false,
    narrowest: false,
});
</script>
