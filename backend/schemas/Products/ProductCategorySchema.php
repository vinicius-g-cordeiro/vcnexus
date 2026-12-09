<?php

/**
 * @brief
 * @author Vinicius Goncalves Cordeiro <vinicordeirogo@gmail.com> <https://github.com/vinicius-g-cordeiro>
 * @version 1.0
 * @date 2026/09/14
 * @copyright Copyright (c) 2026 - Vinicius Goncalves Cordeiro <vinicordeirogo@gmail.com> <https://github.com/vinicius-g-cordeiro>
 */

declare(strict_types=1);

namespace App\Schemas\Products;

use App\Schemas\AbstractSchema;
use App\Shared\Schema\Attributes\Column;
use App\Shared\Schema\Attributes\Nullable;
use App\Shared\Schema\Attributes\Auditable;
use App\Shared\Schema\Attributes\ForeignKey;
use App\Shared\Schema\Attributes\TenantScoped;

#[Auditable(created_by: 'created_by', updated_by: 'updated_by', deleted_by : 'deleted_by', deleted_reason: 'deleted_reason')]
#[TenantScoped(tenant_id: 'tenant_id', nullable: true)]
#[ForeignKey(name: 'fk_product_categories_parent_category_id', foreignKeys: ['parent_id'], references: 'product_categories', columns: ['id'], actionOnUpdate: false, deleteAction: 'ON DELETE CASCADE', deffered: true)]
final class ProductCategorySchema extends AbstractSchema
{
    public string $table = 'product_categories';

    #[Column(type: 'varchar', length: 255)]
    #[Nullable(nullable: false)]
    public ?string $name;

    #[Column(type: 'varchar', length: 150)]
    #[Nullable()]
    public ?string $slug;

    #[Column(type: 'text')]
    #[Nullable()]
    public ?string $description;

    #[Column(type: 'bigint')]
    #[Nullable()]
    public ?int $parent_id;
}
