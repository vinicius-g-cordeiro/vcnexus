<template>
    <div class="flex flex-col gap-6">
        <div class="gap-4 grid grid-cols-1 sm:grid-cols-2">
            <router-link v-for="card in cards" :key="card.ownerTypeCode" :to="{ name: card.routeName }"
                class="bg-white p-5 border hover:border-zinc-300 rounded-xl transition-colors">
                <div class="flex items-center gap-2 text-sm">
                    <i :class="card.icon"></i>
                    <span>{{ card.label }}</span>
                </div>
                <p class="mt-2 font-semibold text-2xl">
                    <span v-if="loading">...</span>
                    <span v-else-if="error">-</span>
                    <span v-else>{{ card.count }}</span>
                </p>
                <p class="mt-2 font-medium text-olive-wood-700 text-xs">{{ card.routeName }}</p>
            </router-link>
        </div>

        <p v-if="error" class="text-red-600 text-sm">Couldn't load pending counts. Try again.</p>

        <div class="bg-white p-5 border rounded-xl">
            <p class="mb-2 text-sm">Quick links</p>
            <div class="flex sm:flex-row flex-col sm:flex-wrap gap-y-1 sm:gap-x-6">
                <router-link v-for="link in quickLinks" :key="link.routeName" :to="{ name: link.routeName }"
                    class="flex items-center gap-2 py-2 border-b sm:border-b-0 text-sm">
                    <i :class="link.icon"></i>
                    <span>{{ link.label }}</span>
                    <span class="ml-auto sm:ml-1 text-zinc-100 text-xs">{{ link.routeName }}</span>
                </router-link>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { useApprovalsStore } from '@/stores/approvals/approvalsStore'

const loading = ref(true)
const error = ref(false)
const approvalStore = useApprovalsStore();

const cards = ref([
    { ownerTypeCode: 'documents', label: 'Documents pending approval', routeName: 'documents.index', icon: 'bi bi-file-earmark-text-fill', count: 0 },
    { ownerTypeCode: 'user_credentials', label: 'Users pending approval', routeName: 'users.index', icon: 'bi bi-person-fill', count: 0 }
])

const quickLinks = [
    { label: 'Documents', routeName: 'documents.index', icon: 'bi bi-file-earmark-text-fill' },
    { label: 'Users', routeName: 'users.index', icon: 'bi bi-person-fill' },
    { label: 'Tenants', routeName: 'tenants.index', icon: 'bi bi-buildings-fill' },
    { label: 'Approval workflows', routeName: 'approvals.workflow.view', icon: 'bi bi-diagram-3' }
]

onMounted(async () => {
    const response = await approvalStore.fetchApprovalPendingCounts()

    const data = approvalStore.pendingApprovals
    const countsByType = {}
    for (const row of data) {
        countsByType[row.owner_type_code] = parseInt(row.cnt, 10)
    }

    cards.value = cards.value.map(card => ({
        ...card,
        count: countsByType[card.ownerTypeCode] ?? 0
    }))
    loading.value = false
})
</script>
