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

#[ForeignKey(name: 'fk_approval_decisions_users', foreignKeys: ['approver_id'], references: 'user_credentials', columns: ['id'], actionOnUpdate: true, deleteAction: 'CASCADE', deferred: true)]
final class ApprovalDecisionsSchema extends AbstractSchema
{
    public string $table = 'approval_decisions';

    #[Column(type: 'bigint')]
    #[Nullable(nullable: false)]
    public ?int $approval_request_id;

    #[Column(type: 'bigint')]
    #[Nullable(nullable: false)]
    public ?int $step_order;

    #[Column(type: 'bigint')]
    #[Nullable(nullable: false)]
    public ?int $approver_id;

    #[Column(type: 'bigint')]
    #[Nullable(nullable: false)]
    public ?int $decision_id;

    #[Column(type: 'varchar')]
    #[Nullable(nullable: true)]
    public ?string $comment;

    #[Column(type: 'timestamp', default: 'now()')]
    #[Nullable(nullable: false)]
    public ?int $decided_at;

}
