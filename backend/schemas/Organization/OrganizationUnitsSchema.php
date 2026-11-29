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
use App\Shared\Schema\Attributes\Nullable;
use App\Shared\Schema\Attributes\Auditable;
use App\Shared\Schema\Attributes\ForeignKey;
use App\Shared\Schema\Attributes\Timestamps;
use App\Shared\Schema\Attributes\TenantScoped;

#[Timestamps(created_at: 'created_at', updated_at: 'updated_at', deleted_at: 'deleted_at')]
#[Auditable(created_by: 'created_by', updated_by: 'updated_by', deleted_by: 'deleted_by', deleted_reason: 'deleted_reason')]
#[TenantScoped(tenant_id: 'tenant_id', nullable: false)]
#[ForeignKey(name: 'fk_organization_unit_owner_types', foreignKeys: ['owner_type_id'], references: 'ownable_types', columns: ['id'], actionOnUpdate: false, deleteAction: 'SET NULL', deferred: true)]
#[ForeignKey(name: 'fk_organization_unit_parent_id', foreignKeys: ['parent_id'], references: 'organization_units', columns: ['id'], actionOnUpdate: false, deleteAction: 'SET NULL', deferred: true)]
final class OrganizationUnitsSchema extends AbstractSchema
{
    public string $table = 'organization_units';

    #[Column(type: 'varchar', length: 100)]
    #[Nullable(nullable: false)]
    public string $name;

    #[Column(type: 'varchar', length: 100)]
    #[Nullable(nullable: false)]
    public ?string $description;

    #[Column(type: 'bigint')]
    #[Nullable(nullable: true)]
    public ?int $owner_type_id;

    #[Column(type: 'bigint')]
    #[Nullable(nullable: true)]
    public ?int $parent_id;

}
