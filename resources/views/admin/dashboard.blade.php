@extends('adminlte::page')

@section('title', 'Painel de Controle')

@section('content_header')
<div class="row mb-2">
    <div class="col-sm-6">
        <h1 class="m-0 text-dark">Painel de Controle</h1>
    </div><!-- /.col -->
    <div class="col-sm-6">
        <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="javascript:void(0)">Início</a></li>
            <li class="breadcrumb-item active">Painel de Controle</li>
        </ol>
    </div><!-- /.col -->
</div>
@stop

@section('content')
@php
    $deltaBadge = function ($delta) {
        if (is_null($delta)) {
            return '<span class="text-muted small">sem base anterior</span>';
        }

        $positive = $delta >= 0;

        return '<span class="badge '.($positive ? 'badge-success' : 'badge-danger').'">'
            .'<i class="fas fa-arrow-'.($positive ? 'up' : 'down').'"></i> '
            .number_format(abs($delta), 1, ',', '.').'%</span>'
            .' <span class="text-muted small">vs. período anterior</span>';
    };

    $avgSeconds = (int) round($analytics['totals']['averageSessionDuration']);
    $avgTime = intdiv($avgSeconds, 60).'min '.sprintf('%02ds', $avgSeconds % 60);
    $maxPageViews = collect($analytics['pages'])->max('views') ?: 1;
    $maxCountryViews = collect($analytics['countries'])->max('value') ?: 1;
@endphp

<div class="row">
    <div class="col-12 col-sm-6 col-md-4 col-lg-3">
        <div class="info-box">
            <span class="info-box-icon bg-teal"><a href="{{ route('users.index') }}" title="Clientes"><i class="fa far fa-users"></i></a></span>

            <div class="info-box-content">
                <span class="info-box-text"><b>Alunos</b></span>
                <span class="info-box-text">Ativos: {{ $clientesAvailable }}</span>
                <span class="info-box-text">Inativos: {{ $clientesUnavailable }}</span>
                <span class="info-box-text">Total: {{ $clientesAvailable + $clientesUnavailable }}</span>
            </div>
        </div>
    </div>
    <div class="col-12 col-sm-6 col-md-4 col-lg-3">
        <div class="info-box">
            <span class="info-box-icon bg-teal"><a href="javascript:void(0)" title="Newsletter"><i class="fa far fa-envelope"></i></a></span>

            <div class="info-box-content">
                <span class="info-box-text"><b>Newsletter</b></span>
                <span class="info-box-text">Listas: {{ $listas }}</span>
                <span class="info-box-text">Emails: {{ $emails }}</span>
                <span class="info-box-text">Envios: {{ $emailsCount }}</span>
            </div>
        </div>
    </div>
    <div class="col-12 col-sm-6 col-md-4 col-lg-3">
        <div class="info-box">
            <span class="info-box-icon bg-info"><a href="{{ route('posts.artigos') }}" title="Conteúdo"><i class="far fa-file-alt"></i></a></span>

            <div class="info-box-content">
                <span class="info-box-text"><b>Conteúdo</b></span>
                <span class="info-box-text">Artigos: {{ $postsArtigos }}</span>
                <span class="info-box-text">Páginas: {{ $postsPaginas }}</span>
                <span class="info-box-text">Notícias: {{ $postsNoticias }}</span>
            </div>
        </div>
    </div>
    <div class="col-12 col-sm-6 col-md-4 col-lg-3">
        <div class="info-box">
            <span class="info-box-icon bg-secondary"><a href="{{ route('users.index') }}" title="Equipe"><i class="fas fa-user-shield"></i></a></span>

            <div class="info-box-content">
                <span class="info-box-text"><b>Equipe</b></span>
                <span class="info-box-text">Administradores/Editores</span>
                <span class="info-box-text">Total: {{ $time }}</span>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card card-outline card-primary">
            <div class="card-header">
                <h3 class="card-title"><i class="fab fa-google text-primary"></i> Google Analytics</h3>

                <div class="card-tools">
                    <span class="badge {{ $analytics['realtime'] > 0 ? 'badge-success' : 'badge-secondary' }} mr-1">
                        <i class="fas fa-circle"></i> {{ $analytics['realtime'] }} online agora
                    </span>
                    <span class="badge badge-light">{{ $analytics['period'] }}</span>
                </div>
            </div>

            @if($analytics['error'])
                <div class="card-body">
                    <div class="alert alert-warning mb-0">
                        <i class="fas fa-exclamation-triangle"></i> {{ $analytics['error'] }}
                    </div>
                </div>
            @else
                <div class="card-body pb-0">
                    <div class="row">
                        <div class="col-12 col-sm-6 col-xl-3">
                            <div class="info-box bg-light">
                                <span class="info-box-icon bg-info"><i class="fas fa-users"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">Visitantes</span>
                                    <span class="info-box-number">{{ number_format($analytics['totals']['activeUsers'], 0, ',', '.') }}</span>
                                    {!! $deltaBadge($analytics['deltas']['activeUsers']) !!}
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-sm-6 col-xl-3">
                            <div class="info-box bg-light">
                                <span class="info-box-icon bg-primary"><i class="fas fa-eye"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">Visualizações</span>
                                    <span class="info-box-number">{{ number_format($analytics['totals']['screenPageViews'], 0, ',', '.') }}</span>
                                    {!! $deltaBadge($analytics['deltas']['screenPageViews']) !!}
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-sm-6 col-xl-3">
                            <div class="info-box bg-light">
                                <span class="info-box-icon bg-success"><i class="fas fa-signal"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">Sessões</span>
                                    <span class="info-box-number">{{ number_format($analytics['totals']['sessions'], 0, ',', '.') }}</span>
                                    {!! $deltaBadge($analytics['deltas']['sessions']) !!}
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-sm-6 col-xl-3">
                            <div class="info-box bg-light">
                                <span class="info-box-icon bg-warning"><i class="fas fa-clock"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">Tempo médio</span>
                                    <span class="info-box-number">{{ $avgTime }}</span>
                                    <span class="text-muted small">
                                        Engajamento: {{ number_format($analytics['totals']['engagementRate'] * 100, 1, ',', '.') }}%
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>

