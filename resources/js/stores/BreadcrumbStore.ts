import { reactive } from 'vue';
import type { Breadcrumb } from '@/entities/Breadcrumb';

type BreadcrumbStore = {
    breadcrumbs: Breadcrumb[];
};

export const BreadcrumbStore = reactive<BreadcrumbStore>({
    breadcrumbs: [],
});
