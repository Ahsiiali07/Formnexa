(function(root){
function parse(s){if(!/^\d{4}-\d{2}-\d{2}$/.test(s))throw Error('Enter a valid date.');const d=new Date(s+'T12:00:00Z');if(isNaN(d)||d.toISOString().slice(0,10)!==s)throw Error('Invalid date.');return d;}
function calculate(start,count,mode,weekend,holidays,include){
 let day=parse(start);count=Number(count);if(!Number.isInteger(count)||count<1||count>365)throw Error('Choose 1 to 365 days.');
 const excluded=new Set(holidays.map(v=>parse(v).toISOString().slice(0,10)));
 if(!include)day.setUTCDate(day.getUTCDate()+1);
 for(let i=0;i<3000;i++){const key=day.toISOString().slice(0,10);if(mode==='calendar'||(!weekend.includes(day.getUTCDay())&&!excluded.has(key))){if(--count===0)return key;}day.setUTCDate(day.getUTCDate()+1);}
 throw Error('Could not calculate this range.');
}
root.noticeDate=calculate;if(typeof document==='undefined')return;
const form=document.getElementById('notice-form');if(!form)return;
form.addEventListener('submit',e=>{e.preventDefault();const out=document.getElementById('notice-result'),link=document.getElementById('letter-link');link.hidden=true;
try{const date=calculate(form.start.value,form.days.value,form.mode.value,form.weekend.value.split(',').filter(Boolean).map(Number),form.holidays.value.split(/[,\s]+/).filter(Boolean),form.include.checked);
out.textContent='Calculated final day: '+date;link.href='/resignation-letter-generator?last_day='+date;link.hidden=false;window.track?.('tool_start');}catch(e){out.textContent=e.message;}});
})(globalThis);
