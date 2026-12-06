<template>
    <input :type="type" class="rounded py-1 ps-2 outline outline-slate-300 focus:outline-blue-500" v-model="model" />
</template>

<script lang="ts" setup>
type Props = {
    type?: string;
};

const model = defineModel();

withDefaults(defineProps<Props>(), {
    type: 'text',
});
</script>
