import './echo';

document.addEventListener('DOMContentLoaded',()=>{
/* ---- Custom Cursor ---- */
const c=document.createElement('div');c.className='cursor';document.body.appendChild(c);
let cx=0,cy=0,mx=0,my=0;
document.addEventListener('mousemove',e=>{mx=e.clientX;my=e.clientY});
(function loop(){cx+=(mx-cx)*.12;cy+=(my-cy)*.12;c.style.left=cx+'px';c.style.top=cy+'px';requestAnimationFrame(loop)})();
document.querySelectorAll('a,button,[data-hover]').forEach(el=>{
  el.addEventListener('mouseenter',()=>c.classList.add('hover'));
  el.addEventListener('mouseleave',()=>c.classList.remove('hover'));
});

/* ---- Real-time QA Updates Listener ---- */
if (window.Echo) {
    window.Echo.channel('construction-updates')
        .listen('ConstructionUpdateCreated', (e) => {
            const update = e.update;
            
            // Update stats
            const totalInspectionsEl = document.getElementById('stat-total-inspections');
            if (totalInspectionsEl) {
                totalInspectionsEl.innerText = parseInt(totalInspectionsEl.innerText) + 1;
                totalInspectionsEl.classList.add('flash-lime');
                setTimeout(() => totalInspectionsEl.classList.remove('flash-lime'), 1000);
            }
            
            // Prepend to Recent Updates list
            const listEl = document.getElementById('recent-updates-list');
            const placeholder = document.getElementById('no-updates-placeholder');
            
            if (placeholder) placeholder.style.display = 'none';
            
            if (listEl) {
                listEl.style.display = 'flex';
                const itemHtml = `
                    <div class="ed-card flash-lime-bg" style="transition: background-color 1s ease;">
                        <div class="ed-card__body">
                            <div style="display:flex; justify-content:space-between; align-items:flex-start; margin-bottom: 8px;">
                                <h4 class="ed-card__title">${update.site_name}</h4>
                                <span class="ed-card__status">${update.status.replace('_', ' ')}</span>
                            </div>
                            <p style="color:var(--meta); font-size:15px;">${(update.work_completed || '').substring(0, 120)}...</p>
                        </div>
                        <div class="ed-card__footer">
                            <div style="display:flex; gap: 16px;">
                                <span class="mono">Just now</span>
                                <span class="mono">👷 ${update.workers_count}</span>
                            </div>
                            <div style="display:flex; gap: 16px;">
                                <a href="/construction/${update.id}" class="ed-card__link">View</a>
                            </div>
                        </div>
                    </div>
                `;
                listEl.insertAdjacentHTML('afterbegin', itemHtml);
                setTimeout(() => listEl.firstElementChild.classList.remove('flash-lime-bg'), 2000);
            }
        });
}

/* ---- Hero Letter Reveal ---- */
document.querySelectorAll('.ed-hero__title').forEach(el=>{
  const text=el.textContent;el.innerHTML='';
  let delay=0;
  for(const ch of text){
    const s=document.createElement('span');s.className='char';s.textContent=ch===' '?'\u00A0':ch;
    s.style.animationDelay=delay+'s';el.appendChild(s);delay+=.04;
  }
});

/* ---- Scroll Reveal ---- */
const obs=new IntersectionObserver(entries=>{
  entries.forEach(e=>{if(e.isIntersecting){e.target.classList.add('visible');obs.unobserve(e.target)}});
},{threshold:.1});
document.querySelectorAll('.reveal').forEach(el=>obs.observe(el));

/* ---- Range Slider ---- */
const slider=document.getElementById('progress_percentage');
const display=document.getElementById('progress-display');
if(slider&&display){
  const update=()=>{display.textContent=slider.value+'%';const p=((slider.value-slider.min)/(slider.max-slider.min))*100;slider.style.background=`linear-gradient(to right,#000 ${p}%,rgba(0,0,0,.1) ${p}%)`};
  slider.addEventListener('input',update);update();
}

/* ---- Smooth Scroll ---- */
document.querySelectorAll('a[href^="#"]').forEach(a=>{
  a.addEventListener('click',e=>{const t=document.querySelector(a.getAttribute('href'));if(t){e.preventDefault();t.scrollIntoView({behavior:'smooth'})}});
});

/* ---- Nav shrink ---- */
const nav=document.getElementById('ed-nav');
window.addEventListener('scroll',()=>{if(!nav)return;nav.style.padding=window.scrollY>80?'16px 48px':'24px 48px'},{passive:true});

/* ---- Sparkline Chart Generator ---- */
document.querySelectorAll('.ed-sparkline[data-points]').forEach(container=>{
  const raw=container.dataset.points;
  if(!raw)return;
  const points=raw.split(',').map(Number).filter(n=>!isNaN(n));
  if(points.length<2)return;

  const chartEl=container.querySelector('.ed-sparkline__chart');
  if(!chartEl)return;

  const w=chartEl.clientWidth||300;
  const h=chartEl.clientHeight||60;
  const maxVal=Math.max(...points,1);
  const minVal=Math.min(...points,0);
  const range=maxVal-minVal||1;
  const pad=4;

  const coords=points.map((v,i)=>{
    const x=pad+(i/(points.length-1))*(w-pad*2);
    const y=pad+((maxVal-v)/range)*(h-pad*2);
    return `${x},${y}`;
  });

  const linePoints=coords.join(' ');
  // Area: close the path to the bottom
  const firstX=pad;
  const lastX=pad+((points.length-1)/(points.length-1))*(w-pad*2);
  const areaPoints=`${firstX},${h-pad} ${linePoints} ${lastX},${h-pad}`;

  const svg=document.createElementNS('http://www.w3.org/2000/svg','svg');
  svg.setAttribute('viewBox',`0 0 ${w} ${h}`);
  svg.setAttribute('preserveAspectRatio','none');

  const area=document.createElementNS('http://www.w3.org/2000/svg','polyline');
  area.setAttribute('points',areaPoints);
  area.classList.add('sparkline-area');
  svg.appendChild(area);

  const line=document.createElementNS('http://www.w3.org/2000/svg','polyline');
  line.setAttribute('points',linePoints);
  svg.appendChild(line);

  chartEl.innerHTML='';
  chartEl.appendChild(svg);
});

/* ---- Print Button ---- */
document.querySelectorAll('.ed-print-btn').forEach(btn=>{
  btn.addEventListener('click',()=>window.print());
});

});
