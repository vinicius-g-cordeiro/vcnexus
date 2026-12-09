<?php

/**
 * @brief
 * @author Vinicius Goncalves Cordeiro <vinicordeirogo@gmail.com> <https://github.com/vinicius-g-cordeiro>
 * @version 1.0
 * @date 2026/09/14
 * @copyright Copyright (c) 2026 - Vinicius Goncalves Cordeiro <vinicordeirogo@gmail.com> <https://github.com/vinicius-g-cordeiro>
 */

declare(strict_types=1);

namespace App\Schemas\Approval;

use App\Schemas\AbstractSchema;
use App\Shared\Schema\Attributes\Column;
use App\Shared\Schema\Attributes\Nullable;
use App\Shared\Schema\Attributes\Auditable;
use App\Shared\Schema\Attributes\ForeignKey;
use App\Shared\Schema\Attributes\TenantScoped;

#[ForeignKey(name: 'fk_approval_workflows_tenants', foreignKeys: ['tenant_id'], references: 'tenants', columns: ['id'], actionOnUpdate: true, deleteAction: 'CASCADE', deferred: true)]
#[ForeignKey(name: 'fk_approval_ownable_types', foreignKeys: ['owner_type_id'], references: 'ownable_types', columns: ['id'], actionOnUpdate: true, deleteAction: 'CASCADE', deferred: true)]
#[TenantScoped(tenant_id: 'tenant_id', nullable: true)]
#[Auditable()]
final class ApprovalWorkflowsSchema extends AbstractSchema
{
    public string $table = 'approval_workflows';

    #[Column(type: 'varchar', length: 150)]
    #[Nullable(nullable: false)]
    public ?string $name;

    #[Column(type: 'varchar', length: 500)]
    #[Nullable(nullable: true)]
    public ?string $description;

    #[Column(type: 'bigint')]
    #[Nullable(nullable: false)]
    public ?int $owner_type_id;

}
