@if(config('services.recaptcha.enabled') && config('services.recaptcha.site_key') && config('services.recaptcha.secret_key'))
    <div class="form-group" style="margin-top: 0.25rem;">
        <div class="g-recaptcha" data-sitekey="{{ config('services.recaptcha.site_key') }}" data-theme="light" data-size="normal"></div>
        @error('g-recaptcha-response')
            <div class="message error" style="margin-top: 0.5rem;">{{ $message }}</div>
        @enderror
        @error('captcha')
            <div class="message error" style="margin-top: 0.5rem;">{{ $message }}</div>
        @enderror
    </div>

    @once
        @push('scripts')
            <script src="https://www.google.com/recaptcha/api.js?hl=es" async defer></script>
        @endpush
    @endonce
@endif
