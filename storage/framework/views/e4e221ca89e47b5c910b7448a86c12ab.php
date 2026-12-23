<?php $__env->startSection('title', 'VERIFIED — ' . $certificate->certificate_no); ?>

<?php $__env->startSection('styles'); ?>
    <style>
        .doc-frame {
            border: 1.5px solid #000000;
            background: #FFFFFF;
        }

        .doc-strip {
            background: #000000;
            color: #FFFFFF;
            padding: 16px 32px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            flex-wrap: wrap;
        }

        .doc-strip-title {
            font-family: var(--font-mono);
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 0.14em;
            text-transform: uppercase;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .doc-strip-meta {
            font-family: var(--font-mono);
            font-size: 11px;
            font-weight: 600;
            letter-spacing: 0.08em;
            text-transform: uppercase;
        }

        .doc-masthead {
            padding: 36px 32px;
            border-bottom: 1px solid var(--line);
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 24px;
            flex-wrap: wrap;
        }

        .doc-label {
            font-family: var(--font-mono);
            font-size: 10px;
            font-weight: 600;
            letter-spacing: 0.16em;
            text-transform: uppercase;
            color: var(--ink-3);
            margin-bottom: 8px;
        }

        .doc-serial {
            font-family: var(--font-mono);
            font-size: clamp(1.75rem, 3.8vw, 2.75rem);
            font-weight: 700;
            letter-spacing: -0.02em;
            color: #000000;
            line-height: 1.05;
        }

        .doc-issued-box {
            text-align: right;
            font-family: var(--font-mono);
        }

        .doc-issued-date {
            font-size: 16px;
            font-weight: 600;
            color: #000000;
        }

        /* Ledger Rows */
        .doc-ledger {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .doc-cell {
            padding: 24px 32px;
            border-bottom: 1px solid var(--line);
            border-right: 1px solid var(--line);
        }

        .doc-cell:nth-child(even) {
            border-right: 0;
        }

        .doc-val {
            font-family: var(--font-display);
            font-size: 18px;
            font-weight: 600;
            color: #000000;
            line-height: 1.35;
        }

        .doc-sub {
            font-family: var(--font-mono);
            font-size: 11px;
            color: var(--ink-2);
            margin-top: 6px;
            display: inline-block;
            border: 1px solid var(--line-strong);
            padding: 2px 8px;
            text-transform: uppercase;
            letter-spacing: 0.06em;
        }

        /* 3-Column Metrics Bar */
        .doc-metrics {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            border-bottom: 1px solid var(--line);
            background: #F7F7F7;
        }

        .doc-metric {
            padding: 26px 32px;
            border-right: 1px solid var(--line);
        }

        .doc-metric:last-child {
            border-right: 0;
        }

        .doc-metric-num {
            font-family: var(--font-mono);
            font-size: 32px;
            font-weight: 700;
            color: #000000;
            line-height: 1.1;
            margin-top: 6px;
        }

        .doc-metric-unit {
            font-size: 13px;
            font-weight: 500;
            color: var(--ink-3);
            margin-left: 4px;
        }

        /* Attestation Block */
        .doc-attest {
            padding: 26px 32px;
            border-bottom: 1px solid var(--line);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 28px;
            flex-wrap: wrap;
        }

        .doc-attest-copy {
            font-size: 13px;
            color: var(--ink-2);
            max-width: 580px;
            line-height: 1.65;
        }

        .doc-attest-copy strong {
            color: #000000;
        }

        .doc-attest-meta {
            margin-top: 10px;
            font-family: var(--font-mono);
            font-size: 11px;
            color: var(--ink-3);
            display: flex;
            gap: 20px;
            flex-wrap: wrap;
        }

        .bw-stamp {
            border: 2px solid #000000;
            padding: 12px 18px;
            font-family: var(--font-mono);
            text-align: center;
            flex-shrink: 0;
        }

        .bw-stamp-top {
            font-size: 9px;
            letter-spacing: 0.2em;
            color: var(--ink-2);
            text-transform: uppercase;
        }

        .bw-stamp-main {
            font-size: 14px;
            font-weight: 700;
            letter-spacing: 0.14em;
            color: #000000;
            margin: 3px 0;
            text-transform: uppercase;
        }

        .bw-stamp-bot {
            font-size: 9px;
            letter-spacing: 0.16em;
            color: var(--ink-3);
            text-transform: uppercase;
        }

        /* Action Bar */
        .doc-actions {
            padding: 20px 32px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            flex-wrap: wrap;
            background: #F7F7F7;
        }

        .doc-actions-group {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .print-note {
            padding: 16px 32px;
            font-family: var(--font-mono);
            font-size: 10px;
            border-top: 1px solid #000000;
            text-align: center;
        }

        @media (max-width: 760px) {
            .doc-strip, .doc-masthead, .doc-cell, .doc-metric, .doc-attest, .doc-actions {
                padding: 20px;
            }
            .doc-issued-box {
                text-align: left;
            }
            .doc-ledger, .doc-metrics {
                grid-template-columns: 1fr;
            }
            .doc-cell, .doc-metric {
                border-right: 0;
            }
            .doc-actions, .doc-actions-group, .bw-btn {
                width: 100%;
            }
        }

        @media print {
            .doc-frame { border: 1px solid #000000 !important; background: #FFFFFF !important; }
            .doc-strip { background: #000000 !important; color: #FFFFFF !important; }
            .doc-serial, .doc-issued-date, .doc-val, .doc-metric-num, .bw-stamp-main, .doc-attest-copy strong { color: #000000 !important; }
            .doc-metrics, .doc-actions { background: #FFFFFF !important; }
            .bw-stamp { border-color: #000000 !important; }
        }
    </style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<article class="doc-frame">
    <div class="doc-strip">
        <div class="doc-strip-title">
            <span>&#9632;</span>
            <span>Certificate Verified &mdash; Active Record (有効)</span>
        </div>
        <div class="doc-strip-meta">Status: Authentic</div>
    </div>

    <div class="doc-masthead">
        <div>
            <div class="doc-label">Serial Registration No. / 証明書番号</div>
            <div style="display:flex; align-items:center; gap:12px; flex-wrap:wrap;">
                <span class="doc-serial"><?php echo e($certificate->certificate_no); ?></span>
                <button type="button" class="bw-copy-btn" onclick="copyText('<?php echo e($certificate->certificate_no); ?>', 'Serial')">Copy</button>
            </div>
        </div>
        <div class="doc-issued-box">
            <div class="doc-label">Issued Date</div>
            <div class="doc-issued-date"><?php echo e($certificate->issued_on?->format('Y-m-d') ?? '—'); ?></div>
        </div>
    </div>

    <div class="doc-ledger">
        <div class="doc-cell">
            <div class="doc-label">Student Name / 氏名</div>
            <div class="doc-val"><?php echo e($certificate->student_name_en); ?></div>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($certificate->student_name_ja): ?>
                <span class="doc-sub"><?php echo e($certificate->student_name_ja); ?></span>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>

        <div class="doc-cell">
            <div class="doc-label">Course / 受講コース</div>
            <div class="doc-val"><?php echo e($certificate->course->name_en); ?></div>
            <span class="doc-sub">LEVEL: <?php echo e($certificate->course->level_code); ?></span>
        </div>

        <div class="doc-cell">
            <div class="doc-label">Study Period / 就学期間</div>
            <div class="doc-val" style="font-family: var(--font-mono); font-size: 16px;">
                <?php echo e($certificate->study_start?->format('Y-m-d')); ?> &rarr; <?php echo e($certificate->study_end?->format('Y-m-d')); ?>

            </div>
        </div>

        <div class="doc-cell">
            <div class="doc-label">Issuing Institution</div>
            <div class="doc-val" style="font-size: 16px;"><?php echo e($school['name']); ?></div>
        </div>
    </div>

    <div class="doc-metrics">
        <div class="doc-metric">
            <div class="doc-label">Course Hours</div>
            <div class="doc-metric-num"><?php echo e($certificate->total_class_hours); ?><span class="doc-metric-unit">HRS</span></div>
        </div>
        <div class="doc-metric">
            <div class="doc-label">Attended Hours</div>
            <div class="doc-metric-num"><?php echo e($certificate->total_attendance_hours); ?><span class="doc-metric-unit">HRS</span></div>
        </div>
        <div class="doc-metric">
            <div class="doc-label">Attendance Rate</div>
            <div class="doc-metric-num"><?php echo e(round((float) $certificate->attendance_rate)); ?><span class="doc-metric-unit">%</span></div>
        </div>
    </div>

    <div class="doc-attest">
        <div class="doc-attest-copy">
            <strong>Official Registry Attestation:</strong> This record matches the immutable archival entry held by <strong><?php echo e($school['name']); ?></strong>. Personal contact details and date of birth are redacted for privacy.
            <div class="doc-attest-meta">
                <span>VERIFIED: <?php echo e(now()->format('Y-m-d')); ?></span>
                <span>RECORD ID: <?php echo e($code); ?></span>
            </div>
        </div>
        <div class="bw-stamp" aria-label="Official Seal">
            <div class="bw-stamp-top">Excel Registry</div>
            <div class="bw-stamp-main">Authenticated</div>
            <div class="bw-stamp-bot">Official Record</div>
        </div>
    </div>

    <div class="print-only print-note">
        Verified via <?php echo e($school['name']); ?> Public Registry &middot; <?php echo e(url('/verify/' . $code)); ?>

    </div>

    <div class="doc-actions screen-only">
        <div class="doc-actions-group">
            <button type="button" onclick="window.print()" class="bw-btn bw-btn-solid">Print Record</button>
            <a href="<?php echo e(route('verify.form')); ?>" class="bw-btn">New Lookup</a>
        </div>
        <a href="<?php echo e($school['website'] ?? config('school.website', 'https://exceleducation.com.bd')); ?>" target="_blank" rel="noopener noreferrer" class="bw-btn">
            Official Site &nearr;
        </a>
    </div>
</article>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('verify.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\2026 New Project\Excel Certificate\resources\views/verify/valid.blade.php ENDPATH**/ ?>