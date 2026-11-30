<!doctype html><html lang="bn"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>সদস্য জমার অনুরোধ</title><link rel="stylesheet" href="{{ asset('resources/css/pages/public/public-member-deposit.css') }}"></head><body>
<main class="deposit-shell">
    <header class="deposit-brand"><img src="{{ $logo }}" alt="সমিতির লোগো"><div><strong>সোসাইটি ওয়েলফেয়ার কো-অপারেটিভ ক্রেডিট ইউনিয়ন লিঃ</strong><span>স্থান: ঢেবাপাড়া, কাউখালী, রাঙ্গামাটি পার্বত্য জেলা</span></div><a href="{{ route('member.login') }}">সদস্য লগইন</a><button class="close-public-page" type="button" onclick="leaveDepositPage()" aria-label="পেজ বন্ধ করুন">× <span>বন্ধ করুন</span></button></header>
    <section class="deposit-intro"><span class="intro-icon">৳</span><div><span class="eyebrow">অনলাইন জমা</span><h1>সদস্য জমার অনুরোধ</h1><p>সদস্য আইডি ও রেজিস্টার্ড ফোন নম্বর দিয়ে জমার তথ্য পাঠান। যাচাই ও অনুমোদনের পর টাকা হিসাবে যোগ হবে।</p></div></section>
    @if($errors->any())<div class="form-alert">{{ $errors->first() }}</div>@endif
    <form method="POST" action="{{ route('public-deposits.store') }}" enctype="multipart/form-data" class="deposit-form">
        @csrf<input class="honeypot" name="website" tabindex="-1" autocomplete="off">
        <section class="form-section"><div class="section-heading"><span>১</span><div><h2>সদস্যের তথ্য</h2><p>নিবন্ধিত সদস্য খুঁজে নির্বাচন করুন</p></div></div><div class="field-grid">
            <label class="wide member-picker-label">সদস্য খুঁজুন <em>*</em><input id="memberSearch" type="search" autocomplete="off" placeholder="সদস্যের নাম বা আইডি লিখে খুঁজুন" aria-controls="memberResults" aria-expanded="false"><div id="memberResults" class="member-results" role="listbox" hidden></div><small id="memberSearchHint" class="field-hint">কমপক্ষে ২টি অক্ষর লিখে নিবন্ধিত সদস্য নির্বাচন করুন।</small></label>
            <input type="hidden" name="member_id" id="memberId" value="{{ old('member_id') }}">
            <label>নির্বাচিত সদস্যের আইডি<select id="selectedMember" required><option value="">সদস্য নির্বাচন করুন</option></select>@error('member_id')<small>{{ $message }}</small>@enderror</label>
            <label>রেজিস্টার্ড মোবাইল নম্বর<input name="phone" id="memberPhone" value="{{ old('phone') }}" readonly required type="tel" placeholder="সদস্য নির্বাচন করলে বসবে">@error('phone')<small>{{ $message }}</small>@enderror</label>
        </div></section>
        <section class="form-section"><div class="section-heading"><span>২</span><div><h2>জমার তথ্য</h2><p>জমার খাত, পরিমাণ ও পাঠানোর মাধ্যম দিন</p></div></div><div class="field-grid">
            <label>জমার খাত <em>*</em><select name="deposit_type" required><option value="">জমার খাত বেছে নিন</option><option value="share" @selected(old('deposit_type') === 'share')>শেয়ার জমা</option><option value="savings" @selected(old('deposit_type') === 'savings')>সঞ্চয় জমা</option></select>@error('deposit_type')<small>{{ $message }}</small>@enderror</label>
            <label>জমার পরিমাণ (৳) <em>*</em><input name="amount" type="number" min="100" max="100000000" step="0.01" value="{{ old('amount') }}" required placeholder="সর্বনিম্ন ১০০ টাকা">@error('amount')<small>{{ $message }}</small>@enderror</label>
            <label>টাকা জমার মাধ্যম <em>*</em><select name="payment_method" id="paymentMethod" required><option value="">মাধ্যম বেছে নিন</option><option value="cash" @selected(old('payment_method') === 'cash')>নগদ (Cash)</option><option value="bkash" @selected(old('payment_method') === 'bkash')>bKash</option><option value="nagad" @selected(old('payment_method') === 'nagad')>Nagad</option><option value="bank" @selected(old('payment_method') === 'bank')>Bank</option></select>@error('payment_method')<small>{{ $message }}</small>@enderror</label>
            <label>যে নম্বর / অ্যাকাউন্ট থেকে পাঠিয়েছেন<input name="sender_number" value="{{ old('sender_number') }}" maxlength="30" placeholder="মোবাইল বা ব্যাংক অ্যাকাউন্ট"></label>
            <label>লেনদেন নম্বর / TxnID<input name="reference" value="{{ old('reference') }}" maxlength="100" placeholder="ডিজিটাল পেমেন্ট হলে লিখুন">@error('reference')<small>{{ $message }}</small>@enderror</label>
            <label>জমার তারিখ <em>*</em><input name="transaction_date" type="date" value="{{ old('transaction_date', now()->toDateString()) }}" max="{{ now()->toDateString() }}" required>@error('transaction_date')<small>{{ $message }}</small>@enderror</label>
            <label class="wide">পেমেন্টের প্রমাণের ছবি <span>(ঐচ্ছিক, সর্বোচ্চ ৫ MB)</span><input type="file" name="payment_proof" accept="image/jpeg,image/png,image/webp,.jpg,.jpeg,.png,.webp">@error('payment_proof')<small>{{ $message }}</small>@enderror</label>
            <label class="wide">অতিরিক্ত মন্তব্য <textarea name="note" rows="3" maxlength="255" placeholder="প্রয়োজন হলে লিখুন">{{ old('note') }}</textarea></label>
        </div></section>
        <div class="form-foot"><span>তথ্য যাচাই করে পাঠান। সদস্য আইডি ও ফোন না মিললে অনুরোধ গ্রহণ হবে না।</span><button type="submit">জমার অনুরোধ পাঠান <b>→</b></button></div>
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
