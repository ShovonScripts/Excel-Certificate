@extends('verify.layout')

@section('title', 'REVOKED — ' . $certificate->certificate_no)

@section('styles')
    <style>
        .doc-frame {
            border: 1.5px dashed #000000;
            background: #FFFFFF;
            max-width: 780px;
            margin: 0 auto;
        }

        .doc-strip-revoked {
            padding: 18px 32px;
            background: repeating-linear-gradient(-45deg, #FFFFFF, #FFFFFF 10px, #EFEFEF 10px, #EFEFEF 20px);
            border-bottom: 1.5px solid #000000;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            flex-wrap: wrap;
        }

        .revoked-badge {
            background: #000000;
            color: #FFFFFF;
            font-family: var(--font-mono);
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.14em;
            text-transform: uppercase;
            padding: 6px 12px;
        }

        .doc-body {
            padding: 40px 32px;
        }

        .doc-title {
            font-family: var(--font-display);
            font-size: clamp(2rem, 4vw, 3rem);
            font-weight: 700;
            letter-spacing: -0.03em;
            color: #000000;
            margin-bottom: 12px;
            line-height: 1.05;
        }

        .doc-lead {
            font-size: 14px;
            color: var(--ink-2);
            margin-bottom: 28px;
            line-height: 1.65;
        }

        .doc-table {
            border-top: 1px solid var(--line);
            margin-bottom: 24px;
        }

        .doc-row {
            display: grid;
            grid-template-columns: 180px minmax(0, 1fr);
            gap: 16px;
            padding: 16px 0;
            border-bottom: 1px solid var(--line);
            font-family: var(--font-mono);
            font-size: 13px;
        }

        .doc-row-key {
            color: var(--ink-3);
            font-size: 11px;
            letter-spacing: 0.12em;
            text-transform: uppercase;
        }

        .doc-row-val {
            color: #000000;
            font-weight: 600;
        }

        .doc-actions {
            padding: 20px 32px;
            border-top: 1px solid var(--line);
            background: #F7F7F7;
            display: flex;
            justify-content: space-between;
            gap: 12px;
            flex-wrap: wrap;
        }

        @media (max-width: 680px) {
            .doc-strip-revoked, .doc-body, .doc-actions { padding: 20px; }
            .doc-row { grid-template-columns: 1fr; gap: 4px; }
            .bw-btn { width: 100%; }
        }
    </style>
@endsection

@section('content')
<article class="doc-frame">
    <div class="doc-strip-revoked">
        <span class="revoked-badge">&#9633; Revoked // 失効</span>
        <span style="font-family: var(--font-mono); font-size: 11px; color: var(--ink-2); letter-spacing: 0.1em; text-transform: uppercase;">
            Invalidated Credential
        </span>
    </div>

    <div class="doc-body">
        <h1 class="doc-title">Certificate Revoked.</h1>
        <p class="doc-lead">
            This credential has been formally invalidated by {{ $school['name'] }}. Student details and academic records are withheld for revoked entries.
        </p>

        <div class="doc-table">
            <div class="doc-row">
                <div class="doc-row-key">Serial No.</div>
                <div class="doc-row-val">{{ $certificate->certificate_no }}</div>
            </div>
            @if ($certificate->revoked_at)
                <div class="doc-row">
                    <div class="doc-row-key">Revoked Date</div>
                    <div class="doc-row-val">{{ $certificate->revoked_at->format('Y-m-d') }}</div>
                </div>
            @endif
            @if ($certificate->revoke_reason)
                <div class="doc-row">
                    <div class="doc-row-key">Reason</div>
                    <div class="doc-row-val">{{ $certificate->revoke_reason }}</div>
                </div>
            @endif
        </div>
    </div>

    <div class="doc-actions">
        <a href="{{ route('verify.form') }}" class="bw-btn bw-btn-solid">New Lookup</a>
        <a href="{{ $school['website'] ?? config('school.website', 'https://exceleducation.com.bd') }}" target="_blank" rel="noopener noreferrer" class="bw-btn">
            Official Site &nearr;
        </a>
    </div>
</article>
@endsection
