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
                <Select v-model="form.needsApproval" label="Needs Approval" id="needsApproval" placeholder="" :selected="false" :options="[{value: false, label: 'No'}, { value: true, label: 'Yes'}]" />
                <Select v-model="form.approval_workflow_id" label="Approval Workflow" name="approval_workflow_id" :options="approvalWorkflowOptions" placeholder="Select Approval Workflow" />
                <Select v-model="form.owner_type_id" label="Owner Type" name="owner_type_id" id="owner_type_id" :options="ownerTypeIdOptions" placeholder="Select" />
            </div>
        </form>
    </div>
</template>

<script setup>
import { ref, computed, onMounted, reactive, watch } from 'vue'
import { useReferencesStore } from '@/stores/references/referencesStore'
import { useApprovalsStore } from '@/stores/approvals/approvalsStore'
import Select from '@/components/inputs/Select.vue'
import Input from '@/components/inputs/Input.vue'

const props = defineProps({
    fields: { type: [Array,Object], default: () => [] },
    mode: { type: String, default: 'edit' },
    ownerTypeIdOptions: { type: [Array,Object], default: () => []},
    approvalWorkflowOptions: { type: [Array, Object], default: () =>[]},
    needsApproval: { type: Boolean, default: false }
})

const emit = defineEmits(['update:modelValue'])
const referencesStore = useReferencesStore()
const approvalsStore = useApprovalsStore()
const approvalWorkflowOptions = computed(() => approvalsStore.approvalWorkflowOptions?.map(t => ({ label: t.name, value: t.id})))

const form = reactive({
    owner_type_id: '',
    approval_workflow_id: '',
    needsApproval: props.needsApproval
})

onMounted(async () => {
    await approvalsStore.fetchApprovalWorkflowOptions()
})


function seedFromFields(val, { clearPassword } = {}) {
    form.owner_type_id = val?.owner_type_id
    form.approval_workflow_id = val?.approval_workflow_id,
    form.needsApproval = val?.needsApproval
}

seedFromFields(props.fields)

watch(form, (val) => {
    emit('update:modelValue', { ...val })
}, { deep: true })

async function handleSubmit() {
     return
}

</script>
