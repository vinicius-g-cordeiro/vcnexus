<?php

/**
 * @brief
 * @author Vinicius Goncalves Cordeiro <vinicordeirogo@gmail.com> <https://github.com/vinicius-g-cordeiro>
 * @version 1.0
 * @date 2026/09/14
 * @copyright Copyright (c) 2026 - Vinicius Goncalves Cordeiro <vinicordeirogo@gmail.com> <https://github.com/vinicius-g-cordeiro>
 */

declare(strict_types=1);

namespace App\Modules\Users\Repositories;

use Redis;
use ADOConnection;
use App\Shared\Http\Request;
use App\Shared\Domain\BaseRepository;
use App\Infrastructure\Database\Hydrator;
use App\Modules\Users\Models\UserProfile;
use App\Modules\Users\Models\UserConsents;
use App\Modules\Users\DTOs\UserListRequest;
use App\Modules\Users\Models\UserEducation;
use App\Modules\Users\Models\UserSensitive;
use App\Modules\Users\DTOS\UserFullResponse;
use App\Modules\Users\DTOs\UsersListResponse;
use App\Modules\Platform\Contacts\Models\Contacts;
use App\Modules\Users\DTOs\UserCredentialsResponse;
use App\Infrastructure\Redis\RedisConnectionFactory;
use App\Modules\Platform\Addresses\Models\Addresses;
use App\Modules\Users\DTOs\UsersByDepartmentResponse;

final class UserProfileRepository extends BaseRepository
{

    private Redis $redis;
    public function __construct( ADOConnection $db, ?string $tenant_id, ?string $user_id, ?array $roles, private Request $request, private RedisConnectionFactory $redisConnectionFactory) {
        parent::__construct($db, $tenant_id, $user_id, $roles);

        $this->redis = $this->redisConnectionFactory->create();

    }

    protected function table(): string
    {
        return 'user_profile';
    }

    /**
     * List all users
     * @param UserListRequest|null $parameters
     * @return array<UsersListResponse>|bool
     * @throws \Exception
     */
    public function list(?UserListRequest $parameters): ?array {

        $select = 'SELECT uc.email, up.*,uc.uuid, uc.id, uc.created_at, uc.active, uc.blocked, uc.status as online_status, uc.username, (select array_agg(upe.slug)
            from user_permissions up2
            inner join permissions upe on up2.permission_id = upe.id
            where up2.user_id = uc.id) "permissions",
            (select array_agg(r.name) from user_roles ur inner join roles r on ur.role_id = r.id where ur.user_id = uc.id ) "roles",
            (select array_agg(uc2.value) from contacts uc2 where uc2.type_id = 1 AND uc2.owner_type_id = 1 and uc2.owner_id = uc.id) "emails",
            (select array_agg(uc2.value) from contacts uc2 where uc2.type_id = 2 AND uc2.owner_type_id = 1 and uc2.owner_id = uc.id) "phones",
            (select array_agg(ua.address) from addresses ua where ua.owner_type_id = 1 and ua.owner_id = uc.id) "addresses",
            b.fantasy_name as organization_name,
            (SELECT EXISTS (SELECT ar.id from approval_requests ar where ar.owner_id = uc.id and ar.owner_type_id = uc.id)) as needs_approval,
            (SELECT aps.code from approval_statuses aps inner join approval_requests ar on ar.owner_id = uc.id and ar.owner_type_id= uc.id and aps.id = ar.status_id) as approval_status
        ';

        $from = ' FROM user_credentials uc
            inner join user_profile up on uc.id = up.user_id
            inner join tenant_memberships tm on tm.user_id = uc.id
            inner join tenants t on t.id = tm.tenant_id
            inner join business b on b.tenant_id = t.id';

        $where = ' WHERE 1=1';
        $params = [];

        if (isset($parameters->search) && $parameters->search !== '') {
            $searchTerm = '%' . $parameters->search . '%';
            $columns = ['up.firstname', 'up.surname', 'up.lastname', 'uc.email', 'uc.username', 'b.fantasy_name'];
            $conditions = array_map(fn($col) => "public.unaccent(lower({$col})) LIKE public.unaccent(lower(?))", $columns);

            $where .= ' AND (' . implode(' OR ', $conditions) . ')';
            $params = [...$params, ...array_fill(0, count($columns), $searchTerm)];
        }

        if (isset($parameters->active) && $parameters->active !== '' && $parameters->active === 1) {
            $where .= ' AND uc.active = ?';
            $params[] = (int) $parameters->active;
        }

        if (isset($parameters->blocked) && $parameters->blocked !== '' && $parameters->blocked === 1) {
            $where .= ' AND uc.blocked = ?';
            $params[] = (int) $parameters->blocked;
        }

        if (isset($parameters->created_at) && $parameters->created_at !== '') {
            $where .= ' AND uc.created_at >= ?::date AND uc.created_at < (?::date + 1)';
            $params[] = $parameters->created_at;
            $params[] = $parameters->created_at;
        }

