CREATE OR REPLACE FUNCTION initialize_approval_workflows() RETURNS TABLE (v_id BIGINT) LANGUAGE plpgsql AS $$ BEGIN


INSERT INTO approval_workflows
("uuid", active, "name", owner_type_id, created_by, updated_by, tenant_id, description)
VALUES(uuidv7(), 1, 'Document Approval', 1, 1, null, null, 'Document Approval workflow description')
RETURNING id INTO v_id;

INSERT INTO approval_workflow_steps ("uuid", active, step_order, workflow_id, approver_type_id, approver_ref, requires_all)
VALUES(uuidv7(), 1, 1, v_id, (select at.id from approval_types at where at.code = 'user'), 1, 0);

INSERT INTO approval_workflows
("uuid", active, "name", owner_type_id, created_by, updated_by, tenant_id, description)
VALUES(uuidv7(), 1, 'Code Review', 1, 1, null, null, 'Code Review workflow description')
RETURNING id INTO v_id;

INSERT INTO approval_workflow_steps ("uuid", active, step_order, workflow_id, approver_type_id, approver_ref, requires_all)
VALUES(uuidv7(), 1, 1, v_id, (select at.id from approval_types at where at.code = 'user'), 1, 0);

INSERT INTO approval_workflows
("uuid", active, "name", owner_type_id, created_by, updated_by, tenant_id, description)
VALUES(uuidv7(), 1, 'Medical Document Approval', 1, 1, null, null, 'Medical Document Approval workflow description')
RETURNING id INTO v_id;

INSERT INTO approval_workflow_steps ("uuid", active, step_order, workflow_id, approver_type_id, approver_ref, requires_all)
VALUES(uuidv7(), 1, 1, v_id, (select at.id from approval_types at where at.code = 'user'), 1, 0);

INSERT INTO approval_workflows
("uuid", active, "name", owner_type_id, created_by, updated_by, tenant_id, description)
VALUES(uuidv7(), 1, 'IT Systems Authorization', 1, 1, null, null, 'IT Systems Authorization workflow description')
RETURNING id INTO v_id;

INSERT INTO approval_workflow_steps ("uuid", active, step_order, workflow_id, approver_type_id, approver_ref, requires_all)
VALUES(uuidv7(), 1, 1, v_id, (select at.id from approval_types at where at.code = 'user'), 1, 0);

INSERT INTO approval_workflows
("uuid", active, "name", owner_type_id, created_by, updated_by, tenant_id, description)
VALUES(uuidv7(), 1, 'Entrance Clearence', 1, 1, null, null, 'Entrance Clearence workflow description')
RETURNING id INTO v_id;


INSERT INTO approval_workflow_steps ("uuid", active, step_order, workflow_id, approver_type_id, approver_ref, requires_all)
VALUES(uuidv7(), 1, 1, v_id, (select at.id from approval_types at where at.code = 'user'), 1, 0);

INSERT INTO approval_workflows
("uuid", active, "name", owner_type_id, created_by, updated_by, tenant_id, description)
VALUES(uuidv7(), 1, 'Payment Approval', 1, 1, null, null, 'Payment Approval workflow description')
RETURNING id INTO v_id;


INSERT INTO approval_workflow_steps ("uuid", active, step_order, workflow_id, approver_type_id, approver_ref, requires_all)
VALUES(uuidv7(), 1, 1, v_id, (select at.id from approval_types at where at.code = 'user'), 1, 0);

END;
$$;

SELECT * FROM initialize_approval_workflows(); -- this is what actually initialize the system whenever this is called by the vcnexus tool
