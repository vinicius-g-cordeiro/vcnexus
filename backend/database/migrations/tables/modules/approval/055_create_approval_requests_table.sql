CREATE TABLE approval_requests (
    id bigint GENERATED ALWAYS AS IDENTITY PRIMARY KEY ,
    uuid uuid NOT NULL DEFAULT uuidv7(),
    active smallint NOT NULL DEFAULT 1,
    workflow_id bigint NOT NULL,
    owner_type_id bigint NOT NULL,
    owner_id bigint NOT NULL,
    owner_uuid uuid,
    requested_by bigint NOT NULL,
    current_step smallint DEFAULT 1,
    status_id bigint NOT NULL DEFAULT 1,
    resolved_at timestamp,
    created_at timestamp DEFAULT CURRENT_TIMESTAMP,
    updated_at timestamp,
    deleted_at timestamp,
    created_by bigint,
    updated_by bigint,
    tenant_id bigint
);
COMMENT ON COLUMN "approval_requests"."uuid" IS 'V7 UUID';