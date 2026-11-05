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

use Symfony\Component\Validator\Constraints as Assert;
use App\Shared\Domain\DataTransferObjectInterface;

final class DocumentStoreContext implements DataTransferObjectInterface {

    public function __construct(
        #[Assert\NotBlank(message: 'Files cannot be empty')]
        #[Assert\Type(type:'array')]
        public ?array $files,
        #[Assert\NotBlank(message:'Post data cannot be empty')]
        #[Assert\Type(type:'array')]
        public ?array $post
    )
    {}

    public function toArray(): array {
        return get_object_vars($this);
    }

    public static function fromArray(array $data): self {
        return new self(
            files: $data['files'] ?? null,
            post: $data['post'] ?? null
        );
    }
}
