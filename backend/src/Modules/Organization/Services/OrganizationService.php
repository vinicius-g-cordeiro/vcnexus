<?php

/**
 * @brief
 * @author Vinicius Goncalves Cordeiro <vinicordeirogo@gmail.com> <https://github.com/vinicius-g-cordeiro>
 * @version 1.0
 * @date 2026/09/14
 * @copyright Copyright (c) 2026 - Vinicius Goncalves Cordeiro <vinicordeirogo@gmail.com> <https://github.com/vinicius-g-cordeiro>
 */

declare(strict_types=1);

namespace App\Modules\Organization\Services;

use ADOConnection;
use App\Shared\Domain\BaseService;
use App\Shared\Domain\QueryObjectInterface;
use App\Modules\Approval\Services\ApprovalService;
use App\Modules\Organization\Models\OrganizationUnitMembers;
use App\Shared\Domain\Exceptions\TransactionFailedException;
use App\Modules\Organization\Repositories\OrganizationRepository;

final class OrganizationService extends BaseService
{

    public function __construct(ADOConnection $db, ?string $tenant_id, ?string $user_id, ?array $roles, private OrganizationRepository $repository, private ApprovalService $approvalService) {
        parent::__construct($db, $tenant_id, $user_id, $roles);
    }

    public function storeOrganizationUnitMember(?OrganizationUnitMembers $organizationUnitMember) {
        $response = $this->transactional(function() use($organizationUnitMember) {
            $member = $this->repository->store($organizationUnitMember, ['id', 'uuid'], 'organization_unit_members');
            if(!isset($member) || $member === false){
                throw new TransactionFailedException('Could not store user organization information', 409);
            }

            return $member;
        });

        return $response;
    }

    public function listDepartments(?QueryObjectInterface $queryObject = null): array {
        return $this->repository->listDepartments($queryObject);
    }

    public function listSectors(?QueryObjectInterface $queryObject = null): array {
        return $this->repository->listSectors($queryObject);
    }

    public function listTeams(?QueryObjectInterface $queryObject = null): array {
        return $this->repository->listTeams($queryObject);
    }

    public function listDivisions(?QueryObjectInterface $queryObject = null): array {
        return $this->repository->listDivisions($queryObject);
    }
}
