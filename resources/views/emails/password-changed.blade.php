@component('mail::message')
# Password Updated

Hi {{ $user->name }},

This is a confirmation that your password was successfully changed on {{ now()->format('d M, Y h:i A') }}.

If you didn’t make this change, please reset your password immediately or contact support.

@component('mail::button', ['url' => route('settings.index')])
View Account Settings
@endcomponent

Thanks,<br>
{{ config('app.name') }}
@endcomponent
