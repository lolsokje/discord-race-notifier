<template>
    <label :for="id" v-if="label" class="mb-2 block w-full text-sm font-bold uppercase">{{ label }} <span v-if="required">*</span></label>
    <input
        :type="type"
        :id="id"
        v-model="model"
        class="rounded bg-white py-1 ps-2 outline outline-slate-300 focus:outline-blue-500"
        :class="{
            'w-full': fullWidth && !normalWidth,
            'py-2': fullWidth && !normalWidth,
            'max-w-16 pe-2': type === 'color',
            'outline-red-500!': error !== undefined,
        }"
        v-bind="$attrs"
        :required="required"
    />
    <FormInfo v-if="error" class="text-red-500!">{{ error }}</FormInfo>
    <FormInfo v-if="info">{{ info }}</FormInfo>
</template>

<script lang="ts" setup>
import FormInfo from '@/components/forms/FormInfo.vue';

type BaseProps = {
    type?: string;
    normalWidth?: boolean;
    fullWidth?: boolean;
    required?: boolean;
    info?: string;
    error?: string;
};

// Set id as required when a label is provided, and optional when no label has been provided
type Props = BaseProps & ({ label: string; id: string } | { label?: undefined; id?: undefined });

// Destructure the props to support the above conditional prop definition, as well as setting defaults
const { type = 'text', normalWidth = false, fullWidth = true, label, id } = defineProps<Props>();

const model = defineModel();
</script>
