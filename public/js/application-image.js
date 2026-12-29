(() => {
const form = document.getElementById('image-resize');
if (!form) return;
const status = document.getElementById('resize-status'), link = document.getElementById('resize-download'), preview = document.getElementById('resize-preview');
let outputUrl;
const placeholder = document.getElementById("resize-placeholder");
function reset() { placeholder.hidden = false; link.hidden = true; preview.hidden = true; if (outputUrl) URL.revokeObjectURL(outputUrl); outputUrl = null; }
form.addEventListener('input', () => { reset(); status.textContent = ''; });
form.addEventListener('submit', async event => {
 event.preventDefault(); reset(); const button = form.querySelector('button'); button.disabled = true; button.textContent = "Resizing..."; form.setAttribute("aria-busy", "true");
 for (const input of form.querySelectorAll("input")) input.disabled = true;
 let inputUrl;
 try {
 const file = document.getElementById('source-image').files[0];
 if (!file || !['image/jpeg','image/png','image/webp'].includes(file.type) || file.size > 10000000) throw new Error('Choose a JPEG, PNG or WebP up to 10 MB.');
 const width = Number(document.getElementById('image-width').value), height = Number(document.getElementById('image-height').value), limit = Number(document.getElementById('image-limit').value)*1000;
 inputUrl = URL.createObjectURL(file); const image = new Image(); image.src = inputUrl; await image.decode();
 if (image.naturalWidth * image.naturalHeight > 40000000) throw new Error('Use an image below 40 megapixels.');
 const canvas = document.createElement('canvas'); canvas.width = width; canvas.height = height;
 const ctx = canvas.getContext('2d'); ctx.fillStyle = '#fff'; ctx.fillRect(0,0,width,height);
 const scale = Math.min(width/image.naturalWidth,height/image.naturalHeight);
 const w = image.naturalWidth*scale, h = image.naturalHeight*scale;
 ctx.drawImage(image,(width-w)/2,(height-h)/2,w,h);
 let blob;
 for (let step = 95; step >= 15; step -= 5) { blob = await new Promise(resolve => canvas.toBlob(resolve,'image/jpeg',step/100)); if (blob && blob.size < limit) break; }
 if (!blob || blob.size >= limit) throw new Error('Cannot meet this limit at these dimensions. Reduce dimensions or increase the size limit.');
 outputUrl = URL.createObjectURL(blob); link.href = outputUrl; preview.src = outputUrl; link.hidden = preview.hidden = false; placeholder.hidden = true;
 status.textContent = `${width} x ${height} pixels, ${(blob.size/1000).toFixed(2)} KB. Check readability before downloading.`;
 } catch (error) { status.textContent = error.message || 'Unable to read this image.'; }
 finally { if(inputUrl) URL.revokeObjectURL(inputUrl); button.disabled = false; button.textContent = "Resize & preview"; form.removeAttribute("aria-busy"); for (const input of form.querySelectorAll("input")) input.disabled = false; }
});
})();
