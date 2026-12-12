<template>
    <div class="flex max-w-4xl items-center justify-between">
        <AdminHeader>Edit {{ series.full_name }}</AdminHeader>

        <LinkButton :link="retry(series)" as="button" method="POST" v-if="series.sync_status.value === 'failed'">retry sync</LinkButton>
    </div>

    <div class="my-6 max-w-4xl rounded-md bg-red-100 py-6 text-center text-red-700" v-if="series.sync_status.value === 'failed'">
        Something went wrong syncing the calendar for this series. Check error logging and/or the database for details.
    </div>

    <Form class="mt-6 max-w-4xl" #default="{ errors, processing }" method="PATCH" :action="update(series)">
        <div class="grid grid-cols-2 gap-6">
            <div>
                <FormInput id="short_name" name="short_name" label="Short name" required :error="errors.short_name" :modelValue="series.short_name" />
            </div>

            <div>
                <FormInput id="full_name" name="full_name" label="Full name" required :error="errors.full_name" :modelValue="series.full_name" />
            </div>
        </div>

        <div class="mt-6 max-w-md">
            <FormInput id="colour" name="colour" type="color" label="Colour" required info="Used in notification embeds" :error="errors.colour" :modelValue="series.colour" />
        </div>

        <div class="grid grid-cols-2 gap-6">
            <div class="mt-6 max-w-md">
                <FormInput
                    id="notification_minutes"
                    name="notification_minutes"
                    label="Notification minutes"
                    required
                    info="How many minutes in advance the notifications for this series should be sent"
                    :error="errors.notification_minutes"
                    :modelValue="series.notification_minutes"
                />
            </div>

            <div class="mt-6 max-w-md">
                <FormInput id="calendar_url" name="calendar_url" label="Calendar URL" required :error="errors.calendar_url" :modelValue="series.calendar_url" />
                <span class="mt-2 block text-sm text-slate-500">The URL used to parse the calendar. Must start with either "webcal://" or "https://" and end with ".ics"</span>
            </div>
        </div>

        <FormButton :disabled="processing">Save</FormButton>
    </Form>
</template>

<script setup lang="ts">
import { Form } from '@inertiajs/vue3';
import AdminHeader from '@/components/AdminHeader.vue';
import FormButton from '@/components/forms/FormButton.vue';
import FormInput from '@/components/forms/FormInput.vue';
import LinkButton from '@/components/LinkButton.vue';
import { Breadcrumb } from '@/entities/Breadcrumb';
import { index, update } from '@/routes/series';
import { retry } from '@/routes/series/sync';
import { BreadcrumbStore } from '@/stores/BreadcrumbStore';
import type { Series } from '@/types/series/series';

type Props = {
    series: Series;
};

const props = defineProps<Props>();

BreadcrumbStore.breadcrumbs.push(...[new Breadcrumb('Series', index()), new Breadcrumb(props.series.full_name), new Breadcrumb('Edit')]);
</script>
