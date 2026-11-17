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

use App\Shared\Helpers\Utils;
use App\Shared\Domain\DataTransferObjectInterface;

final class DocumentStoreDatabaseContext implements DataTransferObjectInterface {

    public function __construct(
        public ?string $name,
        public ?string $label,
        public ?string $slug,
        public ?string $path,
        public ?string $tags,
        public ?int $type_id,
        public ?int $owner_type_id,
        public ?int $owner_id
    )
    {}

    public function toArray(): array {
        return get_object_vars($this);
    }

    public static function fromArray(array $data): self {
        return new self(
            name: $data['name'] ?? $data['label'] ?? null,
            label: $data['label'] ?? null,
            slug: Utils::slugify(pathinfo(($data['label'] . $data['tags']) ?? '', PATHINFO_FILENAME)),
            path: $data['path'] ?? null,
            tags: $data['tags'] ?? null,
            type_id: $data['type_id'] ?? null,
            owner_type_id: $data['owner_type_id'] ?? null,
            owner_id: $data['owner_id'] ?? null
        );
    }
}

