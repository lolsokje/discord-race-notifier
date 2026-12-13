import type { Role } from '@/types/roles/roles';
import type { Series } from '@/types/series/series';

export type Webhook = {
    id: number;
    name: string;
    webhook_url: string;
};

export type NotificationTarget = {
    id: number;
    webhook: Webhook;
    series: Series;
    role: Role;
};
