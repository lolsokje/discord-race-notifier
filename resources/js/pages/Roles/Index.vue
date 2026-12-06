<template>
    <h1 class="mb-6 text-4xl font-bold">Roles</h1>

    <TableWrapper>
        <TableHeader>
            <TableColumn>Name</TableColumn>
            <TableColumn>Discord ID</TableColumn>
        </TableHeader>
        <TableBody>
            <TableRow v-for="role in roles.data" :key="role.id">
                <TableCell>{{ role.name }}</TableCell>
                <TableCell>{{ role.discord_id }}</TableCell>
            </TableRow>
        </TableBody>
    </TableWrapper>

    <Pagination :meta="roles.meta" />
</template>

<script setup lang="ts">
import Pagination from '@/components/tables/Pagination.vue';
import TableBody from '@/components/tables/TableBody.vue';
import TableCell from '@/components/tables/TableCell.vue';
import TableColumn from '@/components/tables/TableColumn.vue';
import TableHeader from '@/components/tables/TableHeader.vue';
import TableRow from '@/components/tables/TableRow.vue';
import TableWrapper from '@/components/tables/TableWrapper.vue';
import type { PaginationResponse } from '@/types/pagination';
import type { Role } from '@/types/roles/roles';

type Props = {
    roles: PaginationResponse<Role[]>;
};

defineProps<Props>();
</script>
