
ALTER TABLE "approval_requests" ADD CONSTRAINT "fk_approval_requests_ownable_types"  FOREIGN KEY ("owner_type_id") REFERENCES "ownable_types" ("id") ON DELETE CASCADE DEFERRABLE INITIALLY DEFERRED ;
ALTER TABLE "approval_requests" ADD CONSTRAINT "fk_approval_requests_workflows"  FOREIGN KEY ("workflow_id") REFERENCES "approval_workflows" ("id") ON DELETE CASCADE DEFERRABLE INITIALLY DEFERRED ;
ALTER TABLE "approval_requests" ADD CONSTRAINT "fk_approval_requests_users"  FOREIGN KEY ("requested_by") REFERENCES "user_credentials" ("id") ON DELETE CASCADE DEFERRABLE INITIALLY DEFERRED ;
ALTER TABLE "approval_requests" ADD CONSTRAINT "fk_approval_requests_tenants"  FOREIGN KEY ("tenant_id") REFERENCES "tenants" ("id") ON DELETE CASCADE DEFERRABLE INITIALLY DEFERRED ;
ALTER TABLE "approval_requests" ADD CONSTRAINT "fk_approval_requests_approval_status"  FOREIGN KEY ("status_id") REFERENCES "approval_statuses" ("id") ON DELETE CASCADE DEFERRABLE INITIALLY DEFERRED ;