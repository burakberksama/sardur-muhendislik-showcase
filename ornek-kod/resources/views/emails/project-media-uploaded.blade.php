<x-mail::message>
# Merhaba{{ $contactName ? ' ' . $contactName : '' }},

**{{ $project->hotel->name }}** için yapılan temizliğin öncesi ve sonrası görselleri sisteme yüklendi.

<x-mail::panel>
**Temizlik:** {{ $project->title }}<br>
**Tarih:** {{ $project->work_date->format('d.m.Y') }}<br>
**Öncesi:** {{ $beforeCount }} medya<br>
**Sonrası:** {{ $afterCount }} medya
</x-mail::panel>

Görselleri müşteri panelinden inceleyebilir ve indirebilirsiniz.

<x-mail::button :url="$url">
Görselleri İncele
</x-mail::button>

Saygılarımızla,<br>
Sardur Mühendislik
</x-mail::message>
