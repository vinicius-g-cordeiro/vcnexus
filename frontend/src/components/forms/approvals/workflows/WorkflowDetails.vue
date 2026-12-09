<template>
    <div class="flex flex-col gap-6 bg-white dark:bg-zinc-900 shadow-sm p-6 border border-zinc-200 dark:border-zinc-800 rounded-xl max-w-3xl">
        <div class="flex justify-between items-center">
            <div>
                <h2 class="font-semibold text-zinc-900 dark:text-zinc-100 text-lg">Workflow</h2>
                <p class="text-zinc-500 dark:text-zinc-400 text-sm">Workflow information and plans</p>
            </div>
        </div>

        <form @submit.prevent="handleSubmit" class="flex flex-col gap-4">
            <div class="gap-4 grid grid-cols-1 sm:grid-cols-2">
                <Input v-model="form.name" label="Workflow Name" name="name" id="name" placeholder="Enter Workflow Name" required />
                <Input v-model="form.description" label="Workflow Description" name="description" id="description" placeholder="Enter Workflow Description" required />
            </div>
            <div class="gap-4 grid grid-cols-1 sm:grid-cols-2">
                <Select v-model="form.owner_type_id" label="Module" name="owner_type_id" id="owner_type_id" help='Where this approval will be used, eg: Documents would be used to handle document types' :options="ownerTypeIdOptions" placeholder="Select" required />
                <Select v-if="authenticationStore.isSuperAdmin" v-model="form.tenant_id" label="Tenant" name="tenant_id" id="tenant_id" :options="tenantOptions" placeholder="Select" />
            </div>
        </form>
    </div>
</template>

<script setup>
import { ref, computed, onMounted, reactive, watch } from 'vue'
import { useReferencesStore } from '@/stores/references/referencesStore'
import { useApprovalsStore } from '@/stores/approvals/approvalsStore'
import { useAuthStore } from '@/stores/authentication/authenticationStore'
import { useTenantStore } from '@/stores/tenants/tenantStore'
import Select from '@/components/inputs/Select.vue'
import Input from '@/components/inputs/Input.vue'

const referencesStore = useReferencesStore()
const tenantStore = useTenantStore()
const approvalsStore = useApprovalsStore()
const authenticationStore = useAuthStore()

const props = defineProps({
    fields: { type: [Array,Object], default: () => [] },
    mode: { type: String, default: 'edit' },
    ownerTypeIdOptions: { type: [Array,Object], default: () => []}
})

const emit = defineEmits(['update:modelValue'])
const approvalTypeOptions = computed(() => approvalsStore.approvalTypes?.map(t => ({ label: t.label || t.code || t.name, value: t.id})) || [ ])
const tenantOptions = computed(() => tenantStore.tenants?.list.map(t=> ({label: t.trade_name || t.fantasy_name, value: t.id}))|| [])


const form = reactive({
    owner_type_id: null,
    name: '',
    description: null,
    approval_type_id: null,
    tenant_id: null
})

onMounted(async () => {
    await approvalsStore.fetchApprovalWorkflows()
    await tenantStore.fetchAllTenants(0)
    await approvalsStore.fetchApprovalTypes()
})


function seedFromFields(val, { clearPassword } = {}) {
    form.owner_type_id = val?.owner_type_id
    form.name = val?.name
    form.description = val?.description
    form.approval_type_id = val?.approval_type_id
    form.tenant_id = val?.tenant_id ?? null
}

seedFromFields(props.fields)

watch(form, (val) => {
    emit('update:modelValue', { ...val })
}, { deep: true })

async function handleSubmit() {
     return
}

</script>
