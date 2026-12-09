<script setup>
import { ref, computed, watch,onMounted } from 'vue'
import FilterForm from '@/components/forms/FilterForm.vue'
import { useRoute, useRouter } from 'vue-router'
import { useListing } from '@/composables/useListing'
import { useReferencesStore } from '@/stores/references/referencesStore'
import { useDocumentsStore } from '@/stores/documents/documentsStore'
import { useUserStore } from '@/stores/users/userStore'

const route = useRoute();
const storageBase = import.meta.env.VITE_API_URL
const referencesStore = useReferencesStore()
const documentsStore = useDocumentsStore()
const userStore = useUserStore()

const owner_uuid = route.params.owner_uuid
const owner_type = route.params.owner_type


const filters = ref({})


let fields = [
    { name: 'docNumber', label: 'Document Number', type: 'number', placeholder: 'Search by document number', classes: 'lg:col-span-1' },
    { name: 'search', label: 'Search', type: 'text', placeholder: 'Search by name, tags, number, owner ', classes: 'lg:col-span-2' },
    { name: 'active', label: 'Active', type: 'select', default: null , options: [{ value: '1', label: 'Active' }, { value: '0', label: 'Inactive' }] },
    { name: 'approval_status', label: 'Approval Status', type: 'select', default: null , options: [{ value: 'pending', label: 'Pending' }, { value: 'approved', label: 'Approved' }] },
]



const { items, loading, error, meta, load, clear } = useListing('/documents/' + (owner_uuid && owner_type ? (`owner/${owner_type}/${owner_uuid}`) : ''), 10)


const lastPage = computed(() => Math.max(1, Math.ceil(meta.total / meta.perPage)))
const from = computed(() => (meta.total === 0 ? 0 : (meta.page - 1) * meta.perPage + 1))
const to = computed(() => Math.min(meta.page * meta.perPage, meta.total))

function search(values) {
    load(values, 1)
}


function formatDate(d) {
    return d ? new Date(d).toLocaleDateString('pt-BR') + ' ' + new Date(d).toLocaleTimeString('pt-BR') : ''
}

// immediate: true replaces the need for onMounted()
watch(
  () => route.params.owner_uuid,
  (newId) => {

  },
  { immediate: true }
)

function getStatus(status) {
    const statuses = {
        1: {
            color: 'bg-emerald-500',
            spanColor: 'bg-emerald-100',
            spanTextColor: 'text-emerald-700',
        },
        2: {
            color: 'bg-amber-500',
            spanColor: 'bg-amber-100',
            spanTextColor: 'text-amber-700',
        },
        3: {
            color: 'bg-rose-500',
            spanColor: 'bg-rose-100',
            spanTextColor: 'text-rose-700',
        },
        4: {
            color: 'bg-zinc-500',
            spanColor: 'bg-zinc-100',
            spanTextColor: 'text-zinc-700',
        },
        0: {
            color: 'bg-zinc-500',
            spanColor: 'bg-zinc-100',
            spanTextColor: 'text-zinc-700',
        },
    }

    return statuses[status] || statuses[0]
}

const documentUser = ref([]);

onMounted(async () => {
    if(owner_uuid){
        const response = await userStore.fetchUserById(owner_uuid)
        documentUser.value = userStore.user
    }
})


async function deactivate(uuid) {
    const deactivated = await documentsStore.deactivate(uuid)
    if (deactivated) {
        // refresh the page, by reloading the loaded users
        search(filters.value)
    }
}

