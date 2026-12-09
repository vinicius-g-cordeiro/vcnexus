import api from '@/services/apiService'

const approvalsService = {
    async fetchAllApprovals(params){
        const response = await api.query(`/approvals/`, params)
        return response.data
    },
    async createApproval(form){
      const response = await api.post('/approvals/', form)
      return response.data
    },
    async fetchApprovalTypeReferences(){
      const response = await api.query('/approvals/references')
      return response.data
    },
    async fetchApprovalTypes(){
      const response = await api.query('/approvals/approval-types')
      return response.data
    },
    async fetchOwnerApprovals(owner_type, owner_uuid){
      const response = await api.query(`/approvals/owner/${owner_type}/${owner_uuid}/`, {owner_type: owner_type, owner_uuid: owner_uuid})
      return response.data
    },
    async fetchApprovalWorkflows() {
      const response = await api.query('/approvals/workflows/')
      return response.data
    },
    async fetchApprovalWorkflowOptions() {
      const response = await api.query('/approvals/workflows/options')
      return response.data
    },
    async fetchApprovalPendingCounts() {
      const response = await api.get('/approvals/pending-counts')
      return response.data
    },
    async createApprovalWorkflow(payload){
      const response = await api.post('/approvals/workflows/', payload)
      return response.data
    },
    async deactivate(workflow){
      const response = await api.delete(`/approvals/workflows/${workflow}`, workflow)
      return response.data
    },
    async activate(workflow){
      const response = await api.patch(`/approvals/workflows/${workflow}`, workflow)
      return response.data
    },
}

export default approvalsService;
