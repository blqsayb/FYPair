<x-mail::message>
# {{ $notification->title }}

{{ $body }}

<x-mail::button :url="config('app.url')" action="primary">
Open FYPair
</x-mail::button>

Thanks,<br>
{{ $appName }} — FSKM, UiTM Jasin
</x-mail::message>
