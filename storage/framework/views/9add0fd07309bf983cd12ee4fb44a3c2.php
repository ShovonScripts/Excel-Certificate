<?php $__env->startSection('title', 'Certificate Verification'); ?>

<?php $__env->startSection('styles'); ?>
    <style>
        .split-registry {
            display: grid;
            grid-template-columns: minmax(0, 1.45fr) minmax(280px, 0.9fr);
            border: 1px solid #000000;
            background: #FFFFFF;
        }

        .split-left {
            padding: 56px 48px;
            border-right: 1px solid var(--line);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            gap: 44px;
        }

        .index-kicker {
            font-family: var(--font-mono);
            font-size: 11px;
            font-weight: 600;
            letter-spacing: 0.16em;
            text-transform: uppercase;
            color: var(--ink-3);
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 20px;
        }

        .index-kicker .sq {
            width: 8px;
            height: 8px;
            background: #000000;
            display: inline-block;
        }

        .registry-title {
            font-family: var(--font-display);
            font-size: clamp(2.4rem, 5vw, 4rem);
            font-weight: 700;
            line-height: 1.02;
            letter-spacing: -0.04em;
            color: #000000;
            margin-bottom: 18px;
        }

        .registry-subtitle {
            font-size: 15px;
            color: var(--ink-2);
            max-width: 480px;
            line-height: 1.6;
        }

        /* Command-Bar Form */
        .lookup-form {
            display: flex;
            flex-direction: column;
            gap: 14px;
        }

        .lookup-label {
            font-family: var(--font-mono);
            font-size: 11px;
            font-weight: 600;
            letter-spacing: 0.14em;
            text-transform: uppercase;
            color: var(--ink-2);
        }

        .lookup-row {
            display: grid;
            grid-template-columns: minmax(0, 1fr) auto;
            border: 1.5px solid #000000;
            background: #FFFFFF;
        }

        .lookup-row.is-invalid {
            border-style: dashed;
        }

        .lookup-input {
            width: 100%;
            min-height: 60px;
            padding: 16px 20px;
            background: transparent;
            border: 0;
            color: #000000;
            font-family: var(--font-mono);
            font-size: 18px;
            font-weight: 600;
            letter-spacing: 0.04em;
            outline: none;
        }

        .lookup-input::placeholder {
            color: #999999;
            font-weight: 400;
        }

        .lookup-submit {
            padding: 0 28px;
            min-height: 60px;
            background: #000000;
            color: #FFFFFF;
            border: 0;
            border-left: 1.5px solid #000000;
            font-family: var(--font-mono);
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            cursor: pointer;
            transition: background 0.15s ease;
            white-space: nowrap;
        }

        .lookup-submit:hover {
            background: #262626;
        }

        .lookup-error {
            padding: 12px 14px;
            border: 1px solid #000000;
            border-left: 4px solid #000000;
            background: #F5F5F5;
            color: #000000;
            font-family: var(--font-mono);
            font-size: 12px;
            line-height: 1.5;
        }

        .lookup-hint {
            font-family: var(--font-mono);
            font-size: 11px;
            color: var(--ink-3);
            letter-spacing: 0.04em;
        }

        /* Right Spec Ledger */
        .split-right {
            background: #F7F7F7;
            display: flex;
            flex-direction: column;
        }

        .ledger-head {
            padding: 20px 28px;
            border-bottom: 1px solid var(--line);
            font-family: var(--font-mono);
            font-size: 10px;
            font-weight: 600;
            letter-spacing: 0.16em;
            text-transform: uppercase;
            color: var(--ink-3);
            display: flex;
            justify-content: space-between;
        }

        .ledger-item {
            padding: 22px 28px;
            border-bottom: 1px solid var(--line);
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .ledger-item:last-child {
            border-bottom: 0;
            margin-top: auto;
        }

        .ledger-key {
            font-family: var(--font-mono);
            font-size: 10px;
            letter-spacing: 0.14em;
            text-transform: uppercase;
            color: var(--ink-3);
        }

        .ledger-val {
            font-family: var(--font-mono);
            font-size: 13px;
            font-weight: 500;
            color: #000000;
            line-height: 1.45;
        }

        .status-live {
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .status-live::before {
            content: "";
            width: 7px;
            height: 7px;
            background: #000000;
            display: inline-block;
        }

        @media (max-width: 860px) {
            .split-registry {
                grid-template-columns: 1fr;
            }
            .split-left {
                border-right: 0;
                border-bottom: 1px solid var(--line);
                padding: 36px 24px;
                gap: 32px;
            }
            .lookup-row {
                grid-template-columns: 1fr;
            }
            .lookup-submit {
                border-left: 0;
                border-top: 1.5px solid #000000;
                min-height: 52px;
            }
            .ledger-head, .ledger-item {
                padding: 18px 24px;
            }
        }
    </style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
    <section class="split-registry" aria-labelledby="verify-heading">
        <div class="split-left">
            <div>
                <div class="index-kicker">
                    <span class="sq" aria-hidden="true"></span>
                    <span>[ 01 / Credential Registry &middot; 修了証明書認証 ]</span>
                </div>
                <h1 id="verify-heading" class="registry-title">Verify<br>Certificate.</h1>
                <p class="registry-subtitle">
                    Enter the serial registration number printed on a certificate issued by <?php echo e($school['name']); ?>, or scan the document QR code to retrieve its live status.
                </p>
            </div>

            <form method="POST" action="<?php echo e(route('verify.lookup')); ?>" class="lookup-form">
                <?php echo csrf_field(); ?>
                <label class="lookup-label" for="certificate_no">Registration Number</label>
                <div class="lookup-row <?php $__errorArgs = ['certificate_no'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                    <input
                        class="lookup-input"
                        id="certificate_no"
                        name="certificate_no"
                        type="text"
                        value="<?php echo e(old('certificate_no')); ?>"
                        placeholder="<?php echo e($school['number_prefix'] ?? 'EET'); ?>-2026-000001"
                        autocomplete="off"
                        spellcheck="false"
                        autofocus
                        <?php $__errorArgs = ['certificate_no'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> aria-invalid="true" aria-describedby="certificate_no_error" <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    >
                    <button type="submit" class="lookup-submit">Verify &rarr;</button>
                </div>

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['certificate_no'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <div class="lookup-error" id="certificate_no_error" role="alert">
                        [ ERROR ] <?php echo e($message); ?>

                    </div>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                <div class="lookup-hint">
                    FORMAT: <?php echo e($school['number_prefix'] ?? 'EET'); ?>-YYYY-NNNNNN &middot; CASE-INSENSITIVE
                </div>
            </form>
        </div>

        <aside class="split-right" aria-label="Registry specifications">
            <div class="ledger-head">
                <span>Ledger Specs</span>
                <span>IDX // 06</span>
            </div>

            <div class="ledger-item">
                <span class="ledger-key">01 &middot; System Status</span>
                <span class="ledger-val status-live">ONLINE / ACCEPTING QUERIES</span>
            </div>

            <div class="ledger-item">
                <span class="ledger-key">02 &middot; Serial Prefix</span>
                <span class="ledger-val"><?php echo e($school['number_prefix'] ?? 'EET'); ?>-YYYY-000001</span>
            </div>

            <div class="ledger-item">
                <span class="ledger-key">03 &middot; Integrity Method</span>
                <span class="ledger-val">ULID QR CODE + SHA-256 PDF HASH</span>
            </div>

            <div class="ledger-item">
                <span class="ledger-key">04 &middot; Data Privacy</span>
                <span class="ledger-val">DOB, PHONE &amp; EMAIL REDACTED</span>
            </div>

            <div class="ledger-item">
                <span class="ledger-key">05 &middot; Issuing Institution</span>
                <span class="ledger-val"><?php echo e($school['name']); ?></span>
            </div>

            <div class="ledger-item">
                <span class="ledger-key">06 &middot; Campus Address</span>
                <span class="ledger-val" style="color: var(--ink-2); font-size: 12px;"><?php echo e($school['address']); ?></span>
            </div>
        </aside>
    </section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('verify.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\2026 New Project\Excel Certificate\resources\views/verify/form.blade.php ENDPATH**/ ?>