<template>
    <td class="w-2.5 ps-4 pe-2 text-center">
        <span class="px-0.75 py-1.75" :style="`background-color: ${colour}`"></span>
    </td>
</template>

<script lang="ts" setup>
type Props = {
    colour: string;
};

defineProps<Props>();
</script>
