<template>
    <h1></h1>
</template>

<script setup lang="ts">
import type { PaginationResponse } from '@/types/pagination';
import type { Role } from '@/types/roles/roles';

type Props = {
    roles: PaginationResponse<Role[]>;
};

defineProps<Props>();
</script>
