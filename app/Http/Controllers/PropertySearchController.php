<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class PropertySearchController extends Controller
{
    public function __invoke(Request $request): View
    {
        $content = config('broz');
        $projects = collect($content['projects']);
        $district = fn (array $project) => explode('،', $project['area'])[0];
        $areas = $projects->map($district)->unique();
        $types = $projects->pluck('type')->unique();
        $area = $areas->containsStrict($request->query('area')) ? $request->query('area') : '';
        $type = $types->containsStrict($request->query('type')) ? $request->query('type') : '';

        $content['projects'] = $projects->filter(fn ($project) =>
            ($area === '' || $district($project) === $area)
            && ($type === '' || $project['type'] === $type)
        )->values()->all();

        return view('search', $content + compact('areas', 'types', 'area', 'type'));
    }
}
