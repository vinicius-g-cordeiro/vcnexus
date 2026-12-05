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
                <Select v-model="form.department" :options="departmentOptions" label="Department" placeholder="Select a department" :disabled="props.mode === 'view'" :multiple="true" />
                <Select v-model="form.personnel" :options="userOptions" label="Personnel for Approval" placeholder="Select a user" :disabled="props.mode === 'view'" :multiple="true" />


            </div>
        </form>
    </div>
</template>

<script setup lang="js">
import { ref, computed, onMounted, reactive, watch } from 'vue'
import { useReferencesStore } from '@/stores/references/referencesStore'
import { useApprovalsStore } from '@/stores/approvals/approvalsStore'
import Select from '@/components/inputs/Select.vue'
import Input from '@/components/inputs/Input.vue'


const props = defineProps({
    fields: { type: [Array,Object], default: () => [] },
    mode: { type: String, default: 'edit' },

})

const userOptions = computed(() => [{
    label: 'User 1',
    value: 1
}, {
    label: 'User 2',
    value: 2
}, {
    label: 'User 3',
    value: 3
}])

const departmentOptions = computed(() => [{
    label: 'Department 1',
    value: 1
}, {
    label: 'Department 2',
    value: 2
}, {
    label: 'Department 3',
    value: 3
}])

const emit = defineEmits(['update:modelValue'])

const form = reactive({
    personnel: [],
    department: []
})



</script>
