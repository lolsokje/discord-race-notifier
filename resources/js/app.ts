import { createInertiaApp, Link, router } from '@inertiajs/vue3';
import Default from '@/layouts/Default.vue';
import { showErrorToast, showSuccessToast } from '@/support/toasts';

const appName = import.meta.env.VITE_APP_NAME || 'Laravel';

void createInertiaApp({
    title: (title) => (title ? `${title} - ${appName}` : appName),
    layout: (name: string) => {
        if (name === 'Auth/Show') {
            return null;
        }

        return Default;
    },
    withApp: (app) => {
        app.directive('focus', {
            mounted: (el: HTMLElement, shouldFocus) => {
                if (shouldFocus.value !== false) {
                    el.focus();
                }
            },
        });

        app.component('InertiaLink', Link);
    },
    progress: {
        color: '#4B5563',
    },
});

router.on('flash', (e) => {
    const flash = e.detail.flash;

    if (flash.success) {
        showSuccessToast(flash.success);
    }

    if (flash.error) {
        showErrorToast(flash.error);
    }
});

router.on('httpException', () => {
    showErrorToast('Something went wrong, please try again');
});
