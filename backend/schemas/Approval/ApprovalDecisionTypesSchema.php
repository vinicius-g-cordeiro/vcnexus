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
use App\Shared\Schema\Attributes\Comment;
use App\Shared\Schema\Attributes\Nullable;

final class ApprovalDecisionTypesSchema extends AbstractSchema
{
    public string $table = 'approval_decision_types';

    #[Column(type: 'varchar', length: 100, default: null)]
    #[Nullable(nullable: false)]
    #[Comment(comment: 'eg: pending, approved, rejected, cancelled')]
    public ?string $code;

    #[Column(type: 'varchar', length: 100, default: null)]
    #[Nullable(nullable: false)]
    public ?string $label;

    #[Column(type: 'varchar', length: 100, default: null)]
    #[Nullable(nullable: false)]
    public ?string $description;
}
