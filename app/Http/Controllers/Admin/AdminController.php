<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CatPost;
use App\Models\Post;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\User;
use App\Support\RealtimePeriod;
use Analytics;
use App\Models\Newsletter;
use App\Models\NewsletterCat;
use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Spatie\Analytics\OrderBy;
use Spatie\Analytics\Period;
use Throwable;

class AdminController extends Controller
{
    public function home()
    {
        //Users
        $time = User::where('admin', 1)->orWhere('editor', 1)->count();
        $usersAvailable = User::where('client', 1)->available()->count();
        $usersUnavailable = User::where('client', 1)->unavailable()->count();
        //Clientes
        $clientesAvailable = User::where('client', 1)->available()->count();
        $clientesUnavailable = User::where('client', 1)->unavailable()->count();
        //Newsletter
        $listas = NewsletterCat::count();
        $emails = Newsletter::count();
        $emailsCount = Newsletter::get();
        //CHART PIZZA
        $postsArtigos = Post::where('tipo', 'artigo')->count();
        $postsPaginas = Post::where('tipo', 'pagina')->count();
        $postsNoticias = Post::where('tipo', 'noticia')->count();
               
        //Artigos
        $artigosAvailable = Post::postson()->where('tipo', 'artigo')->count();
        $artigosUnavailable = Post::postsoff()->where('tipo', 'artigo')->count();
        $artigosTop = Post::orderBy('views', 'DESC')
                ->where('tipo', 'artigo')
                ->limit(6)
                ->postson()   
                ->get();                
        $totalViewsArtigos = Post::orderBy('views', 'DESC')
                ->where('tipo', 'artigo')
                ->postson()
                ->limit(6)
                ->get()
                ->sum('views');
        //Páginas
        $paginasTop = Post::orderBy('views', 'DESC')
                ->where('tipo', 'pagina')
                ->limit(6)
                ->postson()   
                ->get();
        $totalViewsPaginas = Post::orderBy('views', 'DESC')
                ->where('tipo', 'pagina')
                ->postson()
                ->limit(6)
                ->get()
                ->sum('views');

        //Analytics (Google Analytics 4)
        $analytics = $this->analyticsData();

        return view('admin.dashboard',[
            //Newsletter
            'listas' => $listas,
            'emails' => $emails,
            'emailsCount' => $emailsCount->sum('count'),
            'time' => $time,            
            //Artigos
            'artigosAvailable' => $artigosAvailable,
            'artigosUnavailable' => $artigosUnavailable,
            'artigosTop' => $artigosTop,
            'artigostotalviews' => $totalViewsArtigos,
            //Páginas
            'paginasTop' => $paginasTop,
            'paginastotalviews' => $totalViewsPaginas,
            'usersAvailable' => $usersAvailable,
            'usersUnavailable' => $usersUnavailable,
            //Clientes
            'clientesAvailable' => $clientesAvailable,
            'clientesUnavailable' => $clientesUnavailable,
            'postsArtigos' => $postsArtigos,
            'postsNoticias' => $postsNoticias,
            'postsPaginas' => $postsPaginas,
            //Analytics
            'analytics' => $analytics,
        ]);
    }

    /**
     * Monta os dados do Google Analytics usados no painel.
     * O resultado fica em cache por 30 minutos para evitar chamadas repetidas
     * à API a cada carregamento do dashboard.
     */
    private function analyticsData(): array
    {
        $data = $this->emptyAnalyticsData();

        if (blank(config('analytics.property_id'))) {
            $data['error'] = 'A propriedade do Google Analytics não está configurada. '
                .'Defina ANALYTICS_PROPERTY_ID no .env.';

            return $data;
        }

        try {
            $data = Cache::remember(
                'admin.dashboard.analytics.'.md5((string) config('analytics.property_id')),
                now()->addMinutes(30),
                fn () => $this->fetchAnalyticsData()
            );

            // O tempo real fica fora do cache de 30 minutos para não congelar
            // o indicador de "online agora".
            $data['realtime'] = $this->realtimeUsers();

            return $data;
        } catch (Throwable $e) {
            Log::warning('Falha ao carregar os dados do Google Analytics.', [
                'message' => $e->getMessage(),
            ]);

            $data['error'] = 'Não foi possível carregar os dados do Google Analytics agora. '
                .'Verifique as credenciais e o acesso da conta de serviço à propriedade.';

            return $data;
        }
    }

