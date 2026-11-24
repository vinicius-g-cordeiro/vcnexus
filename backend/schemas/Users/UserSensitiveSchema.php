<?php

/**
 * @brief
 * @author Vinicius Goncalves Cordeiro <vinicordeirogo@gmail.com> <https://github.com/vinicius-g-cordeiro>
 * @version 1.0
 * @date 2026/09/14
 * @copyright Copyright (c) 2026 - Vinicius Goncalves Cordeiro <vinicordeirogo@gmail.com> <https://github.com/vinicius-g-cordeiro>
 */

declare(strict_types=1);

namespace App\Schemas\Users;

use App\Schemas\AbstractSchema;
use App\Shared\Schema\Attributes\Column;
use App\Shared\Schema\Attributes\Comment;
use App\Shared\Schema\Attributes\Nullable;
use App\Shared\Schema\Attributes\ForeignKey;
use App\Shared\Schema\Attributes\Timestamps;

#[ForeignKey(name: 'fk_user_sensitive_user_credentials', foreignKeys: ['user_id'], references: 'user_credentials', columns: ['id'], actionOnUpdate: false, deleteAction: 'CASCADE', deferred: true)]
#[Timestamps(created_at: null, updated_at: 'updated_at', deleted_at: null)]
final class UserSensitiveSchema extends AbstractSchema
{
    public string $table = 'user_sensitive';

    #[Column(type: 'bigint')]
    public readonly int $user_id;

    #[Column(type: 'varchar', length: 100)]
    #[Nullable(nullable: true)]
    public readonly ?string $socialname;

    #[Column(type: 'smallint')]
    #[Nullable(nullable: true)]
    #[Comment(comment: 'see: gender table')]
    public readonly ?int $gender_id;

    #[Column(type: 'smallint', length: 1)]
    #[Nullable(nullable: true)]
    #[Comment(comment: 'see: religions table')]
    public readonly ?int $religion_id;

    #[Column(type: 'smallint', length: 1)]
    #[Nullable(nullable: true)]
    #[Comment(comment: 'see: ethnicity table')]
    public readonly ?int $ethnicity_id;

    #[Column(type: 'smallint', length: 1)]
    #[Nullable(nullable: true)]
    #[Comment(comment: 'see: nationality table')]
    public readonly ?int $nationality_id;

    #[Column(type: 'smallint', length: 1, default: null)]
    #[Nullable(nullable: true)]
    #[Comment(comment: '1 = Single, 2 = Married, 3 = Divorced, 4 = Widowed, 5 = Stable Union, 6 = Others, null = Unknown, see: marital_status table')]
    public readonly ?int $marital_status_id;

    #[Column(type: 'smallint', length: 1)]
    #[Nullable(nullable: true)]
    #[Comment(comment: 'see: sexual_orientation table')]
    public readonly ?int $sexual_orientation_id;

    #[Column(type: 'smallint', length: 1)]
    #[Nullable(nullable: true)]
    #[Comment(comment: 'see: disabilities table')]
    public readonly ?int $disability_id;

}
