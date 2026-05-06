<?php

declare(strict_types=1);

namespace App\Dto;

use Symfony\Component\Validator\Constraints as Assert;

readonly class UserRegistrationDto
{
    public function __construct(
        #[Assert\NotBlank(message: 'Email cannot be blank.')]
        #[Assert\Email(message: 'Invalid email format.')]
        public string $email,

        #[Assert\NotBlank]
        #[Assert\Length(min: 8, minMessage: 'Password must be at least 8 characters.')]
        public string $password,
    ) {}
}