    private function fetchAnalyticsData(): array
    {
        $period = Period::days(30);
        $previousPeriod = Period::create(
            Carbon::today()->subDays(60),
            Carbon::today()->subDays(31)
        );

        $metrics = ['activeUsers', 'screenPageViews', 'sessions', 'averageSessionDuration', 'engagementRate'];

        $current = Analytics::get($period, $metrics)->first() ?? [];
        $previous = Analytics::get($previousPeriod, $metrics)->first() ?? [];

        $totals = [
            'activeUsers' => (int) ($current['activeUsers'] ?? 0),
            'screenPageViews' => (int) ($current['screenPageViews'] ?? 0),
            'sessions' => (int) ($current['sessions'] ?? 0),
            'averageSessionDuration' => round((float) ($current['averageSessionDuration'] ?? 0), 1),
            'engagementRate' => (float) ($current['engagementRate'] ?? 0),
        ];

        $previousTotals = [
            'activeUsers' => (int) ($previous['activeUsers'] ?? 0),
            'screenPageViews' => (int) ($previous['screenPageViews'] ?? 0),
            'sessions' => (int) ($previous['sessions'] ?? 0),
            'averageSessionDuration' => round((float) ($previous['averageSessionDuration'] ?? 0), 1),
        ];

        $dailyByDate = Analytics::fetchTotalVisitorsAndPageViews($period, 31)
            ->map(fn ($row) => [
                'date' => $row['date']->format('Y-m-d'),
                'users' => (int) $row['activeUsers'],
                'views' => (int) $row['screenPageViews'],
            ])
            ->keyBy('date');

        // Completa os dias sem movimento para o gráfico não ficar com buracos.
        $daily = [];
        $start = Carbon::instance($period->startDate)->startOfDay();
        $end = Carbon::instance($period->endDate)->startOfDay();

        for ($date = $start->copy(); $date->lte($end); $date->addDay()) {
            $key = $date->format('Y-m-d');
            $row = $dailyByDate->get($key);

            $daily[] = [
                'label' => $date->format('d/m'),
                'date' => $key,
                'users' => (int) ($row['users'] ?? 0),
                'views' => (int) ($row['views'] ?? 0),
            ];
        }

        $deviceLabels = [
            'desktop' => 'Desktop',
            'mobile' => 'Celular',
            'tablet' => 'Tablet',
            'smart tv' => 'Smart TV',
            'console' => 'Console',
            'wearable' => 'Wearable',
        ];

        $devices = Analytics::get($period, ['activeUsers'], ['deviceCategory'])
            ->map(fn ($row) => [
                'label' => $deviceLabels[$row['deviceCategory']] ?? 'Outros',
                'value' => (int) $row['activeUsers'],
            ])
            ->sortByDesc('value')
            ->values()
            ->all();

        $channelLabels = [
            'Direct' => 'Direto',
            'Organic Search' => 'Busca orgânica',
            'Paid Search' => 'Busca paga',
            'Organic Social' => 'Social orgânico',
            'Paid Social' => 'Social pago',
            'Referral' => 'Indicação',
            'Email' => 'E-mail',
            'Display' => 'Display',
            'Affiliates' => 'Afiliados',
            'AI Assistant' => 'Assistente de IA',
            'Unassigned' => 'Não atribuído',
        ];

        $channels = Analytics::get($period, ['sessions'], ['sessionDefaultChannelGroup'])
            ->map(fn ($row) => [
                'label' => $channelLabels[$row['sessionDefaultChannelGroup']] ?? $row['sessionDefaultChannelGroup'],
                'value' => (int) $row['sessions'],
            ])
            ->sortByDesc('value')
            ->values()
            ->all();

        $browsers = Analytics::fetchTopBrowsers($period, 5)
            ->map(fn ($row) => [
                'label' => $row['browser'] === '(not set)' ? 'Não identificado' : $row['browser'],
                'value' => (int) $row['screenPageViews'],
            ])
            ->values()
            ->all();

        $countryLabels = [
            'BR' => 'Brasil',
            'US' => 'Estados Unidos',
            'PT' => 'Portugal',
            'AR' => 'Argentina',
            'CL' => 'Chile',
            'CO' => 'Colômbia',
            'PE' => 'Peru',
            'PY' => 'Paraguai',
            'UY' => 'Uruguai',
            'VE' => 'Venezuela',
            'BO' => 'Bolívia',
            'EC' => 'Equador',
            'MX' => 'México',
            'CA' => 'Canadá',
            'GB' => 'Reino Unido',
            'IE' => 'Irlanda',
            'FR' => 'França',
            'DE' => 'Alemanha',
            'IT' => 'Itália',
            'ES' => 'Espanha',
            'NL' => 'Holanda',
            'CH' => 'Suíça',
            'SE' => 'Suécia',
            'PL' => 'Polônia',
            'RU' => 'Rússia',
            'CN' => 'China',
            'IN' => 'Índia',
            'JP' => 'Japão',
            'KR' => 'Coreia do Sul',
            'AU' => 'Austrália',
            'ZA' => 'África do Sul',
            'NG' => 'Nigéria',
        ];

        $countries = Analytics::get(
            $period,
            ['screenPageViews'],
            ['countryId'],
            6,
            [OrderBy::metric('screenPageViews', true)]
        )
            ->map(fn ($row) => [
                'label' => $countryLabels[$row['countryId']] ?? ($row['countryId'] ?: 'Não identificado'),
                'value' => (int) $row['screenPageViews'],
            ])
            ->values()
            ->all();

        $pages = Analytics::fetchMostVisitedPages($period, 8)
            ->map(function ($row) {
                $url = str_starts_with($row['fullPageUrl'], 'http')
                    ? $row['fullPageUrl']
                    : 'https://'.$row['fullPageUrl'];
                $title = $row['pageTitle'];

                if (blank($title) || $title === '(not set)') {
                    $title = parse_url($url, PHP_URL_PATH) ?: $row['fullPageUrl'];
                }

                return [
                    'title' => $title,
                    'url' => $url,
                    'views' => (int) $row['screenPageViews'],
                ];
            })
            ->values()
            ->all();

        return [
            'configured' => true,
            'error' => null,
            'period' => 'Últimos 30 dias',
            'generatedAt' => now()->format('d/m/Y H:i'),
            'totals' => $totals,
            'previous' => $previousTotals,
            'deltas' => [
                'activeUsers' => $this->percentChange($totals['activeUsers'], $previousTotals['activeUsers']),
                'screenPageViews' => $this->percentChange($totals['screenPageViews'], $previousTotals['screenPageViews']),
                'sessions' => $this->percentChange($totals['sessions'], $previousTotals['sessions']),
                'averageSessionDuration' => $this->percentChange($totals['averageSessionDuration'], $previousTotals['averageSessionDuration']),
            ],
            'realtime' => 0,
            'daily' => $daily,
            'devices' => $devices,
            'channels' => $channels,
            'browsers' => $browsers,
            'countries' => $countries,
            'pages' => $pages,
            'charts' => [
                'daily' => [
                    'labels' => array_column($daily, 'label'),
                    'users' => array_column($daily, 'users'),
                    'views' => array_column($daily, 'views'),
                ],
                'devices' => [
                    'labels' => array_column($devices, 'label'),
                    'values' => array_column($devices, 'value'),
                ],
                'channels' => [
                    'labels' => array_column($channels, 'label'),
                    'values' => array_column($channels, 'value'),
                ],
                'browsers' => [
                    'labels' => array_column($browsers, 'label'),
                    'values' => array_column($browsers, 'value'),
                ],
            ],
        ];
    }

