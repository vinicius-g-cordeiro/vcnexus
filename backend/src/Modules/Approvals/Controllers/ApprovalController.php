<?php

/**
 * @brief
 * @author Vinicius Goncalves Cordeiro <vinicordeirogo@gmail.com> <https://github.com/vinicius-g-cordeiro>
 * @version 1.0
 * @date 2026/09/14
 * @copyright Copyright (c) 2026 - Vinicius Goncalves Cordeiro <vinicordeirogo@gmail.com> <https://github.com/vinicius-g-cordeiro>
 */

declare(strict_types=1);

namespace App\Modules\Approvals\Controllers;

use App\Shared\Http\Request;
use App\Shared\Http\Session;
use App\Shared\Http\Response;
use App\Shared\Http\DTOValidator;
use App\Shared\Http\Attributes\Route;
use App\Shared\Http\Attributes\Middleware;
use App\Shared\Http\Middleware\AuthMiddleware;
use App\Shared\Http\Controllers\BaseController;
use App\Shared\Http\Middleware\ErrorLogMiddleware;
use App\Modules\Approvals\Services\ApprovalService;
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
            $approvals = $this->service->list();
            return Response::json(data: $approvals, message: 'success')->send(200, [], true);
        }catch(\Throwable $th){
            throw $th;
        }
    }
}
