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
use App\Modules\Approval\Models\ApprovalTypes;
use App\Modules\Approval\DTOs\ApprovalListRequest;
use App\Modules\Approval\Models\ApprovalWorkflows;
use App\Modules\Approval\DTOs\ApprovalListResponse;

final class ApprovalRepository extends BaseRepository
{

    protected function table(): string
    {
        return 'approval_requests';
    }

    /**
     * @throws \Exception
     * @param mixed $parameters
     * @return []|null
     */
    public function list(?ApprovalListRequest $parameters = null): ?array
    {
        $select = 'SELECT a.*, aw.name as workflow_name, ot.label as owner_type, aps.label as status,
                    concat((select concat(up.firstname , \' \', up.lastname) from user_profile up where up.user_id = uc.id),  \' (\', uc.username, \')\') as requested_by';
        $from = ' FROM approval_requests a
                    inner join approval_workflows aw on a.workflow_id = aw.id
                    inner join ownable_types ot on ot.id = a.owner_type_id
                    inner join approval_statuses aps on aps.id = a.status_id
                    inner join user_credentials uc on uc.id = a.requested_by';

        $params = [];

        $where = ' WHERE 1 = 1';

        if (isset($parameters->search) && $parameters->search !== '') {
            $searchTerm = '%' . $parameters->search . '%';
            $columns = ['a.name'];
            $conditions = array_map(fn($col) => "public.unaccent(lower({$col})) LIKE public.unaccent(lower(?))", $columns);

            $where .= ' AND (' . implode(' OR ', $conditions) . ')';

            $params = [...$params, ...array_fill(0, count($columns), $searchTerm)];
        }

        if(isset($parameters->active) && $parameters->active !== '') {
            $where .= ' AND a.active = ?';
            $params[] = $parameters->active;
        }

        if(isset($parameters->approval_statuses) && $parameters->approval_statuses !== ''){
            $where .= ' AND aps.id = ?';
            $params[] = $parameters->approval_statuses;
        }

        if(isset($this->tenant_id) && $this->tenant_id !== null){
            $where .= ' AND (a.tenant_id = ? or a.tenant_id is null)';
            $params[] = $this->tenant_id;
        }

        $order = ' ';

        $response = $this->scopedQuery(
            $select . $from . $where . $order,
            $params,
            $parameters?->paginate ?? true,
            $parameters?->per_page ?? 15,
            $parameters?->page ?? 1,
            'SELECT COUNT(*)' . $from . $where
        );

        return [
            'list' => Hydrator::hydrateMany(ApprovalListResponse::class, $response['data']??$response??[]),
            'meta' => $response['meta']??[],
        ];
    }

    public function getApprovalWorkflows(): ?array {
        $select = 'SELECT aw.* ';
        $from = ' FROM approval_workflows aw';

        $params = [];

        $where = ' WHERE 1 = 1';

        $order = ' ';

        $response = $this->scopedQuery(
            $select . $from . $where . $order,
            $params,
            $parameters?->paginate ?? true,
            $parameters?->per_page ?? 15,
            $parameters?->page ?? 1,
            'SELECT COUNT(*)' . $from . $where
        );

        return [
            'list' => Hydrator::hydrateMany(ApprovalWorkflows::class, $response['data']??$response??[]),
            'meta' => $response['meta']??[],
        ];
    }

    /**
     * @throws \Exception
     * @param mixed $parameters
     * @return []|null
     */
    public function getApprovalTypeReferences(?ApprovalListRequest $parameters = null): ?array
    {
        $select = "
        SELECT
            COALESCE((SELECT JSONB_AGG(
                JSONB_BUILD_OBJECT(
                    'id', adt.id,
                    'uuid', adt.uuid,
                    'active', adt.active,
                    'code', adt.code,
                    'label', adt.label,
                    'description', adt.description
                ) ORDER BY adt.id
            ) FROM approval_decision_types adt WHERE adt.active = 1
        ) , '[]'::jsonb) decision_types,  (
            COALESCE((SELECT JSONB_AGG(
                JSONB_BUILD_OBJECT(
                    'id', at.id,
                    'uuid', at.uuid,
                    'active', at.active,
                    'code', at.code,
                    'label', at.label,
                    'description', at.description
                ) ORDER BY at.id ASC
            ) FROM approval_types at WHERE at.active = 1
        ) , '[]'::jsonb))approval_types,(
            COALESCE((SELECT JSONB_AGG(
                JSONB_BUILD_OBJECT(
                    'id', ast.id,
                    'uuid', ast.uuid,
                    'active', ast.active,
                    'code', ast.code,
                    'label', ast.label,
                    'description', ast.description
                ) ORDER BY ast.id ASC
            ) FROM approval_statuses ast WHERE ast.active = 1
        ) , '[]'::jsonb))approval_statuses
        ";
        $from = ' ';

        $params = [];

        $where = ' WHERE 1 = 1';

        if (isset($parameters->search) && $parameters->search !== '') {
            $searchTerm = '%' . $parameters->search . '%';
            $columns = ['a.name'];
            $conditions = array_map(fn($col) => "public.unaccent(lower({$col})) LIKE public.unaccent(lower(?))", $columns);

            $where .= ' AND (' . implode(' OR ', $conditions) . ')';

            $params = [...$params, ...array_fill(0, count($columns), $searchTerm)];
        }

        if(isset($parameters->active) && $parameters->active !== '') {
            $where .= ' AND a.active = ?';
            $params[] = $parameters->active;
        }

        $order = ' ';

        $response = $this->scopedQuery(
            $select . $from . $where . $order,
            $params,
            $parameters?->paginate ?? true,
            $parameters?->per_page ?? 15,
            $parameters?->page ?? 1,
            'SELECT COUNT(*)' . $from . $where
        );

        $res = $response['data'][0];
        $resul=array_map(function($val) use ($res) {
            return json_decode($val, true);
        },$response['data'][0]);

        return [
            'list' => $resul??[],
            'meta' => $response['meta']??[],
        ];
    }

    /**
     * @throws \Exception
     * @return []|null
     */
    public function getApprovalTypes(): ?array
    {

        $select = <<<SQL
        SELECT  at.id, at.uuid, at.active, at.code, at.label, at.description
        SQL;

        $from = ' FROM approval_types at ';

        $where = ' WHERE 1 = 1 ';
        $params = [];

        $order = ' ';

        $response = $this->scopedQuery(
            $select . $from . $where . $order,
            $params,
            false
        );

        return [
            'list' => Hydrator::hydrateMany(ApprovalTypes::class, $response) ?? [],
            'meta' => $response['meta']??[],
        ];
    }

    /**
     * @throws \Exception
     * @return []|null
     */
    public function getPendingCounts(): ?array
    {

        $select = <<<SQL
        SELECT ot.name AS owner_type_code, COUNT(*) AS cnt
        FROM approval_requests ar
        JOIN ownable_types ot ON ot.id = ar.owner_type_id
        JOIN approval_statuses aps ON aps.id = ar.status_id
        WHERE aps.code = 'pending'
        GROUP BY ot.name;
        SQL;

        $params = [];

        $response = $this->scopedQuery(
            $select,
            $params,
            false
        );

       return $response;
    }

}
