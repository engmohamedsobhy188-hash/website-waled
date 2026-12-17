@extends('layout')
@section('title', 'البحث عن عقار في جدة | بروز العصرية')
@section('description', 'ابحث عن شقق وفلل وأراضٍ في جدة حسب الحي ونوع العقار، واطّلع على تفاصيل المشاريع واطلب معاينة من بروز العصرية.')
@section('canonical', 'https://broz.com.sa/search')

@section('intro')
    <div class="wrap search-heading" id="main">
        <h1>البحث عن عقارك</h1>
        <form action="/search" method="get" role="search">
            <label>
                <x-icon name="pin"/>
                <select name="area" aria-label="اختر الحي">
                    <option value="">اختر الحي</option>
                    @foreach ($areas as $district)
                        <option @selected($area === $district)>{{ $district }}</option>
                    @endforeach
                </select>
                <x-icon name="down"/>
            </label>
            <label>
                <x-icon name="house"/>
                <select name="type" aria-label="نوع العقار">
                    <option value="">نوع العقار</option>
                    @foreach ($types as $propertyType)
                        <option @selected($type === $propertyType)>{{ $propertyType }}</option>
                    @endforeach
                </select>
                <x-icon name="down"/>
            </label>
            <button class="action" type="submit"><x-icon name="search"/> بحث</button>
        </form>
    </div>
@endsection

@section('content')
    <main class="wrap search-results" id="projects">
        <div class="section-heading">
            <h2>نتائج البحث ({{ count($projects) }})</h2>
            @if ($area || $type)
                <a href="/search">إلغاء الفلاتر</a>
            @endif
        </div>
        @if ($projects)
            @include('project-grid')
        @else
            <p>لا توجد عقارات مطابقة. جرّب حيًا آخر أو غيّر نوع العقار.</p>
        @endif
    </main>
@endsection
