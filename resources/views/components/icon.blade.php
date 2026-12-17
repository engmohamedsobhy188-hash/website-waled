@props(['name'])
<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
    @switch($name)
        @case('building') <path d="M3 22h18M6 22V4h12v18M9 8h1m4 0h1m-6 4h1m4 0h1m-4 10v-5h2v5"/> @break
        @case('chart') <path d="M3 4v16h18M7 15l4-5 4 2 5-6m-4 0h4v4"/> @break
        @case('document') <path d="M6 3h8l4 4v14H6zM14 3v5h4M9 12h6m-6 4h6"/> @break
        @case('calendar') <rect x="3" y="5" width="18" height="16" rx="2"/><path d="M7 3v4m10-4v4M3 10h18m-13 5h2m4 0h2"/> @break
        @case('tool') <path d="M14 6a5 5 0 0 0-6 6l-5 5a2 2 0 0 0 3 3l5-5a5 5 0 0 0 6-6l-3 3-2-2 2-4Z"/> @break
        @case('search') <circle cx="10.5" cy="10.5" r="7.5"/><path d="m16 16 5 5"/> @break
        @case('house') <path d="m3 10 9-8 9 8v10a1 1 0 0 1-1 1h-5v-8H9v8H4a1 1 0 0 1-1-1Z"/> @break
        @case('down') <path d="m6 9 6 6 6-6"/> @break
        @case('arrow') <path d="M20 12H4m7-7-7 7 7 7"/> @break
        @case('phone') <path d="M6 3H4a2 2 0 0 0-2 2c.8 9 8 16.2 17 17a2 2 0 0 0 2-2v-3a2 2 0 0 0-1.5-2l-3.4-.9a2 2 0 0 0-2 .6l-1.2 1.2a15 15 0 0 1-5-5l1.2-1.2a2 2 0 0 0 .6-2l-.9-3.3A2 2 0 0 0 7 3Z"/> @break
        @case('pin') <path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="2.6"/> @break
        @case('menu') <path d="M3 5h18M3 12h18M3 19h18"/> @break
    @endswitch
</svg>
