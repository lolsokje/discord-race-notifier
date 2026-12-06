<template>
    <h1 class="text-4xl font-bold">Roles</h1>

    <div class="my-6">
        <form class="flex items-end justify-between gap-x-6" @submit.prevent="save()">
            <div class="w-1/3">
                <FormInput id="name" v-model="form.name" label="Name" />
            </div>

            <div class="w-1/3">
                <FormInput id="discord_id" v-model="form.discord_id" label="Discord ID" />
            </div>

            <div class="flex w-1/3 justify-end">
                <button
                    class="cursor-pointer rounded bg-blue-500 px-4 py-2 text-sm font-bold text-white uppercase disabled:cursor-default disabled:bg-blue-400"
                    :disabled="formInvalid || form.processing"
                >
                    save
                </button>
            </div>
        </form>
    </div>

    <TableWrapper>
        <TableHeader>
            <TableColumn>Name</TableColumn>
            <TableColumn>Discord ID</TableColumn>
            <TableColumn narrowest />
        </TableHeader>
        <TableBody>
            <TableRow v-for="role in roles.data" :key="role.id">
                <RoleTableRow :role="role" />
            </TableRow>
        </TableBody>
    </TableWrapper>

    <Pagination :meta="roles.meta" />
</template>

<script setup lang="ts">
import type { Form } from '@inertiajs/vue3';
import { useForm } from '@inertiajs/vue3';
import { computed } from 'vue';
import FormInput from '@/components/forms/FormInput.vue';
import RoleTableRow from '@/components/RoleTableRow.vue';
import Pagination from '@/components/tables/Pagination.vue';
import TableBody from '@/components/tables/TableBody.vue';
import TableColumn from '@/components/tables/TableColumn.vue';
import TableHeader from '@/components/tables/TableHeader.vue';
import TableRow from '@/components/tables/TableRow.vue';
import TableWrapper from '@/components/tables/TableWrapper.vue';
import { Breadcrumb } from '@/entities/Breadcrumb';
import { store } from '@/routes/roles';
import { BreadcrumbStore } from '@/stores/BreadcrumbStore';
import type { PaginationResponse } from '@/types/pagination';
import type { Role } from '@/types/roles/roles';

type Props = {
    roles: PaginationResponse<Role[]>;
};

defineProps<Props>();

type Form = {
    name: string;
    discord_id: string;
};

const form = useForm<Form>({
    name: '',
    discord_id: '',
});

const save = (): void => {
    form.post(store().url);

    form.reset();
};

const formInvalid = computed(() => {
    return form.name.trim().length === 0 || form.discord_id.trim().length === 0;
});

BreadcrumbStore.breadcrumbs.push(new Breadcrumb('Roles'));
</script>
