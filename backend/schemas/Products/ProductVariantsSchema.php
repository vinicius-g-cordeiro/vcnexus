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
#[ForeignKey(name: 'fk_product_variant_product_id', foreignKeys: ['product_id'], references: 'products', columns: ['id'], actionOnUpdate: false, deleteAction: 'ON DELETE CASCADE', deferred: true)]
final class ProductVariantsSchema extends AbstractSchema
{
    public string $table = 'product_variants';

    #[Column(type: 'bigint')]
    public ?int $product_id;

    #[Column(type: 'char', length: 3)]
    public ?string $currency_code;

    #[Column(type: 'numeric', precision: 19, scale: 2)]
    #[Nullable(nullable: true)]
    public ?float $cost_price;

    #[Column(type: 'numeric', precision: 19, scale: 2)]
    #[Nullable(nullable: true)]
    public ?float $sale_price;

    #[Column(type: 'numeric', precision: 19, scale: 2)]
    #[Nullable(nullable: true)]
    public ?float $weight;

    #[Column(type: 'varchar', length: 255)]
    public ?string $sku;

    #[Column(type: 'varchar', length: 255)]
    public ?string $barcode;
}
