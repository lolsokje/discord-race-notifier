import { reactive } from 'vue';
import Toast from '@/entities/Toast';
import { ToastType } from '@/enum/ToastType';
import { ToastStore } from '@/stores/ToastStore';

export const showSuccessToast = (message: string, duration: number = 3000): void => {
    showToast(message, duration, ToastType.Success);
};

export const showErrorToast = (message: string, duration: number = 3000): void => {
    showToast(message, duration, ToastType.Error);
};

const showToast = (message: string, duration: number, type: ToastType): void => {
    // Make the toast reactive so the change in "hidden" status correctly changes the opacity
    const toast = reactive(new Toast(message, type, duration));

    const id = Date.now();
    toast.id = id;

    ToastStore.toasts.push(toast);

    // Wait a tick before showing the toast so the opacity correctly starts at 0 instead of 100
    setTimeout(() => {
        toast.show();
    }, 1);

    setTimeout(() => {
        ToastStore.toasts = ToastStore.toasts.filter((t) => t.id !== id);
    }, toast.duration);
};
