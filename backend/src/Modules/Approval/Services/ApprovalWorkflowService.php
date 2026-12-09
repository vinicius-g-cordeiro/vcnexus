<?php

/**
 * @brief
 * @author Vinicius Goncalves Cordeiro <vinicordeirogo@gmail.com> <https://github.com/vinicius-g-cordeiro>
 * @version 1.0
 * @date 2026/09/14
 * @copyright Copyright (c) 2026 - Vinicius Goncalves Cordeiro <vinicordeirogo@gmail.com> <https://github.com/vinicius-g-cordeiro>
 */

declare(strict_types=1);

namespace App\Modules\Approval\Services;

use DateTime;
use ADOConnection;
use App\Shared\Http\Request;
use App\Shared\Http\Session;
use App\Shared\Domain\BaseService;
use App\Shared\Domain\DTOs\StoreResponse;
use App\Shared\Domain\QueryObjectInterface;
use App\Modules\Approval\Models\ApprovalWorkflows;
use App\Modules\Approval\Models\ApprovalWorkflowSteps;
use App\Modules\Approval\DTOs\ApprovalWorkflowStoreRequest;
use App\Modules\Approval\Repositories\ApprovalWorkflowRepository;

final class ApprovalWorkflowService extends BaseService
{

    public function __construct(ADOConnection $db, ?string $tenant_id, ?string $user_id, private Request $request, private Session $session, private ApprovalWorkflowRepository $repository)
    {
        parent::__construct($db,$tenant_id,$user_id);
    }

    public function listWorkflowOptions() : ?array {
        $approvalWorkflows = $this->repository->listWorkflowOptions();
        return $approvalWorkflows;
    }

    public function list(?QueryObjectInterface $queryObject = null) : ?array {
        $approvalWorkflows = $this->repository->list($queryObject);
        return $approvalWorkflows;
    }

    public function store(?ApprovalWorkflowStoreRequest $context) : ?StoreResponse{

        $storeApprovalWorkflow = $this->transactional(function () use ($context) {
            $approvalContext = array_filter(
                $context->toArray(),
                fn($value, $key) => $key !== 'steps',
                ARRAY_FILTER_USE_BOTH
            );

            $nowDate = new DateTime('now');
            $nowDate->format('Y-m-dT:H:i:s');

            $storeApprovalWorkflow = $this->repository->store(ApprovalWorkflows::fromArray(['created_by' => $this->user_id, 'created_at' => $nowDate, ...$approvalContext, 'tenant_id' => $this->tenant_id]));

            $stored = array_map(function($value) use ($context, $storeApprovalWorkflow) {
                $workflow_id = $storeApprovalWorkflow->id;
                $response = array_map(function($approver_ref) use ($workflow_id, $value) {
                    $stepsStoreContext = ApprovalWorkflowSteps::fromArray(['workflow_id' => $workflow_id, 'approver_ref' => $approver_ref, 'requires_all' => $value['require_all'], ...$value]);

                    $stepsStoredResponse = $this->repository->store($stepsStoreContext, ['id' ,'uuid'], table: 'approval_workflow_steps');

                    return $stepsStoredResponse;
                }, $value['approver_ids'] ?? []);

                $response = array_map(function($approver_ref) use ($workflow_id, $value) {
                    $stepsStoreContext = ApprovalWorkflowSteps::fromArray(['workflow_id' => $workflow_id, 'approver_ref' => $approver_ref, 'requires_all' => $value['require_all'], ...$value]);

                    $stepsStoredResponse = $this->repository->store($stepsStoreContext, ['id' ,'uuid'], table: 'approval_workflow_steps');

                    return $stepsStoredResponse;
                }, $value['department_ids'] ?? []);

                return $response;
            },$context->steps);
        });

        return $storeApprovalWorkflow;
    }

    public function delete(?string $workflow_id): ?bool{
        $workflow = $this->repository->find(table_id: $workflow_id, columns: ['id', 'uuid', 'active', 'name']);

        if ($workflow === null) {
            throw new \Exception('Failed to find workflow on database!');
        }

        // Deactive the record on database
        $response = $this->repository->deactivate($workflow_id, 'approval_workflows', false);

        if(isset($workflow, $workflow['id']) ){
            // find and deactive the workflow steps
            $workflow_steps = $this->repository->findWorkflowSteps($workflow['id']);

            $resp = array_map(function($workflow_step) {
                return $this->repository->deactivate($workflow_step->uuid, 'approval_workflow_steps', false);
            }, $workflow_steps['list']);

        }
        return $response;
    }

    public function activate(?string $workflow_id): ?bool{
        $workflow = $this->repository->find(table_id: $workflow_id, columns: ['id', 'uuid', 'active', 'name']);

        if ($workflow === null) {
            throw new \Exception('Failed to find workflow on database!');
        }

        // Active the record on database
        $response = $this->repository->activate($workflow_id, 'approval_workflows');

        if(isset($workflow, $workflow['id']) ){
            // find and active the workflow steps
            $workflow_steps = $this->repository->findWorkflowSteps($workflow['id']);

            $resp = array_map(function($workflow_step) {
                return $this->repository->activate($workflow_step->uuid, 'approval_workflow_steps');
            }, $workflow_steps['list']);
        }
        return $response;
    }

}
