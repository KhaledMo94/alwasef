<?php

namespace App\DTOs;

readonly class KioskLoginDTO
{
    public function __construct(
        public string $email,
        public string $password,
    ) {}
}
