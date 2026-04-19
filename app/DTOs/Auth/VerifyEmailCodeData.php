<?php

namespace App\DTOs\Auth;

final readonly class VerifyEmailCodeData
{
    public function __construct(
        public string $email,
        public string $code,
    ) {
    }

    /**
     * @param  array{email:string,code:string}  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            email: $data['email'],
            code: $data['code'],
        );
    }
}
