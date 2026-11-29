document.addEventListener('DOMContentLoaded',()=>{
 const observer=new IntersectionObserver(entries=>entries.forEach(entry=>{if(entry.isIntersecting){entry.target.classList.add('revealed');observer.unobserve(entry.target)}}),{threshold:.12});
 document.querySelectorAll('[data-reveal]').forEach(el=>observer.observe(el));
 const menu=document.querySelector('.mobile-menu'),nav=document.querySelector('.main-nav');
 if(menu&&nav) menu.addEventListener('click',()=>nav.classList.toggle('open'));
 document.querySelectorAll('form[data-confirm]').forEach(form=>form.addEventListener('submit',e=>{if(!form.reportValidity())e.preventDefault()}));
 document.querySelectorAll('[data-click-feedback]').forEach(el=>el.addEventListener('click',()=>{el.classList.add('clicked');setTimeout(()=>el.classList.remove('clicked'),180)}));
 document.querySelectorAll('.password-toggle').forEach(button=>button.addEventListener('click',()=>{
  const input=document.getElementById(button.getAttribute('aria-controls'));
  if(!(input instanceof HTMLInputElement)) throw new Error('Input kata sandi tidak ditemukan.');
  const visible=input.type==='password';
  input.type=visible?'text':'password';
  button.textContent=visible?'Sembunyikan':'Tampilkan';
  button.setAttribute('aria-label',visible?'Sembunyikan kata sandi':'Tampilkan kata sandi');
  button.setAttribute('aria-pressed',String(visible));
 }));
});
