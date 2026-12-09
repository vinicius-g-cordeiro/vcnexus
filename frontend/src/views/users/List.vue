<script setup>
import { ref, computed, onMounted } from 'vue'
import FilterForm from '@/components/forms/FilterForm.vue'
import { useListing } from '@/composables/useListing'
import { useUserStore } from '@/stores/users/userStore'
import { useAuthStore } from '@/stores/authentication/authenticationStore'
import { useRoute, useRouter } from 'vue-router'

const authStore = useAuthStore()
const route = useRoute();

const filters = ref({})

const fields = [
    { name: 'search', label: 'Search', type: 'text', placeholder: 'Search by name, email or role', classes: 'lg:col-span-2' },
    { name: 'active', label: 'Status', type: 'select', default: 1, options: [{ value: '1', label: 'Active' }, { value: '0', label: 'Inactive' }] },
    { name: 'blocked', label: 'Blocked', type: 'select', options: [{ value: '1', label: 'Blocked' }, { value: '0', label: 'Not Blocked' }] },
    { name: 'created_at', label: 'Created', type: 'date' },
]

const { items, loading, error, meta, load, clear } = useListing('/users', 10)

const lastPage = computed(() => Math.max(1, Math.ceil(meta.total / meta.perPage)))
const from = computed(() => (meta.total === 0 ? 0 : (meta.page - 1) * meta.perPage + 1))
const to = computed(() => Math.min(meta.page * meta.perPage, meta.total))

const optionalPermissions = route.meta.optionalPermissions ? route.meta.optionalPermissions : []


function search(values) {
    load(values, 1)
}


function initials(name) {
    return (name || '?').trim().slice(0, 2).toUpperCase()
}

function formatDate(d) {
    return d ? new Date(d).toLocaleDateString('pt-BR') + ' ' + new Date(d).toLocaleTimeString('pt-BR') : ''
}

function getStatus(status) {
    const statuses = {
        1: {
            label: 'Online',
            color: 'bg-emerald-500',
            spanColor: 'bg-emerald-100',
            spanTextColor: 'text-emerald-700',
        },
        2: {
            label: 'Away',
            color: 'bg-amber-500',
            spanColor: 'bg-amber-100',
            spanTextColor: 'text-amber-700',
        },
        3: {
            label: 'Busy',
            color: 'bg-rose-500',
            spanColor: 'bg-rose-100',
            spanTextColor: 'text-rose-700',
        },
        0: {
            label: 'Offline',
            color: 'bg-zinc-500',
            spanColor: 'bg-zinc-100',
            spanTextColor: 'text-zinc-700',
        },
    }

    return statuses[status] || statuses[0]
}

const storageBase = import.meta.env.VITE_API_URL

const userStore = useUserStore()
async function deactivate(uuid) {
    const deactivated = await userStore.deactivate(uuid)

    if (deactivated) {
        // refresh the page, by reloading the loaded users
        search(filters.value)
    }
}

async function activate(uuid) {
    const activated = await userStore.activate(uuid)

    if (activated) {
        // refresh the page, by reloading the loaded users
        search(filters.value)

    }
}

async function block(uuid) {
    const blocked = await userStore.block(uuid)

    if (blocked) {
        // refresh the page, by reloading the loaded users
        search(filters.value)

    }
}

async function unblock(uuid) {
    const unblocked = await userStore.unblock(uuid)

    if (unblocked) {
        // refresh the page, by reloading the loaded users
        search(filters.value)

    }
}
</script>

