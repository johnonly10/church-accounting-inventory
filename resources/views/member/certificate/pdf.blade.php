{{-- Printed with dompdf on one landscape A4 page: simple CSS only, no flex or grid. --}}
@php
    $nameLength = Str::length($certificate->user->name);
    $description = Str::limit(Str::squish((string) $certificate->description), 420);
@endphp
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Certificate of Completion - {{ $certificate->name }}</title>
    <style>
        @page {
            margin: 0;
        }

        body {
            margin: 0;
            color: #1e1b4b;
            font-family: 'DejaVu Serif', serif;
            text-align: center;
        }

        .frame,
        .line {
            position: fixed;
        }

        .frame {
            top: 9mm;
            right: 9mm;
            bottom: 9mm;
            left: 9mm;
            border: 1.6mm solid #4338ca;
        }

        .line {
            top: 13mm;
            right: 13mm;
            bottom: 13mm;
            left: 13mm;
            border: .4mm solid #f59e0b;
        }

        .content {
            padding: 20mm 34mm 0;
        }

        .logo {
            width: 35mm;
        }

        .church {
            margin-top: 2mm;
            font-size: 15pt;
            font-weight: bold;
        }

        h1 {
            margin: 6mm 0 0;
            color: #4338ca;
            font-size: 31pt;
            font-weight: bold;
            line-height: 1.1;
        }

        .small {
            margin-top: 6mm;
            color: #4b5563;
            font-size: 11.5pt;
        }

        .name {
            margin: 3mm auto 0;
            padding-bottom: 2mm;
            border-bottom: .3mm solid #f59e0b;
            font-weight: bold;
            line-height: 1.15;
        }

        .module {
            margin-top: 2mm;
            font-size: 18pt;
            font-weight: bold;
        }

        .description {
            margin-top: 2mm;
            color: #374151;
            line-height: 1.4;
        }

        .date {
            position: fixed;
            right: 0;
            bottom: 19mm;
            left: 0;
            color: #4b5563;
            font-size: 11pt;
        }
    </style>
</head>

<body>
    <div class="frame"></div>
    <div class="line"></div>

    <div class="date">Completed on {{ $certificate->earnedDate() }}</div>

    <div class="content">
        <img class="logo" src="{{ public_path('Images/Default/logo-small.webp') }}" alt="">
        <div class="church">Emmanuel World Mission Church</div>

        <h1>Certificate of Completion</h1>

        <div class="small">This certifies that</div>
        <div class="name" style="font-size: {{ $nameLength > 60 ? 14 : ($nameLength > 32 ? 19 : 27) }}pt">{{ $certificate->user->name }}</div>

        <div class="small">has completed all the lessons and passed the quizzes of</div>
        <div class="module">{{ $certificate->name }}</div>
        @if ($description)
            <div class="description" style="font-size: {{ Str::length($description) > 220 ? 9 : 11 }}pt">{{ $description }}</div>
        @endif
    </div>
</body>

</html>
