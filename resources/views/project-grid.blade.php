<div class="project-grid">
    @foreach ($projects as $project)
        <article data-project="{{ $loop->index }}" @if(request()->routeIs('home')) data-scroll-motion="{{ $loop->odd ? 'right' : 'left' }}" @endif>
            <div class="photo">
                <img src="/images/{{ $project['image'] }}.webp" alt="{{ $project['name'] }} في {{ $project['area'] }}" loading="lazy" width="540" height="400">
                <span>{{ $project['type'] }}</span>
            </div>
            <div class="card-body">
                <h3>{{ $project['name'] }}</h3>
                <p><x-icon name="pin"/> {{ $project['area'] }}</p>
                <div class="card-footer">
                    @if ($project['size'])
                        <bdi class="property-size">{{ $project['size'] }}</bdi>
                    @endif
                    <a href="{{ $whatsapp }}?text={{ rawurlencode('أرغب في الاستفسار عن '.$project['name'].' في '.$project['area']) }}" aria-label="تفاصيل {{ $project['name'] }} في {{ $project['area'] }}">عرض التفاصيل <x-icon name="arrow"/></a>
                </div>
            </div>
        </article>
    @endforeach
</div>
<div id="results"></div>
