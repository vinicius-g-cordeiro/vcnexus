CREATE TABLE product_variants (
    id bigint GENERATED ALWAYS AS IDENTITY PRIMARY KEY ,
    uuid uuid NOT NULL DEFAULT uuidv7(),
    active smallint NOT NULL DEFAULT 1,
    product_id bigint NOT NULL,
    currency_code char(3) NOT NULL,
    cost_price numeric(19, 2),
    sale_price numeric(19, 2),
    weight numeric(19, 2),
    sku varchar(255) NOT NULL,
    barcode varchar(255) NOT NULL,
    created_by bigint,
    updated_by bigint,
    deleted_by bigint,
    deleted_reason varchar(500),
    tenant_id bigint
);
COMMENT ON COLUMN "product_variants"."uuid" IS 'V7 UUID';