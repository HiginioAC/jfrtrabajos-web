<?php

namespace App\Http\Requests;

use Illuminate\Auth\Events\Lockout;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class EntrarRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
        ];
    }

    public function attributes(): array
    {
        return ['email' => 'correo', 'password' => 'contraseña'];
    }

    /** RN-07: 5 intentos por minuto por correo + IP. */
    public function autenticar(): void
    {
        $llave = Str::transliterate(Str::lower($this->string('email')).'|'.$this->ip());

        if (RateLimiter::tooManyAttempts($llave, 5)) {
            event(new Lockout($this));
            $segundos = RateLimiter::availableIn($llave);

            throw ValidationException::withMessages([
                'email' => "Hiciste muchos intentos. Espera {$segundos} segundos y vuelve a intentarlo.",
            ])->status(429);
        }

        if (! Auth::attempt($this->only('email', 'password'), $this->boolean('recordarme'))) {
            RateLimiter::hit($llave, 60);

            throw ValidationException::withMessages([
                'email' => 'El correo o la contraseña no coinciden. Revísalos e intenta de nuevo.',
            ]);
        }

        RateLimiter::clear($llave);
    }
}
