<template>
    <div class="grid min-h-screen place-content-center">
        <a :href="redirect().url" class="flex items-center gap-x-2 rounded-md bg-[#5865F2] px-4 py-2 text-sm font-bold text-white uppercase">
            <DiscordIcon class="size-6 fill-white" />
            Login
        </a>
    </div>
</template>

<script lang="ts" setup>
import DiscordIcon from '@/icons/DiscordIcon.vue';
import { redirect } from '@/routes/auth/discord';
</script>
