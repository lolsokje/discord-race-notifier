<template>
    <AdminHeader>Webhooks</AdminHeader>

    <LinkButton :link="create()">Add webhook</LinkButton>

    <TableWrapper class="mt-6">
        <TableHeader>
            <TableColumn>Name</TableColumn>
            <TableColumn narrowest />
        </TableHeader>
        <TableBody>
            <TableRow v-for="webhook in webhooks.data" :key="webhook.id">
                <TableCell>{{ webhook.name }}</TableCell>
                <TableCell>
                    <Link :link="edit(webhook)">edit</Link>
                </TableCell>
            </TableRow>
        </TableBody>
    </TableWrapper>

    <Pagination :meta="webhooks.meta" />
</template>

<script setup lang="ts">
import AdminHeader from '@/components/AdminHeader.vue';
import Link from '@/components/Link.vue';
import LinkButton from '@/components/LinkButton.vue';
import Pagination from '@/components/tables/Pagination.vue';
import TableBody from '@/components/tables/TableBody.vue';
import TableCell from '@/components/tables/TableCell.vue';
import TableColumn from '@/components/tables/TableColumn.vue';
import TableHeader from '@/components/tables/TableHeader.vue';
import TableRow from '@/components/tables/TableRow.vue';
import TableWrapper from '@/components/tables/TableWrapper.vue';
import { create, edit } from '@/routes/webhooks';
import type { PaginationResponse } from '@/types/pagination';
import type { Webhook } from '@/types/webhooks/webhooks';

type Props = {
    webhooks: PaginationResponse<Webhook[]>;
};

defineProps<Props>();
</script>
