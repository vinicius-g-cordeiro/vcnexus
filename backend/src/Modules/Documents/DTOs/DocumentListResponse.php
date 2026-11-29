<?php

/**
 * @brief
 * @author Vinicius Goncalves Cordeiro <vinicordeirogo@gmail.com> <https://github.com/vinicius-g-cordeiro>
 * @version 1.0
 * @date 2026/09/14
 * @copyright Copyright (c) 2026 - Vinicius Goncalves Cordeiro <vinicordeirogo@gmail.com> <https://github.com/vinicius-g-cordeiro>
 */

declare(strict_types=1);

namespace App\Modules\Documents\DTOs;

use App\Shared\Domain\QueryObjectInterface;

final class DocumentListResponse implements QueryObjectInterface {

    public function __construct(
        public ?int $id,
        public ?string $uuid,
        public ?int $active,
        public string $name,
        public ?string $label,
        public ?string $tags,
        public ?string $slug,
        public string $path,
        public int $type_id,
        public ?int $owner_type_id,
        public ?int $owner_id,
        public ?string $created_at,
        public ?string $updated_at,
        public ?string $deleted_at,
        public ?int $created_by,
        public ?int $updated_by,
        public ?int $deleted_by,
        public ?string $deleted_reason,
        public ?string $type_name,
        public ?string $type_label,
        public ?bool $needs_approval,
        public ?string $approval_status,
    ) {
    }

    public function toArray(): array {
        return get_object_vars($this);
    }

    public static function fromArray(array $data): self {
        return new self(
            id: $data['id'] ?? null,
            uuid: $data['uuid'] ?? null,
            active: isset($data['active']) ? (int) $data['active'] : null,
            name: $data['name'] ?? '',
            label: $data['label'] ?? null,
            tags: $data['tags'] ?? null,
            slug: $data['slug'] ?? null,
            path: $data['path'] ?? null,
            type_id: $data['type'] ?? null,
            owner_type_id: $data['owner_type_id'] ?? null,
            owner_id: $data['owner_id'] ?? null,
            created_at: $data['created_at'] ?? null,
            updated_at: $data['updated_at'] ?? null,
            deleted_at: $data['deleted_at'] ?? null,
            created_by: $data['created_by'] ?? null,
            updated_by: $data['updated_by'] ?? null,
            deleted_by: $data['deleted_by'] ?? null,
            deleted_reason: $data['deleted_reason'] ?? null,
            type_name: $data['type_name'] ?? null,
            type_label: $data['type_label'] ?? null,
            needs_approval: $data['needs_approval'] ?? null,
            approval_status: $data['approval_status'] ?? null
        );
    }
}