<template>
    <section class="flex flex-col gap-4 p-4 sm:p-6">
        <header class="flex justify-between items-center">
            <div class="flex flex-row justify-between w-full">
                <h1 class="font-bold text-2xl sm:text-3xl tracking-tight">
                    <span class="text-olive-wood-400">Users</span>
                    <p class="text-zinc-500 dark:text-zinc-400 text-sm">{{ meta.total }} total</p>
                </h1>
                <ul class="flex justify-between items-end">
                    <router-link :to="{ name: 'users.create' }" class="bg-olive-wood-500 hover:bg-olive-wood-600 px-4 py-2 rounded-md font-medium text-white text-xs transition">
                        <i class="bi bi-person-add"></i>
                        New User
                    </router-link>
                </ul>
            </div>
        </header>

        <div class="bg-zinc-100 dark:bg-zinc-800 shadow-sm p-4 rounded-xl ring-1 ring-zinc-200 dark:ring-zinc-700">
            <FilterForm v-model="filters" :fields="fields" @search="search" @reset="clear" />
        </div>

        <div class="bg-zinc-100 dark:bg-zinc-800 shadow-sm rounded-xl ring-1 ring-zinc-200 dark:ring-zinc-700 overflow-hidden">
            <p v-if="error" class="p-6 text-red-600 dark:text-red-400 text-sm">{{ error }}</p>

            <div v-else class="overflow-x-auto" :class="{ 'opacity-50 transition': loading }">
                <table class="w-full text-sm">
                    <thead class="bg-zinc-200/60 dark:bg-zinc-700/40">
                        <tr class="font-semibold text-zinc-500 dark:text-zinc-400 text-xs text-left uppercase tracking-wide">
                            <th class="px-4 py-3">User</th>
                            <th class="px-4 py-3">Details</th>
                            <th class="px-4 py-3">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-200 dark:divide-zinc-700">
                        <tr v-for="item in items" :key="item.id" class="hover:bg-zinc-200/50 dark:hover:bg-zinc-700/30 transition">
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-3">
                                    <div class="flex justify-center items-center bg-olive-wood-400/20 rounded-full w-9 h-9 font-semibold text-olive-wood-400 text-xs shrink-0">
                                        <template v-if="item.avatar">
                                            <img v-if="item.avatar" :src="`${storageBase}/storage/users/avatars/${item.avatar}`" loading="lazy" class="rounded-full w-full h-full object-cover" alt="avatar" />
                                        </template>
                                        <template v-else>
                                            {{ initials(item.name) }}
                                        </template>
                                    </div>
                                    <div class="min-w-0">
                                        <p class="font-medium truncate">{{ item.firstname }} {{ item.surname }} {{ item.lastname }}</p>
                                        <p class="text-zinc-500 dark:text-zinc-400 text-xs truncate">{{ item.email }} ({{  item.username }})</p>
                                        <div class="flex flex-wrap gap-1">
                                            <span v-for="r in item.roles || []" :key="r" class="bg-zinc-200 dark:bg-zinc-700 px-2 py-0.5 rounded-md font-medium text-zinc-700 dark:text-zinc-200 text-xs">
                                                {{ r }}
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td class="flex flex-col gap-2 px-4 py-3">
                                <p class="items-center text-md italic" v-if="authStore.hasPermissions(optionalPermissions)">
                                    <router-link :to="{name: 'users.documents', params: {owner_type: 1, owner_uuid: item.id} }">
                                        <i class="bi bi-file-earmark"></i>
                                        <span>Documents</span>
                                    </router-link>
                                </p>
                                <p class="items-center rounded-full text-md">
                                    <b class="text-olive-wood-400">Organization:</b>
                                    <strong class="font-bold">{{ item.organization_name }}</strong>
                                </p>
                                <span class="flex mb-2 rounded-full font-medium text-xs">
                                    <b>Created:</b>{{ formatDate(item.created_at) }}
                                </span>
                                <div class="flex items-center gap-2">
                                    <span class="inline-flex items-center gap-2 px-2.5 py-0.5 rounded-full font-medium text-xs" :class="getStatus(item.online_status).spanColor + ' ' + getStatus(item.online_status).spanTextColor">
                                        <span class="rounded-full w-1.5 h-1.5" :class="getStatus(item.online_status).color"></span>
                                        {{ getStatus(item.online_status).label }}
                                    </span>
                                    <span class="inline-flex items-center gap-2 px-2.5 py-0.5 rounded-full font-medium text-xs" :class="item.active === 1
                                        ? 'bg-emerald-100 text-emerald-700 dark:bg-emerald-500/15 dark:text-emerald-400'
                                        : 'bg-zinc-200 text-zinc-600 dark:bg-zinc-700 dark:text-zinc-300'">
                                        <span class="rounded-full w-1.5 h-1.5" :class="item.active === 1 ? 'bg-emerald-500' : 'bg-zinc-400'"></span>
                                        {{ Number(item.active) === 1 ? 'Active' : 'Inactive' }}
                                    </span>
                                    <span class="inline-flex px-2.5 py-0.5 rounded-full font-medium text-xs" v-if="item.blocked === 1" :class="item.blocked === 1 ? 'bg-rose-100 text-rose-700 dark:bg-rose-500/15 dark:text-rose-400' : 'bg-zinc-200 text-zinc-600 dark:bg-zinc-700 dark:text-zinc-300'">
                                        {{ item.blocked === 1 ? 'Blocked' : 'Not Blocked' }}
                                    </span>
                                    <div class="flex items-center gap-2" v-if="item.needs_approval">
                                        <span class="inline-flex items-center gap-2 px-2.5 py-0.5 rounded-full font-medium text-xs" :class="item.approval_status === 'pending'
                                            ? 'bg-orange-100 text-orange-700 dark:bg-orange-500/15 dark:text-orange-400'
                                            : 'bg-emerald-200 text-emerald-600 dark:bg-emerald-700 dark:text-emerald-300'">
                                            <span class="rounded-full w-1.5 h-1.5" :class="item.approval_status === 'pending' ? 'bg-orange-500' : 'bg-green-400'"></span>
                                            {{ item.approval_status === 'pending' ? 'Pending Approval' : 'Approval Accepted' }}
                                        </span>
                                    </div>
                                </div>

                            </td>
                            <td class="px-4 py-3 text-zinc-500 dark:text-zinc-400 whitespace-nowrap">
                                <div class="flex items-center gap-2">
                                    <RouterLink :to="{ name: 'users.edit', params: { uuid: item.uuid } }" class="text-zinc-500 hover:text-zinc-600 dark:hover:text-zinc-300 dark:text-zinc-400 hover:underline">
                                        <i class="bi bi-pencil-fill"></i>
                                    </RouterLink>
                                    <template v-if="authStore.sessionUser.uuid !== item.uuid">
                                        <button type="button" @click="deactivate(item.uuid)" class="text-zinc-500 hover:text-zinc-600 dark:hover:text-zinc-300 dark:text-zinc-400 hover:underline" v-if="item.active === 1">
                                            <i class="bi bi-trash-fill"></i>
                                        </button>
                                        <button type="button" @click="activate(item.uuid)" class="text-zinc-500 hover:text-zinc-600 dark:hover:text-zinc-300 dark:text-zinc-400 hover:underline" v-else>
                                            <i class="bi bi-check-circle-fill"></i>
                                        </button>
                                    </template>
                                    <template v-if="authStore.sessionUser.uuid !== item.uuid">
                                        <button v-if="item.blocked === 1" type="button" @click="unblock(item.uuid)" class="text-zinc-500 hover:text-zinc-600 dark:hover:text-zinc-300 dark:text-zinc-400 hover:underline">
                                            <i class="bi bi-unlock-fill"></i>
                                        </button>
                                        <button v-else type="button" @click="block(item.uuid)" class="text-zinc-500 hover:text-zinc-600 dark:hover:text-zinc-300 dark:text-zinc-400 hover:underline">
                                            <i class="bi bi-lock-fill"></i>
                                        </button>
                                    </template>
                                </div>
                            </td>
                        </tr>

                        <tr v-if="!loading && items.length === 0">
                            <td colspan="5" class="px-4 py-10 text-zinc-500 dark:text-zinc-400 text-center">
                                No users found
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <footer class="flex justify-between items-center px-4 py-3 border-zinc-200 dark:border-zinc-700 border-t text-sm">
                <p class="text-zinc-500 dark:text-zinc-400">
                    {{ from }}-{{ to }} of {{ meta.total }}
                </p>
                <div class="flex items-center gap-2">
                    <span class="text-zinc-500 dark:text-zinc-400">Page {{ meta.page }} / {{ lastPage }}</span>
                    <button :disabled="meta.page <= 1" class="hover:bg-zinc-200 dark:hover:bg-zinc-700 disabled:opacity-40 px-3 py-1.5 border border-zinc-300 dark:border-zinc-600 rounded-lg font-medium transition disabled:cursor-not-allowed" @click="load(filters, meta.page - 1)">
                        Prev
                    </button>
                    <button :disabled="meta.page >= lastPage" class="hover:bg-zinc-200 dark:hover:bg-zinc-700 disabled:opacity-40 px-3 py-1.5 border border-zinc-300 dark:border-zinc-600 rounded-lg font-medium transition disabled:cursor-not-allowed" @click="load(filters, meta.page + 1)">
                        Next
                    </button>
                </div>
            </footer>
        </div>
    </section>
</template>
