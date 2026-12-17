<?php

namespace Accounts\Sessions;

use Legaci\Http\Input;
use Legaci\Validation\Rules\Email;
use Legaci\Validation\Rules\Length;
use Legaci\Validation\Rules\Required;
use Legaci\Validation\Rules\Trim;

final class LoginInput implements Input
{
    public function __construct(
        #[Trim, Required(message: 'Enter your email address.'), Email]
        public string $email,
        #[Required(message: 'Enter your password.'), Length(min: 1, message: 'Enter your password.')]
        public string $password,
    ) {
    }
}
