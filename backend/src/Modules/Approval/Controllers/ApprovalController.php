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
use App\Shared\Http\Response;
use App\Shared\Http\DTOValidator;
use App\Shared\Http\Attributes\Route;
use App\Shared\Http\Attributes\Middleware;
use App\Modules\Approval\DTOs\ApprovalRequest;
use App\Shared\Http\Middleware\AuthMiddleware;
use App\Shared\Http\Controllers\BaseController;
use App\Modules\Approval\DTOs\ApprovalListRequest;
use App\Modules\Approval\Services\ApprovalService;
use App\Shared\Http\Middleware\ErrorLogMiddleware;
use App\Shared\Http\Middleware\TenantResolverMiddleware;

#[Middleware(ErrorLogMiddleware::class)]
#[Middleware(AuthMiddleware::class)]
#[Middleware(TenantResolverMiddleware::class)]
#[Route(path: '/v1/approvals')]
final class ApprovalController extends BaseController
{
    public function __construct(Request $request, Session $session, private ApprovalService $service, private DTOValidator $validator) {
        parent::__construct($request, $session);
    }

    #[Route(methods: ['QUERY', 'GET'], path: '/')]
    public function list() : ?Response {
        try{
            $approvalListRequest = ApprovalListRequest::fromArray((array)$this->request->get());
            $approvals = $this->service->list($approvalListRequest);
            return Response::json(data: $approvals, message: 'success')->send(200, [], true);
        }catch(\Throwable $th){
            throw $th;
        }
    }

    #[Route(methods:['PUT','POST'], path: '/')]
    public function create(): ?Response{
        try{
            $dto = ApprovalRequest::fromArray((array)$this->request->params());
            $approvalCreated = $this->service->create($dto);
            return Response::json(data: $approvalCreated, message: 'success')->send(201, [], true);
        }catch(\Throwable $th)
        {
            throw $th;
        }
    }

    #[Route(methods:['GET', 'QUERY'], path: '/references')]
    public function getApprovalTypeReferences(): ?Response {
        try{
            $approvalReferences = $this->service->getApprovalTypeReferences();
            return Response::json(data: $approvalReferences, message: 'success')->send(200, [], true);
        }catch(\Throwable $th){
            throw $th;
        }
    }

    #[Route(methods: ['GET', 'QUERY'], path: '/approval-types')]
    public function getApprovalTypes(): ?Response {
        try{
            $approvals = $this->service->getApprovalTypes();
            return Response::json(data: $approvals, message: 'success')->send(200, [], true);
        }catch(\Throwable $th){
            throw $th;
        }
    }

    #[Route(methods: ['GET', 'QUERY'], path: '/pending-counts')]
    public function getPendingCounts(): ?Response {
        try{
            $pendingCount = $this->service->getPendingCounts();
            return Response::json(data: $pendingCount, message: 'success')->send(200, [], true);
        }catch(\Throwable $th){
            throw $th;
        }
    }
}
