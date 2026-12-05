<?php

/**
 * @brief
 * @author Vinicius Goncalves Cordeiro <vinicordeirogo@gmail.com> <https://github.com/vinicius-g-cordeiro>
 * @version 1.0
 * @date 2026/09/14
 * @copyright Copyright (c) 2026 - Vinicius Goncalves Cordeiro <vinicordeirogo@gmail.com> <https://github.com/vinicius-g-cordeiro>
 */

declare(strict_types=1);

namespace App\Modules\Organization\Controllers;

use App\Shared\Http\Request;
use App\Shared\Http\Session;
use App\Shared\Http\Response;
use App\Shared\Http\DTOValidator;
use App\Shared\Http\Attributes\Route;
use App\Shared\Http\Attributes\Middleware;
use App\Shared\Http\Middleware\AuthMiddleware;
use App\Shared\Http\Controllers\BaseController;
use App\Shared\Http\Middleware\TenantResolverMiddleware;
use App\Modules\Organization\Services\OrganizationService;

#[Route(path: '/v1/organizations')]
#[Middleware(AuthMiddleware::class)]
#[Middleware(TenantResolverMiddleware::class)]
final class OrganizationController extends BaseController
{
    public function __construct(Request $request, Session $session, private DTOValidator $validator, private OrganizationService $service) {
        parent::__construct($request, $session);
    }

    #[Route(['QUERY', 'GET'], '/departments')]
    public function index(): ?Response {
        try{
            $organizationDepartments = $this->service->listDepartments();
            return Response::json(data: $organizationDepartments, message: 'success')->send(200, [], true);
        }catch(\Throwable $th) {
            throw $th;
        }
    }

    #[Route(['QUERY', 'GET'], '/sectors')]
    public function listSectors(): ?Response {
        try{
            $organizationSectors = $this->service->listSectors();
            return Response::json(data: $organizationSectors, message: 'success')->send(200, [], true);
        }catch(\Throwable $th) {
            throw $th;
        }
    }

    #[Route(['QUERY', 'GET'], '/teams')]
    public function listTeams(): ?Response {
        try{
            $organizationTeams = $this->service->listTeams();
            return Response::json(data: $organizationTeams, message: 'success')->send(200, [], true);
        }catch(\Throwable $th) {
            throw $th;
        }
    }

    #[Route(['QUERY', 'GET'], '/divisions')]
    public function listDivisions(): ?Response {
        try{
            $organizationDivisions = $this->service->listDivisions();
            return Response::json(data: $organizationDivisions, message: 'success')->send(200, [], true);
        }catch(\Throwable $th) {
            throw $th;
        }
    }
}
