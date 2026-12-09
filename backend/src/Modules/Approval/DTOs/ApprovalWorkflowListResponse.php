<?php
/**
 * GENERATED from App\Schemas\Approval\ApprovalWorkflowsSchema — do not edit directly. Edit the schema and recompile.
 * @brief
 * @author Vinicius Goncalves Cordeiro <vinicordeirogo@gmail.com> <https://github.com/vinicius-g-cordeiro>
 * @version 1.0.0
 * @copyright Copyright (c) 2026 - Vinicius Goncalves Cordeiro <vinicordeirogo@gmail.com> <https://github.com/vinicius-g-cordeiro>
 */

declare(strict_types=1);

namespace App\Modules\Approval\DTOs;

use App\Shared\Domain\DataTransferObjectInterface;

final class ApprovalWorkflowListResponse implements DataTransferObjectInterface
{

    public function __construct(public ?int $id,
        public ?string $uuid,
        public ?int $active,
        public string $name,
        public ?string $created_by,
        public ?string $updated_by,
        public ?string $organization_name,
        public ?string $description,
        public ?int $tenant_id
        ) {}

    public function toArray(): array{ return get_object_vars($this); }

    public static function fromArray(array $data): self
    {
        $newObject = new static();
        $newObject->id = $data['id'] ?? null;
        $newObject->uuid = $data['uuid'] ?? null;
        $newObject->active = isset($data['active']) ? (int) $data['active'] : null;
        $newObject->name = $data['name'] ?? '';
        $newObject->created_by = $data['created_by'] ?? null;
        $newObject->updated_by = $data['updated_by'] ?? null;
        $newObject->organization_name = $data['organization_name'] ?? null;
        $newObject->description = $data['description'] ?? null;
        $newObject->tenant_id = isset($data['tenant_id']) ? (int)$data['tenant_id'] : null;
        return $newObject;
    }
}
