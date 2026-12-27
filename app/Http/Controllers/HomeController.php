<?php

namespace App\Http\Controllers;

use App\Models\Capability;
use App\Models\CompanyPillar;
use App\Models\Partner;
use App\Models\PlatformStep;
use App\Models\Project;
use App\Models\SiteSetting;
use App\Models\Solution;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\View\View;

class HomeController extends Controller
{
    private const SUPPORTED_LOCALES = ['en', 'id'];

    public function index(Request $request): View
    {
        $requestedLang = $request->query('lang');

        if (is_string($requestedLang) && in_array($requestedLang, self::SUPPORTED_LOCALES, true)) {
            $lang = $requestedLang;
            session(['lang' => $lang]);
        } else {
            $sessionLang = session('lang', 'en');
            $lang = in_array($sessionLang, self::SUPPORTED_LOCALES, true) ? $sessionLang : 'en';
        }

        App::setLocale($lang);

        $settings = SiteSetting::whereIn('key', ['hero', 'about_stats', 'contact_info'])
            ->pluck('value', 'key');

        $heroSetting = $settings->get('hero', []);
        $aboutStats = $settings->get('about_stats', []);
        $contactInfo = $settings->get('contact_info', []);

        $pillars = CompanyPillar::where('is_active', true)->orderBy('sort_order')->get();
        $capabilities = Capability::where('is_active', true)->orderBy('sort_order')->get();
        $solutions = Solution::where('is_active', true)->orderBy('sort_order')->get();

        $featuredProject = Project::where('is_featured', true)
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->first();

        $otherProjects = Project::where('is_active', true)
            ->when($featuredProject, fn ($query) => $query->where('id', '!=', $featuredProject->id))
            ->orderBy('sort_order')
            ->get();

        $platformSteps = PlatformStep::orderBy('step_number')->get();
        $partners = Partner::where('is_active', true)->orderBy('sort_order')->get();

        return view('welcome', compact(
            'lang',
            'heroSetting',
            'aboutStats',
            'contactInfo',
            'pillars',
            'capabilities',
            'solutions',
            'featuredProject',
            'otherProjects',
            'platformSteps',
            'partners'
        ));
    }

    public function switchLang(string $lang): RedirectResponse
    {
        if (in_array($lang, self::SUPPORTED_LOCALES, true)) {
            session(['lang' => $lang]);
            App::setLocale($lang);
        }

        return redirect()->route('home');
    }
}
