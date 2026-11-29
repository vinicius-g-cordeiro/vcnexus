<?php

/**
 * @brief
 * @author Vinicius Goncalves Cordeiro <vinicordeirogo@gmail.com> <https://github.com/vinicius-g-cordeiro>
 * @version 1.0
 * @date 2026/09/14
 * @copyright Copyright (c) 2026 - Vinicius Goncalves Cordeiro <vinicordeirogo@gmail.com> <https://github.com/vinicius-g-cordeiro>
 */

declare(strict_types=1);

namespace App\Schemas\Organization;

use App\Schemas\AbstractSchema;
use App\Shared\Schema\Attributes\Column;
use App\Shared\Schema\Attributes\Comment;
use App\Shared\Schema\Attributes\Nullable;
use App\Shared\Schema\Attributes\ForeignKey;

#[ForeignKey(name: 'fk_organization_unit_member_organizationunit_key', foreignKeys: ['organization_unit_id'], references: 'organization_units', columns: ['id'], actionOnUpdate: false, deleteAction: 'SET NULL', deferred: true)]
#[ForeignKey(name: 'fk_organization_unit_member_user_credentials_key', foreignKeys: ['user_id'], references: 'user_credentials', columns: ['id'], actionOnUpdate: false, deleteAction: 'SET NULL', deferred: true)]
final class OrganizationUnitMembersSchema extends AbstractSchema
{
    public string $table = 'organization_unit_members';

    #[Column(type: 'smallint', length: 1)]
    #[Nullable(nullable: true)]
    #[Comment(comment: 'Marks as the head of the unit, for example: the manager of the team or division.')]
    public ?int $is_head;

    #[Column(type: 'bigint')]
    #[Nullable(nullable: false)]
    public ?int $user_id;

    #[Column(type: 'bigint')]
    #[Nullable(nullable: false)]
    public ?int $organization_unit_id;
}
