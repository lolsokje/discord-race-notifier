import type { RouteDefinition } from '@/wayfinder';

export interface BreadcrumbInterface {
    label: string;
    url?: RouteDefinition<'get'> | null;
}
