<template>
    <div class="flex flex-col gap-6 bg-white dark:bg-zinc-900 shadow-sm p-6 border border-zinc-200 dark:border-zinc-800 rounded-xl max-w-3xl">
        <div class="flex justify-between items-center">
            <div>
                <h2 class="font-semibold text-zinc-900 dark:text-zinc-100 text-lg">User Department</h2>
                <p class="text-zinc-500 dark:text-zinc-400 text-sm">Manage user department assignments</p>
            </div>
        </div>

        <form @submit.prevent="handleSubmit" class="flex flex-col gap-4">
            <div class="gap-4 grid grid-cols-1 sm:grid-cols-2">
                <Select v-model="form.department" label="Departments" id="department_ids" placeholder="Select Department" :options="departmentOptions" multiple @change="handleDepartmentChange" />
                <Select v-model="form.sector" label="Sectors" name="sector_ids" :options="sectorOptions" placeholder="Select Sector" multiple />
                <Select v-model="form.team" label="Teams" name="team_ids" id="team_ids" :options="teamOptions" placeholder="Select Team" multiple />
            </div>
        </form>
    </div>
</template>

<script setup lang="js">
import { ref, computed, onMounted, watch, reactive } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import { useUserStore } from '@/stores/users/userStore'
import { useReferencesStore } from '@/stores/references/referencesStore'
import { useOrganizationsStore } from '@/stores/organizations/organizationsStore'
import Select from '@/components/inputs/Select.vue'

const route = useRoute()
const router = useRouter()
const userStore = useUserStore()
const referencesStore = useReferencesStore()
const organizationsStore = useOrganizationsStore()

const props = defineProps({
    departments: { type: [Array, Object], default: () => [] }, // the user's current department assignments (edit mode)
    mode: { type: String, default: 'edit' },
})

const emit = defineEmits(['update:modelValue'])

const departmentOptions = computed(() => {
    return organizationsStore.departments.map(department => ({
        value: department.id,
        label: department.name
    }))
})

const sectorOptions = computed(() => {
    return organizationsStore.sectors.map(sector => ({
        value: sector.id,
        label: sector.name
    }))
})

const teamOptions = computed(() => {
    return organizationsStore.teams.map(team => ({
        value: team.id,
        label: team.name
    }))
})
const form = reactive({
    department: [],
    sector: [],
    team: []
})

function seedFromDepartments(value){

}

watch(form, (val) => {
        emit('update:modelValue', { ...val})
    }, { deep: true })


onMounted(async() => {
    await organizationsStore.fetchDepartments()
})

const handleDepartmentChange = async (selectedDepartments) => {
    form.sector = []
    form.team = []

    if (form.department.length > 0) {
        await organizationsStore.fetchSectors([form.department])
        await organizationsStore.fetchTeams([form.department])
    }
}

</script>
