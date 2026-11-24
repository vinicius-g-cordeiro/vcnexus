CREATE TABLE approval_decisions (
    id bigint GENERATED ALWAYS AS IDENTITY PRIMARY KEY ,
    uuid uuid NOT NULL DEFAULT uuidv7(),
    active smallint NOT NULL DEFAULT 1,
    approval_request_id bigint NOT NULL,
    step_order bigint NOT NULL,
    approver_id bigint NOT NULL,
    decision_id bigint NOT NULL,
    comment varchar,
    decided_at timestamp NOT NULL DEFAULT now()
);
COMMENT ON COLUMN "approval_decisions"."uuid" IS 'V7 UUID';