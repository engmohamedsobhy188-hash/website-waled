import React, { useEffect, useRef, useState } from 'react';
import { createRoot } from 'react-dom/client';
import { createPortal } from 'react-dom';
import { ArrowLeft, ChevronDown, X } from 'lucide-react';

const byId = id => document.getElementById(id);
const projects = JSON.parse(byId('project-data').textContent);
const cards = Array.from(document.querySelectorAll('[data-project]'));
const types = [...new Set(projects.map(project => project.type))];
const photos = [
    ['villa-1050', 'تصوّر لفيلا عصرية عند الغروب'],
    ['pool', 'المسبح في مشروع كريستال بلازا'],
    ['interior', 'التشطيبات الداخلية في كريستال بلازا'],
];

function Gallery() {
    const [current, setCurrent] = useState(0);
    useEffect(() => {
        const motion = matchMedia('(prefers-reduced-motion: reduce)');
        const timer = setInterval(() => {
            if (!document.hidden && !motion.matches) {
                setCurrent(index => (index + 1) % photos.length);
            }
        }, 4000);
        return () => clearInterval(timer);
    }, []);
    useEffect(() => {
        const cover = byId('cover');
        const [file, alt] = photos[current];
        const motion = matchMedia('(prefers-reduced-motion: reduce)');
        if (motion.matches) return;
        let cancelled = false;
        let drift;
        let outgoing;

        async function showPhoto() {
            if (cover.alt !== alt) {
                const next = new Image();
                next.src = current === 0 && matchMedia('(max-width: 600px)').matches
                    ? '/images/villa-600.webp' : '/images/' + file + '.webp';
                try {
                    await next.decode();
                } catch {
                    return;
                }
                if (cancelled || motion.matches) return;
                outgoing = cover.cloneNode();
                outgoing.removeAttribute('id');
                outgoing.src = cover.currentSrc;
                outgoing.alt = '';
                outgoing.className = 'gallery-outgoing';
                cover.closest('.arch').append(outgoing);
                cover.previousElementSibling.srcset = current === 0 ? '/images/villa-600.webp' : '';
                cover.src = '/images/' + file + '.webp';
                cover.alt = alt;
                outgoing.animate([
                    {opacity: 1, transform: outgoing.style.transform},
                    {opacity: 0, transform: `${outgoing.style.transform} translateX(-1%)`},
                ], {
                    duration: 950, easing: 'cubic-bezier(.4,0,.2,1)', fill: 'forwards',
                }).onfinish = () => outgoing.remove();
            }
            drift = cover.animate([
                {transform: 'scale(1.065) translateX(1%)'},
                {transform: 'scale(1.025) translateX(0)'},
            ], {
                duration: 4000, easing: 'cubic-bezier(.25,.55,.4,1)', fill: 'forwards',
            });
        }
        showPhoto();
        return () => {
            cancelled = true;
            outgoing?.remove();
            if (drift) {
                cover.style.transform = getComputedStyle(cover).transform;
                drift.cancel();
            }
        };
    }, [current]);
    return null;
}

function Details({index, close}) {
    const ref = useRef(null);
    const project = projects[index];
    useEffect(() => {
        ref.current.showModal();
    }, []);
    return <dialog ref={ref} aria-labelledby="project-title" onClose={close} onClick={event => {
        if (event.target === ref.current) ref.current.close();
    }}>
        <div>
            <button className="close" aria-label="إغلاق التفاصيل" onClick={() => ref.current.close()}><X/></button>
            <img src={'/images/' + project.image + '.webp'} alt={project.name}/>
            <div className="description">
                <h2 id="project-title">{project.name}</h2>
                <p>{project.area}، جدة {project.size && <> · <bdi>{project.size}</bdi></>}</p>
                <p>{project.detail}</p>
                <a href={cards[index].querySelector('a').href} className="action">استفسر عبر واتساب <ArrowLeft/></a>
            </div>
        </div>
    </dialog>;
}

function ProjectBrowser() {
    const [type, setType] = useState('');
    const [expanded, setExpanded] = useState(false);
    const [selected, setSelected] = useState(null);
    const filters = byId('filters');

    useEffect(() => {
        if (!filters) return;
        cards.forEach((card, index) => {
            const matches = !type || projects[index].type === type;
            card.hidden = !matches || (!type && !expanded && index >= 3);
        });
    }, [filters, type, expanded]);

    useEffect(() => {
        function open(event) {
            const link = event.target.closest('[data-project] a');
            if (!link || event.ctrlKey || event.metaKey || event.shiftKey) return;
            event.preventDefault();
            setSelected(Number(link.closest('article').dataset.project));
        }
        byId('projects').addEventListener('click', open);
        return () => byId('projects').removeEventListener('click', open);
    }, []);

    return <>
        {filters && createPortal(['', ...types].map(item =>
            <button key={item} aria-pressed={item === type} onClick={() => {
                setType(item);
                setExpanded(false);
            }}>{item || 'الكل'}</button>
        ), filters)}
        {filters && !type && projects.length > 3 &&
            <button className="more" data-scroll-motion="left" aria-expanded={expanded} onClick={() => setExpanded(!expanded)}>
                {expanded ? 'عرض أقل' : 'عرض كل المشاريع'} <ChevronDown size={18}/>
            </button>}
        {selected !== null && <Details index={selected} close={() => setSelected(null)}/>}
    </>;
}

