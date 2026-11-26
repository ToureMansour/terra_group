@props(['id', 'name', 'autocomplete' => 'current-password'])

<div class="password-field">
    <input id="{{ $id }}" name="{{ $name }}" type="password" required autocomplete="{{ $autocomplete }}" {{ $attributes }}>
    <button type="button" class="password-toggle" data-password-toggle aria-controls="{{ $id }}" aria-pressed="false"
        aria-label="{{ __('admin.auth.show_password') }}"
        data-label-show="{{ __('admin.auth.show_password') }}"
        data-label-hide="{{ __('admin.auth.hide_password') }}">
        <svg class="icon-show" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/></svg>
        <svg class="icon-hide" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M17.9 17.9A10.4 10.4 0 0 1 12 19c-6.4 0-10-7-10-7a18.5 18.5 0 0 1 5.1-5.9M9.9 5.2A9.6 9.6 0 0 1 12 5c6.4 0 10 7 10 7a18.6 18.6 0 0 1-2.2 3.2M14.1 14.1a3 3 0 1 1-4.2-4.2"/><path d="M2 2l20 20"/></svg>
    </button>
</div>
