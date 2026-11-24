CREATE TABLE approval_workflows (
    id bigint GENERATED ALWAYS AS IDENTITY PRIMARY KEY ,
    uuid uuid NOT NULL DEFAULT uuidv7(),
    active smallint NOT NULL DEFAULT 1,
    name varchar(150) NOT NULL,
    workflow_type_id bigint NOT NULL,
    owner_type_id bigint NOT NULL,
    created_by bigint,
    updated_by bigint,
    tenant_id bigint
);
COMMENT ON COLUMN "approval_workflows"."uuid" IS 'V7 UUID';