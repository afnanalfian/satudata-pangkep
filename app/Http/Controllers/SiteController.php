<?php

namespace App\Http\Controllers;

use App\Models\ActionPlan;
use App\Models\Activity;
use App\Models\Dataset;
use App\Models\Faq;
use App\Models\Integration;
use App\Models\Organization;
use App\Models\Page;
use App\Models\Publication;
use App\Models\Sector;
use App\Support\Stats;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class SiteController extends Controller
{
    public function home()
    {
        $base = Dataset::published()->where('is_available', true)->with(['organization:id,short,name', 'sector:id,code,name,color']);

        return view('pages.home', [
            'stats' => Stats::summary(),
            'sectors' => Stats::sectors(),
            'years' => Stats::years(),
            'latest' => (clone $base)->with('values')->latest('updated_at')->take(5)->get(),
            'popular' => (clone $base)->orderByDesc('views')->take(6)->get(),
            'publications' => Publication::published()->with('sector')->whereIn('type', ['dokumen', 'infografis'])->latest('published_at')->take(6)->get(),
            'integrations' => Integration::orderBy('sort')->take(3)->get(),
            'plans' => ActionPlan::where('year', ActionPlan::max('year'))->orderBy('number')->get(),
            'organizations' => collect(Stats::organizations())->sortByDesc('datasets_count')->take(10)->values(),
            'spotlight' => Dataset::published()->with(['values', 'sector', 'organization'])->where('title', 'like', 'Jumlah Penduduk Menurut Kecamatan%')->first()
                ?? Dataset::published()->with(['values', 'sector', 'organization'])->where('is_available', true)->first(),
        ]);
    }

    public function dataset(string $slug)
    {
        $d = Dataset::published()->where('slug', $slug)->with(['values', 'organization', 'sector'])->firstOrFail();
        Dataset::whereKey($d->id)->toBase()->increment('views');

        return view('pages.dataset', [
            'd' => $d,
            'related' => Dataset::published()->where('id', '!=', $d->id)->where(fn ($q) => $q->where('sector_id', $d->sector_id)->orWhere('organization_id', $d->organization_id))
                ->with(['organization:id,short', 'sector:id,code,color,name'])->inRandomOrder()->take(4)->get(),
            'activity' => Activity::published()->where('organization_id', $d->organization_id)->latest('year')->first(),
        ]);
    }

    public function download(string $slug, string $format)
    {
        $d = Dataset::published()->where('slug', $slug)->where('is_available', true)->with(['values', 'organization', 'sector'])->firstOrFail();
        Dataset::whereKey($d->id)->toBase()->increment('downloads');
        $name = Str::slug($d->title);

        if ($format === 'json') {
            return response()->json($d->toApi(true), 200, ['Content-Disposition' => "attachment; filename=\"{$name}.json\""], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        }

        return response("\xEF\xBB\xBF".$d->toCsv(), 200, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$name}.csv\"",
        ]);
    }

    public function activity(string $slug)
    {
        $a = Activity::published()->where('slug', $slug)->with(['organization', 'variables', 'indicators'])->firstOrFail();
        Activity::whereKey($a->id)->toBase()->increment('views');

        return view('pages.activity', [
            'a' => $a,
            'datasets' => Dataset::published()->where('organization_id', $a->organization_id)->with('sector:id,code,color,name', 'organization:id,short')->take(4)->get(),
        ]);
    }

    public function infographic()
    {
        return view('pages.infographic', ['sectors' => Stats::sectors(), 'stats' => Stats::summary(), 'years' => Stats::years(),
            'infographics' => Publication::published()->with('sector')->where('type', 'infografis')->latest('published_at')->take(4)->get()]);
    }

    public function sector(string $slug)
    {
        $sector = Sector::where('slug', $slug)->firstOrFail();
        $stat = collect(Stats::sectors())->firstWhere('id', $sector->id);
        $orgs = Dataset::published()->where('sector_id', $sector->id)->selectRaw('organization_id, count(*) c')->groupBy('organization_id')
            ->orderByDesc('c')->with('organization:id,short,name,slug')->get();

        return view('pages.sector', [
            'sector' => $sector, 'stat' => $stat, 'sectors' => Stats::sectors(), 'orgs' => $orgs,
            'highlights' => Dataset::published()->where('sector_id', $sector->id)->where('is_available', true)->whereIn('chart', ['bar', 'line', 'hbar'])
                ->with('values', 'organization:id,short')->orderByDesc('views')->take(2)->get(),
        ]);
    }

    public function publications()
    {
        $type = request('tipe', 'dokumen');
        abort_unless(array_key_exists($type, Publication::TYPES), 404);

        return view('pages.publications', [
            'type' => $type,
            'items' => Publication::published()->with('sector', 'organization')->where('type', $type)->latest('published_at')->paginate(12)->withQueryString(),
            'counts' => Publication::published()->selectRaw('type, count(*) c')->groupBy('type')->pluck('c', 'type'),
        ]);
    }

    public function publication(string $slug)
    {
        $p = Publication::published()->where('slug', $slug)->with('sector', 'organization')->firstOrFail();
        Publication::whereKey($p->id)->toBase()->increment('views');

        return view('pages.publication', ['p' => $p, 'more' => Publication::published()->with('sector')->where('id', '!=', $p->id)->where('type', $p->type)->latest('published_at')->take(3)->get()]);
    }

    public function publicationDownload(string $slug)
    {
        $p = Publication::published()->where('slug', $slug)->firstOrFail();
        abort_unless($p->file && Storage::disk('public')->exists($p->file), 404, 'Berkas belum diunggah.');
        Publication::whereKey($p->id)->toBase()->increment('downloads');

        return Storage::disk('public')->download($p->file, Str::slug($p->title).'.'.pathinfo($p->file, PATHINFO_EXTENSION));
    }

    public function integrations()
    {
        return view('pages.integrations', ['items' => Integration::where('status', '!=', 'nonaktif')->orderBy('sort')->get()]);
    }

    public function integration(string $slug)
    {
        $i = Integration::where('slug', $slug)->where('status', '!=', 'nonaktif')->firstOrFail();

        return view('pages.integration', ['i' => $i, 'others' => Integration::where('id', '!=', $i->id)->where('status', '!=', 'nonaktif')->orderBy('sort')->get()]);
    }

    public function organizations()
    {
        return view('pages.organizations', ['orgs' => collect(Stats::organizations())]);
    }

    public function organization(string $slug)
    {
        $org = Organization::where('slug', $slug)->firstOrFail();

        return view('pages.organization', [
            'org' => $org,
            'datasets' => Dataset::published()->where('organization_id', $org->id)->with('sector:id,code,color,name', 'organization:id,short')->orderBy('title')->get(),
            'activities' => Activity::published()->where('organization_id', $org->id)->withCount('variables', 'indicators')->latest('year')->get(),
        ]);
    }

    public function actionPlans()
    {
        $year = (int) request('tahun', ActionPlan::max('year'));

        return view('pages.action-plans', ['year' => $year, 'years' => ActionPlan::distinct()->orderByDesc('year')->pluck('year'),
            'plans' => ActionPlan::where('year', $year)->orderBy('number')->get()]);
    }

    public function developer()
    {
        return view('pages.developer', ['sample' => Dataset::published()->where('is_available', true)->orderByDesc('views')->first()]);
    }

    public function page(?string $slug = null)
    {
        $slug ??= 'tentang';
        $page = Page::where('slug', $slug)->where('is_published', true)->firstOrFail();

        return view('pages.page', ['page' => $page, 'pages' => Page::where('is_published', true)->get(['slug', 'title']), 'stats' => Stats::summary()]);
    }

    public function faq()
    {
        return view('pages.faq', ['groups' => Faq::where('is_published', true)->orderBy('sort')->get()->groupBy('group')]);
    }
}
