<?php

/**
 * @brief
 * @author Vinicius Goncalves Cordeiro <vinicordeirogo@gmail.com> <https://github.com/vinicius-g-cordeiro>
 * @version 1.0
 * @date 2026/09/14
 * @copyright Copyright (c) 2026 - Vinicius Goncalves Cordeiro <vinicordeirogo@gmail.com> <https://github.com/vinicius-g-cordeiro>
 */

declare(strict_types=1);

namespace App\Modules\Approvals\Services;

use ADOConnection;
use App\Shared\Http\Request;
use App\Shared\Http\Session;
use App\Shared\Domain\BaseService;
use App\Shared\Domain\QueryObjectInterface;
use App\Modules\Approvals\Repositories\ApprovalRepository;

final class ApprovalService extends BaseService
{

    public function __construct(ADOConnection $db, ?string $tenant_id, ?string $user_id, private Request $request, private Session $session, private ApprovalRepository $repository)
    {
        parent::__construct($db,$tenant_id,$user_id);
    }

    public function list(?QueryObjectInterface $queryObject = null) : ?array {
        return [];
    }

}
