<template>
    <div class="flex md:flex-row flex-col gap-4 bg-zinc-100 dark:bg-zinc-950 min-h-screen">
        <aside class="flex-shrink-0 bg-white dark:bg-zinc-900 border-zinc-200 dark:border-zinc-800 md:border-r w-full md:w-64">
            <div class="p-4 border-zinc-200 dark:border-zinc-800 border-b">
                <h1 class="font-semibold text-zinc-900 dark:text-zinc-100 text-base">New Approval Workflow</h1>
                <p class="text-zinc-500 dark:text-zinc-400 text-xs">Fill in and save once</p>
            </div>
            <nav class="flex flex-col gap-0.5 p-2">
                <button v-for="section in sections" :key="section.name" type="button" @click="selectedSection = section.name" :class="['flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-medium text-left transition-colors', selectedSection === section.name ? 'bg-zinc-900 dark:bg-zinc-100 text-white dark:text-zinc-900' : 'text-zinc-600 dark:text-zinc-400 hover:bg-zinc-100 dark:hover:bg-zinc-800' ]">
                    <i :class="['bi', section.icon, 'text-base']"></i>
                    {{ section.label }}
                    <i v-if="section.required && !sectionComplete[section.name]" class="ms-auto text-amber-500 text-xl bi bi-dot"></i>
                </button>
            </nav>

        </aside>
            <main class="flex-1 p-4 sm:p-6">
                <div v-if="submitError" class="flex items-start gap-2 bg-red-50 dark:bg-red-950/40 mb-4 p-3 border border-red-200 dark:border-red-900 rounded-lg max-w-2xl text-red-700 dark:text-red-400 text-sm">
                    <i class="mt-0.5 bi bi-exclamation-triangle"></i>
                    <span>{{ submitError }}</span>
                </div>

                <WorkflowDetails v-show="selectedSection === 'details'" @update:modelValue="draft.details = $event" :ownerTypeIdOptions="ownerTypeOptions" />
                <WorkflowPersonnel v-show="selectedSection === 'steps'" @update:modelValue="draft.steps = $event" :ownerTypeIdOptions="ownerTypeOptions" />

                <div class="flex items-center gap-3 mt-6 max-w-2xl">
                    <button type="button" :disabled="submitting" @click="handleCreate" class="flex items-center gap-2 bg-zinc-900 hover:bg-zinc-700 dark:bg-zinc-100 dark:hover:bg-zinc-300 disabled:opacity-50 px-4 py-2 rounded-md font-medium text-white dark:text-zinc-900 text-sm transition-colors">
                        <i v-if="submitting" class="animate-spin bi bi-arrow-repeat"></i>
                        {{ submitting ? 'Creating...' : 'Create Approval Workflow' }}
                    </button>
                    <span class="text-zinc-500 dark:text-zinc-400 text-xs">All sections are saved together when you create the approval workflow.</span>
                </div>
            </main>

        </div>
</template>

<script setup>
import { ref, computed, onMounted, reactive } from 'vue'
import { useRouter, useRoute } from 'vue-router'
import { useReferencesStore } from '@/stores/references/referencesStore'
import { useApprovalsStore } from '@/stores/approvals/approvalsStore'
import { useTenantStore } from '@/stores/tenants/tenantStore'
import WorkflowDetails from '@/components/forms/approvals/workflows/WorkflowDetails.vue'
import WorkflowPersonnel from '@/components/forms/approvals/workflows/WorkflowPersonnel.vue'

const route = useRoute()
const router = useRouter()
const referencesStore = useReferencesStore()
const approvalStore = useApprovalsStore()
const tenantStore = useTenantStore()


const ownerTypeOptions = computed(() => referencesStore.owner_types.map(t => ({ label: t.label, value: t.id })))
const sections = ref([
    { name: 'details', label: 'Details', required: true, icon: 'bi bi-check2-all'},
    { name: 'steps', label: 'Steps & Approvers', required: false, icon: 'bi bi-people'},
    // { name: 'workflow', label: 'Workflow', required: false, icon: 'bi bi-diagram-3'}
])


const owner_uuid = route.params.owner_uuid || null
const owner_type = route.params.owner_type || null
const tenant_id = ref(null)


const submitting = ref(false)
const submitError = ref(null)
const selectedSection = ref('details')
const sectionComplete = computed(() => ({
    details: !!(draft.details.name && draft.details.description && draft.details.owner_type_id),
}))



const draft = reactive({
    steps: {},
    details: {}
})

function appendToFormData(formData, key, value) {
    if (value === null || value === undefined) {
        return
    }
    if (value instanceof File || value instanceof Blob) {
        formData.append(key, value)
        return
    }
    if (Array.isArray(value)) {
        value.forEach((item, index) => appendToFormData(formData, `${key}[${index}]`, item))
        return
    }
    if (typeof value === 'object') {
        Object.entries(value).forEach(([childKey, childValue]) => {
            appendToFormData(formData, `${key}[${childKey}]`, childValue)
        })
        return
    }
    formData.append(key, value)
}
onMounted(async() => {
    await referencesStore.fetchDocumentTypeOptions()
    await referencesStore.fetchOwnerTypeOptions()
    const tenantFetched = await tenantStore.fetchCurrentTenant()
    if(tenantFetched === true){
        tenant_id.value = Number(tenantStore?.tenantId)
    }
})


async function handleCreate() {
    submitError.value = ''
    submitting.value = true

    if (!sectionComplete.value.details) {
        submitError.value = 'There are still informations on Details tab that are not filled'
        selectedSection.value = 'details'
        submitting.value = false
        return false
    }

    try {
        const payload = new FormData()

        // send the tenant ID together with the payload, but do no trust the user input, always check on the backend for the currently logged tenant for the current user
        // payload.append('tenant_id', tenant_id.value)
        appendToFormData(payload, 'steps', draft.steps)
        appendToFormData(payload, 'details', draft.details)

        const response = await approvalStore.createApprovalWorkflow(payload)

        if(response){
            router.push({ name: 'approvals.workflow.view'})
        }
    } catch (err) {

        console.error(err)

        submitError.value = err?.response?.message ?? 'Failed to create workflow. Please check the required fields and try again.'
    } finally {
        submitting.value = false
    }
}

</script>
