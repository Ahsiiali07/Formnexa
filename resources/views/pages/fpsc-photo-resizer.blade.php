@extends('layouts.app')

@section('content')
<div id="fpsc-resizer" class="min-h-screen bg-[#f8f8f3] px-4 py-8 sm:py-12">
    <div class="max-w-4xl mx-auto space-y-6">
        <x-schema.breadcrumbs :items="[['Home', url('/')], ['FPSC Photo Resizer', route('fpsc.photo')]]" />
        <header>
            <h1 class="font-display text-3xl sm:text-5xl font-extrabold text-[#17211b]">FPSC Photo Resizer Under 30 KB</h1>
            <p class="mt-3 text-[#536058]">Choose a photo, adjust the portrait crop and save a JPEG. Your photo stays on your device.</p>
        </header>
        <div class="bg-white rounded-2xl border p-6 sm:p-8 grid gap-6 sm:grid-cols-2">
            <div class="space-y-5">
                <label class="block font-bold">Choose your photo
                    <input id="fpsc-file" type="file" accept="image/jpeg,image/png,image/webp" class="block w-full mt-2 text-sm">
                </label>
                <p class="text-sm text-[#536058]">JPG, PNG or WebP. Keep your face centered with room above your head.</p>
                <fieldset id="fpsc-controls" disabled class="space-y-3">
                    <legend class="font-bold mb-2">Adjust crop</legend>
                    @foreach(['zoom' => 'Zoom', 'horizontal' => 'Horizontal position', 'vertical' => 'Vertical position'] as $id => $label)
                        <label class="block text-sm">{{ $label }}
                            <input class="block w-full" id="fpsc-{{ $id }}" type="range" min="{{ $id === 'zoom' ? 100 : 0 }}" max="{{ $id === 'zoom' ? 300 : 100 }}" value="{{ $id === 'zoom' ? 100 : 50 }}">
                        </label>
                    @endforeach
                </fieldset>
                <noscript>Enable JavaScript to resize a photo on your device.</noscript>
            </div>
            <div class="space-y-3">
                <div style="aspect-ratio:7/9;max-width:245px;background:#f2f5f1;border:1px dashed #9eafa4;border-radius:12px;overflow:hidden;display:grid;place-items:center">
                    <span id="fpsc-placeholder" class="text-sm text-[#536058]">Portrait preview</span>
                    <canvas id="fpsc-preview" width="420" height="540" style="width:100%" hidden aria-label="Cropped photo preview"></canvas>
                </div>
                <p id="fpsc-status" role="status" class="text-sm"></p>
                <a id="fpsc-download" hidden download="fpsc-photo.jpg" class="rounded-xl bg-[#184f3a] text-white px-5 py-2 font-bold">Download JPEG</a>
            </div>
        </div>
        <p class="text-sm text-[#536058]">FPSC’s general recruitment guide asks for a recent passport-size JPEG smaller than 30 KB. This tool checks the actual file size before enabling download. <a class="underline" href="https://cp.fpsc.gov.pk/gr_one/Guidelines_for_Online_Application_Submission_FPSC_updated_09-09-2025.pdf">Read the FPSC instructions</a>.</p>
    </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('js/fpsc-photo.js') }}" defer></script>
@endpush