if (byId('results')) createRoot(byId('results')).render(<ProjectBrowser/>);
if (byId('gallery-controls')) createRoot(byId('gallery-controls')).render(<Gallery/>);

const serviceToggle = document.querySelector('.service-actions button');
if (serviceToggle) {
    const extraCards = Array.from(document.querySelectorAll('.service-card')).slice(3);
    if (extraCards.length) {
        extraCards.forEach(card => { card.hidden = true; });
        serviceToggle.parentElement.hidden = false;
        serviceToggle.addEventListener('click', () => {
            const expanded = serviceToggle.getAttribute('aria-expanded') === 'true';
            extraCards.forEach(card => { card.hidden = expanded; });
            serviceToggle.setAttribute('aria-expanded', String(!expanded));
            serviceToggle.querySelector('span').textContent = expanded ? 'عرض كل الخدمات' : 'عرض خدمات أقل';
            if (expanded) serviceToggle.scrollIntoView({block: 'nearest'});
        });
    }
}

const intro = document.querySelector('.hero');
if (intro) {
    const reducedMotion = matchMedia('(prefers-reduced-motion: reduce)');
    const sections = Array.from(document.querySelectorAll('#projects, #services, #about, #reviews, #faq, #contact'), element => ({
        element, progress: 0, started: false,
    }));
    let lastScroll = Math.max(0, window.scrollY);
    let frame = 0;
    let lastFrame = null;
    let goingUp = false;
    let heroProgress = 0;

    function updateScrollMotion(time) {
        frame = 0;
        const scroll = Math.max(0, window.scrollY);
        const moved = scroll !== lastScroll;
        if (moved) goingUp = scroll < lastScroll;
        lastScroll = scroll;
        if (reducedMotion.matches) {
            lastFrame = null;
            return;
        }

        const viewport = window.innerHeight;
        const bounds = sections.map(section => section.element.getBoundingClientRect());
        const elapsed = lastFrame === null ? 0 : time - lastFrame;
        let animating = false;

        if (!goingUp) {
            heroProgress = Math.max(heroProgress, Math.min(1, scroll / (viewport * .52)));
            intro.style.setProperty('--hero-scroll', heroProgress);
        }

        sections.forEach((section, index) => {
            const {top, bottom, height} = bounds[index];
            if (goingUp) {
                if (top >= viewport && section.started) {
                    section.started = false;
                    section.progress = 0;
                    section.element.style.setProperty('--scroll-remaining', 1);
                }
                return;
            }

            const visible = Math.min(bottom, viewport) - Math.max(top, 0);
            if (!section.started && visible >= Math.min(height, viewport) * .2) {
                section.started = true;
            }
            if (section.started && section.progress < 1) {
                section.progress = Math.min(1, section.progress + elapsed / 650);
                animating ||= section.progress < 1;
            }
            section.element.style.setProperty('--scroll-remaining', (1 - section.progress) ** 3);
        });

        lastFrame = animating ? time : null;
        if (animating) frame = requestAnimationFrame(updateScrollMotion);
    }

    updateScrollMotion(performance.now());
    window.addEventListener('scroll', () => {
        if (!frame) frame = requestAnimationFrame(updateScrollMotion);
    }, {passive: true});
}

if (!matchMedia('(prefers-reduced-motion: reduce)').matches) {
    document.querySelectorAll('[data-count] [aria-hidden]').forEach(counter => {
        const target = Number(counter.textContent);
        if (target <= 1) return;
        counter.textContent = '1';
        let start;
        function count(time) {
            start ??= time;
            const progress = Math.min(1, (time - start) / 1800);
            counter.textContent = 1 + Math.floor(progress * (target - 1));
            if (progress < 1) requestAnimationFrame(count);
        }
        setTimeout(() => requestAnimationFrame(count), 1200);
    });
}

const menu = byId('menu');
function toggleMenu(open) {
    menu.setAttribute('aria-expanded', String(open));
    byId('nav').classList.toggle('open', open);
}
menu.addEventListener('click', () => toggleMenu(menu.getAttribute('aria-expanded') !== 'true'));
document.addEventListener('click', event => {
    if (!menu.contains(event.target)) toggleMenu(false);
});
document.addEventListener('keydown', event => {
    if (event.key === 'Escape' && menu.getAttribute('aria-expanded') === 'true') {
        toggleMenu(false);
        menu.focus();
    }
});
