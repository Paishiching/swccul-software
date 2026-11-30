@if(session('success'))
@php
    $isPaymentReceipt = request()->routeIs('public-loan-payments.receipt');
    $isDepositReceipt = request()->routeIs('public-deposits.receipt');
    $successBadge = $isPaymentReceipt ? 'PAYMENT SUCCESSFUL' : ($isDepositReceipt ? 'DEPOSIT SUCCESSFUL' : 'REQUEST RECEIVED');
    $successTitle = $isPaymentReceipt ? 'অভিনন্দন! আপনার পেমেন্ট সফলভাবে জমা হয়েছে' : ($isDepositReceipt ? 'অভিনন্দন! আপনার জমা সফলভাবে পাঠানো হয়েছে' : 'অভিনন্দন! আপনার আবেদন জমা হয়েছে');
    $actionWord = $isPaymentReceipt ? 'পেমেন্ট' : ($isDepositReceipt ? 'জমা' : 'আবেদন');
@endphp
<style>
.receipt-success-popup{position:fixed;inset:0;z-index:9000;display:flex;align-items:center;justify-content:center;padding:18px;background:rgba(9,20,38,.64);-webkit-backdrop-filter:blur(3px);backdrop-filter:blur(3px)}
.receipt-success-card{width:min(100%,430px);background:#fff;border-radius:18px;padding:28px 24px 22px;text-align:center;box-shadow:0 26px 70px #0b1b3340;animation:receiptPop .22s ease-out;max-height:92vh;overflow:auto}
@keyframes receiptPop{from{transform:translateY(10px) scale(.97);opacity:0}to{transform:none;opacity:1}}
.receipt-success-icon{width:66px;height:66px;margin:0 auto 14px;border-radius:50%;background:#e7f9ef;color:#128a4b;display:flex;align-items:center;justify-content:center;font-size:34px;font-weight:800;box-shadow:0 0 0 8px #e7f9ef66}
.receipt-success-badge{display:inline-block;margin:0 0 10px;padding:5px 12px;border-radius:999px;background:#eef6ff;color:#1769d2;font-size:11px;font-weight:800;letter-spacing:.03em}
.receipt-success-card h2{margin:0 0 9px;font-size:19px;color:#172033;line-height:1.5}
.receipt-success-card p{margin:0;color:#566174;font-size:13px;line-height:1.75}
.receipt-success-note{margin-top:14px;padding:11px 12px;border-radius:10px;background:#fff8e8;border:1px solid #f4e3b8;color:#7a5a17;font-size:12px;line-height:1.7;text-align:left}
.receipt-success-note strong{display:block;margin-bottom:3px;color:#6b4c0d;font-size:12px}
.receipt-success-actions{display:flex;gap:9px;margin-top:20px}
.receipt-success-actions button{flex:1;min-height:42px;border:0;border-radius:10px;font:inherit;font-size:13px;font-weight:700;cursor:pointer}
.receipt-success-actions button:first-child{background:#1769d2;color:#fff}
.receipt-success-actions button:last-child{background:#eef1f4;color:#334155}
@media(max-width:360px){.receipt-success-actions{flex-direction:column}.receipt-success-card{padding:24px 18px 18px}}
@media print{.receipt-success-popup{display:none!important}}
</style>
<div class="receipt-success-popup" id="receiptSuccessPopup" role="dialog" aria-modal="true" aria-labelledby="receiptSuccessTitle">
    <div class="receipt-success-card">
        <div class="receipt-success-icon" aria-hidden="true">✓</div>
        <span class="receipt-success-badge">{{ $successBadge }}</span>
        <h2 id="receiptSuccessTitle">{{ $successTitle }}</h2>
        <p>{{ session('success') }}</p>
        <div class="receipt-success-note">
            <strong>দয়া করে একটু মনে রাখবেন</strong>
            পেজটি রিফ্রেশ করবেন না বা একই {{ $actionWord }} আবার জমা দেবেন না — তাতে দুইবার হিসেবে যেতে পারে। এই রসিদের লিংকটি সংরক্ষণ করুন, পরে যেকোনো সময় এখান থেকে অবস্থা দেখতে পারবেন।
        </div>
        <div class="receipt-success-actions">
            <button type="button" onclick="closeReceiptSuccess()">রসিদ দেখুন</button>
            <button type="button" onclick="window.print()">🖨️ প্রিন্ট / PDF</button>
        </div>
    </div>
</div>
<script>
    (function () {
        document.body.style.overflow = 'hidden';
        window.closeReceiptSuccess = function () {
            var popup = document.getElementById('receiptSuccessPopup');
            if (popup) popup.remove();
            document.body.style.overflow = '';
        };
        var el = document.getElementById('receiptSuccessPopup');
        if (el) el.addEventListener('click', function (e) { if (e.target === this) window.closeReceiptSuccess(); });
        document.addEventListener('keydown', function (e) { if (e.key === 'Escape') window.closeReceiptSuccess(); });
    })();
</script>
@endif
