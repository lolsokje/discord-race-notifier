<template>
    <div class="relative z-50">
        <div class="absolute top-5 left-[50%] flex translate-x-[-50%] flex-col gap-y-3">
            <Toast v-for="(toast, index) in ToastStore.toasts" :key="index" :toast="toast" />
        </div>
    </div>
</template>

<script lang="ts" setup>
import Toast from '@/components/toasts/Toast.vue';
import { ToastStore } from '@/stores/ToastStore';
</script>
