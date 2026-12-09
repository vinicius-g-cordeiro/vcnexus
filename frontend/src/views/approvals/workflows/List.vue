<script setup>
import { ref, computed, watch, reactive,onMounted } from 'vue'
import FilterForm from '@/components/forms/FilterForm.vue'
import { useRoute, useRouter } from 'vue-router'
import { useListing } from '@/composables/useListing'
import { useReferencesStore } from '@/stores/references/referencesStore'
import { useApprovalsStore } from '@/stores/approvals/approvalsStore'
import { useUserStore } from '@/stores/users/userStore'
import { useAuthStore } from '@/stores/authentication/authenticationStore'



const route = useRoute();
const storageBase = import.meta.env.VITE_API_URL
const referencesStore = useReferencesStore()
const approvalStore = useApprovalsStore()
const userStore = useUserStore()
const authStore = useAuthStore()

const owner_uuid = route.params.owner_uuid
const owner_type = route.params.owner_type

const filters = ref({})

let fields = [
    { name: 'search', label: 'Search', type: 'text', placeholder: 'Search by name, tags, number, owner ', classes: 'lg:col-span-2' },
    { name: 'active', label: 'Active Status', type: 'select', default: null , options: [{ value: '1', label: 'Active' }, { value: '0', label: 'Inactive' }] },
]

const { items, loading, error, meta, load, clear } = useListing('/approvals/workflows' + (owner_uuid && owner_type ? (`owner/${owner_type}/${owner_uuid}`) : ''), 10)

const lastPage = computed(() => Math.max(1, Math.ceil(meta.total / meta.perPage)))
const from = computed(() => (meta.total === 0 ? 0 : (meta.page - 1) * meta.perPage + 1))
const to = computed(() => Math.min(meta.page * meta.perPage, meta.total))


function search(values) {
    load(values, 1)
}


function formatDate(d) {
    return d ? new Date(d).toLocaleDateString('pt-BR') + ' ' + new Date(d).toLocaleTimeString('pt-BR') : ''
}


const documentUser = ref([]);

onMounted(async () => {
})

async function deactivate(uuid) {
    const deactivated = await approvalStore.deactivate(uuid)
    if (deactivated) {
        search(filters.value)
    }
}

async function activate(uuid) {
    const activated = await approvalStore.activate(uuid)
    if (activated) {
        search(filters.value)
    }
}



</script>

<template>
    <section class="flex flex-col gap-4 p-4 sm:p-6">
        <header class="flex justify-between items-center">
            <div class="flex flex-row justify-between w-full">
                <h1 class="font-bold text-2xl sm:text-3xl tracking-tight">
                    <span v-if="owner_type && owner_uuid"> {{ documentUser.firstname + ' ' + documentUser.surname + ' ' + documentUser.lastname }} <p class="text-olive-wood-400">Documents</p></span>
                    <span v-else class="text-olive-wood-400"><i class="bi bi-diagram-3-fill"></i> Approval Workflows</span>
                    <p class="text-zinc-500 dark:text-zinc-400 text-sm">{{ meta.total }} total</p>
                </h1>
                <ul class="flex justify-between items-end">
                    <router-link :to="{ name: 'approvals.workflow.create' }" class="bg-olive-wood-500 hover:bg-olive-wood-600 px-4 py-2 rounded-md font-medium text-white text-xs transition">
                        <i class="bi bi-node-plus-fill"></i>
                        New Approval Workflow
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
                            <th class="px-4 py-3 w-[12px]">#</th>
                            <th class="px-4 py-3">Approval Workflow</th>
                            <th class="px-4 py-3">Details</th>
                            <th class="px-4 py-3">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-200 dark:divide-zinc-700">
                        <tr v-for="item in items" :key="item.id" class="hover:bg-zinc-200/50 dark:hover:bg-zinc-700/30 transition">
                            <td class="px-4 py-3 w-[12px] text-zinc-500 dark:text-zinc-400 whitespace-nowrap">
                                {{ item.id }}
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex flex-col items-start gap-3">
                                    <p class="">
                                        {{ item.name }}
                                    </p>
                                    <p class="font-nunito font-medium text-xs text-truncate truncate">
                                        {{ item.description }}
                                    </p>
                                    <p class="flex flex-row items-start gap-3 font-medium">
                                        <i class="bi bi-buildings-fill"></i><i class="font-medium"> {{ item.organization_name }}</i>
                                    </p>
                                </div>
                            </td>

                            <td>
                                <p class="flex gap-2 mb-2 font-medium text-xs">
                                    <b>Created by:</b>{{ item.created_by }}
                                </p>
                                <p class="flex gap-2 mb-2 font-medium text-xs" v-if="item.updated_by">
                                    <b>Updated by:</b>{{ item.updated_by }}
                                </p>
                                <span class="inline-flex items-center gap-2 px-2.5 py-0.5 rounded-full font-medium text-xs" :class="item.active === 1
                                    ? 'bg-emerald-100 text-emerald-700 dark:bg-emerald-500/15 dark:text-emerald-400'
                                    : 'bg-zinc-200 text-zinc-600 dark:bg-zinc-700 dark:text-zinc-300'">
                                    <span class="rounded-full w-1.5 h-1.5" :class="item.active === 1 ? 'bg-emerald-500' : 'bg-zinc-400'"></span>
                                    {{ Number(item.active) === 1 ? 'Active' : 'Inactive' }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-zinc-500 dark:text-zinc-400 whitespace-nowrap">
                                <div class="flex items-center gap-2">
                                    <button v-if="(item.active === 1 && authStore?.hasPermissions(['approvals.workflow.delete'])) || (authStore?.sessionUser?.tenants?.includes(String(item.tenant_id)) && item.active === 1 && authStore?.hasPermissions(['approvals.workflow.delete']))" type="button" @click="deactivate(item.uuid)" class="text-zinc-500 hover:text-zinc-600 dark:hover:text-zinc-300 dark:text-zinc-400 hover:underline">
                                        <i class="bi bi-toggle2-on"></i>
                                    </button>
                                    <button v-else-if="(item.active !== 1 && authStore?.hasPermissions(['approvals.workflow.delete'])) || (authStore?.sessionUser?.tenants?.includes(String(item.tenant_id)) && item.active !== 1 && authStore?.hasPermissions(['approvals.workflow.delete']))" type="button" @click="activate(item.uuid)" class="text-zinc-500 hover:text-zinc-600 dark:hover:text-zinc-300 dark:text-zinc-400 hover:underline">
                                        <i class="bi bi-toggle2-off"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>



                        <tr v-if="!loading && items.length === 0">
                            <td colspan="5" class="px-4 py-10 text-zinc-500 dark:text-zinc-400 text-center">
                                No approval requests found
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
