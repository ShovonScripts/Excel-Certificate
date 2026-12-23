<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title><?php echo $__env->yieldContent('title', 'Verification Registry'); ?> — <?php echo e($school['name']); ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Mono:wght@400;500;600;700&family=Inter:wght@400;500;600;700;800&family=Space+Grotesk:wght@500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            color-scheme: light;
            --bg: #FFFFFF;
            --surface: #F7F7F7;
            --surface-2: #EFEFEF;
            --line: #E0E0E0;
            --line-strong: #000000;
            --ink: #000000;
            --ink-2: #404040;
            --ink-3: #666666;
            --font-display: 'Space Grotesk', 'Inter', sans-serif;
            --font-sans: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            --font-mono: 'IBM Plex Mono', ui-monospace, SFMono-Regular, Menlo, monospace;
        }

        *, *::before, *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        html, body {
            background: var(--bg);
            color: var(--ink);
            font-family: var(--font-sans);
            min-height: 100vh;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }

        body {
            display: flex;
            flex-direction: column;
            line-height: 1.5;
        }

        ::selection {
            background: #000000;
            color: #FFFFFF;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        /* ===== Top Monochrome Masthead Bar ===== */
        .bw-header {
            border-bottom: 1px solid var(--line);
            background: #FFFFFF;
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .bw-header-inner {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 28px;
            height: 68px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
        }

        .bw-brand {
            display: flex;
            align-items: center;
            gap: 14px;
            min-width: 0;
        }

        .bw-logo {
            width: 44px;
            height: 44px;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 1px solid var(--line);
            background: #FFFFFF;
            padding: 2px;
            flex-shrink: 0;
        }

        .bw-logo img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        .bw-brand-text {
            display: flex;
            flex-direction: column;
            min-width: 0;
        }

        .bw-brand-name {
            font-family: var(--font-display);
            font-size: 14px;
            font-weight: 700;
            letter-spacing: 0.04em;
            text-transform: uppercase;
            color: var(--ink);
            line-height: 1.2;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .bw-brand-tag {
            font-family: var(--font-mono);
            font-size: 10px;
            letter-spacing: 0.14em;
            text-transform: uppercase;
            color: var(--ink-3);
            margin-top: 2px;
        }

        .bw-nav {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-shrink: 0;
        }

        .bw-nav-link {
            font-family: var(--font-mono);
            font-size: 11px;
            font-weight: 600;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            padding: 9px 14px;
            border: 1px solid transparent;
            color: var(--ink-2);
            transition: background 0.15s ease, color 0.15s ease, border-color 0.15s ease;
            white-space: nowrap;
        }

        .bw-nav-link:hover {
            color: #000000;
            border-color: #000000;
        }

        .bw-nav-link.is-solid {
            background: #000000;
            color: #FFFFFF;
            border-color: #000000;
        }

        .bw-nav-link.is-solid:hover {
            background: #262626;
            border-color: #262626;
        }

        /* ===== Main Stage ===== */
        .bw-main {
            flex: 1;
            width: 100%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 28px;
            display: flex;
            flex-direction: column;
        }

        .bw-stage {
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 52px 0 60px;
        }

        /* ===== Shared Buttons ===== */
        .bw-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            padding: 13px 22px;
            font-family: var(--font-mono);
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            border: 1px solid var(--line-strong);
            background: transparent;
            color: var(--ink);
            cursor: pointer;
            transition: background 0.15s ease, color 0.15s ease, border-color 0.15s ease;
            white-space: nowrap;
        }

        .bw-btn:hover {
            background: #000000;
            color: #FFFFFF;
            border-color: #000000;
        }

        .bw-btn-solid {
            background: #000000;
            color: #FFFFFF;
            border-color: #000000;
        }

        .bw-btn-solid:hover {
            background: #262626;
            border-color: #262626;
            color: #FFFFFF;
        }

        .bw-copy-btn {
            font-family: var(--font-mono);
            font-size: 10px;
            font-weight: 600;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            padding: 4px 8px;
            background: transparent;
            color: var(--ink-2);
            border: 1px solid var(--line-strong);
            cursor: pointer;
            transition: background 0.15s ease, color 0.15s ease;
        }

        .bw-copy-btn:hover {
            background: #000000;
            color: #FFFFFF;
            border-color: #000000;
        }

        /* ===== Minimal Footer Ledger ===== */
        .bw-footer {
            border-top: 1px solid var(--line);
            padding: 22px 0 32px;
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 24px;
            flex-wrap: wrap;
            font-family: var(--font-mono);
            font-size: 11px;
            color: var(--ink-3);
            line-height: 1.7;
        }

        .bw-footer strong {
            color: var(--ink-2);
            font-weight: 600;
        }

        .bw-footer a:hover {
            color: #000000;
            text-decoration: underline;
        }

        .bw-footer-links {
            display: flex;
            align-items: center;
            gap: 18px;
            text-transform: uppercase;
            letter-spacing: 0.08em;
        }

        /* ===== Toast ===== */
        .bw-toast {
            position: fixed;
            right: 24px;
            bottom: 24px;
            z-index: 200;
            padding: 12px 16px;
            background: #000000;
            color: #FFFFFF;
            font-family: var(--font-mono);
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            opacity: 0;
            visibility: hidden;
            transform: translateY(8px);
            transition: all 0.18s ease;
        }

        .bw-toast.is-visible {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }

        .print-only { display: none !important; }

        @media (max-width: 760px) {
            .bw-header-inner {
                padding: 12px 16px;
                height: auto;
                flex-wrap: wrap;
            }
            .bw-main {
                padding: 0 16px;
            }
            .bw-stage {
                padding: 32px 0 40px;
            }
            .bw-nav {
                width: 100%;
                justify-content: flex-end;
            }
            .bw-footer {
                flex-direction: column;
                gap: 12px;
            }
        }

        @media print {
            @page {
                size: A4 portrait;
                margin: 14mm;
            }
            html, body {
                color-scheme: light !important;
                background: #FFFFFF !important;
                color: #000000 !important;
            }
            .bw-header, .bw-footer, .bw-toast, .screen-only, .bw-copy-btn {
                display: none !important;
            }
            .bw-main, .bw-stage {
                max-width: 100% !important;
                padding: 0 !important;
                margin: 0 !important;
            }
            .print-only {
                display: block !important;
            }
        }
    </style>
    <?php echo $__env->yieldContent('styles'); ?>
</head>
<body>
    <header class="bw-header">
        <div class="bw-header-inner">
            <a href="<?php echo e(route('verify.form')); ?>" class="bw-brand">
                <span class="bw-logo">
                    <img src="<?php echo e(asset($school['images']['logo'])); ?>" alt="<?php echo e($school['name']); ?>">
                </span>
                <span class="bw-brand-text">
                    <span class="bw-brand-name"><?php echo e($school['name']); ?></span>
                    <span class="bw-brand-tag">Registry // Public Index</span>
                </span>
            </a>

            <nav class="bw-nav" aria-label="Primary navigation">
                <a href="<?php echo e(route('verify.form')); ?>" class="bw-nav-link">Verify</a>
                <a href="<?php echo e($school['website'] ?? config('school.website', 'https://exceleducation.com.bd')); ?>" target="_blank" rel="noopener noreferrer" class="bw-nav-link is-solid">
                    Website &nearr;
                </a>
            </nav>
        </div>
    </header>

    <main class="bw-main">
        <div class="bw-stage">
            <?php echo $__env->yieldContent('content'); ?>
        </div>

        <footer class="bw-footer">
            <div>
                <strong><?php echo e($school['name']); ?></strong><br>
                <?php echo e($school['address']); ?><br>
                <a href="mailto:<?php echo e($school['email']); ?>"><?php echo e($school['email']); ?></a> &middot; <?php echo e($school['phone']); ?>

            </div>
            <div class="bw-footer-links">
                <a href="<?php echo e(route('verify.form')); ?>">New Lookup</a>
                <a href="<?php echo e($school['website'] ?? config('school.website', 'https://exceleducation.com.bd')); ?>" target="_blank" rel="noopener noreferrer">Official Site &nearr;</a>
                <a href="<?php echo e(route('login')); ?>">Staff</a>
            </div>
        </footer>
    </main>

    <div id="bw-toast" class="bw-toast">Copied</div>

    <script>
        function copyText(text, label) {
            if (navigator.clipboard && window.isSecureContext) {
                navigator.clipboard.writeText(text);
            } else {
                const input = document.createElement('textarea');
                input.value = text;
                input.style.position = 'fixed';
                input.style.left = '-9999px';
                document.body.appendChild(input);
                input.focus();
                input.select();
                document.execCommand('copy');
                document.body.removeChild(input);
            }
            const toast = document.getElementById('bw-toast');
            if (toast) {
                toast.textContent = (label || 'Value') + ' copied';
                toast.classList.add('is-visible');
                setTimeout(() => toast.classList.remove('is-visible'), 2000);
            }
        }
    </script>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\2026 New Project\Excel Certificate\resources\views/verify/layout.blade.php ENDPATH**/ ?>