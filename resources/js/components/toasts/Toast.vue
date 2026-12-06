<template>
    <div
        class="top-5 max-w-150 min-w-75 rounded border-l-6 bg-white px-5 py-5 shadow-md transition-opacity duration-250 ease-in-out hover:opacity-0"
        :class="{
            'border-green-500': toast.type === ToastType.Success,
            'border-red-500': toast.type === ToastType.Error,
            'opacity-0': toast.hidden,
            'opacity-100': !toast.hidden,
        }"
    >
        <div class="flex items-center gap-x-4">
            <CheckmarkCircleIcon class="size-10! text-green-500" v-if="toast.type === ToastType.Success" />
            <CancelIcon class="size-10! text-red-500" v-if="toast.type === ToastType.Error" />
            <div>
                <strong v-html="toast.title()"></strong>
                <p>
                    {{ toast.message }}
                </p>
            </div>
        </div>
    </div>
</template>

<script lang="ts" setup>
import { ToastType } from '@/enum/ToastType';
import CancelIcon from '@/icons/CancelIcon.vue';
import CheckmarkCircleIcon from '@/icons/CheckmarkCircleIcon.vue';
import type { Toast } from '@/types';

type Props = {
    toast: Toast;
};

defineProps<Props>();
</script>
