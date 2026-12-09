CREATE TABLE product_attributes (
    id bigint GENERATED ALWAYS AS IDENTITY PRIMARY KEY ,
    uuid uuid NOT NULL DEFAULT uuidv7(),
    active smallint NOT NULL DEFAULT 1,
    name varchar(255) NOT NULL,
    created_by bigint,
    updated_by bigint,
    deleted_by bigint,
    deleted_reason varchar(500),
    tenant_id bigint
);
COMMENT ON COLUMN "product_attributes"."uuid" IS 'V7 UUID';