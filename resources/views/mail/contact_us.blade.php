<x-mail::message>
# New Study Enquiry

Name: {{ $contact['name'] ?? '' }}

Email: {{ $contact['email'] ?? '' }}

Mobile: {{ $contact['mobile'] ?? '' }}

Country: {{ $contact['country'] ?? '' }}

Intake: {{ $contact['intake'] ?? '' }}

Preferred course: {{ $contact['preferred_course'] ?? '' }}

Message:

{{ $contact['message'] ?? '' }}

Thanks,<br>
{{ config('app.name') }}
</x-mail::message>
