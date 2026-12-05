import api from '@/services/apiService'

const organizationsService = {
  async fetchDepartments(params) {
    const response = await api.get('/organizations/departments', { params })
    return response.data
  },
  async fetchSectors(params) {
    const response = await api.get('/organizations/sectors', { params })
    return response.data
  },
  async fetchTeams(params) {
    const response = await api.get('/organizations/teams', { params })
    return response.data
  },
  async fetchDivisions(params) {
    const response = await api.get('/organizations/divisions', { params })
    return response.data
  }
}

export default organizationsService;
