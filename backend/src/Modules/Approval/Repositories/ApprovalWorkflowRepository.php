<?php

/**
 * @brief
 * @author Vinicius Goncalves Cordeiro <vinicordeirogo@gmail.com> <https://github.com/vinicius-g-cordeiro>
 * @version 1.0
 * @date 2026/09/14
 * @copyright Copyright (c) 2026 - Vinicius Goncalves Cordeiro <vinicordeirogo@gmail.com> <https://github.com/vinicius-g-cordeiro>
 */

declare(strict_types=1);

namespace App\Modules\Approval\Repositories;

use App\Shared\Domain\BaseRepository;
use App\Infrastructure\Database\Hydrator;
use App\Modules\Approval\Models\ApprovalWorkflowSteps;
use App\Modules\Approval\DTOs\ApprovalWorkflowListRequest;
use App\Modules\Approval\DTOs\ApprovalWorkflowListResponse;

final class ApprovalWorkflowRepository extends BaseRepository
{

    protected function table(): string
    {
        return 'approval_workflows';
    }

    public function listWorkflowOptions(): ?array{
        $select =<<<SQL
                    SELECT distinct aw.id, aw.name, aw.uuid, aw.active,
                        (SELECT uc.username FROM user_credentials uc WHERE uc.id = aw.created_by) AS created_by,
                        (SELECT uc.username FROM user_credentials uc WHERE uc.id = aw.updated_by) AS updated_by,
                        coalesce(b.fantasy_name, 'System') AS organization_name
                    SQL;
        $from = ' FROM approval_workflows aw
                    LEFT JOIN business b ON b.tenant_id = aw.tenant_id';

        $response = $this->scopedQuery($select . $from, [], false);

        return [
            'list' => Hydrator::hydrateMany(ApprovalWorkflowListResponse::class, $response['data']??$response??[]),
            'meta' => $response['meta']??[],
        ];
    }

    public function findWorkflowSteps(?string $workflow_id): ?array{
        $select =<<<SQL
        SELECT aws.id, aws.uuid, aws.step_order, aws.workflow_id, aws.approver_type_id, aws.approver_ref, aws.active, aws.requires_all
        FROM approval_workflow_steps aws
        inner join approval_workflows aw on aw.id = aws.workflow_id
        SQL;

        $where = ' WHERE aws.workflow_id = ?';

        $params = [$workflow_id];

        $response = $this->scopedQuery($select . $where, $params, false);

        return [
            'list' => Hydrator::hydrateMany(ApprovalWorkflowSteps::class, $response['data']??$response??[]),
            'meta' => $response['meta']??[],
        ];
    }

    /**
     * @throws \Exception
     * @param mixed $parameters
     * @return []|null
     */
    public function list(?ApprovalWorkflowListRequest $parameters = null): ?array
    {
        $select =<<<SQL
                    SELECT distinct aw.id, aw.name, aw.uuid, aw.active, aw.description, aw.tenant_id,
                    CASE WHEN uc.username IS NOT NULL THEN uc.username END AS created_by,
                    CASE WHEN uc2.username IS NOT NULL THEN uc2.username END AS updated_by,
                    coalesce(b.fantasy_name, 'GLOBAL (System)') AS organization_name
                    SQL;
        $from = ' FROM approval_workflows aw
                    left join business b ON b.tenant_id = aw.tenant_id
                    left join user_credentials uc on uc.id = aw.created_by
                    left join user_credentials uc2 on uc2.id = aw.updated_by
                    ';

        $params = [];

        $where = ' WHERE 1 = 1';

        if (isset($parameters->search) && $parameters->search !== '') {
            $searchTerm = '%' . $parameters->search . '%';
            $columns = ['aw.name', 'aw.id', 'aw.description', 'b.fantasy_name', 'uc.username'];
            $conditions = array_map(fn($col) => "public.unaccent(lower({$col}::varchar)) LIKE public.unaccent(lower(?))", $columns);

            $where .= ' AND (' . implode(' OR ', $conditions) . ')';

            $params = [...$params, ...array_fill(0, count($columns), $searchTerm)];
        }

        if(isset($parameters->active) && $parameters->active !== '') {
            $where .= ' AND aw.active = ?';
            $params[] = $parameters->active;
        }

        if(isset($this->tenant_id) && $this->tenant_id !== '' && array_find($this->roles, static fn($value) => (int)$value !== 1)) {
            $where .= ' AND (aw.tenant_id = ? or aw.tenant_id is null)';
            $params[] = $this->tenant_id;
        }

        $order = ' ORDER BY aw.tenant_id ASC, aw.active DESC,  aw.id ASC ';

        $response = $this->scopedQuery(
            $select . $from . $where . $order,
            $params,
            $parameters?->paginate ?? true,
            $parameters?->per_page ?? 15,
            $parameters?->page ?? 1,
            'SELECT COUNT(*)' . $from . $where
        );

        return [
            'list' => Hydrator::hydrateMany(ApprovalWorkflowListResponse::class, $response['data']??$response??[]),
            'meta' => $response['meta']??[],
        ];
    }

}
