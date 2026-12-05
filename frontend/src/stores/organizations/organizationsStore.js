/**
 * @author Vinicius Goncalves Cordeiro <vinicordeirogo@gmail.com>
 * @version 1.0.0
 * @date 2026/08/29
 * @copyright Copyright (c) 2026 - Vinicius Goncalves Cordeiro <vinicordeirogo@gmail.com>
 */

import { defineStore } from "pinia";
import organizationsService from "@/services/organizations/organizationsService";

export const useOrganizationsStore = defineStore("organizations", {
  state: () => ({
    loading: false,
    loadingMessage: "Loading...",
    error: null,
    message: null,
    departments: [],
    sectors: [],
    teams: [],
    divisions: [],
    organizations: [],
  }),
  actions: {
    async fetchDepartments() {
      this.loading = true;
      try {
        const response = await organizationsService.fetchDepartments();
        this.departments = response.data.list;
      } catch (error) {
        this.error = error;
      } finally {
        this.loading = false;
      }
    },
    async fetchSectors(departmentIds = []) {
      this.loading = true;
      try {
        const response = await organizationsService.fetchSectors({ department_ids: departmentIds });
        this.sectors = response.data.list;
      } catch (error) {
        this.error = error;
      } finally {
        this.loading = false;
      }
    },
    async fetchTeams(departmentIds = [], sectorIds = []) {
      this.loading = true;
      try {
        const response = await organizationsService.fetchTeams({ department_ids: departmentIds, sector_ids: sectorIds });
        this.teams = response.data.list;
      } catch (error) {
        this.error = error;
      } finally {
        this.loading = false;
      }
    },
    async fetchDivisions(departmentIds = [], sectorIds = [], teamIds = []) {
      this.loading = true;
      try {
        const response = await organizationsService.fetchDivisions({ department_ids: departmentIds, sector_ids: sectorIds, team_ids: teamIds });
        this.divisions = response.data.list;
      } catch (error) {
        this.error = error;
      } finally {
        this.loading = false;
      }
    }
  },
});