@if(empty($analytics['error']))
    <div class="row">
        <div class="col-lg-8">
            <div class="card card-outline card-info">
                <div class="card-header">
                    <h3 class="card-title">Visitantes e visualizações</h3>
                    <div class="card-tools">
                        <span class="text-muted small">
                            <i class="fas fa-sync-alt"></i> Atualizado em {{ $analytics['generatedAt'] }}
                        </span>
                    </div>
                </div>
                <div class="card-body">
                    <div class="chart">
                        <canvas id="analyticsDailyChart" style="min-height: 280px; height: 280px; max-height: 280px; max-width: 100%;"></canvas>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card card-outline card-info">
                <div class="card-header">
                    <h3 class="card-title">Dispositivos</h3>
                </div>
                <div class="card-body">
                    <canvas id="analyticsDevicesChart" style="min-height: 280px; height: 280px; max-height: 280px; max-width: 100%;"></canvas>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-4">
            <div class="card card-outline card-info">
                <div class="card-header">
                    <h3 class="card-title">Canais de aquisição</h3>
                </div>
                <div class="card-body">
                    <canvas id="analyticsChannelsChart" style="min-height: 240px; height: 240px; max-height: 240px; max-width: 100%;"></canvas>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card card-outline card-info">
                <div class="card-header">
                    <h3 class="card-title">Navegadores</h3>
                </div>
                <div class="card-body">
                    <canvas id="analyticsBrowsersChart" style="min-height: 240px; height: 240px; max-height: 240px; max-width: 100%;"></canvas>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card card-outline card-info">
                <div class="card-header">
                    <h3 class="card-title">Países</h3>
                </div>
                <div class="card-body">
                    @forelse($analytics['countries'] as $country)
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <span>{{ $country['label'] }}</span>
                            <strong>{{ number_format($country['value'], 0, ',', '.') }}</strong>
                        </div>
                        <div class="progress progress-xs mb-3">
                            <div class="progress-bar bg-info" style="width: {{ max(2, round($country['value'] / $maxCountryViews * 100)) }}%"></div>
                        </div>
                    @empty
                        <p class="text-muted mb-0">Sem dados no período.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card card-outline card-primary">
                <div class="card-header">
                    <h3 class="card-title">Páginas mais visitadas no site</h3>
                </div>
                <div class="card-body p-0">
                    <table class="table table-sm table-hover mb-0">
                        <thead>
                            <tr>
                                <th>Página</th>
                                <th style="width: 30%;"></th>
                                <th class="text-right" style="width: 100px;">Visitas</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($analytics['pages'] as $page)
                                <tr>
                                    <td>
                                        <a href="{{ $page['url'] }}" target="_blank" rel="noopener">
                                            {{ \Illuminate\Support\Str::limit($page['title'], 80) }}
                                        </a>
                                        <br>
                                        <small class="text-muted">{{ \Illuminate\Support\Str::limit($page['url'], 80) }}</small>
                                    </td>
                                    <td>
                                        <div class="progress progress-sm">
                                            <div class="progress-bar bg-primary" style="width: {{ max(2, round($page['views'] / $maxPageViews * 100)) }}%"></div>
                                        </div>
                                    </td>
                                    <td class="text-right">
                                        <span class="badge badge-primary">{{ number_format($page['views'], 0, ',', '.') }}</span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-muted text-center py-3">Sem dados no período.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endif

