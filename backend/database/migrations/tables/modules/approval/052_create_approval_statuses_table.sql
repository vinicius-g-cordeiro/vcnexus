CREATE TABLE approval_statuses (
    id bigint GENERATED ALWAYS AS IDENTITY PRIMARY KEY ,
    uuid uuid NOT NULL DEFAULT uuidv7(),
    active smallint NOT NULL DEFAULT 1,
    code varchar(100) NOT NULL,
    label varchar(100) NOT NULL,
    description varchar(100) NOT NULL
);
COMMENT ON COLUMN "approval_statuses"."code" IS 'eg: pending, approved, rejected, cancelled';
COMMENT ON COLUMN "approval_statuses"."uuid" IS 'V7 UUID';