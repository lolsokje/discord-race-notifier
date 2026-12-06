<template>
    <label :for="id" v-if="label" class="mb-2 block w-full text-sm font-bold uppercase">{{ label }}</label>
    <input
        :type="type"
        :id="id"
        v-model="model"
        class="rounded bg-white py-1 ps-2 outline outline-slate-300 focus:outline-blue-500"
        :class="{
            'w-full': fullWidth && !normalWidth,
        }"
        v-bind="$attrs"
    />
</template>

<script lang="ts" setup>
type BaseProps = {
    type?: string;
    normalWidth?: boolean;
    fullWidth?: boolean;
};

// Set id as required when a label is provided, and optional when no label has been provided
type Props = BaseProps & ({ label: string; id: string } | { label?: undefined; id?: undefined });

// Destructure the props to support the above conditional prop definition, as well as setting defaults
const { type = 'text', normalWidth = false, fullWidth = true, label, id } = defineProps<Props>();

const model = defineModel();
</script>