<div class="row">
    @if(!empty($artigosTop) && $artigosTop->count() > 0)
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Artigos mais visitados (no site)</h3>
                </div>
                <div class="card-body p-0">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Foto</th>
                                <th>Título</th>
                                <th></th>
                                <th class="text-center">Visitas</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($artigosTop as $artigotop)
                                @php
                                    $percent = $artigostotalviews > 0
                                        ? max(1, min(100, round(($artigotop->views / $artigostotalviews) * 100)))
                                        : 1;
                                @endphp
                                <tr>
                                    <td>
                                        <a href="{{ url($artigotop->nocover()) }}" data-title="{{ $artigotop->titulo }}" data-toggle="lightbox">
                                            <img src="{{ url($artigotop->cover()) }}" alt="{{ $artigotop->titulo }}" class="img-size-50">
                                        </a>
                                    </td>
                                    <td>{{ $artigotop->titulo }}</td>
                                    <td style="width: 15%;">
                                        <div class="progress progress-md progress-striped active">
                                            <div class="progress-bar bg-primary" style="width: {{ $percent }}%" title="{{ $percent }}%"></div>
                                        </div>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge bg-primary">{{ $artigotop->views }}</span>
                                        <a data-toggle="tooltip" data-placement="top" title="Editar Artigo" href="{{ route('posts.edit', ['id' => $artigotop->id]) }}" class="btn btn-xs btn-default ml-2"><i class="fas fa-pen"></i></a>
                                        <a target="_blank" href="{{ route('web.blog.artigo', ['slug' => $artigotop->slug]) }}" class="btn btn-xs btn-info text-white"><i class="fas fa-search"></i></a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    @endif

    @if(!empty($paginasTop) && $paginasTop->count() > 0)
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Páginas mais visitadas (no site)</h3>
                </div>
                <div class="card-body p-0">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Foto</th>
                                <th>Título</th>
                                <th></th>
                                <th class="text-center">Visitas</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($paginasTop as $paginatop)
                                @php
                                    $percent = $paginastotalviews > 0
                                        ? max(1, min(100, round(($paginatop->views / $paginastotalviews) * 100)))
                                        : 1;
                                @endphp
                                <tr>
                                    <td>
                                        <a href="{{ url($paginatop->nocover()) }}" data-title="{{ $paginatop->titulo }}" data-toggle="lightbox">
                                            <img src="{{ url($paginatop->cover()) }}" alt="{{ $paginatop->titulo }}" class="img-size-50">
                                        </a>
                                    </td>
                                    <td>{{ $paginatop->titulo }}</td>
                                    <td style="width: 15%;">
                                        <div class="progress progress-md progress-striped active">
                                            <div class="progress-bar bg-primary" style="width: {{ $percent }}%" title="{{ $percent }}%"></div>
                                        </div>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge bg-primary">{{ $paginatop->views }}</span>
                                        <a data-toggle="tooltip" data-placement="top" title="Editar Página" href="{{ route('posts.edit', ['id' => $paginatop->id]) }}" class="btn btn-xs btn-default ml-2"><i class="fas fa-pen"></i></a>
                                        <a target="_blank" href="{{ route('web.pagina', ['slug' => $paginatop->slug]) }}" class="btn btn-xs btn-info text-white"><i class="fas fa-search"></i></a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    @endif
