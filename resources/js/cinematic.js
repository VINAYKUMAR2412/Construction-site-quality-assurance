import './echo';

document.addEventListener('DOMContentLoaded', () => {
  // Real-time QA Updates Listener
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
            listEl.style.display = 'block';
            const itemHtml = `
                <div class="ob-update-item flash-lime-bg" style="transition: background-color 1s ease;">
                    <div class="ob-update-item__meta">
                        <span class="ob-status-badge ob-status-badge--${update.status}">${update.status.replace('_', ' ')}</span>
                        <span class="mono-xs">Just now</span>
                    </div>
                    <h4 class="ob-update-item__title">${update.site_name}</h4>
                    <p class="ob-update-item__desc">${(update.work_completed || '').substring(0, 120)}...</p>
                    <div class="ob-update-item__footer">
                        <div class="ob-update-item__stats mono-xs">
                            ${update.weather ? `<span>🌤️ ${update.weather}</span>` : ''}
                            <span>👷 ${update.workers_count}</span>
                        </div>
                        <div class="ob-update-item__actions">
                            <a href="/construction/${update.id}" class="ob-btn ob-btn--ghost" style="padding: 0.5rem 1rem; font-size: 0.8rem;">View</a>
                        </div>
                    </div>
                </div>
            `;
            listEl.insertAdjacentHTML('afterbegin', itemHtml);
            setTimeout(() => listEl.firstElementChild.classList.remove('flash-lime-bg'), 2000);
        }
      });
  }  // Mobile Nav Toggle
  const toggle = document.getElementById('nav-toggle');
  const overlay = document.getElementById('mobile-overlay');
  if (toggle && overlay) {
    toggle.addEventListener('click', () => {
      const isActive = overlay.style.display === 'flex';
      overlay.style.display = isActive ? 'none' : 'flex';
      overlay.style.flexDirection = 'column';
      overlay.style.padding = '6rem 2rem';
      overlay.style.position = 'fixed';
      overlay.style.inset = '0';
      overlay.style.background = 'var(--obsidian)';
      overlay.style.zIndex = '90';
      document.body.style.overflow = isActive ? '' : 'hidden';
    });
    
    overlay.querySelectorAll('a').forEach(link => {
      link.addEventListener('click', () => {
        overlay.style.display = 'none';
        document.body.style.overflow = '';
      });
    });
  }

  // Smooth Scroll
  document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
      const targetId = this.getAttribute('href');
      if (targetId === '#') return;
      
      const target = document.querySelector(targetId);
      if (target) {
        e.preventDefault();
        target.scrollIntoView({ behavior: 'smooth' });
      }
    });
  });

  // Testimonials Carousel
  const track = document.getElementById('testimonials-track');
  const prev = document.getElementById('testimonials-prev');
  const next = document.getElementById('testimonials-next');
  const dotsContainer = document.getElementById('testimonials-dots');
  
  if (track && prev && next && dotsContainer) {
    const slides = track.querySelectorAll('.ob-testimonial');
    const dots = dotsContainer.querySelectorAll('.ob-testimonials__dot');
    let current = 0;
    
    function goTo(index) {
      current = (index + slides.length) % slides.length;
      track.style.transform = `translateX(-${current * 100}%)`;
      dots.forEach((dot, i) => dot.classList.toggle('active', i === current));
    }
    
    prev.addEventListener('click', () => goTo(current - 1));
    next.addEventListener('click', () => goTo(current + 1));
    
    dots.forEach(dot => {
      dot.addEventListener('click', () => goTo(parseInt(dot.dataset.index)));
    });
  }

  // Back to Top
  const backToTop = document.getElementById('back-to-top');
  if (backToTop) {
    window.addEventListener('scroll', () => {
      if (window.scrollY > 500) {
        backToTop.classList.add('visible');
      } else {
        backToTop.classList.remove('visible');
      }
    }, { passive: true });
    
    backToTop.addEventListener('click', () => {
      window.scrollTo({ top: 0, behavior: 'smooth' });
    });
  }

});
  // Sparkline Chart Generator for App Dashboard
  document.querySelectorAll('[data-sparkline]').forEach(container => {
    const raw = container.dataset.sparkline;
    if (!raw) return;
    const points = raw.split(',').map(Number).filter(n => !isNaN(n));
    if (points.length < 2) return;

    const chartEl = container.querySelector('.ob-sparkline-container');
    if (!chartEl) return;

    const w = chartEl.clientWidth || 800;
    const h = chartEl.clientHeight || 200;
    const maxVal = Math.max(...points, 1);
    const minVal = Math.min(...points, 0);
    const range = maxVal - minVal || 1;
    const pad = 4;

    const coords = points.map((v, i) => {
      const x = pad + (i / (points.length - 1)) * (w - pad * 2);
      const y = pad + ((maxVal - v) / range) * (h - pad * 2);
      return `${x},${y}`;
    });

    const linePoints = coords.join(' ');
    const firstX = pad;
    const lastX = pad + ((points.length - 1) / (points.length - 1)) * (w - pad * 2);
    const areaPoints = `${firstX},${h - pad} ${linePoints} ${lastX},${h - pad}`;

    const svg = document.createElementNS('http://www.w3.org/2000/svg', 'svg');
    svg.setAttribute('viewBox', `0 0 ${w} ${h}`);
    svg.setAttribute('preserveAspectRatio', 'none');
    svg.style.width = '100%';
    svg.style.height = '100%';

    const area = document.createElementNS('http://www.w3.org/2000/svg', 'polyline');
    area.setAttribute('points', areaPoints);
    area.setAttribute('fill', 'rgba(204,255,0,0.1)');
    svg.appendChild(area);

    const line = document.createElementNS('http://www.w3.org/2000/svg', 'polyline');
    line.setAttribute('points', linePoints);
    line.setAttribute('fill', 'none');
    line.setAttribute('stroke', '#ccff00');
    line.setAttribute('stroke-width', '4');
    svg.appendChild(line);

    chartEl.innerHTML = '';
    chartEl.appendChild(svg);
  });
