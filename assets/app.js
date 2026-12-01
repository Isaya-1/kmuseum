document.addEventListener('DOMContentLoaded',()=>{
  const toggle=document.querySelector('.menu-toggle');
  const nav=document.querySelector('.main-nav');
  toggle?.addEventListener('click',()=>{const open=nav.classList.toggle('open');toggle.setAttribute('aria-expanded',String(open));});
  const slides=[...document.querySelectorAll('.slide')];
  const dots=[...document.querySelectorAll('[data-dot]')];
  if(slides.length){let current=0;const show=(n)=>{current=(n+slides.length)%slides.length;slides.forEach((s,i)=>s.classList.toggle('shown',i===current));dots.forEach((d,i)=>d.classList.toggle('active',i===current));};document.querySelector('[data-prev]')?.addEventListener('click',()=>show(current-1));document.querySelector('[data-next]')?.addEventListener('click',()=>show(current+1));dots.forEach((d,i)=>d.addEventListener('click',()=>show(i)));show(0);if(slides.length>1)setInterval(()=>show(current+1),5500);}
  const adminTrigger=document.querySelector('[data-admin-trigger]');
  let taps=0,timer;adminTrigger?.addEventListener('click',()=>{taps++;clearTimeout(timer);if(taps>=7){window.location.href='?tab=admin';return;}timer=setTimeout(()=>taps=0,5000);});
  document.querySelectorAll('form[onsubmit]').forEach(form=>form.addEventListener('submit',e=>{if(!confirm(form.getAttribute('onsubmit').match(/confirm\('([^']+)/)?.[1]||'Continue?'))e.preventDefault();}));
});
