@extends('layouts.app')
@section('content')
<section class="max-w-3xl mx-auto px-4 py-12 space-y-6">
<h1 class="text-3xl font-bold">Notice Period Calculator</h1>
<p>Calculate a final day from your notice date. Confirm the result with your employer before using it in a resignation letter.</p>
<form id="notice-form" class="bg-white border rounded-2xl p-6 space-y-4">
<label class="block">Notice date <input type="date" name="start" required class="border rounded p-2"></label>
<label class="block">Days <input type="number" name="days" value="30" min="1" max="365" required list="presets" class="border rounded p-2"></label>
<datalist id="presets"><option value="7"><option value="14"><option value="15"><option value="30"><option value="60"><option value="90"></datalist>
<label class="block">Count <select name="mode" class="border p-2"><option value="calendar">Calendar days</option><option value="working">Working days</option></select></label>
<label class="block">Weekend for working days <select name="weekend" class="border p-2"><option value="0,6">Saturday and Sunday</option><option value="0">Sunday only</option><option value="5,6">Friday and Saturday</option><option value="">No exclusions</option></select></label>
<label class="block">Excluded dates for working days <textarea name="holidays" placeholder="2027-01-01, 2027-01-04" class="block w-full border p-2"></textarea></label>
<label class="block"><input type="checkbox" name="include"> Count the notice date as day one</label>
<button class="bg-[#184f3a] text-white rounded-xl px-6 py-3">Calculate final day</button>
<p id="notice-result" role="status"></p><a hidden id="letter-link" class="underline font-bold">Use this date in my resignation letter</a>
</form>
<h2 class="text-xl font-bold">How the date is counted</h2>
<p>The default starts the day after notice. Fourteen calendar days after December 28 ends January 11. Including December 28 gives January 10. Calendar mode includes weekends and holidays. Working-day mode skips only the weekend and dates you choose. Public holidays are not added automatically.</p>
<p>This tool calculates dates. It does not determine contractual notice requirements. If the period ends on a weekend, confirm your employment end date and final attendance date with your employer.</p>
<a href="{{ url('/resignation-letter-generator') }}" class="underline">Write a resignation letter</a>
</section>
<script src="{{ asset('js/notice-calculator.js') }}" defer></script>
@endsection
