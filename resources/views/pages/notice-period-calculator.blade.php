@extends('layouts.app')
@section('content')
<section class="max-w-4xl mx-auto px-4 sm:px-6 py-10 sm:py-14 space-y-7">
<header class="max-w-2xl">
<span class="inline-flex items-center rounded-full bg-[#e8f7ed] px-3 py-1 text-xs font-bold text-[#184f3a]">Free date calculator</span>
<h1 class="font-display text-3xl sm:text-4xl font-extrabold text-[#17211b] mt-3">Notice Period Calculator</h1>
<p class="text-[#536058] leading-relaxed mt-3">Calculate a possible final day from your notice date. Check the result against your contract and confirm it with your employer.</p>
</header>
<form id="notice-form" class="bg-white border border-[#dfe4df] rounded-3xl p-5 sm:p-8 shadow-sm space-y-6">
<div class="grid sm:grid-cols-2 gap-5">
<label class="block text-sm font-bold text-[#34423a]">Notice date
<input type="date" name="start" required class="mt-2 block w-full rounded-xl border-[#cbd5ce] focus:border-[#184f3a] focus:ring-[#184f3a]">
</label>
<label class="block text-sm font-bold text-[#34423a]">Notice period in days
<input type="number" name="days" min="1" max="365" value="30" required list="presets" inputmode="numeric" class="mt-2 block w-full rounded-xl border-[#cbd5ce] focus:border-[#184f3a] focus:ring-[#184f3a]">
<datalist id="presets"><option value="7"><option value="14"><option value="15"><option value="30"><option value="60"><option value="90"></datalist>
</label>
<label class="block text-sm font-bold text-[#34423a]">Count
<select name="mode" class="mt-2 block w-full rounded-xl border-[#cbd5ce] focus:border-[#184f3a] focus:ring-[#184f3a]"><option value="calendar">Calendar days</option><option value="working">Working days</option></select>
</label>
<label class="block text-sm font-bold text-[#34423a]">Weekend to skip in working-day mode
<select name="weekend" class="mt-2 block w-full rounded-xl border-[#cbd5ce] focus:border-[#184f3a] focus:ring-[#184f3a]"><option value="0,6">Saturday and Sunday</option><option value="0">Sunday only</option><option value="5,6">Friday and Saturday</option><option value="">No weekend days</option></select>
</label>
<label class="block text-sm font-bold text-[#34423a] sm:col-span-2">Optional dates to skip
<textarea name="holidays" rows="2" placeholder="YYYY-MM-DD, for example 2027-01-01" class="mt-2 block w-full rounded-xl border-[#cbd5ce] focus:border-[#184f3a] focus:ring-[#184f3a]"></textarea>
<span class="mt-1 block text-xs font-normal text-[#68736d]">Used only in working-day mode. Public holidays are not added automatically.</span>
</label>
</div>
<label class="flex items-start gap-3 text-sm text-[#34423a]"><input name="include" type="checkbox" class="mt-1 rounded border-[#aebbb1] text-[#184f3a] focus:ring-[#184f3a]">Count the notice date as day one</label>
<div class="border-t border-[#e8eee9] pt-5">
<button class="rounded-xl bg-[#184f3a] hover:bg-[#123e2d] px-6 py-3 text-white font-bold">Calculate final day</button>
<p id="notice-result" role="status" aria-live="polite" class="mt-4 font-bold text-[#17211b]"></p>
<a hidden id="letter-link" class="mt-3 rounded-xl bg-[#e8f7ed] px-4 py-3 font-bold text-[#184f3a]">Use this date in my resignation letter →</a>
</div>
</form>
<section class="bg-[#fbfbf7] border border-[#e5e9e4] rounded-3xl p-6 sm:p-8 space-y-3">
<h2 class="font-display text-xl font-extrabold text-[#17211b]">How the date is counted</h2>
<p class="text-sm text-[#536058] leading-relaxed">The default counts from the day after notice. Fourteen calendar days after December 28 ends January 11. Counting December 28 as day one ends January 10. Calendar mode includes weekends and holidays. Working-day mode skips only the weekend and dates you enter.</p>
<p class="text-sm text-[#536058] leading-relaxed">This tool calculates dates. It does not determine contractual notice requirements. Confirm the relevant final employment and attendance dates with your employer.</p>
</section>
</section>
<script src="{{ asset('js/notice-calculator.js') }}" defer></script>
@endsection
