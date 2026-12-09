/**
 * @author Vinicius Goncalves Cordeiro <vinicordeirogo@gmail.com>
 * @version 1.0.0
 * @date 2026/08/29
 * @copyright Copyright (c) 2026 - Vinicius Goncalves Cordeiro <vinicordeirogo@gmail.com>
 */

import { defineStore } from "pinia";
import documentsService from "@/services/documents/documentsService";

export const useDocumentsStore = defineStore("documents", {
  state: () => ({
    loading: false,
    loadingMessage: "Loading...",
    error: null,
    message: null,
    documents: [],
    document: null
  }),
  actions: {
    async fetchAllDocuments(params) {
      this.loading = true
      this.error = null
      try{
        const response = await documentsService.fetchAllDocuments(params);
        this.documents = response.data.list;
        return true;
      }catch(error){
        this.error = error.message;
      } finally {
        this.loading = false;
      }
    },
    async createDocument(form)
    {
      this.loading = true
      this.error = null
      try{
        const response = await documentsService.createDocument(form);
        this.documents = response?.data;
        return true;
      }catch(error){
        this.error = error?.message;
      } finally {
        this.loading = false;
      }
    },
    async fetchOwnerDocuments(owner_type, owner_uuid){
      this.loading = true
      this.error =null
      try{
        const response = await documentsService.fetchOwnerDocuments(owner_type, owner_uuid)
        this.documents = response.data.list
        return true
      }catch(error){
        this.error = error.message;
      } finally {
        this.loading = false;
      }
    },
    async deactivate(document){
      this.loading = true
      this.error = null
      try{
        const response = await documentsService.deactivate(document)
        return response.data.deactivated
      }catch(error){
        this.error = error.message;
      } finally {
        this.loading = false;
      }
    },
    async activate(document){
      this.loading = true
      this.error = null
      try{
        const response = await documentsService.activate(document)
        return response.data.activated
      }catch(error){
        this.error = error.message;
      } finally {
        this.loading = false;
      }
    }
  },
});
