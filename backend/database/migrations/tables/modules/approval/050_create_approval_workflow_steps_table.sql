CREATE TABLE approval_workflow_steps (
    id bigint GENERATED ALWAYS AS IDENTITY PRIMARY KEY ,
    uuid uuid NOT NULL DEFAULT uuidv7(),
    active smallint NOT NULL DEFAULT 1,
    step_order smallint NOT NULL,
    workflow_id bigint NOT NULL,
    approver_type_id bigint NOT NULL,
    approver_ref varchar NOT NULL,
    requires_all smallint NOT NULL
);
COMMENT ON COLUMN "approval_workflow_steps"."uuid" IS 'V7 UUID';