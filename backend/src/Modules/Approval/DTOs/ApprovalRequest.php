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

final class ApprovalRequest implements DataTransferObjectInterface
{
    public function __construct(
        public ?int $approvalId, // This property is used to store the ID of the approval request that is being processed. It is not optional
        public ?int $owner_id,
        public ?int $owner_type_id,
        public ?int $tenant_id,
        public ?int $current_step,
        public ?int $approvalStatus,
        public ?string $reason,
        public ?array $approvingRoles, // This property is used to identify which roles are allowed to approve the request. It is optional and can be null if not provided.
        public ?array $approvingPermissions, // This property is used to identify which user permissions are allowed to approve the request. It is optional and can be null if not provided.
        public ?int $workflow_id,
        public ?int $requested_by,
    ){}

    public function toArray(): array{ return get_object_vars($this); }

    public static function fromArray(array $data): self{
        return new self(
            current_step: isset($data['current_step']) ? (int)$data['current_step'] : null,
            approvalId: isset($data['approvalId']) ? (int)$data['approvalId'] : null,
            owner_id: isset($data['owner_id']) ? (int)$data['owner_id'] : null,
            owner_type_id: isset($data['owner_type_id']) ? (int)$data['owner_type_id'] : null,
            tenant_id: isseT($data['tenant_id']) ? (int)$data['tenant_id'] : null,
            approvalStatus: isset($data['approvalStatus']) ? (int)$data['approvalStatus'] : null,
            reason: isset($data['reason']) ? (string)$data['reason'] : null,
            approvingRoles: isset($data['approvingRoles']) ? (array)$data['approvingRoles'] : null,
            approvingPermissions: isset($data['approvingPermissions']) ? (array)$data['approvingPermissions'] : null,
            workflow_id: isset($data['workflow_id']) ? (int)$data['workflow_id'] : null,
            requested_by: isset($data['requested_by']) ? (int)$data['requested_by'] : null
        );
    }
}
