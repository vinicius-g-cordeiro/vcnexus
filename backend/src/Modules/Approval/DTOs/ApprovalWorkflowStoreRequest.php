<?php

/**
 * @brief
 * @author Vinicius Goncalves Cordeiro <vinicordeirogo@gmail.com> <https://github.com/vinicius-g-cordeiro>
 * @version 1.0
 * @date 2026/09/14
 * @copyright Copyright (c) 2026 - Vinicius Goncalves Cordeiro <vinicordeirogo@gmail.com> <https://github.com/vinicius-g-cordeiro>
 */

declare(strict_types=1);

namespace App\Modules\Approval\DTOs;

use App\Shared\Domain\DataTransferObjectInterface;

final class ApprovalWorkflowStoreRequest implements DataTransferObjectInterface
{
    public function __construct(
        public ?int $owner_type_id,
        public ?string $name,
        public ?string $description,
        public ?int $tenant_id,
        public ?array $steps
    ){}

    public function toArray(): array{ return get_object_vars($this); }

    public static function fromArray(array $data): self{
        return new self(
            owner_type_id: isset($data['owner_type_id']) ? (int)$data['owner_type_id'] : null,
            name: $data['name'] ?? '',
            description: $data['description'] ?? '',
            tenant_id: isset($data['tenant_id']) ? (int)$data['tenant_id'] : null,
            steps: $data['steps'] ?? []
        );
    }
}
