@extends('layouts.app')
@section('content')
<section class="max-w-3xl mx-auto px-4 py-12 space-y-6">
<h1 class="text-3xl font-bold">Resume PDF Compressor</h1>
<p>Optimize PDF structure while keeping selectable text and page layout. Your file stays in this browser. Already optimized PDFs may not become smaller.</p>
<form id="compress-form" class="bg-white border rounded-2xl p-6 space-y-4">
<label class="block">Resume PDF (up to 20 MB)<input id="resume-pdf" type="file" accept=".pdf,application/pdf" required class="block my-2"></label>
<label class="block">Upload limit <select id="limit" class="border p-2"><option value="200000">200 KB</option><option value="500000">500 KB</option><option value="1000000" selected>1 MB</option><option value="2000000">2 MB</option></select></label>
<button class="bg-[#184f3a] text-white rounded-xl px-6 py-3">Optimize PDF</button>
<p id="compress-status" role="status"></p><a id="compress-download" hidden class="underline font-bold">Download PDF</a>
</form>
<h2 class="text-xl font-bold">Can I reach 200 KB?</h2>
<p>This tool compresses PDF object structure. It does not turn text into images. If a large photograph dominates the file, resize it in your resume editor and export again. The target size is a check, not a guarantee.</p>
<p>Use an unsigned PDF. Rewriting invalidates digital signatures. Password-protected files and interactive forms are unsupported.</p>
<p>Open the downloaded file and check every page. <a class="underline" href="{{ route('resume.checker') }}">Preview its extracted text in the ATS checker</a> or <a class="underline" href="{{ route('resume.builder') }}">edit your resume</a>.</p>
</section>
<script>
document.getElementById('compress-form').addEventListener('submit',async event=>{
 event.preventDefault();const button=event.currentTarget.querySelector('button'),status=document.getElementById('compress-status'),link=document.getElementById('compress-download'),file=document.getElementById('resume-pdf').files[0];
 link.hidden=true;if(link.dataset.url){URL.revokeObjectURL(link.dataset.url);delete link.dataset.url;}
 if(!file||file.size>20*1024*1024){status.textContent='Choose a PDF up to 20 MB.';return;}
 button.disabled=true;status.textContent='Optimizing PDF…';window.track?.('tool_start');
 try{const input=await file.arrayBuffer();if(!new TextDecoder().decode(input.slice(0,1024)).includes('%PDF-'))throw Error('Choose a valid PDF.');
 const output=await window.optimizeResumePdf(input),smaller=output.length<file.size,blob=smaller?new Blob([output],{type:'application/pdf'}):file;
 status.textContent='Original '+file.size.toLocaleString()+' bytes. Output '+blob.size.toLocaleString()+' bytes. '+(smaller?'Saved '+((1-blob.size/file.size)*100).toFixed(1)+'%. ':'No reduction available. Download keeps the original. ')+(blob.size<Number(document.getElementById('limit').value)?'Below your limit.':'Still at or above your limit. Reduce large images in the source document.');
 link.href=link.dataset.url=URL.createObjectURL(blob);link.download='resume-optimized.pdf';link.hidden=false;
 }catch(error){status.textContent='Unable to optimize. Try an unsigned, unlocked PDF exported from your editor. '+error.message;}
 finally{button.disabled=false;}
});
</script>
@endsection
