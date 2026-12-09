CREATE OR REPLACE FUNCTION seed_organization_units(p_tenant_id BIGINT DEFAULT NULL)
RETURNS VOID
LANGUAGE plpgsql
VOLATILE
AS $$
DECLARE
    -- Department IDs (owner_type_id = 8)
    v_dept_it   BIGINT;
    v_dept_ops  BIGINT;
    v_dept_fin  BIGINT;
    v_dept_comm BIGINT;
    v_dept_hr   BIGINT;

    -- Division IDs (owner_type_id = 10)
    v_div_it_eng    BIGINT;
    v_div_it_supp   BIGINT;
    v_div_ops_prod  BIGINT;
    v_div_ops_log   BIGINT;
    v_div_fin_ctrl  BIGINT;
    v_div_comm_sale BIGINT;
    v_div_hr_ops    BIGINT;

    -- Sector IDs (owner_type_id = 9)
    v_sec_qa          BIGINT;
    v_sec_cust_supp   BIGINT;
    v_sec_packaging   BIGINT;
    v_sec_fulfillment BIGINT;
    v_sec_ap_ar       BIGINT;
    v_sec_b2b         BIGINT;
    v_sec_payroll     BIGINT;
BEGIN
    -- Prevent duplicate seeding for the same scope (handles NULL safely)
    IF EXISTS (
        SELECT 1
        FROM organization_units
        WHERE tenant_id IS NOT DISTINCT FROM p_tenant_id
    ) THEN
        RAISE NOTICE 'Organization units already exist for tenant_id: %', COALESCE(p_tenant_id::TEXT, 'GLOBAL (NULL)');
        RETURN;
    END IF;

    -- ==========================================
    -- LEVEL 1: DEPARTMENTS (owner_type_id = 8)
    -- ==========================================
    INSERT INTO organization_units ("uuid", "name", "description", "parent_id", "tenant_id", "owner_type_id", "created_by")
    VALUES (uuidv7(), 'IT & Technology', 'Information technology, software engineering, and technical support', NULL, p_tenant_id, 8, 1)
    RETURNING id INTO v_dept_it;

    INSERT INTO organization_units ("uuid", "name", "description", "parent_id", "tenant_id", "owner_type_id", "created_by")
    VALUES (uuidv7(), 'Operations & Supply Chain', 'Production, warehousing, packaging, and logistics', NULL, p_tenant_id, 8, 1)
    RETURNING id INTO v_dept_ops;

    INSERT INTO organization_units ("uuid", "name", "description", "parent_id", "tenant_id", "owner_type_id", "created_by")
    VALUES (uuidv7(), 'Finance & Accounting', 'Financial planning, accounting, and fiscal compliance', NULL, p_tenant_id, 8, 1)
    RETURNING id INTO v_dept_fin;

    INSERT INTO organization_units ("uuid", "name", "description", "parent_id", "tenant_id", "owner_type_id", "created_by")
    VALUES (uuidv7(), 'Commercial & Sales', 'Sales, marketing, and account management', NULL, p_tenant_id, 8, 1)
    RETURNING id INTO v_dept_comm;

    INSERT INTO organization_units ("uuid", "name", "description", "parent_id", "tenant_id", "owner_type_id", "created_by")
    VALUES (uuidv7(), 'Human Resources', 'People operations, payroll, and talent management', NULL, p_tenant_id, 8, 1)
    RETURNING id INTO v_dept_hr;

    -- ==========================================
    -- LEVEL 2: DIVISIONS (owner_type_id = 10)
    -- ==========================================
    INSERT INTO organization_units ("uuid", "name", "description", "parent_id", "tenant_id", "owner_type_id", "created_by")
    VALUES (uuidv7(), 'Software & Quality Engineering', 'Application development and quality assurance', v_dept_it, p_tenant_id, 10, 1)
    RETURNING id INTO v_div_it_eng;

    INSERT INTO organization_units ("uuid", "name", "description", "parent_id", "tenant_id", "owner_type_id", "created_by")
    VALUES (uuidv7(), 'Customer & Infrastructure Support', 'Technical support and ERP administration', v_dept_it, p_tenant_id, 10, 1)
    RETURNING id INTO v_div_it_supp;

    INSERT INTO organization_units ("uuid", "name", "description", "parent_id", "tenant_id", "owner_type_id", "created_by")
    VALUES (uuidv7(), 'Manufacturing & Packaging', 'Production lines and product packaging', v_dept_ops, p_tenant_id, 10, 1)
    RETURNING id INTO v_div_ops_prod;

    INSERT INTO organization_units ("uuid", "name", "description", "parent_id", "tenant_id", "owner_type_id", "created_by")
    VALUES (uuidv7(), 'Warehouse & Distribution', 'Inventory control, fulfillment, and shipping', v_dept_ops, p_tenant_id, 10, 1)
    RETURNING id INTO v_div_ops_log;

    INSERT INTO organization_units ("uuid", "name", "description", "parent_id", "tenant_id", "owner_type_id", "created_by")
    VALUES (uuidv7(), 'Accounting & Controllership', 'General ledger, AP/AR, and tax compliance', v_dept_fin, p_tenant_id, 10, 1)
    RETURNING id INTO v_div_fin_ctrl;

    INSERT INTO organization_units ("uuid", "name", "description", "parent_id", "tenant_id", "owner_type_id", "created_by")
    VALUES (uuidv7(), 'Revenue & Client Relations', 'B2B/B2C sales and customer success', v_dept_comm, p_tenant_id, 10, 1)
    RETURNING id INTO v_div_comm_sale;

    INSERT INTO organization_units ("uuid", "name", "description", "parent_id", "tenant_id", "owner_type_id", "created_by")
    VALUES (uuidv7(), 'People Operations', 'Recruiting, onboarding, and payroll administration', v_dept_hr, p_tenant_id, 10, 1)
    RETURNING id INTO v_div_hr_ops;

    -- ==========================================
    -- LEVEL 3: SECTORS (owner_type_id = 9)
    -- ==========================================
    INSERT INTO organization_units ("uuid", "name", "description", "parent_id", "tenant_id", "owner_type_id", "created_by")
    VALUES (uuidv7(), 'Quality Assurance (QA)', 'Automated and manual software testing', v_div_it_eng, p_tenant_id, 9, 1)
    RETURNING id INTO v_sec_qa;

    INSERT INTO organization_units ("uuid", "name", "description", "parent_id", "tenant_id", "owner_type_id", "created_by")
    VALUES (uuidv7(), 'Customer Support', 'End-user troubleshooting and ticket resolution', v_div_it_supp, p_tenant_id, 9, 1)
    RETURNING id INTO v_sec_cust_supp;

    INSERT INTO organization_units ("uuid", "name", "description", "parent_id", "tenant_id", "owner_type_id", "created_by")
    VALUES (uuidv7(), 'Packaging', 'Primary and secondary product packaging', v_div_ops_prod, p_tenant_id, 9, 1)
    RETURNING id INTO v_sec_packaging;

    INSERT INTO organization_units ("uuid", "name", "description", "parent_id", "tenant_id", "owner_type_id", "created_by")
    VALUES (uuidv7(), 'Order Fulfillment & Dispatch', 'Picking, packing, and carrier handoff', v_div_ops_log, p_tenant_id, 9, 1)
    RETURNING id INTO v_sec_fulfillment;

    INSERT INTO organization_units ("uuid", "name", "description", "parent_id", "tenant_id", "owner_type_id", "created_by")
    VALUES (uuidv7(), 'Accounts Payable & Receivable', 'Vendor invoicing and customer collections', v_div_fin_ctrl, p_tenant_id, 9, 1)
    RETURNING id INTO v_sec_ap_ar;

    INSERT INTO organization_units ("uuid", "name", "description", "parent_id", "tenant_id", "owner_type_id", "created_by")
    VALUES (uuidv7(), 'B2B Sales', 'Enterprise and wholesale account sales', v_div_comm_sale, p_tenant_id, 9, 1)
    RETURNING id INTO v_sec_b2b;

    INSERT INTO organization_units ("uuid", "name", "description", "parent_id", "tenant_id", "owner_type_id", "created_by")
    VALUES (uuidv7(), 'Payroll & Benefits', 'Salary processing and employee benefits', v_div_hr_ops, p_tenant_id, 9, 1)
    RETURNING id INTO v_sec_payroll;

    -- ==========================================
    -- LEVEL 4: TEAMS (owner_type_id = 11)
    -- ==========================================
    INSERT INTO organization_units ("uuid", "name", "description", "parent_id", "tenant_id", "owner_type_id", "created_by")
    VALUES
        (uuidv7(), 'Automated Testing Team', 'CI/CD regression and integration testing', v_sec_qa, p_tenant_id, 11, 1),
        (uuidv7(), 'Tier 1 Helpdesk Team', 'First-line customer support inquiries', v_sec_cust_supp, p_tenant_id, 11, 1),
        (uuidv7(), 'Tier 2 Escalation Team', 'Technical bug triage and advanced support', v_sec_cust_supp, p_tenant_id, 11, 1),
        (uuidv7(), 'Packaging Line A Team', 'High-speed automated packaging line', v_sec_packaging, p_tenant_id, 11, 1),
        (uuidv7(), 'Labeling & Inspection Team', 'Final barcode labeling and packaging QC', v_sec_packaging, p_tenant_id, 11, 1),
        (uuidv7(), 'Picking & Packing Team', 'Warehouse order assembly', v_sec_fulfillment, p_tenant_id, 11, 1),
        (uuidv7(), 'Accounts Payable Team', 'Supplier bill processing and payments', v_sec_ap_ar, p_tenant_id, 11, 1),
        (uuidv7(), 'Enterprise Account Team', 'Key B2B client acquisition and retention', v_sec_b2b, p_tenant_id, 11, 1),
        (uuidv7(), 'Payroll Processing Team', 'Monthly payroll and tax withholding', v_sec_payroll, p_tenant_id, 11, 1);


    -- ========================================
    -- Add the default admin user to all IT department
    -- ========================================
    INSERT INTO organization_unit_members ("uuid", active, is_head, user_id, organization_unit_id) VALUES(uuidv7(), 1, 1, 1, 1);

END;
$$;

SELECT *  FROM seed_organization_units(NULL);
