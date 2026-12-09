/**
 * @author Vinicius Goncalves Cordeiro <vinicordeirogo@gmail.com>
 * @version 1.0.0
 * @date 2026/08/29
 * @copyright Copyright (c) 2026 - Vinicius Goncalves Cordeiro <vinicordeirogo@gmail.com>
 */

import { defineStore } from "pinia";
import userService from "@/services/users/userService";

export const useUserStore = defineStore("users", {
  state: () => ({
    users: null,
    profile: null,
    credentials: null,
    addresses: null,
    contacts: null,
    consents: null,
    sensitive: null,
    loading: false,
    error: null,
    permissions: null,
    user: null
  }),

  actions: {
    async fetchUserById(id){
      this.loading = true;
      this.error = null;
      try {
        const response = await userService.fetchUserById(id);
        this.user = response.data;
        return true;
      } catch (e) {
        this.error = e.message;
      } finally {
        this.loading = false;
      }
    },
    async fetchProfile(uuid) {
      this.loading = true;
      this.error = null;
      try {
        const response = await userService.fetchProfile(uuid);
        this.profile = response.data;
        return true;
      } catch (e) {
        this.error = e.message;
      } finally {
        this.loading = false;
      }
    },
    async fetchCredentials(uuid) {
      this.loading = true;
      this.error = null;
      try {
        const response = await userService.fetchCredentials(uuid);
        this.credentials = response.data;
        return true;
      } catch (e) {
        this.error = e.message;
      } finally {
        this.loading = false;
      }
    },
    async fetchAddresses(uuid) {
      this.loading = true;
      this.error = null;
      try {
        const response = await userService.fetchAddresses(uuid);
        this.addresses = response.data;
        return true;
      } catch (e) {
        this.error = e.message;
      } finally {
        this.loading = false;
      }
    },

    async fetchContacts(uuid) {
      this.loading = true;
      this.error = null;
      try {
        const response = await userService.fetchContacts(uuid);
        this.contacts = response.data;
        return true;
      } catch (e) {
        this.error = e.message;
      } finally {
        this.loading = false;
      }
    },
    async fetchPermissions(uuid) {
      this.loading = true;
      this.error = null;
      try {
        const response = await userService.fetchPermissions(uuid);
        this.permissions = response.data;
        return true;
      } catch (e) {
        this.error = e.message;
      } finally {
        this.loading = false;
      }
    },

    async fetchConsents(uuid) {
      this.loading = true;
      this.error = null;
      try {
        const response = await userService.fetchConsents(uuid);
        this.consents = response.data;
        return true;
      } catch (e) {
        this.error = e.message;
      } finally {
        this.loading = false;
      }
    },

    async fetchSensitive(uuid) {
      this.loading = true;
      this.error = null;
      try {
        const response = await userService.fetchSensitive(uuid);
        this.sensitive = response.data;
        return true;
      } catch (e) {
        this.error = e.message;
      } finally {
        this.loading = false;
      }
    },

    async fetchEducation(uuid) {
      this.loading = true;
      this.error = null;
      try {
        const response = await userService.fetchEducation(uuid);
        this.education = response.data;
        return true;
      } catch (e) {
        this.error = e.message;
      } finally {
        this.loading = false;
      }
    },

    async createUser(form) {
      this.loading = true;
      this.error = null;
      try {
        const response = await userService.createUser(form);
        return response.data;
      } catch (e) {
        this.error = e.message;
      } finally {
        this.loading = false;
      }
    },
    async deactivate(uuid){
      this.loading = true;
      this.error = null;
      try {
        const response = await userService.deactivate(uuid);
        return response.data;
      } catch (e) {
        this.error = e.message;
      } finally {
        this.loading = false;
      }
    },
    async activate(uuid){
      this.loading = true;
      this.error = null;
      try {
        const response = await userService.activate(uuid);
        return response.data;
      } catch (e) {
        this.error = e.message;
      } finally {
        this.loading = false;
      }
    },
    async block(uuid){
      this.loading = true;
      this.error = null;
      try {
        const response = await userService.block(uuid);
        return response.data;
      } catch (e) {
        this.error = e.message;
      } finally {
        this.loading = false;
      }
    },
    async unblock(uuid){
      this.loading = true;
      this.error = null;
      try {
        const response = await userService.unblock(uuid);
        return response.data;
      } catch (e) {
        this.error = e.message;
      } finally {
        this.loading = false;
      }
    },
    async fetchUserByDepartment(departments) {
      this.loading = true
      this.error = null
      try{
        this.users = null
        const response = await userService.fetchUserByDepartment(departments)
        this.users = response.data.list
        return response.data
      }catch(error){
        this.error = error.message
      }finally{
        this.loading = false
      }
    }
  }
});
