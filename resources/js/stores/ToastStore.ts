import { reactive } from 'vue';
import type { Toast } from '@/types';

type ToastStore = {
    toasts: Toast[];
};

export const ToastStore = reactive<ToastStore>({
    toasts: [],
});
