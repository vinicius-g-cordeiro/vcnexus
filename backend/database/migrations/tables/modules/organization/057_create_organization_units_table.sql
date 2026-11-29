CREATE TABLE organization_units (
    id bigint GENERATED ALWAYS AS IDENTITY PRIMARY KEY ,
    uuid uuid NOT NULL DEFAULT uuidv7(),
    active smallint NOT NULL DEFAULT 1,
    name varchar(100) NOT NULL,
    description varchar(100) NOT NULL,
    owner_type_id bigint,
    parent_id bigint,
    created_at timestamp DEFAULT CURRENT_TIMESTAMP,
    updated_at timestamp,
    deleted_at timestamp,
    created_by bigint,
    updated_by bigint,
    deleted_by bigint,
    deleted_reason varchar(500),
    tenant_id bigint NOT NULL DEFAULT 1
);
COMMENT ON COLUMN "organization_units"."uuid" IS 'V7 UUID';