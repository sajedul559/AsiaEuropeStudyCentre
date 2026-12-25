<x-mail::message>
# Confirm Your Newsletter Subscription

Click the button below to verify your subscription:

<x-mail::button :url="{{ $verify_link }}">
Verify Subscription
</x-mail::button>

Thanks,<br>
{{ config('app.name') }}
</x-mail::message>
