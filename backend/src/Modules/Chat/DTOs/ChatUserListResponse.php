<?php

/**
 * @brief
 * @author Vinicius Goncalves Cordeiro <vinicordeirogo@gmail.com> <https://github.com/vinicius-g-cordeiro>
 * @version 1.0
 * @date 2026/09/14
 * @copyright Copyright (c) 2026 - Vinicius Goncalves Cordeiro <vinicordeirogo@gmail.com> <https://github.com/vinicius-g-cordeiro>
 */

declare(strict_types=1);

namespace App\Modules\Chat\DTOs;

use App\Shared\Domain\DataTransferObjectInterface;

final class ChatUserListResponse implements DataTransferObjectInterface
{

    public function __construct(
        public readonly ?int $id,
        public readonly ?string $uuid,
        public readonly ?string $name,
        public readonly ?string $surname,
        public readonly ?string $username,
        public readonly ?int $online_status,
        public readonly ?string $avatar,
        public readonly ?string $last_message
    ) {}

    public function toArray(): array
    {
        return get_object_vars($this);
    }

    public static function fromArray(array $data): self
    {
        return new self(
            isset($data['id']) ? (int) $data['id'] : null,
            isset($data['uuid']) ? $data['uuid'] : null,
            isset($data['name']) ? $data['name'] : null,
            isset($data['surname']) ? $data['surname'] : null,
            isset($data['username']) ? $data['username'] : null,
            isset($data['online_status']) ? (int) $data['online_status'] : null,
            isset($data['avatar']) ? $data['avatar'] : null,
            isset($data['last_message']) ? $data['last_message'] : null,
        );
    }
}
