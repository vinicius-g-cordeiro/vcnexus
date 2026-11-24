
ALTER TABLE "approval_decisions" ADD CONSTRAINT "fk_approval_decisions_users"  FOREIGN KEY ("approver_id") REFERENCES "user_credentials" ("id") ON DELETE CASCADE DEFERRABLE INITIALLY DEFERRED ;