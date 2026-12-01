<!doctype html><html lang="bn"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>সদস্য জমার অনুরোধ</title><link rel="stylesheet" href="{{ asset('resources/css/pages/public/public-member-deposit.css') }}"><style>
    .deposit-shell{width:min(100% - 28px,980px);margin:22px auto 36px}
    .deposit-brand{gap:13px;padding:14px 17px;border-color:#dde6f2;border-radius:16px;margin-bottom:14px;box-shadow:0 6px 20px rgba(23,32,51,.04);flex-wrap:wrap}
    .deposit-brand img{width:48px;height:48px;border-radius:11px;padding:3px}
    .deposit-brand .brand-block{display:grid;gap:3px;flex:1;min-width:190px}
    .deposit-brand strong{font-size:13px;line-height:1.45}
    .deposit-brand span{font-size:10px}
    .deposit-brand .brand-actions{display:flex;align-items:center;gap:7px;flex:0 0 auto;flex-wrap:wrap}
    .brand-login{display:inline-flex;align-items:center;justify-content:center;min-height:36px;padding:8px 12px;border:1px solid #d5dfeb;border-radius:9px;color:#245b9d;font-size:11px;font-weight:700;text-decoration:none;white-space:nowrap;transition:background .15s,border-color .15s}
    .brand-login:hover{background:#f2f7ff;border-color:#bcd2ec}
    .deposit-brand .close-public-page{min-height:36px;padding:8px 11px;font-size:11px}
    .deposit-intro{position:relative;overflow:hidden;align-items:flex-start;gap:14px;padding:21px 22px;margin-bottom:13px;border-color:#d7e5f8;border-radius:18px;background:linear-gradient(120deg,#edf5ff,#fff 62%);box-shadow:0 8px 24px rgba(23,32,51,.045)}
    .intro-icon{width:52px;height:52px;flex:0 0 52px;border-radius:15px;background:linear-gradient(135deg,#1264d8,#3f8ef0);color:#fff;font-size:24px;box-shadow:0 8px 18px rgba(18,100,216,.24)}
    .hero-copy{min-width:0}
    .eyebrow{font-size:9px;letter-spacing:.08em;text-transform:uppercase}
    .deposit-intro h1{font-size:24px;line-height:1.25;letter-spacing:-.01em;margin:3px 0 5px}
    .deposit-intro p{max-width:640px;font-size:12px;line-height:1.65;color:#6b7788}
    .flow-strip{display:flex;flex-wrap:wrap;gap:6px;margin-top:13px}
    .flow-chip{display:inline-flex;align-items:center;gap:6px;padding:5px 9px;border:1px solid #d9e6f7;border-radius:999px;background:#fff;color:#475569;font-size:9.5px;font-weight:700}
    .flow-chip b{display:grid;place-items:center;width:16px;height:16px;border-radius:50%;background:#e8f1ff;color:#1264d8;font-size:9px;font-weight:800}
    .form-alert{padding:11px 13px;margin-bottom:12px;border-radius:11px;font-size:11px;box-shadow:0 4px 12px rgba(180,35,24,.05)}
    .deposit-form{display:grid;gap:13px;overflow:visible;background:transparent;border:0;border-radius:0;box-shadow:none}
    .form-section{padding:19px 21px;background:#fff;border:1px solid #dfe6ef;border-radius:16px;border-bottom:0;box-shadow:0 6px 20px rgba(23,32,51,.035)}
    .section-heading{gap:10px;margin-bottom:16px}
    .section-heading>span{width:32px;height:32px;border-radius:10px;background:linear-gradient(135deg,#1264d8,#3f8ef0);color:#fff;font-size:13px;box-shadow:0 5px 12px rgba(18,100,216,.2)}
    .section-heading h2{font-size:15px;line-height:1.35}
    .section-heading p{margin-top:3px;font-size:10.5px;line-height:1.55}
    .field-grid{gap:13px 15px}
    .field-grid label{font-size:11.5px;line-height:1.45;gap:6px}
    .field-grid input,.field-grid select,.field-grid textarea{min-height:44px;padding:10px 12px;border-color:#d7e0eb;border-radius:10px;background:#fcfdff;font-size:12.5px;transition:border-color .15s,box-shadow .15s,background .15s}
    .field-grid input:focus,.field-grid select:focus,.field-grid textarea:focus{border-color:#3980dd;background:#fff;box-shadow:0 0 0 3px #dceaff}
    .field-grid input[readonly]{background:#f5f8fc;color:#64748b}
    .field-grid .field-label{display:block;margin-bottom:7px;color:#445064;font-size:11.5px;font-weight:700;line-height:1.45}
    .field-grid .field-label em{color:#dc2626;font-style:normal}
    .field-grid .field-error{display:block;margin-top:5px;color:#c62828;font-size:10px;font-weight:700}
    .field-grid .field-hint{font-size:9.5px;line-height:1.55}
    .payment-choice-grid{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:8px}
    .field-grid .pay-choice{position:relative;display:block;font-weight:400}
    .pay-choice input{position:absolute;opacity:0;width:1px;height:1px;min-height:0;padding:0}
    .pay-choice-box{display:flex;flex-direction:column;align-items:flex-start;gap:1px;padding:9px 11px;border:1px solid #dbe5f1;border-radius:10px;background:#fff;cursor:pointer;transition:border-color .15s,background .15s,box-shadow .15s}
    .pay-choice-name{color:#334155;font-size:11.5px;font-weight:800;line-height:1.4}
    .pay-choice-note{color:#8490a0;font-size:8.5px;line-height:1.4}
    .pay-choice-tick{position:absolute;top:7px;right:8px;display:none;color:#1264d8;font-size:10px;font-weight:900}
    .pay-choice input:checked + .pay-choice-box{border-color:#1264d8;background:#eef6ff;box-shadow:0 0 0 2px rgba(18,100,216,.12)}
    .pay-choice input:checked + .pay-choice-box .pay-choice-name{color:#1264d8}
    .pay-choice input:checked + .pay-choice-box .pay-choice-tick{display:block}
    .pay-choice input:focus-visible + .pay-choice-box{box-shadow:0 0 0 3px rgba(18,100,216,.24)}
    .form-foot{align-items:center;gap:14px;padding:14px 17px;background:#fff;border:1px solid #dfe6ef;border-radius:16px;box-shadow:0 6px 20px rgba(23,32,51,.035)}
    .form-foot>span{max-width:560px;color:#738095;font-size:10.5px;line-height:1.65}
    .form-foot>span b{color:#334155}
    .form-foot button{min-height:44px;padding:11px 20px;border-radius:10px;background:linear-gradient(135deg,#1264d8,#2f81f7);font-size:12px;box-shadow:0 8px 18px rgba(18,100,216,.22);transition:transform .15s,box-shadow .15s,background .15s}
    .form-foot button:hover{background:linear-gradient(135deg,#0e55bb,#1f6fe0);box-shadow:0 10px 22px rgba(18,100,216,.28)}
    .form-foot button b{font-size:15px;line-height:1}
    .deposit-footer{padding:18px 0 2px;font-size:9.5px}
    @media(max-width:640px){
        .deposit-shell{width:calc(100% - 20px);margin:12px auto 24px}
        .deposit-brand{padding:11px;gap:9px}
        .deposit-brand img{width:42px;height:42px}
        .deposit-brand .brand-actions{width:100%;justify-content:flex-end}
        .brand-login{min-height:33px;padding:7px 9px;font-size:10px}
        .deposit-brand .close-public-page{min-height:33px;padding:7px 9px;font-size:10px}
        .deposit-intro{padding:15px;gap:10px;border-radius:15px}
        .intro-icon{width:42px;height:42px;flex-basis:42px;border-radius:12px;font-size:20px}
        .deposit-intro h1{font-size:19px}
        .deposit-intro p{font-size:10.5px}
        .flow-strip{gap:5px;margin-top:10px}
        .flow-chip{padding:4px 7px;font-size:8.5px}
        .flow-chip b{width:14px;height:14px;font-size:8px}
        .form-section{padding:15px 13px;border-radius:14px}
        .section-heading>span{width:29px;height:29px}
        .section-heading h2{font-size:14px}
        .field-grid{grid-template-columns:1fr;gap:12px}
        .field-grid .wide{grid-column:auto}
        .payment-choice-grid{grid-template-columns:repeat(2,minmax(0,1fr))}
        .form-foot{flex-direction:column;align-items:stretch;padding:13px;border-radius:14px}
        .form-foot>span{max-width:none}
        .form-foot button{width:100%}
    }
</style></head><body>
<main class="deposit-shell">
    <header class="deposit-brand">
        <img src="{{ $logo }}" alt="সমিতির লোগো">
        <div class="brand-block"><strong>সোসাইটি ওয়েলফেয়ার কো-অপারেটিভ ক্রেডিট ইউনিয়ন লিঃ</strong><span>স্থান: ঢেবাপাড়া, কাউখালী, রাঙ্গামাটি পার্বত্য জেলা</span></div>
        <div class="brand-actions">
            <a class="brand-login" href="{{ route('member.login') }}">সদস্য লগইন</a>
            <button class="close-public-page" type="button" onclick="leaveDepositPage()" aria-label="পেজ বন্ধ করুন">× <span>বন্ধ করুন</span></button>
        </div>
    </header>

    <section class="deposit-intro">
        <span class="intro-icon" aria-hidden="true">৳</span>
        <div class="hero-copy">
            <span class="eyebrow">সদস্য সেবা · অনলাইন জমা</span>
            <h1>সদস্য জমার অনুরোধ</h1>
            <p>সদস্য আইডি ও রেজিস্টার্ড ফোন নম্বর দিয়ে জমার তথ্য পাঠান। কমিটি যাচাই ও অনুমোদন করলে টাকা সদস্যের হিসাবে যোগ হবে।</p>
            <div class="flow-strip" aria-label="জমা দেওয়ার ধাপ">
                <span class="flow-chip"><b>১</b> সদস্য নির্বাচন</span>
                <span class="flow-chip"><b>২</b> জমার তথ্য দিন</span>
                <span class="flow-chip"><b>৩</b> অনুরোধ পাঠান</span>
            </div>
        </div>
    </section>

    @if($errors->any())<div class="form-alert">{{ $errors->first() }}</div>@endif

    <form method="POST" action="{{ route('public-deposits.store') }}" enctype="multipart/form-data" class="deposit-form">
        @csrf<input class="honeypot" name="website" tabindex="-1" autocomplete="off">

        <section class="form-section">
            <div class="section-heading"><span>১</span><div><h2>সদস্যের তথ্য</h2><p>নিবন্ধিত সদস্য খুঁজে নির্বাচন করুন</p></div></div>
            <div class="field-grid">
                <label class="wide member-picker-label">সদস্য খুঁজুন <em>*</em><input id="memberSearch" type="search" autocomplete="off" placeholder="সদস্যের নাম বা আইডি লিখে খুঁজুন" aria-controls="memberResults" aria-expanded="false"><div id="memberResults" class="member-results" role="listbox" hidden></div><small id="memberSearchHint" class="field-hint">কমপক্ষে ২টি অক্ষর লিখে নিবন্ধিত সদস্য নির্বাচন করুন।</small></label>
                <input type="hidden" name="member_id" id="memberId" value="{{ old('member_id') }}">
                <label>নির্বাচিত সদস্যের আইডি<select id="selectedMember" required><option value="">সদস্য নির্বাচন করুন</option></select>@error('member_id')<small>{{ $message }}</small>@enderror</label>
                <label>রেজিস্টার্ড মোবাইল নম্বর<input name="phone" id="memberPhone" value="{{ old('phone') }}" readonly required type="tel" placeholder="সদস্য নির্বাচন করলে বসবে">@error('phone')<small>{{ $message }}</small>@enderror</label>
            </div>
        </section>

        <section class="form-section">
            <div class="section-heading"><span>২</span><div><h2>জমার তথ্য</h2><p>জমার খাত, পরিমাণ ও পাঠানোর মাধ্যম দিন</p></div></div>
            <div class="field-grid">
                <label>জমার খাত <em>*</em><select name="deposit_type" required><option value="">জমার খাত বেছে নিন</option><option value="share" @selected(old('deposit_type') === 'share')>শেয়ার জমা</option><option value="savings" @selected(old('deposit_type') === 'savings')>সঞ্চয় জমা</option></select>@error('deposit_type')<small>{{ $message }}</small>@enderror</label>
                <label>জমার পরিমাণ (৳) <em>*</em><input name="amount" type="number" min="100" max="100000000" step="0.01" value="{{ old('amount') }}" required placeholder="সর্বনিম্ন ১০০ টাকা">@error('amount')<small>{{ $message }}</small>@enderror</label>
                <div class="wide">
                    <span class="field-label">টাকা জমার মাধ্যম <em>*</em></span>
                    <div class="payment-choice-grid" role="radiogroup" aria-label="টাকা জমার মাধ্যম">
                        <label class="pay-choice"><input type="radio" name="payment_method" value="cash" required @checked(old('payment_method') === 'cash')><span class="pay-choice-box"><span class="pay-choice-name">নগদ</span><span class="pay-choice-note">অফিসে জমা</span><span class="pay-choice-tick" aria-hidden="true">✓</span></span></label>
                        <label class="pay-choice"><input type="radio" name="payment_method" value="bkash" @checked(old('payment_method') === 'bkash')><span class="pay-choice-box"><span class="pay-choice-name">bKash</span><span class="pay-choice-note">মোবাইল ব্যাংকিং</span><span class="pay-choice-tick" aria-hidden="true">✓</span></span></label>
                        <label class="pay-choice"><input type="radio" name="payment_method" value="nagad" @checked(old('payment_method') === 'nagad')><span class="pay-choice-box"><span class="pay-choice-name">Nagad</span><span class="pay-choice-note">মোবাইল ব্যাংকিং</span><span class="pay-choice-tick" aria-hidden="true">✓</span></span></label>
                        <label class="pay-choice"><input type="radio" name="payment_method" value="bank" @checked(old('payment_method') === 'bank')><span class="pay-choice-box"><span class="pay-choice-name">ব্যাংক</span><span class="pay-choice-note">অ্যাকাউন্ট ট্রান্সফার</span><span class="pay-choice-tick" aria-hidden="true">✓</span></span></label>
                    </div>
                    @error('payment_method')<small class="field-error">{{ $message }}</small>@enderror
                </div>
                <label>যে নম্বর / অ্যাকাউন্ট থেকে পাঠিয়েছেন<input name="sender_number" value="{{ old('sender_number') }}" maxlength="30" placeholder="মোবাইল বা ব্যাংক অ্যাকাউন্ট"></label>
                <label>লেনদেন নম্বর / TxnID<input name="reference" value="{{ old('reference') }}" maxlength="100" placeholder="ডিজিটাল পেমেন্ট হলে লিখুন">@error('reference')<small>{{ $message }}</small>@enderror</label>
                <label>জমার তারিখ <em>*</em><input name="transaction_date" type="date" value="{{ old('transaction_date', now()->toDateString()) }}" max="{{ now()->toDateString() }}" required>@error('transaction_date')<small>{{ $message }}</small>@enderror</label>
                <label>পেমেন্টের প্রমাণের ছবি <span>(ঐচ্ছিক, সর্বোচ্চ ৫ MB)</span><input type="file" name="payment_proof" accept="image/jpeg,image/png,image/webp,.jpg,.jpeg,.png,.webp">@error('payment_proof')<small>{{ $message }}</small>@enderror</label>
                <label class="wide">অতিরিক্ত মন্তব্য<textarea name="note" rows="3" maxlength="255" placeholder="প্রয়োজন হলে লিখুন">{{ old('note') }}</textarea></label>
            </div>
        </section>

        <div class="form-foot">
            <span><b>মনে রাখুন:</b> সদস্য আইডি ও রেজিস্টার্ড ফোন না মিললে অনুরোধ গ্রহণ হবে না। অনুরোধ পাঠালে নম্বরযুক্ত রসিদ তৈরি হবে—প্রিন্ট বা সংরক্ষণ করুন।</span>
            <button type="submit">জমার অনুরোধ পাঠান <b>→</b></button>
        </div>
    </form>

    <footer class="deposit-footer">© সোসাইটি ওয়েলফেয়ার কো-অপারেটিভ ক্রেডিট ইউনিয়ন লিঃ · নিরাপদ সদস্য সেবা</footer>
</main>
<script>
function leaveDepositPage() {
    window.close();
    window.setTimeout(() => {
        if (!window.closed) window.location.href = @json(route('member.login'));
    }, 120);
}

(() => {
    const search = document.getElementById('memberSearch');
    const results = document.getElementById('memberResults');
    const hiddenId = document.getElementById('memberId');
    const selected = document.getElementById('selectedMember');
    const phone = document.getElementById('memberPhone');
    const hint = document.getElementById('memberSearchHint');
    const memberList = new Map();
    let timer;
    let controller;

    const clearSelection = () => {
        hiddenId.value = '';
        selected.value = '';
        phone.value = '';
    };
    const closeResults = () => {
        results.hidden = true;
        search.setAttribute('aria-expanded', 'false');
    };
    const chooseMember = member => {
        hiddenId.value = member.member_id;
        memberList.set(member.member_id, member);
        addMemberOption(member);
        selected.value = member.member_id;
        phone.value = member.phone || '';
        search.value = `${member.member_id} — ${member.name}`;
        hint.textContent = 'সদস্য নির্বাচন সম্পন্ন। নিবন্ধিত নম্বর স্বয়ংক্রিয়ভাবে বসেছে।';
        hint.classList.remove('field-error');
        closeResults();
    };
    function addMemberOption(member) {
        if (!selected.querySelector(`option[value="${CSS.escape(member.member_id)}"]`)) {
            const option = document.createElement('option');
            option.value = member.member_id;
            option.textContent = `${member.member_id} — ${member.name}`;
            selected.append(option);
        }
    }
    const loadMembers = async (query = '') => {
        if (controller) controller.abort();
        controller = new AbortController();
        try {
            const response = await fetch(`{{ route('public-deposits.members') }}?q=${encodeURIComponent(query)}`, {
                headers: { Accept: 'application/json' }, signal: controller.signal
            });
            const data = await response.json();
            data.members.forEach(member => {
                memberList.set(member.member_id, member);
                addMemberOption(member);
            });
            results.replaceChildren();
            if (!data.members.length) {
                const empty = document.createElement('div');
                empty.className = 'member-empty';
                empty.textContent = 'এই নামে বা আইডিতে সক্রিয় নিবন্ধিত সদস্য পাওয়া যায়নি।';
                results.append(empty);
            } else {
                data.members.forEach(member => {
                    const option = document.createElement('button');
                    option.type = 'button';
                    option.className = 'member-option';
                    option.setAttribute('role', 'option');
                    option.textContent = `${member.member_id} — ${member.name}`;
                    option.addEventListener('click', () => chooseMember(member));
                    results.append(option);
                });
            }
            if (query) {
                results.hidden = false;
                search.setAttribute('aria-expanded', 'true');
            }
        } catch (error) {
            if (error.name !== 'AbortError') hint.textContent = 'সদস্য খোঁজা যাচ্ছে না। আবার চেষ্টা করুন।';
        }
    };

    search.addEventListener('focus', () => loadMembers());
    search.addEventListener('click', () => {
        if (search.value.trim().length < 2) loadMembers();
    });

    selected.addEventListener('change', () => {
        const member = memberList.get(selected.value);
        if (member) chooseMember(member);
        else clearSelection();
    });

    search.addEventListener('input', () => {
        clearSelection();
        hint.textContent = 'কমপক্ষে ২টি অক্ষর লিখে নিবন্ধিত সদস্য নির্বাচন করুন।';
        hint.classList.remove('field-error');
        clearTimeout(timer);
        if (controller) controller.abort();
        const query = search.value.trim();
        if (query.length < 2) {
            closeResults();
            return;
        }
        timer = setTimeout(async () => {
            controller = new AbortController();
            try {
                const response = await fetch(`{{ route('public-deposits.members') }}?q=${encodeURIComponent(query)}`, {
                    headers: { Accept: 'application/json' }, signal: controller.signal
                });
                const data = await response.json();
                results.replaceChildren();
                if (!data.members.length) {
                    const empty = document.createElement('div');
                    empty.className = 'member-empty';
                    empty.textContent = 'এই নামে বা আইডিতে সক্রিয় নিবন্ধিত সদস্য পাওয়া যায়নি।';
                    results.append(empty);
                } else {
                    data.members.forEach(member => {
                        const option = document.createElement('button');
                        option.type = 'button';
                        option.className = 'member-option';
                        option.setAttribute('role', 'option');
                        option.textContent = `${member.member_id} — ${member.name}`;
                        option.addEventListener('click', () => chooseMember(member));
                        results.append(option);
                    });
                }
                results.hidden = false;
                search.setAttribute('aria-expanded', 'true');
            } catch (error) {
                if (error.name !== 'AbortError') hint.textContent = 'সদস্য খোঁজা যাচ্ছে না। আবার চেষ্টা করুন।';
            }
        }, 250);
    });

    document.addEventListener('click', event => {
        if (!results.contains(event.target) && event.target !== search) closeResults();
    });
    let depositSubmitting = false;
    const depositForm = document.querySelector('.deposit-form');
    depositForm.addEventListener('submit', event => {
        if (!hiddenId.value || !phone.value) {
            event.preventDefault();
            hint.textContent = 'অনুরোধ পাঠাতে তালিকা থেকে নিবন্ধিত সদস্য নির্বাচন করুন।';
            hint.classList.add('field-error');
            search.focus();
            return;
        }
        if (depositSubmitting) { event.preventDefault(); return; }
        depositSubmitting = true;
        const submitButton = depositForm.querySelector('button[type="submit"]');
        if (submitButton) {
            submitButton.disabled = true;
            submitButton.dataset.originalLabel = submitButton.innerHTML;
            submitButton.innerHTML = 'পাঠানো হচ্ছে… ⏳';
        }
    });
})();
</script>
</body></html>
