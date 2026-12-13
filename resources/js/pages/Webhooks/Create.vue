<template>
    <AdminHeader>Create webhook</AdminHeader>

    <Form class="mt-6 max-w-4xl" #default="{ errors, processing }" method="POST" :action="store()">
        <div class="grid grid-cols-2 gap-6">
            <div>
                <FormInput id="name" name="name" label="Name" required :error="errors.name" />
            </div>

            <div>
                <FormInput id="webhook_url" name="webhook_url" label="Webhook URL" required :error="errors.webhook_url" />
                <FormInfo>Must start with "https://discord.com/api/webhooks/"</FormInfo>
            </div>
        </div>

        <FormButton :disabled="processing">Save</FormButton>
    </Form>
</template>

<script setup lang="ts">
import { Form } from '@inertiajs/vue3';
import AdminHeader from '@/components/AdminHeader.vue';
import FormButton from '@/components/forms/FormButton.vue';
import FormInfo from '@/components/forms/FormInfo.vue';
import FormInput from '@/components/forms/FormInput.vue';
import { store } from '@/routes/webhooks';
</script>
