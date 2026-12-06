import type { ToastType } from '@/enum/ToastType';

export * from './auth';

export interface Toast {
    id?: number;
    message: string;
    type: ToastType;
    hidden: boolean;
    duration: number;
    transitionDuration: number;
    show: () => void;
    hide: () => void;
    title: () => string;
}
