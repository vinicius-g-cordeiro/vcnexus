<?php

/**
 * @brief
 * @author Vinicius Goncalves Cordeiro <vinicordeirogo@gmail.com> <https://github.com/vinicius-g-cordeiro>
 * @version 1.0
 * @date 2026/09/14
 * @copyright Copyright (c) 2026 - Vinicius Goncalves Cordeiro <vinicordeirogo@gmail.com> <https://github.com/vinicius-g-cordeiro>
 */

declare(strict_types=1);

namespace App\Modules\Approval\Controllers;

use App\Shared\Http\Request;
use App\Shared\Http\Session;
use App\Shared\Helpers\Utils;
use App\Shared\Http\Response;
use App\Shared\Http\DTOValidator;
use App\Shared\Http\Attributes\Route;
use App\Shared\Http\Attributes\Middleware;
use App\Shared\Http\Attributes\Permission;
use App\Shared\Http\Middleware\AuthMiddleware;
use App\Shared\Http\Controllers\BaseController;
use App\Shared\Http\Middleware\ErrorLogMiddleware;
use App\Shared\Http\Middleware\TenantResolverMiddleware;
use App\Modules\Approval\DTOs\ApprovalWorkflowListRequest;
use App\Modules\Approval\Services\ApprovalWorkflowService;
use App\Modules\Approval\DTOs\ApprovalWorkflowStoreRequest;

#[Middleware(ErrorLogMiddleware::class)]
#[Middleware(AuthMiddleware::class)]
#[Middleware(TenantResolverMiddleware::class)]
#[Route(path: '/v1/approvals/workflows')]
final class ApprovalWorkflowController extends BaseController
{
    public function __construct(Request $request, Session $session, private ApprovalWorkflowService $service, private DTOValidator $validator) {
        parent::__construct($request, $session);
    }

    #[Route(methods: ['QUERY', 'GET'], path: '/')]
    #[Permission(permissions:['approvals.workflow.view'])]
    public function list() : ?Response {
        try{
            $approvalWorkflows = $this->service->list(ApprovalWorkflowListRequest::fromArray((array)$this->request->get()));
            return Response::json(data: $approvalWorkflows, message: 'success')->send(200, [], true);
        }catch(\Throwable $th){
            throw $th;
        }
    }

    #[Route(methods: ['QUERY', 'GET'], path: '/options')]
    #[Permission(permissions:['approvals.workflow.view'])]
    public function listOptions() : ?Response {
        try{
            $approvalWorkflows = $this->service->listWorkflowOptions();
            return Response::json(data: $approvalWorkflows, message: 'success')->send(200, [], true);
        }catch(\Throwable $th){
            throw $th;
        }
    }

    #[Route(methods:['PUT','POST'], path: '/')]
    #[Permission(permissions:['approvals.workflow.create'])]
    public function create(): ?Response{
        try{
            $params = (array)$this->request->params();
            $approvalWorkflowStoreRequest = ApprovalWorkflowStoreRequest::fromArray([...Utils::flatten($params)]);
            $createdApprovalWorkflow = $this->service->store($approvalWorkflowStoreRequest);
            return Response::json(data: [], message: 'success')->send(201, [], true);
        }catch(\Throwable $th)
        {
            throw $th;
        }
    }

    #[Route(methods: ['DELETE'], path: '/{uuid}')]
    public function delete(?string $uuid): ?Response {
        try{
            $workflow = $this->service->delete($uuid);
            return Response::json(data: object(deactivated: $workflow), message: 'success')->send(200, [], true);
        }catch(\Throwable $th){
            throw $th;
        }
    }

    #[Route(methods: ['PATCH'], path: '/{uuid}')]
    public function activate(?string $uuid): ?Response {
        try{
            $workflow = $this->service->activate($uuid);
            return Response::json(data: object(activated: $workflow), message: 'success')->send(200, [], true);
        }catch(\Throwable $th){
            throw $th;
        }
    }

}
