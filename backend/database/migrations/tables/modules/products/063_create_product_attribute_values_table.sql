CREATE TABLE product_attribute_values (
    id bigint GENERATED ALWAYS AS IDENTITY PRIMARY KEY ,
    uuid uuid NOT NULL DEFAULT uuidv7(),
    active smallint NOT NULL DEFAULT 1,
    attribute_id bigint NOT NULL,
    value varchar(255) NOT NULL,
    created_by bigint,
    updated_by bigint,
    deleted_by bigint,
    deleted_reason varchar(500),
    tenant_id bigint
);
COMMENT ON COLUMN "product_attribute_values"."uuid" IS 'V7 UUID';