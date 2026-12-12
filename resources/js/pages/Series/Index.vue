<template>
    <h1 class="text-4xl font-bold">Series</h1>

    <LinkButton :link="create()">Add series</LinkButton>

    <TableWrapper class="mt-6">
        <TableHeader>
            <TableColumn colspan="2">Name</TableColumn>
            <TableColumn narrow textCenter>Status</TableColumn>
            <TableColumn narrowest />
            <TableColumn class="w-10" />
        </TableHeader>
        <TableBody>
            <TableRow v-for="serie in series.data" :key="serie.id">
                <TableColourAccentColumn :colour="serie.colour" />
                <TableCell>{{ serie.full_name }} ({{ serie.short_name }})</TableCell>
                <TableCell class="text-center">
                    <span
                        class="rounded-full px-4 py-1.5 text-xs font-bold uppercase"
                        :class="{
                            'bg-blue-100 text-blue-600': serie.sync_status.value === 'pending',
                            'bg-green-100 text-green-700': serie.sync_status.value === 'synced',
                            'bg-amber-100 text-amber-700': serie.sync_status.value === 'syncing',
                            'bg-red-100 text-red-600': serie.sync_status.value === 'failed',
                        }"
                        >{{ serie.sync_status.label }}</span
                    >
                </TableCell>
                <TableCell class="text-center">
                    <Link :link="edit(serie)">edit</Link>
                </TableCell>
                <TableCell class="text-center">
                    <CircleArrowIcon v-if="serie.sync_status.value === 'failed'" class="cursor-pointer" @click.prevent="retrySync(serie)" />
                </TableCell>
            </TableRow>
        </TableBody>
    </TableWrapper>

    <Pagination :meta="series.meta" />
</template>

<script setup lang="ts">
import { router } from '@inertiajs/vue3';
import Link from '@/components/Link.vue';
import LinkButton from '@/components/LinkButton.vue';
import Pagination from '@/components/tables/Pagination.vue';
import TableBody from '@/components/tables/TableBody.vue';
import TableCell from '@/components/tables/TableCell.vue';
import TableColourAccentColumn from '@/components/tables/TableColourAccentColumn.vue';
import TableColumn from '@/components/tables/TableColumn.vue';
import TableHeader from '@/components/tables/TableHeader.vue';
import TableRow from '@/components/tables/TableRow.vue';
import TableWrapper from '@/components/tables/TableWrapper.vue';
import { Breadcrumb } from '@/entities/Breadcrumb';
import CircleArrowIcon from '@/icons/CircleArrowIcon.vue';
import { create, edit } from '@/routes/series';
import { retry } from '@/routes/series/sync';
import { BreadcrumbStore } from '@/stores/BreadcrumbStore';
import type { PaginationResponse } from '@/types/pagination';
import type { Series } from '@/types/series/series';

type Props = {
    series: PaginationResponse<Series[]>;
};

defineProps<Props>();

const retrySync = (series: Series): void => {
    router.post(retry(series));
};

BreadcrumbStore.breadcrumbs.push(new Breadcrumb('Series'));
</script>
