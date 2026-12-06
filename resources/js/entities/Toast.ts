import type { ToastType } from '@/enum/ToastType';
import type { Toast as ToastInterface } from '@/types';

export default class Toast implements ToastInterface {
    id?: number | undefined;
    message: string;
    type: ToastType;
    hidden = true;
    duration = 5000;
    transitionDuration = 250;

    constructor(message: string, type: ToastType, duration: number = 5000) {
        this.id = Date.now();
        this.message = message;
        this.type = type;
        this.duration = duration;
    }

    public show(): void {
        this.hidden = false;

        setTimeout(() => {
            this.hide();
        }, this.duration - this.transitionDuration);
    }

    public hide(): void {
        this.hidden = true;
    }

    public title(): string {
        return this.type[0].toUpperCase() + this.type.substring(1);
    }
}
