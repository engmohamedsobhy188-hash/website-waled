@extends('layout')
@section('title', 'بروز العصرية | عقارات جدة والتطوير العقاري وإدارة الأملاك')
@section('description', 'اكتشف مشاريع بروز العصرية في جدة من فلل وشقق وأراضٍ في أبحر الشمالية والصفا والثغر. تعرف على خدمات التطوير والتسويق العقاري وإدارة الأملاك وتواصل لحجز معاينة.')
@section('canonical', 'https://broz.com.sa/')
@section('metadata')
    <link rel="preload" as="image" fetchpriority="high" href="/images/villa-600.webp" media="(max-width: 600px)">
    <link rel="preload" as="image" fetchpriority="high" href="/images/villa-1050.webp" media="(min-width: 601px)">
    <script type="application/ld+json">{!! json_encode($schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) !!}</script>
@endsection

@section('intro')
    <main id="main" class="wrap hero">
        <div class="copy">
            <div class="eyebrow">بروز العصرية للتطوير والاستثمار العقاري</div>
            <h1>اكتشف عقارك<br>المثالي في <span>جدة</span></h1>
            <p style="position: relative; top: clamp(8px, 1vw, 12px)">من شقق التمليك إلى الفلل والأراضي، نساعدك في اختيار<br class="wide"> ما يناسبك للسكن أو الاستثمار في جدة.</p>
            <dl class="stats">
                <div><dt>عام التأسيس</dt><dd>2010</dd></div>
                <div><dt>خدمة عقارية</dt><dd data-count><span class="sr">{{ count($services) }}</span><span aria-hidden="true">{{ count($services) }}</span></dd></div>
                <div><dt>مشاريع مختارة</dt><dd data-count><span class="sr">{{ count($projects) }}</span><span aria-hidden="true">{{ count($projects) }}</span></dd></div>
            </dl>
        </div>
        <div class="showcase" aria-label="معرض الصور" role="region">
            <div class="arch">
                <picture>
                    <source media="(max-width: 600px)" srcset="/images/villa-600.webp">
                    <img id="cover" fetchpriority="high" src="/images/villa-1050.webp" width="1050" height="1312" alt="تصوّر لفيلا عصرية عند الغروب">
                </picture>
                <div id="gallery-controls"></div>
            </div>
        </div>
    </main>
@endsection

@section('content')
<section class="wrap projects" id="projects">
    <div class="section-heading">
        <h2 data-scroll-motion="right">مشاريعنا العقارية</h2>
        <a class="action search-link" href="/search" data-scroll-motion="left"><x-icon name="search"/> ابحث عن عقار</a>
    </div>
    <div id="filters" data-scroll-motion="left"></div>
    @include('project-grid')
</section>
<section class="services" id="services">
    <div class="wrap">
        <h2 data-scroll-motion="right">خدماتنا العقارية</h2>
        <div class="service-list" id="service-list">
            @foreach($services as $name => $description)
                <article class="service-card" data-scroll-motion="{{ $loop->odd ? 'right' : 'left' }}">
                    <img class="service-photo" src="/images/services/{{ ['development', 'marketing', 'management', 'maintenance', 'construction', 'valuation', 'events', 'finance', 'interior', 'contracts', 'investment', 'deals'][$loop->index] ?? 'development' }}.webp" loading="lazy" width="560" height="350" alt="">
                    <h3>{{ $name }}</h3>
                    <p>{{ $description }}</p>
                    <a href="{{ $whatsapp }}?text={{ rawurlencode('السلام عليكم، أرغب في الاستفسار عن خدمة '.$name) }}" aria-label="استفسر عن {{ $name }} عبر واتساب">استفسر عن الخدمة <x-icon name="arrow"/></a>
                </article>
            @endforeach
        </div>
        <div class="service-actions" hidden>
            <button class="more" type="button" aria-controls="service-list" aria-expanded="false" data-scroll-motion="left"><span>عرض كل الخدمات</span><x-icon name="down"/></button>
        </div>
    </div>
</section>
<section id="about" class="wrap about">
    <img src="/images/crystal.webp" loading="lazy" width="540" height="420" alt="الواجهة الأمامية لمشروع كريستال بلازا في أبحر الشمالية بجدة" data-scroll-motion="right">
    <div>
        <h2 data-scroll-motion="left">عن بروز العصرية</h2>
        <p data-scroll-motion="left">تأسست بروز العصرية عام 2010، وتعمل في التطوير والاستثمار والتسويق العقاري وإدارة الأملاك في المملكة العربية السعودية.</p>
        <p data-scroll-motion="right">في جدة، طوّرنا مشروع كريستال بلازا في أبحر الشمالية، وتولّينا تسويق فلل وأراضٍ وشقق في أحياء منها الصفا والثغر والبحيرات.</p>
        <a class="action" href="#contact" data-scroll-motion="left">تواصل مع الفريق <x-icon name="arrow"/></a>
    </div>
</section>
<section class="testimonials" id="reviews" aria-labelledby="reviews-title">
    <div class="wrap">
        <div class="section-heading">
            <h2 id="reviews-title" data-scroll-motion="right">آراء العملاء</h2>
        </div>
        <div class="review-track">
            @foreach($reviews as [$name, $quote])
                <figure data-scroll-motion="{{ $loop->odd ? 'right' : 'left' }}">
                    <blockquote>{{ $quote }}</blockquote>
                    <figcaption>{{ $name }}</figcaption>
                </figure>
            @endforeach
        </div>
    </div>
</section>
<section class="wrap faq" id="faq" aria-labelledby="faq-title">
    <h2 id="faq-title" data-scroll-motion="right">الأسئلة الشائعة</h2>
    <div class="faq-list">
        @foreach($questions as $question => $answer)
            <details name="questions" data-scroll-motion="left">
                <summary>{{ $question }}</summary>
                <p>{{ $answer }}</p>
            </details>
        @endforeach
    </div>
    <img class="faq-photo" src="/images/interior.webp" loading="lazy" width="700" height="480" alt="التشطيبات الداخلية لوحدة سكنية في مشروع كريستال بلازا" data-scroll-motion="right">
</section>
@endsection