        $order = ' ORDER BY uc.created_at DESC, uc.id DESC';

        $response = $this->scopedQuery(
            $select . $from . $where . $order,
            $params,
            true,
            $parameters?->per_page ?? 15,
            $parameters?->page ?? 1,
            'SELECT COUNT(*)' . $from . $where
        );

        return [
            'list' => Hydrator::hydrateMany(UsersListResponse::class, $response['data']),
            'meta' => $response['meta'],
        ];
    }

    public function profile(string $uuid): ?UserProfile {

        $select = <<<SQL
            SELECT up.*
            FROM user_credentials uc
            inner join user_profile up on uc.id = up.user_id
            inner join tenant_memberships tm on tm.user_id = uc.id
            inner join tenants t on t.id = tm.tenant_id
            inner join business b on b.tenant_id = t.id
        SQL;

        $where = ' WHERE uc.uuid = ?';

        $user = $this->scopedQuery($select . $where, [$uuid], false)[0] ?? null;

        if (!$user) {
            return null;
        }

        $user = Hydrator::hydrate(UserProfile::class, $user);

        return $user;
    }

    public function user(string $id): ?UserProfile {

        $select = <<<SQL
            SELECT up.*
            FROM user_credentials uc
            inner join user_profile up on uc.id = up.user_id
            inner join tenant_memberships tm on tm.user_id = uc.id
            inner join tenants t on t.id = tm.tenant_id
            inner join business b on b.tenant_id = t.id
        SQL;

        $where = ' WHERE uc.id = ?';

        $user = $this->scopedQuery($select . $where, [$id], false)[0] ?? null;

        if (!$user) {
            return null;
        }

        $user = Hydrator::hydrate(UserProfile::class, $user);

        return $user;
    }

    public function credentials(string $uuid): ?UserCredentialsResponse {
        $select = <<<SQL
            SELECT uc.id, uc.uuid, uc.active, uc.email, uc.blocked, uc.status, tm.tenant_id, uc.username
            FROM user_credentials uc
            inner join user_profile up on uc.id = up.user_id
            inner join tenant_memberships tm on tm.user_id = uc.id
            inner join tenants t on t.id = tm.tenant_id
            inner join business b on b.tenant_id = t.id
        SQL;

        $where = ' WHERE uc.uuid = ?';

        $user = $this->scopedQuery($select . $where, [$uuid], false)[0] ?? null;

        if (!$user) {
            return null;
        }

        $user = Hydrator::hydrate(UserCredentialsResponse::class, $user);

        return $user;
    }

    /**
     *
     * @param string $uuid
     * @return array<Addresses>|null
     */
    public function addresses(string $uuid): ?array {
        $select = <<<SQL
            select ua.*
            FROM addresses ua
            inner join user_credentials uc on uc.id = ua.owner_id AND ua.owner_type_id = 1
            inner join user_profile up on uc.id = up.user_id
            inner join tenant_memberships tm on tm.user_id = uc.id
            inner join tenants t on t.id = tm.tenant_id
            inner join business b on b.tenant_id = t.id
        SQL;

        $where = ' WHERE uc.uuid = ?';

        $user = $this->scopedQuery($select . $where, [$uuid], false) ?? null;

        if (!$user) {
            return null;
        }

        return Hydrator::hydrateMany(Addresses::class, $user);
    }

    /**
     *
     * @param string $uuid
     * @return Contacts[]|null
     */
    public function contacts(string $uuid): ?array {
        $select = <<<SQL
            select ucon.*
            FROM contacts ucon
            inner join user_credentials uc on uc.id = ucon.owner_id and ucon.owner_type_id = 1
            inner join user_profile up on uc.id = up.user_id
            inner join tenant_memberships tm on tm.user_id = uc.id
            inner join tenants t on t.id = tm.tenant_id
            inner join business b on b.tenant_id = t.id
        SQL;

        $where = ' WHERE uc.uuid = ?';

        $user = $this->scopedQuery($select . $where, [$uuid], false) ?? null;

        if (!$user) {
            return null;
        }

        return Hydrator::hydrateMany(Contacts::class, $user);
    }

    /**
     *
     * @param string $uuid
     * @return UserConsents[]|null
     */
    public function consents(string $uuid): ?array {
        $select = <<<SQL
            select ucon.*
            FROM user_consents ucon
            inner join user_credentials uc on uc.id = ucon.user_id
            inner join user_profile up on uc.id = up.user_id
            inner join tenant_memberships tm on tm.user_id = uc.id
            inner join tenants t on t.id = tm.tenant_id
            inner join business b on b.tenant_id = t.id
        SQL;

        $where = ' WHERE uc.uuid = ?';

        $user = $this->scopedQuery($select . $where, [$uuid], false) ?? null;

        if (!$user) {
            return null;
        }

        return Hydrator::hydrateMany(UserConsents::class, $user);
    }

    public function sensitive(string $uuid): ?UserSensitive {
        $select = <<<SQL
            select us.*
            FROM user_sensitive us
            inner join user_credentials uc on uc.id = us.user_id
            inner join user_profile up on uc.id = up.user_id
            inner join tenant_memberships tm on tm.user_id = uc.id
            inner join tenants t on t.id = tm.tenant_id
            inner join business b on b.tenant_id = t.id
        SQL;

        $where = ' WHERE uc.uuid = ?';

        $user = $this->scopedQuery($select . $where, [$uuid], false)[0] ?? null;

        if (!$user) {
            return null;
        }

        return Hydrator::hydrate(UserSensitive::class, $user);
    }

    public function education(string $uuid): ?array {
        $select = <<<SQL
            SELECT ue.*
            FROM user_education ue
            inner join user_credentials uc on uc.id = ue.user_id
            inner join user_profile up on uc.id = up.user_id
            inner join tenant_memberships tm on tm.user_id = uc.id
            inner join tenants t on t.id = tm.tenant_id
            inner join business b on b.tenant_id = t.id
        SQL;

        $where = ' WHERE uc.uuid = ?';

        $user = $this->scopedQuery($select . $where, [$uuid], false) ?? null;

        if (!$user) {
            return null;
        }

        return Hydrator::hydrateMany(UserEducation::class, $user);
    }

    public function deactivateAddresses(string $uuid ){
        $sql = <<<SQL
            UPDATE addresses
            SET active = 0
            WHERE owner_type_id = 1 AND owner_id IN (
                SELECT uc.id
                FROM user_credentials uc
                WHERE uc.uuid = ?
                LIMIT 1
            )
        SQL;

        $result = $this->scopedQuery($sql, [$uuid]);

        return $result;
    }

    public function deactivateContacts(string $uuid ){
        $sql = <<<SQL
            UPDATE contacts
            SET active = 0
            WHERE owner_type_id = 1 AND owner_id IN (
                SELECT uc.id
                FROM user_credentials uc
                WHERE uc.uuid = ?
                LIMIT 1
            )
        SQL;

        $result = $this->scopedQuery($sql, [$uuid]);

        return $result;
    }

    /**
     * @param string|null $uuid
     * @return UserFullResponse[]|null
     */
    public function findFullEntity(?string $uuid): ?array {
        $select = <<<SQL
            SELECT uc.email, up.*,uc.uuid, uc.id, uc.created_at, uc.active, uc.blocked, uc.status as online_status, (select array_agg(upe.slug)
            from user_permissions up2
            inner join permissions upe on up2.permission_id = upe.id
            where up2.user_id = uc.id) "permissions",
            (select array_agg(r.name) from user_roles ur inner join roles r on ur.role_id = r.id where ur.user_id = uc.id ) "roles",
            (select array_agg(uc2.value) from contacts uc2 where uc2.type_id = 1 AND uc2.owner_type_id = 1 and uc2.owner_id = uc.id) "emails",
            (select array_agg(uc2.value) from contacts uc2 where uc2.type_id = 2 AND uc2.owner_type_id = 1 and uc2.owner_id = uc.id) "phones",
            (select array_agg(ua.address) from addresses ua where ua.owner_type_id = 1 and ua.owner_id = uc.id) "addresses",
            b.fantasy_name as organization_name
        SQL;

        $from = <<<SQL
            FROM user_credentials uc
            inner join user_profile up on uc.id = up.user_id
            inner join tenant_memberships tm on tm.user_id = uc.id
            inner join tenants t on t.id = tm.tenant_id
            inner join business b on b.tenant_id = t.id

            SQL;

        $where = 'WHERE uc.uuid = ?';
        $params = [$uuid];

        $user = $this->scopedQuery($select . $from . $where, $params, false) ?? null;
        if (!$user) {
            return null;
        }

        return Hydrator::hydrateMany(UserFullResponse::class, $user);
    }

    public function getUsersByDepartments(?array $departments): ?array{
        $select = <<<SQL
            select distinct uc.id, concat(up.firstname, ' ', up.lastname , ' (' ,uc.username, ') ') as name
        SQL;

        $from = <<<SQL
            from user_credentials uc
            inner join user_profile up on uc.id = up.user_id
            inner join tenant_memberships tm on tm.user_id = uc.id
            left join organization_unit_members oum on oum.user_id = uc.id
        SQL;

        $where = ' WHERE 1 = 1 ';
        $params = [];

        if(isset($departments) && count($departments) > 0){
            $where .= ' AND oum.organization_unit_id IN (';

            $where .= trim(str_repeat('?,', count($departments)), ',');

            $where .= ' ) AND oum.active = 1 and uc.active = 1';
            $params = array_merge($params, $departments);
        }

        if(isset($this->tenant_id) && $this->tenant_id !== '') {
            $where .= ' AND (tm.tenant_id = ?)';
            $params[] = $this->tenant_id;
        }

        $users = $this->scopedQuery($select . $from . $where, $params, false);

        if(!$users){
            return null;
        }

        return [
            'list' => Hydrator::hydrateMany(UsersByDepartmentResponse::class, $users),
            'meta' => null
        ];
    }
}
