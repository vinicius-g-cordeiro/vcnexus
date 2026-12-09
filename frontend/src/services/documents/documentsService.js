import api from '@/services/apiService'

const documentsService = {
    async fetchAllDocuments(params){
        const response = await api.query(`/documents/`, params)
        return response.data
    },
    async createDocument(form){
      const response = await api.post('/documents/', form)
      return response.data
    },
    async deactivate(document){
      const response = await api.delete(`/documents/${document}`, document)
      return response.data
    },
    async activate(document){
      const response = await api.patch(`/documents/${document}`, document)
      return response.data
    },
    async fetchOwnerDocuments(owner_type, owner_uuid){
      const response = await api.query(`/documents/owner/${owner_type}/${owner_uuid}/`, {owner_type: owner_type, owner_uuid: owner_uuid})
      return response.data
    }
}

export default documentsService;
