<template>
    <FormLabel v-if="id" :id="id" :label="label" :required="required" />
    <select
        :id="id"
        v-model="model"
        v-bind="$attrs"
        :required="required"
        class="rounded bg-white py-1 ps-2 outline outline-slate-300 focus:outline-blue-500"
        :class="{
            'w-full': fullWidth && !normalWidth,
            'py-2': fullWidth && !normalWidth,
            'outline-red-500!': error !== undefined,
        }"
    >
        <slot />
    </select>
</template>

<script lang="ts" setup>
import FormLabel from '@/components/forms/FormLabel.vue';

type BaseProps = {
    type?: string;
    normalWidth?: boolean;
    fullWidth?: boolean;
    required?: boolean;
    info?: string;
    error?: string;
};

type Props = BaseProps & ({ label: string; id: string } | { label?: undefined; id?: undefined });

// Destructure the props to support the above conditional prop definition, as well as setting defaults
const { normalWidth = false, fullWidth = true, label, id } = defineProps<Props>();

const model = defineModel();
</script>
