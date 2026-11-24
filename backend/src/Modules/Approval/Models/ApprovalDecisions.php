<?php
/**
 * GENERATED from App\Schemas\Approval\ApprovalDecisionsSchema — do not edit directly. Edit the schema and recompile.
 * @brief
 * @author Vinicius Goncalves Cordeiro <vinicordeirogo@gmail.com> <https://github.com/vinicius-g-cordeiro>
 * @version 1.0.0
 * @copyright Copyright (c) 2026 - Vinicius Goncalves Cordeiro <vinicordeirogo@gmail.com> <https://github.com/vinicius-g-cordeiro>
 */

declare(strict_types=1);

namespace App\Modules\Approval\Models;

use App\Shared\Schema\BaseModel;

final class ApprovalDecisions extends BaseModel
{
    public ?int $id;
    public ?string $uuid;
    public ?int $active;
    public int $approval_request_id;
    public int $step_order;
    public int $approver_id;
    public int $decision_id;
    public ?string $comment;
    public string $decided_at;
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
        $newObject->approval_request_id = isset($data['approval_request_id']) ? (int) $data['approval_request_id'] : null;
        $newObject->step_order = isset($data['step_order']) ? (int) $data['step_order'] : null;
        $newObject->approver_id = isset($data['approver_id']) ? (int) $data['approver_id'] : null;
        $newObject->decision_id = isset($data['decision_id']) ? (int) $data['decision_id'] : null;
        $newObject->comment = isset($data['comment']) ? $data['comment'] : null;
        $newObject->decided_at = isset($data['decided_at']) ? $data['decided_at'] : null;
        return $newObject;
    }
}