</div>
@stop

@section('footer')
    <div class="pull-right hidden-xs">
        <b>Versão</b> {{ env('VERSAO_SISTEMA') }}
    </div>
    <strong>Copyright © 2005 - {{ date('Y') }} <a href="https://informaticalivre.com.br">Informática Livre</a>.</strong>
@endsection

@section('css')
<link rel="stylesheet" href="{{ url(asset('backend/plugins/ekko-lightbox/ekko-lightbox.css')) }}">
<style>
    .info-box .info-box-content {
        line-height: 120%;
    }

    .info-box .info-box-number {
        font-size: 1.5rem;
    }
</style>
@endsection

@section('js')
<script src="{{ url(asset('backend/plugins/ekko-lightbox/ekko-lightbox.min.js')) }}"></script>
@if(empty($analytics['error']))
<script>
$(function () {
    var analyticsCharts = @json($analytics['charts']);
    var palette = ['#17a2b8', '#007bff', '#28a745', '#ffc107', '#dc3545', '#6c757d', '#6610f2', '#fd7e14'];

    function formatNumber(value) {
        return Number(value || 0).toLocaleString('pt-BR');
    }

    function renderDoughnut(id, labels, values, colors) {
        var canvas = document.getElementById(id);

        if (!canvas) {
            return;
        }

        new Chart(canvas.getContext('2d'), {
            type: 'doughnut',
            data: {
                labels: labels,
                datasets: [{
                    data: values,
                    backgroundColor: colors,
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutoutPercentage: 62,
                legend: {
                    position: 'bottom',
                    labels: {
                        boxWidth: 12,
                        padding: 12
                    }
                },
                tooltips: {
                    callbacks: {
                        label: function (item, data) {
                            return data.labels[item.index] + ': ' + formatNumber(data.datasets[0].data[item.index]);
                        }
                    }
                }
            }
        });
    }

    var dailyCanvas = document.getElementById('analyticsDailyChart');

    if (dailyCanvas) {
        new Chart(dailyCanvas.getContext('2d'), {
            type: 'line',
            data: {
                labels: analyticsCharts.daily.labels,
                datasets: [
                    {
                        label: 'Visitantes',
                        data: analyticsCharts.daily.users,
                        borderColor: '#17a2b8',
                        backgroundColor: 'rgba(23, 162, 184, 0.10)',
                        pointBackgroundColor: '#17a2b8',
                        pointRadius: 2,
                        borderWidth: 2,
                        fill: true,
                        lineTension: 0.35
                    },
                    {
                        label: 'Visualizações',
                        data: analyticsCharts.daily.views,
                        borderColor: '#007bff',
                        backgroundColor: 'rgba(0, 123, 255, 0.06)',
                        pointBackgroundColor: '#007bff',
                        pointRadius: 2,
                        borderWidth: 2,
                        fill: true,
                        lineTension: 0.35
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                legend: {
                    position: 'bottom',
                    labels: {
                        boxWidth: 12,
                        padding: 12
                    }
                },
                tooltips: {
                    mode: 'index',
                    intersect: false,
                    callbacks: {
                        label: function (item, data) {
                            return data.datasets[item.datasetIndex].label + ': ' + formatNumber(item.yLabel);
                        }
                    }
                },
                scales: {
                    yAxes: [{
                        ticks: {
                            beginAtZero: true,
                            precision: 0
                        }
                    }],
                    xAxes: [{
                        gridLines: {
                            display: false
                        },
                        ticks: {
                            maxTicksLimit: 12
                        }
                    }]
                }
            }
        });
    }

    renderDoughnut('analyticsDevicesChart', analyticsCharts.devices.labels, analyticsCharts.devices.values, palette);
    renderDoughnut('analyticsChannelsChart', analyticsCharts.channels.labels, analyticsCharts.channels.values, palette);
    renderDoughnut('analyticsBrowsersChart', analyticsCharts.browsers.labels, analyticsCharts.browsers.values, palette);
});
</script>
@endif
<script>
$(function () {
    $(document).on('click', '[data-toggle="lightbox"]', function (event) {
        event.preventDefault();
        $(this).ekkoLightbox({
            alwaysShowClose: true
        });
    });
});
</script>
@stop
