<template>
    <label :for="id" v-if="label" class="mb-2 block w-full text-sm font-bold uppercase">{{ label }} <span v-if="required">*</span></label>
</template>

<script lang="ts" setup>
type Props = {
    id: string;
    label?: string;
    required?: boolean;
};

defineProps<Props>();
</script>
