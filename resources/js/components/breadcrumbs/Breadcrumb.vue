<template>
    <BreadcrumbLink :link="crumb.url" v-if="crumb.url" class="decoration-0" :label="crumb.label" />
    <span v-else v-text="crumb.label"></span>
</template>

<script lang="ts" setup>
import BreadcrumbLink from '@/components/BreadcrumbLink.vue';
import type { Breadcrumb } from '@/entities/Breadcrumb';

type Props = {
    crumb: Breadcrumb;
};

defineProps<Props>();
</script>
