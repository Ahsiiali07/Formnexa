<style>
.image-tool{max-width:1080px;margin:0 auto;padding:40px 20px;color:#17211b}.image-tool h1{font-size:clamp(28px,5vw,42px);font-weight:800;margin:12px 0}.image-tool p{line-height:1.7;color:#536058}.image-tool .it-steps{display:flex;gap:18px;flex-wrap:wrap;margin:24px 0;font-weight:700;color:#184f3a}.it-grid{display:grid;grid-template-columns:1fr 1fr;gap:24px}.it-card{border:1px solid #dfe4df;border-radius:20px;padding:24px;background:#fff;min-width:0}.image-tool h2{font-size:19px;font-weight:750;margin:0 0 16px}.it-upload{display:block;border:2px dashed #a3b8ac;background:#f4f8f5;border-radius:14px;padding:24px 16px;margin-bottom:24px}.image-tool input{display:block;width:100%;box-sizing:border-box;margin:8px 0 16px;border:1px solid #a3b8ac;border-radius:9px;padding:12px;font-size:16px;background:white;color:#17211b}.image-tool input[type=file]{padding:8px;font-size:14px}.it-fields{display:grid;grid-template-columns:1fr 1fr;gap:16px}.image-tool label{font-weight:600}.image-tool .it-action{display:block;background:#184f3a;color:white;border:0;border-radius:12px;padding:15px 20px;font-size:16px;font-weight:700;text-align:center;width:100%;cursor:pointer;margin-top:14px}.image-tool .it-action:disabled{opacity:.6;cursor:wait}.it-preview{background:#f4f6f3;border:1px solid #dfe4df;border-radius:14px;min-height:230px;display:grid;place-items:center;padding:16px}.it-preview img{max-width:100%;max-height:360px;object-fit:contain}.image-tool [hidden]{display:none!important}.it-help{margin-top:28px;padding:24px;background:#f4f8f5;border-radius:16px}.image-tool nav{display:flex;gap:20px;flex-wrap:wrap;margin-top:24px}.image-tool a:not(.it-action){color:#184f3a;text-decoration:underline}.image-tool :focus-visible{outline:3px solid #568a72;outline-offset:3px}@media(max-width:700px){.it-grid{grid-template-columns:1fr}.image-tool{padding:24px 16px}.it-card{padding:20px}}
</style>
<div class="image-tool">
<a href="/">Home</a>
<h1>{{ $toolTitle }}</h1><p>Upload your image, choose the size you need, then preview and download your JPEG.</p>
@if($toolSlug === 'ppsc-photo-resizer')<p>Enter the dimensions and size limit shown on your PPSC application. The starting values below are examples, not official requirements.</p>@else<p>Start with a clear signature on a plain background. Choose the dimensions and file limit required by your application.</p>@endif
<ol class="it-steps"><li>1. Upload</li><li>2. Set size</li><li>3. Preview &amp; download</li></ol>
<div class="it-grid">
<form id="image-resize" class="it-card">
<h2>1. Choose your image</h2>
<label class="it-upload" for="source-image">Select an image<input required id="source-image" type="file" accept="image/jpeg,image/png,image/webp"><small>JPEG, PNG or WebP, up to 10 MB</small></label>
<h2>2. Set your output size</h2>
<div class="it-fields"><label for="image-width">Width (px)<input required id="image-width" type="number" min="20" max="2000" step="1" value="{{ $width }}"></label><label for="image-height">Height (px)<input required id="image-height" type="number" min="20" max="2000" step="1" value="{{ $height }}"></label></div>
<label for="image-limit">Maximum file size (KB)<input required id="image-limit" type="number" min="5" max="1000" value="{{ $limit }}"></label>
<p><small>1 KB = 1,000 bytes. White padding preserves the image proportions.</small></p>
<button class="it-action" type="submit">Resize &amp; preview</button>
<noscript><p>Enable JavaScript to resize your image.</p></noscript>
</form>
<section class="it-card" aria-labelledby="result-heading"><h2 id="result-heading">3. Preview &amp; download</h2><div class="it-preview"><p id="resize-placeholder">Your resized image will appear here.</p><img id="resize-preview" hidden alt="Resized image preview"></div><p id="resize-status" role="status" aria-live="polite"></p><a id="resize-download" class="it-action" hidden download="{{ $toolSlug }}.jpg">Download JPEG</a><p>Review fine details before uploading the result to your application. Change the settings and resize again if needed.</p></section>
</div>
<section class="it-help"><h2>Get a clear result</h2><p>The tool fits your entire image inside the chosen dimensions without stretching or cropping. If your original has large margins, crop them first. If the file limit cannot be met, reduce dimensions or increase the limit to match your form. Image processing happens in your browser.</p><p>Always follow the application's requirements. A resized image does not guarantee acceptance.</p></section>
<nav aria-label="Related application tools"><a href="/signature-resizer">Signature resizer</a><a href="/ppsc-photo-resizer">PPSC photo resizer</a><a href="/fpsc-photo-resizer">FPSC photo resizer</a><a href="/resume-templates/pakistan-cv">Pakistan CV template</a></nav>
</div>
