<?php

/**
 * @brief
 * @author Vinicius Goncalves Cordeiro <vinicordeirogo@gmail.com> <https://github.com/vinicius-g-cordeiro>
 * @version 1.0
 * @date 2026/09/14
 * @copyright Copyright (c) 2026 - Vinicius Goncalves Cordeiro <vinicordeirogo@gmail.com> <https://github.com/vinicius-g-cordeiro>
 */

declare(strict_types=1);
namespace App\Modules\Organization\Repositories;

use ADOConnection;
use App\Shared\Http\Request;
use App\Shared\Domain\BaseRepository;
use App\Infrastructure\Database\Hydrator;
use App\Shared\Domain\QueryObjectInterface;
use App\Shared\Domain\DataTransferObjectInterface;
use App\Modules\Organization\Models\OrganizationUnits;

final class OrganizationRepository extends BaseRepository
{
    public function __construct( ADOConnection $db, ?string $tenant_id, ?string $user_id, ?array $roles, private Request $request) {
        parent::__construct($db, $tenant_id, $user_id, $roles);
    }

    protected function table(): string
    {
        return 'organization_units';
    }

    public function storeOrganizationUnitMember(?DataTransferObjectInterface $dataTransferObject = null){

    }

    public function listDepartments(?QueryObjectInterface $queryObject = null): ?array {
        $select = <<<SQL
            SELECT d.*
        SQL;

        $from = <<<SQL
            FROM {$this->table()} d
        SQL;

        $where = <<<SQL
            WHERE 1 = 1 AND d.owner_type_id = 8
        SQL;

        $params = [];
        if(isset($queryObject->search) && !empty($queryObject->search)) {
            $where .= " AND (d.name LIKE ? OR d.description LIKE ?)";
            $params[] = "%{$queryObject->search}%";
            $params[] = "%{$queryObject->search}%";
        }

        $orderBy = " ORDER BY d.name ASC";

        $sql = $select . ' ' . $from . ' ' . $where . ' ' . $orderBy;

         $response = $this->scopedQuery(
            $sql,
            $params,
            $parameters?->paginate ?? false,
            $parameters?->per_page ?? 15,
            $parameters?->page ?? 1,
            'SELECT COUNT(*)' . $from . $where
        );

        return [
            'list' => Hydrator::hydrateMany(OrganizationUnits::class, $response['data']??$response??[]),
            'meta' => $response['meta']??[],
        ];
    }

    public function listSectors(?QueryObjectInterface $queryObject = null): ?array {
        $select = <<<SQL
            SELECT s.*
        SQL;

        $from = <<<SQL
            FROM {$this->table()} s
        SQL;
        $where = <<<SQL
            WHERE 1 = 1 AND s.owner_type_id = 9
        SQL;

        $params = [];
        if(isset($queryObject->search) && !empty($queryObject->search)) {
            $where .= " AND (s.name LIKE ? OR s.description LIKE ?)";
            $params[] = "%{$queryObject->search}%";
            $params[] = "%{$queryObject->search}%";
        }

        $orderBy = " ORDER BY s.name ASC";

        $sql = $select . ' ' . $from . ' ' . $where . ' ' . $orderBy;

         $response = $this->scopedQuery(
            $sql,
            $params,
            $parameters?->paginate ?? false,
            $parameters?->per_page ?? 15,
            $parameters?->page ?? 1,
            'SELECT COUNT(*)' . $from . $where
        );

        return [
            'list' => Hydrator::hydrateMany(OrganizationUnits::class, $response['data']??$response??[]),
            'meta' => $response['meta']??[],
        ];
    }

    public function listDivisions(?QueryObjectInterface $queryObject = null): ?array {
        $select = <<<SQL
            SELECT d.*
        SQL;

        $from = <<<SQL
            FROM {$this->table()} d
        SQL;
        $where = <<<SQL
            WHERE 1 = 1 AND d.owner_type_id = 10
        SQL;

        $params = [];
        if(isset($queryObject->search) && !empty($queryObject->search)) {
            $where .= " AND (d.name LIKE ? OR d.description LIKE ?)";
            $params[] = "%{$queryObject->search}%";
            $params[] = "%{$queryObject->search}%";
        }

        $orderBy = " ORDER BY d.name ASC";

        $sql = $select . ' ' . $from . ' ' . $where . ' ' . $orderBy;

         $response = $this->scopedQuery(
            $sql,
            $params,
            $parameters?->paginate ?? false,
            $parameters?->per_page ?? 15,
            $parameters?->page ?? 1,
            'SELECT COUNT(*)' . $from . $where
        );

        return [
            'list' => Hydrator::hydrateMany(OrganizationUnits::class, $response['data']??$response??[]),
            'meta' => $response['meta']??[],
        ];
    }

    public function listTeams(?QueryObjectInterface $queryObject = null): ?array {
        $select = <<<SQL
            SELECT t.*
        SQL;

        $from = <<<SQL
            FROM {$this->table()} t
        SQL;
        $where = <<<SQL
            WHERE 1 = 1 AND t.owner_type_id = 11
        SQL;

        $params = [];
        if(isset($queryObject->search) && !empty($queryObject->search)) {
            $where .= " AND (t.name LIKE ? OR t.description LIKE ?)";
            $params[] = "%{$queryObject->search}%";
            $params[] = "%{$queryObject->search}%";
        }

        $orderBy = " ORDER BY t.name ASC";

        $sql = $select . ' ' . $from . ' ' . $where . ' ' . $orderBy;

         $response = $this->scopedQuery(
            $sql,
            $params,
            $parameters?->paginate ?? false,
            $parameters?->per_page ?? 15,
            $parameters?->page ?? 1,
            'SELECT COUNT(*)' . $from . $where
        );

        return [
            'list' => Hydrator::hydrateMany(OrganizationUnits::class, $response['data']??$response??[]),
            'meta' => $response['meta']??[],
        ];
    }
}
