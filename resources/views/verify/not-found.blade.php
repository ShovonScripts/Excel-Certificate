@extends('verify.layout')

@section('title', 'NOT FOUND — ' . $school['name'])

@section('styles')
    <style>
        .nf-frame {
            border: 1.5px solid #000000;
            background: #FFFFFF;
            max-width: 760px;
            margin: 0 auto;
        }

        .nf-top {
            padding: 16px 32px;
            border-bottom: 1px solid var(--line);
            background: #F7F7F7;
            font-family: var(--font-mono);
            font-size: 11px;
            letter-spacing: 0.14em;
            text-transform: uppercase;
            color: var(--ink-2);
            display: flex;
            justify-content: space-between;
        }

        .nf-body {
            padding: 48px 32px;
        }

        .nf-code {
            font-family: var(--font-mono);
            font-size: 13px;
            color: var(--ink-3);
            letter-spacing: 0.1em;
            margin-bottom: 10px;
        }

        .nf-title {
            font-family: var(--font-display);
            font-size: clamp(2.2rem, 4.5vw, 3.4rem);
            font-weight: 700;
            letter-spacing: -0.035em;
            color: #000000;
            line-height: 1.05;
            margin-bottom: 18px;
        }

        .nf-query {
            display: inline-block;
            padding: 10px 16px;
            border: 1px solid #000000;
            background: #F7F7F7;
            font-family: var(--font-mono);
            font-size: 14px;
            color: #000000;
            margin-bottom: 24px;
            word-break: break-all;
        }

        .nf-list {
            list-style: none;
            display: flex;
            flex-direction: column;
            gap: 8px;
            font-family: var(--font-mono);
            font-size: 12px;
            color: var(--ink-3);
        }

        .nf-list li::before {
            content: "— ";
            color: var(--ink-2);
        }

        .nf-actions {
            padding: 20px 32px;
            border-top: 1px solid var(--line);
            background: #F7F7F7;
            display: flex;
            justify-content: space-between;
            gap: 12px;
            flex-wrap: wrap;
        }

        @media (max-width: 680px) {
            .nf-top, .nf-body, .nf-actions { padding: 20px; }
            .bw-btn { width: 100%; }
        }
    </style>
@endsection

@section('content')
<article class="nf-frame">
    <div class="nf-top">
        <span>Query Result</span>
        <span>HTTP 404 // UNVERIFIED</span>
    </div>

    <div class="nf-body">
        <div class="nf-code">[ NO MATCHING ENTRY ]</div>
        <h1 class="nf-title">Record Not Found.</h1>
        <div class="nf-query">{{ $code ?? '—' }}</div>

        <ul class="nf-list">
            <li>Confirm the serial number or QR code URL contains no typos.</li>
            <li>Unissued draft certificates are excluded from the public registry.</li>
        </ul>
    </div>

    <div class="nf-actions">
        <a href="{{ route('verify.form') }}" class="bw-btn bw-btn-solid">New Lookup</a>
        <a href="{{ $school['website'] ?? config('school.website', 'https://exceleducation.com.bd') }}" target="_blank" rel="noopener noreferrer" class="bw-btn">
            Official Site &nearr;
        </a>
    </div>
</article>
@endsection
