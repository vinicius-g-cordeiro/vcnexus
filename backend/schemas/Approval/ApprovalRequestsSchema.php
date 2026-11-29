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
use App\Shared\Schema\Attributes\Timestamps;
use App\Shared\Schema\Attributes\TenantScoped;

#[ForeignKey(name: 'fk_approval_requests_ownable_types', foreignKeys: ['owner_type_id'], references: 'ownable_types', columns: ['id'], actionOnUpdate: true, deleteAction: 'CASCADE', deferred: true)]
#[ForeignKey(name: 'fk_approval_requests_workflows', foreignKeys: ['workflow_id'], references: 'approval_workflows', columns: ['id'], actionOnUpdate: true, deleteAction: 'CASCADE', deferred: true)]
#[ForeignKey(name: 'fk_approval_requests_users', foreignKeys: ['requested_by'], references: 'user_credentials', columns: ['id'], actionOnUpdate: true, deleteAction: 'CASCADE', deferred: true)]
#[ForeignKey(name: 'fk_approval_requests_tenants', foreignKeys: ['tenant_id'], references: 'tenants', columns: ['id'], actionOnUpdate: true, deleteAction: 'CASCADE', deferred: true)]
#[ForeignKey(name: 'fk_approval_requests_approval_status', foreignKeys: ['status_id'], references: 'approval_statuses', columns: ['id'], actionOnUpdate: true, deleteAction: 'CASCADE', deferred: true)]
#[TenantScoped(tenant_id: 'tenant_id', nullable: true)]
#[Auditable()]
#[Timestamps(created_at: 'created_at', updated_at: 'updated_at', deleted_at: 'deleted_at')]
final class ApprovalRequestsSchema extends AbstractSchema
{
    public string $table = 'approval_requests';

    #[Column(type: 'bigint')]
    #[Nullable(nullable: false)]
    public ?int $workflow_id;

    #[Column(type: 'bigint')]
    #[Nullable(nullable: false)]
    public ?int $owner_type_id;

    #[Column(type: 'bigint')]
    #[Nullable(nullable: false)]
    public ?int $owner_id;

    #[Column(type: 'uuid')]
    #[Nullable(nullable: true)]
    public ?string $owner_uuid;

    #[Column(type: 'bigint')]
    #[Nullable(nullable: false)]
    public ?int $requested_by;

    #[Column(type: 'smallint', default: 1)]
    #[Nullable(nullable: true)]
    public ?int $current_step;

    #[Column(type: 'bigint', default: 1)]
    #[Nullable(nullable: false)]
    public ?int $status_id;

    #[Column(type: 'timestamp')]
    #[Nullable(nullable: true)]
    public ?string $resolved_at;

}
