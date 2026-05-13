public function rules(): array
{
    return [
        'username' => ['required', 'string'],
        'password' => ['required', 'string'],
    ];
}

public function authenticate(): void
{
    $this->ensureIsNotRateLimited();
    if (! Auth::attempt($this->only('username', 'password'), $this->boolean('remember'))) {
        RateLimiter::hit($this->throttleKey());
        throw ValidationException::withMessages([
            'username' => __('auth.failed'),
        ]);
    }
    RateLimiter::clear($this->throttleKey());
}