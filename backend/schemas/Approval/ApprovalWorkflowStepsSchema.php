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
use App\Shared\Schema\Attributes\ForeignKey;

#[ForeignKey(name: 'fk_approvals_workflows_steps_type', foreignKeys: ['approver_type_id'], references: 'approval_types', columns: ['id'], actionOnUpdate: true, deleteAction: 'CASCADE', deferred: true)]
final class ApprovalWorkflowStepsSchema extends AbstractSchema
{
    public string $table = 'approval_workflow_steps';

    #[Column(type: 'smallint')]
    #[Nullable(nullable: false)]
    public ?int $step_order;

    #[Column(type: 'bigint')]
    #[Nullable(nullable: false)]
    public ?int $workflow_id;

    #[Column(type: 'bigint')]
    #[Nullable(nullable: false)]
    public ?int $approver_type_id;

    #[Column(type: 'varchar')]
    #[Nullable(nullable: false)]
    public ?string $approver_ref;

    #[Column(type: 'smallint')]
    #[Nullable(nullable: false)]
    public ?int $requires_all;

}
