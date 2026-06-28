<?php

namespace App\DTOs;

readonly class KioskLogoutDTO
{
    public function __construct(
        public string $password,
    ) {}
}
