<template>
    <div class="flex flex-col gap-6 bg-white dark:bg-zinc-900 shadow-sm p-6 border border-zinc-200 dark:border-zinc-800 rounded-xl max-w-3xl">
        <div class="flex justify-between items-center">
            <div>
                <h2 class="font-semibold text-zinc-900 dark:text-zinc-100 text-lg">Workflow Steps & Personnel</h2>
                <p class="text-zinc-500 dark:text-zinc-400 text-sm">Workflow steps, selection of personnel, etc...</p>
            </div>
            <button type="button" @click="addStep" class="flex items-center gap-1 bg-zinc-100 hover:bg-zinc-200 dark:bg-zinc-800 dark:hover:bg-zinc-700 px-3 py-1.5 rounded-md font-medium text-zinc-700 dark:text-zinc-300 text-sm transition-colors">
                <i class="bi bi-plus-lg"></i> Add
            </button>
        </div>

        <form @submit.prevent="handleSubmit" class="flex flex-col gap-4">
            <div class="relative gap-4 grid grid-cols-1 sm:grid-cols-2 bg-zinc-50 dark:bg-zinc-800/40 p-4 border border-zinc-200 dark:border-zinc-700 rounded-lg" v-for="(step, index) in steps" :key="index">
                <div class="top-3 right-3 absolute flex justify-evenly gap-2">
                    <button type="button" @click="removeStep(index)" class="text-tomato-200 hover:text-tomato-500 transition-colors">
                        <i class="bi bi-toggle2-on"></i>
                    </button>
                    <button type="button" @click="moveItem(index, -1)" class="text-emerald-500 hover:text-emerald-500/50 transition-colors">
                        <i class="bi bi-arrow-up-circle-fill"></i>
                    </button>
                    <button type="button" @click="moveItem(index, 1)" class="text-olive-wood-500 hover:text-olive-wood-500/50 transition-colors">
                        <i class="bi bi-arrow-down-circle-fill"></i>
                    </button>
                </div>
                <Select v-model="step.approver_type_id" label="Type" name="approval_type_id" id="approval_type_id" :options="approvalTypeOptions" @change="(e) => e.target.value === 1 ? handleDepartmentChange(index, null) : {}" placeholder="Select" :disabled="props.mode === 'view'" />
                <Select v-if="step.approver_type_id === 2 || step.approver_type_id === 3" v-model="step.department_ids" :options="departmentOptions" label="Department" placeholder="Select a department" @change="(e) => handleDepartmentChange(index, e.target.value)" :disabled="props.mode === 'view'" :multiple="true" />
                <Select v-if="step.approver_type_id === 1 || step.approver_type_id === 3" v-model="step.approver_ids" :options="userOptionsByStep[index]" label="Approvers" placeholder="Select a user" :disabled="props.mode === 'view'" :multiple="true" />
            </div>
        </form>
    </div>
</template>

<script setup lang="js">
import { ref, computed, onMounted, watch } from 'vue'
import { useReferencesStore } from '@/stores/references/referencesStore'
import { useApprovalsStore } from '@/stores/approvals/approvalsStore'
import { useOrganizationsStore } from '@/stores/organizations/organizationsStore'
import { useUserStore } from '@/stores/users/userStore'
import Select from '@/components/inputs/Select.vue'

const referenceStore = useReferencesStore()
const approvalStore = useApprovalsStore()
const organizationStore = useOrganizationsStore()
const userStore = useUserStore()

const props = defineProps({
    fields: { type: [Array, Object], default: () => [] },
    mode: { type: String, default: 'edit' },
})

const emit = defineEmits(['update:modelValue'])

function makeStep() {
    return {
        step_order: null,
        require_all: false,
        approver_type_id: null,
        department_ids: [],
        approver_ids: [],
    }
}

const steps = ref([makeStep()])

const userOptionsByStep = ref([[]])

function addStep() {
    steps.value.push(makeStep())
    userOptionsByStep.value.push([])
}

function moveItem(index, direction) {
    const target = index + direction
    if (target < 0 || target >= steps.value.length) return

    const stepsCopy = [...steps.value]
    ;[stepsCopy[index], stepsCopy[target]] = [stepsCopy[target], stepsCopy[index]]
    steps.value = stepsCopy

    const usersCopy = [...userOptionsByStep.value]
    ;[usersCopy[index], usersCopy[target]] = [usersCopy[target], usersCopy[index]]
    userOptionsByStep.value = usersCopy
}

function removeStep(index) {
    steps.value.splice(index, 1)
    userOptionsByStep.value.splice(index, 1)
}

const departmentOptions = computed(() => organizationStore.departments?.map(t => ({ label: t.name, value: t.id })) || [])
const approvalTypeOptions = computed(() => approvalStore.approvalTypes?.map(t => ({ label: t.label || t.code || t.name, value: t.id })) || [])

function seedFromFields(val) {
    if (Array.isArray(val) && val.length) {
        steps.value = val.map(s => ({
            step_order: s.step_order ?? null,
            require_all: s.require_all ?? false,
            approver_type_id: s.approver_type_id ?? null,
            department_ids: s.department_ids ?? [],
            approver_ids: s.approver_ids ?? [],
        }))
        userOptionsByStep.value = steps.value.map(() => [])
    }
}

seedFromFields(props.fields)

watch(steps, (val) => {
    emit('update:modelValue', val.map((s, i) => ({ ...s, step_order: i + 1 })))
}, { deep: true })



async function handleDepartmentChange(index, departmentIds) {
    const ids = departmentIds ?? []


    await organizationStore.fetchSectors(ids || null)
    await organizationStore.fetchTeams(ids || null)
    await userStore.fetchUserByDepartment(ids || null)
    userOptionsByStep.value[index] = userStore.users?.map(t => ({ label: t.name, value: t.id })) || []
}

onMounted(async () => {
    await organizationStore.fetchDepartments()
    await approvalStore.fetchApprovalTypes()
})
</script>
