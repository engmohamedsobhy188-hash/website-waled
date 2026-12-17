<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        $content = config('broz');
        $questions = collect($content['questions'])->map(fn ($answer, $question) => [
            '@type' => 'Question',
            'name' => $question,
            'acceptedAnswer' => ['@type' => 'Answer', 'text' => $answer],
        ])->values();

        $schema = [
            '@context' => 'https://schema.org',
            '@graph' => [
                [
                    '@type' => 'RealEstateAgent',
                    'name' => 'بروز العصرية للتطوير والاستثمار العقاري',
                    'url' => 'https://broz.com.sa/',
                    'foundingDate' => '2010',
                    'address' => [
                        '@type' => 'PostalAddress',
                        'addressLocality' => 'جدة',
                        'addressCountry' => 'SA',
                    ],
                    'areaServed' => 'جدة',
                    'telephone' => $content['phone'],
                    'email' => $content['email'],
                    'sameAs' => ['https://www.facebook.com/broz.aqar'],
                    'knowsAbout' => array_keys($content['services']),
                ],
                ['@type' => 'FAQPage', 'mainEntity' => $questions],
            ],
        ];

        return view('home', $content + ['schema' => $schema]);
    }
}
