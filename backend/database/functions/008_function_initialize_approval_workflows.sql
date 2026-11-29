CREATE OR REPLACE FUNCTION initialize_approval_workflows() RETURNS TABLE (v_id BIGINT) LANGUAGE plpgsql AS $$ BEGIN

INSERT INTO approval_workflows
("uuid", active, "name", workflow_type_id, owner_type_id, created_by, updated_by, tenant_id)
VALUES(uuidv7(), 1, 'IT Systems', 1, 1, 1, null, null);

INSERT INTO approval_workflows
("uuid", active, "name", workflow_type_id, owner_type_id, created_by, updated_by, tenant_id)
VALUES(uuidv7(), 1, 'Health', 1, 1, 1, null, null);

INSERT INTO approval_workflows
("uuid", active, "name", workflow_type_id, owner_type_id, created_by, updated_by, tenant_id)
VALUES(uuidv7(), 1, 'Administration', 1, 1, 1, null, null);

INSERT INTO approval_workflows
("uuid", active, "name", workflow_type_id, owner_type_id, created_by, updated_by, tenant_id)
VALUES(uuidv7(), 1, 'Logistics', 1, 1, 1, null, null);

INSERT INTO approval_workflows
("uuid", active, "name", workflow_type_id, owner_type_id, created_by, updated_by, tenant_id)
VALUES(uuidv7(), 1, 'HR', 1, 1, 1, null, null);

INSERT INTO approval_workflows
("uuid", active, "name", workflow_type_id, owner_type_id, created_by, updated_by, tenant_id)
VALUES(uuidv7(), 1, 'Management', 1, 1, 1, null, null);

END;
$$;

SELECT * FROM initialize_approval_workflows(); -- this is what actually initialize the system whenever this is called by the vcnexus tool
