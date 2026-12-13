<template>
    <AdminHeader>Edit webhook</AdminHeader>

    <Form class="mt-6 max-w-4xl" #default="{ errors, processing }" method="POST" :action="update(webhook)">
        <div class="grid grid-cols-2 gap-6">
            <div>
                <FormInput id="name" name="name" label="Name" required :error="errors.name" :modelValue="webhook.name" />
            </div>

            <div>
                <FormInput id="webhook_url" name="webhook_url" label="Webhook URL" required :error="errors.webhook_url" :modelValue="webhook.webhook_url" />
                <FormInfo>Must start with "https://discord.com/api/webhooks/"</FormInfo>
            </div>
        </div>

        <FormButton :disabled="processing">Save</FormButton>
    </Form>

    <h2 class="mt-6 text-2xl font-bold">Notification targets</h2>

    <p class="mt-6">These targets decide notifications for which series are sent to this webhook/channel, and which role is pinged for each series</p>

    <div class="mt-6 flex gap-x-6">
        <div class="w-2/12">
            <h3 class="text-xl font-bold">Add target</h3>

            <form method="POST" @submit.prevent="storeTarget()">
                <div class="mt-6">
                    <FormSelect id="series" label="Series" name="series_id" v-model="form.series_id" required>
                        <option value="">Select an option</option>
                        <option v-for="serie in series" :key="serie.id" :value="serie.id">{{ serie.full_name }}</option>
                    </FormSelect>
                </div>

                <div class="mt-6">
                    <FormSelect id="role" label="Role" name="role_id" v-model="form.role_id" required>
                        <option value="">Select an option</option>
                        <option v-for="role in roles" :key="role.id" :value="role.id">{{ role.name }}</option>
                    </FormSelect>
                </div>

                <FormButton :disabled="form.processing">Save</FormButton>
            </form>
        </div>

        <div class="w-10/12">
            <TableWrapper>
                <TableHeader>
                    <TableColumn class="w-1/2">Series</TableColumn>
                    <TableColumn>Role</TableColumn>
                    <TableColumn narrowest />
                </TableHeader>
                <TableBody>
                    <TableRow v-for="target in notification_targets" :key="target.id">
                        <TableCell>{{ target.series.full_name }}</TableCell>
                        <TableCell>{{ target.role.name }}</TableCell>
                        <TableCell>
                            <span class="flex justify-center">
                                <BinIcon class="cursor-pointer text-red-500" @click.prevent="deleteTarget(target)"></BinIcon>
                            </span>
                        </TableCell>
                    </TableRow>
                </TableBody>
            </TableWrapper>
        </div>
    </div>
</template>

<script setup lang="ts">
import { Form, router, useForm, useHttp } from '@inertiajs/vue3';
import AdminHeader from '@/components/AdminHeader.vue';
import FormButton from '@/components/forms/FormButton.vue';
import FormInfo from '@/components/forms/FormInfo.vue';
import FormInput from '@/components/forms/FormInput.vue';
import FormSelect from '@/components/forms/FormSelect.vue';
import TableBody from '@/components/tables/TableBody.vue';
import TableCell from '@/components/tables/TableCell.vue';
import TableColumn from '@/components/tables/TableColumn.vue';
import TableHeader from '@/components/tables/TableHeader.vue';
import TableRow from '@/components/tables/TableRow.vue';
import TableWrapper from '@/components/tables/TableWrapper.vue';
import BinIcon from '@/icons/BinIcon.vue';
import { update } from '@/routes/webhooks';
import { destroy, store } from '@/routes/webhooks/targets';
import type { Role } from '@/types/roles/roles';
import type { Series } from '@/types/series/series';
import type { NotificationTarget, Webhook } from '@/types/webhooks/webhooks';

type Props = {
    webhook: Webhook;
    notification_targets: NotificationTarget[];
    series: Series[];
    roles: Role[];
};

type Form = {
    series_id: string;
    role_id: string;
};

const props = defineProps<Props>();

const form = useForm<Form>({
    series_id: '',
    role_id: '',
});

const storeTarget = () => {
    form.post(store(props.webhook).url, {
        onSuccess: () => form.resetAndClearErrors(),
    });
};

const deleteTarget = (target: NotificationTarget) => {
    if (!confirm('Are you sure you want to delete this notification target?')) {
        return;
    }

    const http = useHttp();

    http.delete(destroy({ webhook: props.webhook, target: target }).url, {
        onSuccess: () => router.reload({ only: ['notification_targets '] }),
    });
};
</script>
