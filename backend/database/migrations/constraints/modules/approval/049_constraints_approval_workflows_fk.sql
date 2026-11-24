
ALTER TABLE "approval_workflows" ADD CONSTRAINT "fk_approval_workflows_tenants"  FOREIGN KEY ("tenant_id") REFERENCES "tenants" ("id") ON DELETE CASCADE DEFERRABLE INITIALLY DEFERRED ;
ALTER TABLE "approval_workflows" ADD CONSTRAINT "fk_approval_ownable_types"  FOREIGN KEY ("owner_type_id") REFERENCES "ownable_types" ("id") ON DELETE CASCADE DEFERRABLE INITIALLY DEFERRED ;