async function activate(uuid) {
    const activated = await documentsStore.activate(uuid)
    if (activated) {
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
                    <span v-if="owner_type && owner_uuid"> {{ documentUser.firstname + ' ' + documentUser.surname + ' ' + documentUser.lastname }} <p class="text-olive-wood-400">Documents</p></span>
                    <span v-else class="text-olive-wood-400">Documents</span>
                    <p class="text-zinc-500 dark:text-zinc-400 text-sm">{{ meta.total }} total</p>
                </h1>
                <ul class="flex justify-between items-end">

                    <router-link v-if="owner_type && owner_uuid" :to="{ name: 'documents.create.user', params: {owner_type: owner_type, owner_uuid: owner_uuid} }" class="bg-olive-wood-500 hover:bg-olive-wood-600 px-4 py-2 rounded-md font-medium text-white text-xs transition">
                        <i class="bi bi-file-earmark"></i>
                        New Document
                    </router-link>
                    <router-link v-else :to="{ name: 'documents.create' }" class="bg-olive-wood-500 hover:bg-olive-wood-600 px-4 py-2 rounded-md font-medium text-white text-xs transition">
                        <i class="bi bi-file-earmark"></i>
                        New Document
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
                            <th class="px-4 py-3">#</th>
                            <th class="px-4 py-3">Document</th>
                            <th class="px-4 py-3">Details</th>
                            <th class="px-4 py-3">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-200 dark:divide-zinc-700">
                        <tr v-for="item in items" :key="item.id" class="hover:bg-zinc-200/50 dark:hover:bg-zinc-700/30 transition">
                            <td class="px-4 py-3 text-zinc-500 dark:text-zinc-400 whitespace-nowrap">
                                {{ item.id }}
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-3">
                                    <div class="flex items-center gap-2">
                                        <object v-if="item.path && (item.path.includes('.pdf') || item.path.includes('.doc') || item.path.includes('.docx'))" :data="`${storageBase}/storage/documents/${item.type_name}/${item.path}`" type="application/pdf" class="rounded-md w-24 h-24 object-scale-down">
                                        </object>
                                        <img v-else-if="item.path" :src="`${storageBase}/storage/documents/${item.type_name}/${item.path}`" alt="Document Image" class="rounded-md w-24 h-24 object-cover">
                                        <div v-else class="flex justify-center items-center bg-zinc-300 dark:bg-zinc-700 rounded-md w-24 h-24">
                                            <i class="text-zinc-500 dark:text-zinc-400 text-3xl bi bi-file-earmark"></i>
                                        </div>
                                    </div>
                                    <div class="gap-2 min-w-0">
                                        <p class="text-zinc-500 dark:text-zinc-400 text-xs truncate">
                                            <span class="font-medium">Original File Name:</span> {{ item.name }}
                                        </p>
                                        <p class="text-zinc-500 dark:text-zinc-400 text-xs truncate">
                                            <span class="font-medium">Name:</span> {{ item.path }}
                                        </p>
                                        <p class="text-zinc-500 dark:text-zinc-400 text-xs truncate">
                                            <span class="font-medium">Label:</span> {{ item.label }}
                                        </p>
                                        <p class="text-zinc-500 dark:text-zinc-400 text-xs truncate">
                                            <span class="font-medium">Type:</span> {{ item.type_label }}
                                        </p>
                                    </div>
                                </div>
                                <div v-if="item.path" class="flex items-center gap-2 mt-1">
                                    <a :href="`${storageBase}/storage/documents/${item.type_name}/${item.path}`" target="_blank" class="font-medium text-olive-wood-500 hover:text-olive-wood-600 dark:hover:text-olive-wood-400 text-xs transition">
                                        <i class="bi-box-arrow-up-right bi"></i>
                                        Open Document
                                    </a>
                                </div>
                            </td>
                            <td class="flex flex-col gap-2 px-4 py-3">
                                <span class="flex mb-2 rounded-full font-medium text-xs">
                                    <b>Created:</b>{{ formatDate(item.created_at) }}
                                </span>
                                <div class="flex items-center gap-2">
                                    <span class="inline-flex items-center gap-2 px-2.5 py-0.5 rounded-full font-medium text-xs" :class="item.active === 1
                                        ? 'bg-emerald-100 text-emerald-700 dark:bg-emerald-500/15 dark:text-emerald-400'
                                        : 'bg-zinc-200 text-zinc-600 dark:bg-zinc-700 dark:text-zinc-300'">
                                        <span class="rounded-full w-1.5 h-1.5" :class="item.active === 1 ? 'bg-emerald-500' : 'bg-zinc-400'"></span>
                                        {{ Number(item.active) === 1 ? 'Active' : 'Inactive' }}
                                    </span>
                                </div>
                                <div class="flex items-center gap-2" v-if="item.needs_approval">
                                    <span class="inline-flex items-center gap-2 px-2.5 py-0.5 rounded-full font-medium text-xs" :class="item.approval_status === 'pending'
                                        ? 'bg-orange-100 text-orange-700 dark:bg-orange-500/15 dark:text-orange-400'
                                        : 'bg-emerald-200 text-emerald-600 dark:bg-emerald-700 dark:text-emerald-300'">
                                        <span class="rounded-full w-1.5 h-1.5" :class="item.approval_status === 'pending' ? 'bg-orange-500' : 'bg-green-400'"></span>
                                        {{ item.approval_status === 'pending' ? 'Pending Approval' : 'Approval Accepted' }} by {{ item.workflow }} team
                                    </span>
                                </div>
                                <div v-if="item.tags" class="flex flex-wrap items-center gap-2">
                                    <span v-for="tag in item.tags.split(',')" :key="tag" class="inline-flex items-center gap-1 bg-zinc-200 dark:bg-zinc-700 px-2.5 py-0.5 rounded-full font-medium text-zinc-600 dark:text-zinc-300 text-xs">
                                        {{ tag }}
                                    </span>
                                </div>

                            </td>
                            <td class="px-4 py-3 text-zinc-500 dark:text-zinc-400 whitespace-nowrap">
                                <div class="flex items-center gap-2">
                                    <RouterLink :to="{ name: 'documents.edit', params: { uuid: item.uuid } }" class="text-zinc-500 hover:text-zinc-600 dark:hover:text-zinc-300 dark:text-zinc-400 hover:underline">
                                        <i class="bi bi-pencil-fill"></i>
                                    </RouterLink>

                                    <button v-if="item.active === 1" type="button" @click="deactivate(item.uuid)" class="text-zinc-500 hover:text-zinc-600 dark:hover:text-zinc-300 dark:text-zinc-400 hover:underline">
                                        <i class="bi bi-trash-fill"></i>
                                    </button>
                                    <button v-else type="button" @click="activate(item.uuid)" class="text-zinc-500 hover:text-zinc-600 dark:hover:text-zinc-300 dark:text-zinc-400 hover:underline">
                                        <i class="bi bi-check-circle-fill"></i>
                                    </button>

                                    <button v-if="item.subscription_type_id === 1" type="button" @click="block(item.uuid)" class="text-zinc-500 hover:text-zinc-600 dark:hover:text-zinc-300 dark:text-zinc-400 hover:underline">
                                        <i class="bi bi-lock-fill"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>

                        <tr v-if="!loading && items.length === 0">
                            <td colspan="5" class="px-4 py-10 text-zinc-500 dark:text-zinc-400 text-center">
                                No documents found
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
