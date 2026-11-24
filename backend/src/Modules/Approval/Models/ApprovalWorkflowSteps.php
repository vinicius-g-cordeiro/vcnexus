<?php
/**
 * GENERATED from App\Schemas\Approval\ApprovalWorkflowStepsSchema — do not edit directly. Edit the schema and recompile.
 * @brief
 * @author Vinicius Goncalves Cordeiro <vinicordeirogo@gmail.com> <https://github.com/vinicius-g-cordeiro>
 * @version 1.0.0
 * @copyright Copyright (c) 2026 - Vinicius Goncalves Cordeiro <vinicordeirogo@gmail.com> <https://github.com/vinicius-g-cordeiro>
 */

declare(strict_types=1);

namespace App\Modules\Approval\Models;

use App\Shared\Schema\BaseModel;

final class ApprovalWorkflowSteps extends BaseModel
{
    public ?int $id;
    public ?string $uuid;
    public ?int $active;
    public int $step_order;
    public int $workflow_id;
    public int $approver_type_id;
    public string $approver_ref;
    public int $requires_all;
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
        $newObject->step_order = isset($data['step_order']) ? (int) $data['step_order'] : null;
        $newObject->workflow_id = isset($data['workflow_id']) ? (int) $data['workflow_id'] : null;
        $newObject->approver_type_id = isset($data['approver_type_id']) ? (int) $data['approver_type_id'] : null;
        $newObject->approver_ref = isset($data['approver_ref']) ? $data['approver_ref'] : null;
        $newObject->requires_all = isset($data['requires_all']) ? (int) $data['requires_all'] : null;
        return $newObject;
    }
}