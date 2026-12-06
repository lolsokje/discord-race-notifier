import type { BreadcrumbInterface } from '@/types/breadcrumbs';
import type { RouteDefinition } from '@/wayfinder';

export class Breadcrumb implements BreadcrumbInterface {
    label: string;
    url?: RouteDefinition<'get'> | null | undefined;

    constructor(label: string, url?: RouteDefinition<'get'> | null) {
        this.label = label;
        this.url = url;
    }
}