    private function realtimeUsers(): int
    {
        try {
            return (int) (Analytics::getRealtime(
                RealtimePeriod::lastMinutes(20),
                ['activeUsers']
            )->first()['activeUsers'] ?? 0);
        } catch (Throwable $e) {
            Log::warning('Falha ao carregar os usuários online do Google Analytics.', [
                'message' => $e->getMessage(),
            ]);

            return 0;
        }
    }

    private function emptyAnalyticsData(): array
    {
        return [
            'configured' => false,
            'error' => null,
            'period' => 'Últimos 30 dias',
            'generatedAt' => null,
            'totals' => [
                'activeUsers' => 0,
                'screenPageViews' => 0,
                'sessions' => 0,
                'averageSessionDuration' => 0,
                'engagementRate' => 0,
            ],
            'previous' => [
                'activeUsers' => 0,
                'screenPageViews' => 0,
                'sessions' => 0,
                'averageSessionDuration' => 0,
            ],
            'deltas' => [
                'activeUsers' => null,
                'screenPageViews' => null,
                'sessions' => null,
                'averageSessionDuration' => null,
            ],
            'realtime' => 0,
            'daily' => [],
            'devices' => [],
            'channels' => [],
            'browsers' => [],
            'countries' => [],
            'pages' => [],
            'charts' => [
                'daily' => ['labels' => [], 'users' => [], 'views' => []],
                'devices' => ['labels' => [], 'values' => []],
                'channels' => ['labels' => [], 'values' => []],
                'browsers' => ['labels' => [], 'values' => []],
            ],
        ];
    }

    private function percentChange(float|int $current, float|int $previous): ?float
    {
        if ($previous <= 0) {
            return $current > 0 ? 100.0 : null;
        }

        return round((($current - $previous) / $previous) * 100, 1);
    }
}
