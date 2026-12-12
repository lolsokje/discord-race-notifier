import type { LabeledEnum } from '@/types';

export type Series = {
    id: number;
    short_name: string;
    full_name: string;
    colour: string;
    notification_minutes: number;
    calendar_url: string;
    sync_status: LabeledEnum<'pending' | 'synced' | 'syncing' | 'failed'>;
    sync_error: string | null;
};
