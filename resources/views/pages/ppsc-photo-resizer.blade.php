@extends('layouts.app')
@section('content')
<main class="max-w-3xl mx-auto px-4 py-8 w-full">
<h1 class="text-3xl font-bold mb-4">PPSC Photo Resizer</h1><p class="mb-6">Prepare a JPEG for your PPSC application. Enter the dimensions and maximum size shown by your current application form. Defaults are examples, not official requirements.</p>
<form id="image-resize" class="grid gap-4 bg-white border rounded-xl p-5">
<label>Image (JPEG, PNG or WebP, up to 10 MB)<input required id="source-image" type="file" accept="image/jpeg,image/png,image/webp" class="block w-full"></label>
<label>Width in pixels<input required id="image-width" type="number" min="20" max="2000" value="420" class="block border rounded p-2 w-full"></label>
<label>Height in pixels<input required id="image-height" type="number" min="20" max="2000" value="540" class="block border rounded p-2 w-full"></label>
<label>Maximum size in KB (1 KB = 1,000 bytes)<input required id="image-limit" type="number" min="5" max="1000" value="50" class="block border rounded p-2 w-full"></label>
<button class="bg-green-900 text-white rounded p-3">Resize image</button>
<p id="resize-status" role="status"></p><img id="resize-preview" hidden alt="Resized image preview" style="max-width:100%"><a id="resize-download" hidden download="ppsc-photo-resizer.jpg" class="underline">Download JPEG</a>
</form>
<h2 class="text-xl font-bold mt-8">Check your result before uploading</h2>
<p>The image is fitted without stretching or cropping, with white padding where needed. Preview at full size and check that fine details remain readable. If the limit cannot be met, reduce the dimensions or choose a clearer source image. Image processing uses your browser.</p>
<p class="mt-4">Follow the requirements on your application form. This tool does not guarantee acceptance.</p>
<nav class="flex flex-wrap gap-4 mt-6"><a href="/signature-resizer">Signature resizer</a><a href="/ppsc-photo-resizer">PPSC photo resizer</a><a href="/fpsc-photo-resizer">FPSC photo resizer</a><a href="/resume-templates/pakistan-cv">Pakistan CV template</a></nav>
</main>
@endsection
@push('scripts')<script src="{{ asset('js/application-image.js') }}" defer></script>@endpush
