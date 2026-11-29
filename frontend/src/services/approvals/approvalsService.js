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
    async fetchApprovalTypeReferences(form){
      const response = await api.query('/approvals/references')
      return response.data
    },
    async fetchOwnerApprovals(owner_type, owner_uuid){
      const response = await api.query(`/approvals/owner/${owner_type}/${owner_uuid}/`, {owner_type: owner_type, owner_uuid: owner_uuid})
      return response.data
    },
    async fetchApprovalWorkflows() {
      const response = await api.query('/approvals/workflows/')
      return response.data
    }
}

export default approvalsService;
