<template>
    <div class="flex items-center gap-x-3 text-slate-400">
        <div v-for="(crumb, index) in BreadcrumbStore.breadcrumbs" :key="index" class="flex items-center">
            <Breadcrumb
                :crumb="crumb"
                :class="{
                    'text-slate-800': crumb.url,
                }"
            />
            <span class="ms-3" v-if="!isLast(index)">
                <ChevronRight class="size-4!" />
            </span>
        </div>
    </div>
</template>

<script lang="ts" setup>
import Breadcrumb from '@/components/breadcrumbs/Breadcrumb.vue';
import ChevronRight from '@/icons/ChevronRight.vue';
import { BreadcrumbStore } from '@/stores/BreadcrumbStore';

const isLast = (index: number): boolean => index === BreadcrumbStore.breadcrumbs.length - 1;
</script>
