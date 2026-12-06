<template>
    <TableCell>
        <template v-if="!editing">
            {{ role.name }}
        </template>
        <template v-else>
            <FormInput v-model="state.name" normalWidth @keydown.enter="save()" />
        </template>
    </TableCell>
    <TableCell>
        <template v-if="!editing">
            {{ role.discord_id }}
        </template>
        <template v-else>
            <FormInput v-model="state.discord_id" normalWidth @keydown.enter="save()" />
        </template>
    </TableCell>
    <TableCell>
        <template v-if="!editing">
            <span class="flex items-center gap-x-1">
                <EditIcon class="cursor-pointer" @click.prevent="startEditing()" />
                <BinIcon class="cursor-pointer text-red-500" @click.prevent="remove()" />
            </span>
        </template>
        <template v-else>
            <span class="flex items-center gap-x-1">
                <SaveIcon class="cursor-pointer text-blue-500" @click.prevent="save()" />
                <CancelIcon class="cursor-pointer text-red-500" @click.prevent="cancel()" />
            </span>
        </template>
    </TableCell>
</template>

<script lang="ts" setup>
import { router } from '@inertiajs/vue3';
import { reactive, ref } from 'vue';
import FormInput from '@/components/forms/FormInput.vue';
import TableCell from '@/components/tables/TableCell.vue';
import BinIcon from '@/icons/BinIcon.vue';
import CancelIcon from '@/icons/CancelIcon.vue';
import EditIcon from '@/icons/EditIcon.vue';
import SaveIcon from '@/icons/SaveIcon.vue';
import { destroy, update } from '@/routes/roles';
import { showErrorToast } from '@/support/toasts';
import type { Role } from '@/types/roles/roles';

type Props = {
    role: Role;
};

type State = {
    name: string;
    discord_id: string;
};

const props = defineProps<Props>();

const editing = ref(false);

const state = reactive<State>({
    name: props.role.name,
    discord_id: props.role.discord_id,
});

const startEditing = (): void => {
    editing.value = true;
};

const stopEditing = (): void => {
    editing.value = false;
};

const cancel = (): void => {
    stopEditing();

    state.name = props.role.name;
    state.discord_id = props.role.discord_id;
};

const save = (): void => {
    if (state.name.trim().length === 0 || state.discord_id.trim().length === 0) {
        showErrorToast('Name and discord ID are requried');

        return;
    }

    router.patch(update(props.role), {
        name: state.name,
        discord_id: state.discord_id,
    });

    stopEditing();
};

const remove = (): void => {
    if (!confirm("Are you sure you want to delete this role? This can't be undone")) {
        return;
    }

    router.delete(destroy(props.role));
};
</script>
