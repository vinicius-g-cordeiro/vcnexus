CREATE TABLE organization_unit_members (
    id bigint GENERATED ALWAYS AS IDENTITY PRIMARY KEY ,
    uuid uuid NOT NULL DEFAULT uuidv7(),
    active smallint NOT NULL DEFAULT 1,
    is_head smallint,
    user_id bigint NOT NULL,
    organization_unit_id bigint NOT NULL
);
COMMENT ON COLUMN "organization_unit_members"."is_head" IS 'Marks as the head of the unit, for example: the manager of the team or division.';
COMMENT ON COLUMN "organization_unit_members"."uuid" IS 'V7 UUID';