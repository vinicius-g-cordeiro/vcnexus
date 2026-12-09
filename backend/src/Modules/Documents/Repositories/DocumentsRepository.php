<?php

/**
 * @brief
 * @author Vinicius Goncalves Cordeiro <vinicordeirogo@gmail.com> <https://github.com/vinicius-g-cordeiro>
 * @version 1.0
 * @date 2026/09/14
 * @copyright Copyright (c) 2026 - Vinicius Goncalves Cordeiro <vinicordeirogo@gmail.com> <https://github.com/vinicius-g-cordeiro>
 */

declare(strict_types=1);

namespace App\Modules\Documents\Repositories;

use ADOConnection;
use App\Shared\Http\Request;
use App\Shared\Domain\BaseRepository;
use App\Infrastructure\Database\Hydrator;
use App\Modules\Documents\DTOs\DocumentListRequest;
use App\Modules\Documents\DTOs\DocumentListResponse;

final class DocumentsRepository extends BaseRepository
{

    public function __construct( ADOConnection $db, ?string $tenant_id, ?string $user_id, ?array $roles, private Request $request) {
        parent::__construct($db, $tenant_id, $user_id, $roles);
    }

    protected function table(): string { return 'documents'; }

    /**
     * @throws \Exception
     * @param mixed $parameters
     * @return []|null
     */
    public function list(?DocumentListRequest $parameters = null): ?array
    {
        $select = 'SELECT d.*, (SELECT label FROM document_types dt WHERE dt.id = d.type_id) AS type_label,
                    (SELECT name FROM document_types dt WHERE dt.id = d.type_id) AS type_name,
                    (SELECT EXISTS (SELECT ar.id from approval_requests ar where ar.owner_id = d.id and ar.owner_type_id = d.owner_type_id)) as needs_approval,
                    (SELECT aps.code from approval_statuses aps inner join approval_requests ar on ar.owner_id = d.id and ar.owner_type_id= d.owner_type_id and aps.id = ar.status_id) as approval_status'
                    ;
        $from = ' FROM documents d';

        $params = [];

        $where = ' WHERE 1 = 1';

        if (isset($parameters->search) && $parameters->search !== '') {
            $searchTerm = '%' . $parameters->search . '%';
            $columns = ['d.name', 'd.tags', 'd.slug', 'd.path'];
            $conditions = array_map(fn($col) => "public.unaccent(lower({$col})) LIKE public.unaccent(lower(?))", $columns);

            $where .= ' AND (' . implode(' OR ', $conditions) . ')';

            $params = [...$params, ...array_fill(0, count($columns), $searchTerm)];
        }

        if(isset($parameters->docNumber) && $parameters->docNumber !== '') {
            $where .= ' AND d.id = ?';
            $params[] = $parameters->docNumber;
        }

        if(isset($parameters->active) && $parameters->active !== '') {
            $where .= ' AND d.active = ?';
            $params[] = $parameters->active;
        }

        if(isset($parameters->approval_status) && $parameters->approval_status !== '') {
            $where .= ' AND (SELECT aps.code from approval_statuses aps inner join approval_requests ar on ar.owner_id = d.id and ar.owner_type_id= d.owner_type_id and aps.id = ar.status_id) = ?';
            $params[] = $parameters->approval_status;
        }

        if(isset($parameters->created_at) && $parameters->created_at !== '') {
            $where .= ' AND d.created_at >= ? AND d.created_at <= ?';
            $params[] = $parameters->created_at;
        }

        if(isset($this->tenant_id) && $this->tenant_id !== '') {
            $where .= ' AND (d.tenant_id = ?)';
            $params[] = $this->tenant_id;
        }

        $order = ' ORDER BY d.created_at ASC';

        $response = $this->scopedQuery(
            $select . $from . $where . $order,
            $params,
            $parameters?->paginate ?? true,
            $parameters?->per_page ?? 15,
            $parameters?->page ?? 1,
            'SELECT COUNT(*)' . $from . $where
        );

        return [
            'list' => Hydrator::hydrateMany(DocumentListResponse::class, $response['data']??$response??[]),
            'meta' => $response['meta']??[],
        ];
    }

    public function getDocumentTypeNameById(int $typeId): ?string {
        $query = 'SELECT name FROM document_types dt WHERE dt.id = ?';
        $result = $this->db->Execute($query, [$typeId]);

        if ($result && !$result->EOF) {
            return $result->fields['name'];
        }

        return null;
    }

    public function getOwnerDocuments(?string $ownerType = null, ?string $ownerUuid = null) : ?array {
        $select = 'SELECT d.*, dt.label AS type_label, dt.name AS type_name, ot.name AS owner_type';
        $from = ' FROM documents d ';

        $join = 'INNER JOIN ownable_types ot ON ot.id = d.owner_type_id
                INNER JOIN document_types dt ON dt.id = d.type_id';

        $params = [];

        $where = ' WHERE 1 = 1';

        if(isset($ownerUuid) && !empty($ownerUuid)) {

            $owner = $this->db->GetRow(
                'SELECT name FROM ownable_types ot WHERE ot.id = ?',
                [$ownerType]
            );

            if (!$owner) {
                throw new \InvalidArgumentException('Invalid owner type.');
            }
            $ownerTable = $owner['name'];

            $join .= " INNER JOIN $ownerTable otb on otb.id = d.owner_id";

            $where .= " AND otb.id = ?";
            $params[] = $ownerUuid;
        }

        $order = ' ORDER BY d.created_at ASC';

        $response = $this->scopedQuery(
            $select . $from . $join . $where . $order,
            $params,
            $parameters?->paginate ?? true,
            $parameters?->per_page ?? 15,
            $parameters?->page ?? 1,
            'SELECT COUNT(*)' . $from . $join . $where
        );

        return [
            'list' => Hydrator::hydrateMany(DocumentListResponse::class, $response['data']??$response??[]),
            'meta' => $response['meta']??[],
        ];
    }

}
