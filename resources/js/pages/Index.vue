<template>
    <h1 class="text-4xl">Index</h1>

    <InertiaLink as="button" method="POST" class="cursor-pointer" :href="logout()">Logout</InertiaLink>
</template>

<script setup lang="ts">
import { logout } from '@/routes/auth';
</script>
