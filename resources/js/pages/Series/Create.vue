<template>
    <AdminHeader>Create series</AdminHeader>

    <Form class="mt-6 max-w-4xl" #default="{ errors, processing }" method="POST" :action="store()">
        <div class="grid grid-cols-2 gap-6">
            <div>
                <FormInput id="short_name" name="short_name" label="Short name" required :error="errors.short_name" />
            </div>

            <div>
                <FormInput id="full_name" name="full_name" label="Full name" required :error="errors.full_name" />
            </div>
        </div>

        <div class="mt-6 max-w-md">
            <FormInput id="colour" name="colour" type="color" label="Colour" required info="Used in notification embeds" :error="errors.colour" />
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
                />
            </div>

            <div class="mt-6 max-w-md">
                <FormInput id="calendar_url" name="calendar_url" label="Calendar URL" required :error="errors.calendar_url" />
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
import { Breadcrumb } from '@/entities/Breadcrumb';
import { index, store } from '@/routes/series';
import { BreadcrumbStore } from '@/stores/BreadcrumbStore';

BreadcrumbStore.breadcrumbs.push(...[new Breadcrumb('Series', index()), new Breadcrumb('Create')]);
</script>
