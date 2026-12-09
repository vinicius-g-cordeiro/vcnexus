<?php
/**
 * GENERATED from App\Schemas\Products\ProductVariantAttributesSchema — do not edit directly. Edit the schema and recompile.
 * @brief
 * @author Vinicius Goncalves Cordeiro <vinicordeirogo@gmail.com> <https://github.com/vinicius-g-cordeiro>
 * @version 1.0.0
 * @copyright Copyright (c) 2026 - Vinicius Goncalves Cordeiro <vinicordeirogo@gmail.com> <https://github.com/vinicius-g-cordeiro>
 */

declare(strict_types=1);

namespace App\Modules\Products\Models;

use App\Shared\Schema\BaseModel;

final class ProductVariantAttributes extends BaseModel
{
    public ?int $id;
    public ?string $uuid;
    public ?int $active;
    public int $attribute_value_id;
    public int $variant_id;
    public ?int $created_by;
    public ?int $updated_by;
    public ?int $deleted_by;
    public ?string $deleted_reason;
    public ?int $tenant_id;
    public function __construct() {}

    public function toArray(): array
    {
        return get_object_vars($this);
    }

    public static function fromArray(array $data): self
    {
        $newObject = new static();
        $newObject->id = isset($data['id']) ? (int) $data['id'] : null;
        $newObject->uuid = isset($data['uuid']) ? $data['uuid'] : null;
        $newObject->active = isset($data['active']) ? (int) $data['active'] : null;
        $newObject->attribute_value_id = isset($data['attribute_value_id']) ? (int) $data['attribute_value_id'] : null;
        $newObject->variant_id = isset($data['variant_id']) ? (int) $data['variant_id'] : null;
        $newObject->created_by = isset($data['created_by']) ? (int) $data['created_by'] : null;
        $newObject->updated_by = isset($data['updated_by']) ? (int) $data['updated_by'] : null;
        $newObject->deleted_by = isset($data['deleted_by']) ? (int) $data['deleted_by'] : null;
        $newObject->deleted_reason = isset($data['deleted_reason']) ? $data['deleted_reason'] : null;
        $newObject->tenant_id = isset($data['tenant_id']) ? (int) $data['tenant_id'] : null;
        return $newObject;
    }
}