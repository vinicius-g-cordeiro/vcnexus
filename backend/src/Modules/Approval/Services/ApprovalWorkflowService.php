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

use ADOConnection;
use App\Shared\Http\Request;
use App\Shared\Http\Session;
use App\Shared\Domain\BaseService;
use App\Shared\Domain\DTOs\StoreResponse;
use App\Shared\Domain\QueryObjectInterface;
use App\Modules\Approval\DTOs\ApprovalRequest;
use App\Modules\Approval\Repositories\ApprovalWorkflowRepository;

final class ApprovalWorkflowService extends BaseService
{

    public function __construct(ADOConnection $db, ?string $tenant_id, ?string $user_id, private Request $request, private Session $session, private ApprovalWorkflowRepository $repository)
    {
        parent::__construct($db,$tenant_id,$user_id);
    }

    public function list(?QueryObjectInterface $queryObject = null) : ?array {
        $approvalWorkflows = $this->repository->list($queryObject);
        return $approvalWorkflows;
    }

    public function create(?ApprovalRequest $context) : ?StoreResponse{

        $approvalRequest = $this->transactional(function () use ($context) {
            return $this->repository->store($context);
        });

        return $approvalRequest;
    }
}
