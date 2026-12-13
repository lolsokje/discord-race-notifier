<template>
    <ToastManager />

    <div class="flex h-screen flex-row">
        <aside class="w-64 shrink-0 bg-slate-800 p-4 text-slate-100">
            <h1 class="mb-6 text-xl font-bold">Admin</h1>
            <nav class="flex flex-col gap-1">
                <AdminLink :link="rolesIndex()" label="Roles" />
                <AdminLink :link="seriesIndex()" label="Series" />
                <AdminLink :link="webhookIndex()" label="Webhooks" />
            </nav>
        </aside>

        <div class="flex min-w-0 flex-1 flex-col">
            <header class="flex h-14 shrink-0 items-center justify-between bg-white px-6 drop-shadow-sm">
                <div>
                    <BreadcrumbWrapper />
                </div>
                <div>
                    <InertiaLink as="button" method="POST" class="cursor-pointer font-semibold" :href="logout()">Logout</InertiaLink>
                </div>
            </header>

            <main class="flex-1 overflow-y-auto bg-slate-100 p-6">
                <slot />
            </main>
        </div>
    </div>
</template>

<script lang="ts" setup>
import { router } from '@inertiajs/vue3';
import AdminLink from '@/components/AdminLink.vue';
import BreadcrumbWrapper from '@/components/breadcrumbs/BreadcrumbWrapper.vue';
import ToastManager from '@/components/toasts/ToastManager.vue';
import { Breadcrumb } from '@/entities/Breadcrumb';
import { index } from '@/routes';
import { logout } from '@/routes/auth';
import { index as rolesIndex } from '@/routes/roles';
import { index as seriesIndex } from '@/routes/series';
import { index as webhookIndex } from '@/routes/webhooks';
import { BreadcrumbStore } from '@/stores/BreadcrumbStore';

router.on('before', () => {
    BreadcrumbStore.breadcrumbs = [new Breadcrumb('Dashboard', index())];
});
</script>
