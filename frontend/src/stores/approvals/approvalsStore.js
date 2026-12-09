/**
 * @author Vinicius Goncalves Cordeiro <vinicordeirogo@gmail.com>
 * @version 1.0.0
 * @date 2026/08/29
 * @copyright Copyright (c) 2026 - Vinicius Goncalves Cordeiro <vinicordeirogo@gmail.com>
 */

import { defineStore } from "pinia";
import approvalsService from "@/services/approvals/approvalsService";

export const useApprovalsStore = defineStore("approvals", {
  state: () => ({
    loading: false,
    loadingMessage: "Loading...",
    error: null,
    message: null,
    approvals: [],
    references: [],
    approvalWorkflows: [],
    approvalTypes: [],
    approvalWorkflowOptions: [],
    pendingApprovals: [],
  }),
  actions: {
    async fetchAllApprovals(params) {
      this.loading = true
      this.error = null
      try{
        const response = await approvalsService.fetchAllApprovals(params);
        this.approvals = response.data.list;
        return true;
      }catch(error){
        this.error = error.message;
      } finally {
        this.loading = false;
      }
    },
    async createApprovalRequest(form)
    {
      this.loading = true
      this.error = null
      try{
        const response = await approvalsService.createApproval(form);
        this.approvals = response.data;
        return true;
      }catch(error){
        this.error = error.message;
      } finally {
        this.loading = false;
      }
    },
    async fetchOwnerApprovals(owner_type, owner_uuid){
      this.loading = true
      this.error =null
      try{
        const response = await approvalsService.fetchOwnerApprovals(owner_type, owner_uuid)
        this.approvals = response.data.list
        return true
      }catch(error){
        this.error = error.message;
      } finally {
        this.loading = false;
      }
    },
    async fetchApprovalTypeReferences(){
      this.loading = true
      this.error =null
      try{
        const response = await approvalsService.fetchApprovalTypeReferences()
        this.references = response.data.list
        return true
      }catch(error){
        this.error = error.message;
      } finally {
        this.loading = false;
      }
    },
    async fetchApprovalTypes(){
      this.loading = true
      this.error =null
      try{
        const response = await approvalsService.fetchApprovalTypes()
        this.approvalTypes = response.data.list
        return true
      }catch(error){
        this.error = error.message;
      } finally {
        this.loading = false;
      }
    },
    async fetchApprovalWorkflows() {
      this.error = null
      this.loading = true
      try{
        const response = await approvalsService.fetchApprovalWorkflows()
        this.approvalWorkflows = response.data.list
        return true
      }catch(error){
        this.error = error.message
      }finally{
        this.loading = false
      }
    },
    async fetchApprovalWorkflowOptions() {
      this.error = null
      this.loading = true
      try{
        const response = await approvalsService.fetchApprovalWorkflowOptions()
        this.approvalWorkflowOptions = response.data.list
        return true
      }catch(error){
        this.error = error.message
      }finally{
        this.loading = false
      }
    },
    async createApprovalWorkflow(payload){
      this.error =null
      this.loading = true
      try{
        const response = await approvalsService.createApprovalWorkflow(payload)
        return true
      }catch(error){
        this.error = error.message
      }finally{
        this.loading = false
      }
    },
    async fetchApprovalPendingCounts() {
      this.error =null
      this.loading = true
      try{
        const response = await approvalsService.fetchApprovalPendingCounts()
        this.pendingApprovals = response.data
        return true
      }catch(error){
        this.error = error.message
      }finally{
        this.loading = false
      }
    },
    async deactivate(workflow){
      this.loading = true
      this.error = null
      try{
        const response = await approvalsService.deactivate(workflow)
        return response.data.deactivated
      }catch(error){
        this.error = error.message;
      } finally {
        this.loading = false;
      }
    },
    async activate(workflow){
      this.loading = true
      this.error = null
      try{
        const response = await approvalsService.activate(workflow)
        return response.data.activated
      }catch(error){
        this.error = error.message;
      } finally {
        this.loading = false;
      }
    }
  },
});
