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

final class ApprovalListResponse implements DataTransferObjectInterface
{
    public function __construct(
            public ?int $id,
            public ?string $uuid,
            public ?int $active,
            public string $workflow_name,
            public string $owner_type,
            public string $requested_by,
            public ?int $current_step,
            public string $status,
            public ?string $created_at,
            public ?int $created_by,
    ){}

    public function toArray(): array{ return get_object_vars($this); }

    public static function fromArray(array $data): self{
        return new self(
            id: isset($id) ? $data['id'] : null,
            uuid: isset($uuid) ? $data['uuid'] : null,
            active: isset($active) ? $data['active'] : null,
            workflow_name: isset($workflow_name) ? $data['workflow_name'] : null,
            owner_type: isset($owner_type) ? $data['owner_type'] : null,
            requested_by: isset($requested_by) ? $data['requested_by'] : null,
            current_step: isset($current_step) ? $data['current_step'] : null,
            status: isset($status) ? $data['status'] : null,
            created_at: isset($created_at) ? $data['created_at'] : null,
            created_by: isset($created_by) ? $data['created_by'] : null,
        );
    }
}
