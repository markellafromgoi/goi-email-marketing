<?php

use Twig\Environment;
use Twig\Error\LoaderError;
use Twig\Error\RuntimeError;
use Twig\Extension\CoreExtension;
use Twig\Extension\SandboxExtension;
use Twig\Markup;
use Twig\Sandbox\SecurityError;
use Twig\Sandbox\SecurityNotAllowedTagError;
use Twig\Sandbox\SecurityNotAllowedFilterError;
use Twig\Sandbox\SecurityNotAllowedFunctionError;
use Twig\Source;
use Twig\Template;
use Twig\TemplateWrapper;

/* @bundles/CoreBundle/Assets/js/7.charts.js */
class __TwigTemplate_1e9fa70020f2073104c8b6f623d77c04 extends Template
{
    private Source $source;
    /**
     * @var array<string, Template>
     */
    private array $macros = [];

    public function __construct(Environment $env)
    {
        parent::__construct($env);

        $this->source = $this->getSourceContext();

        $this->parent = false;

        $this->blocks = [
        ];
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 1
        yield "//set global Chart defaults
if (typeof Chart != \x27undefined\x27) {
    // configure global Chart options
    Chart.defaults.global.elements.line.borderWidth = 2;
    Chart.defaults.global.elements.point.radius = 0;
    Chart.defaults.global.legend.labels.boxWidth = 12;
    Chart.defaults.global.maintainAspectRatio = false;
    Chart.defaults.scale.ticks.padding = 10;
    Chart.defaults.global.elements.point.hoverRadius = 6;
    Chart.defaults.global.elements.point.hitRadius = 20;
    Chart.defaults.global.legend.labels.usePointStyle = true;
    Chart.defaults.global.legend.labels.pointStyle = \x27circle\x27;
}

/**
 * Render the chart.js charts
 *
 * @param mQuery|string scope
 */
Mautic.renderCharts = function(scope) {
    var charts = [];
    if (!Mautic.chartObjects) Mautic.chartObjects = [];

    if (mQuery.type(scope) === \x27string\x27) {
        charts = mQuery(scope).find(\x27canvas.chart\x27);
    } else if (scope) {
        charts = scope.find(\x27canvas.chart\x27);
    } else {
        charts = mQuery(\x27canvas.chart\x27);
    }

    if (charts.length) {
        charts.each(function(index, canvas) {
            canvas = mQuery(canvas);
            if (!canvas.hasClass(\x27chart-rendered\x27)) {
                if (canvas.hasClass(\x27line-chart\x27)) {
                    Mautic.renderLineChart(canvas)
                } else if (canvas.hasClass(\x27pie-chart\x27)) {
                    Mautic.renderPieChart(canvas)
                } else if (canvas.hasClass(\x27bar-chart\x27)) {
                    Mautic.renderBarChart(canvas)
                } else if (canvas.hasClass(\x27liefechart-bar-chart\x27)) {
                    Mautic.renderLifechartBarChart(canvas)
                } else if (canvas.hasClass(\x27simple-bar-chart\x27)) {
                    Mautic.renderSimpleBarChart(canvas)
                } else if (canvas.hasClass(\x27horizontal-bar-chart\x27)) {
                    Mautic.renderHorizontalBarChart(canvas)
                } else if (canvas.hasClass(\x27hour-chart\x27)) {
                    Mautic.renderHourChart(canvas)
                }
            }
            canvas.addClass(\x27chart-rendered\x27);
        });
    }
};

/**
 * Render the chart.js line chart
 *
 * @param mQuery element canvas
 */
Mautic.renderLineChart = function(canvas) {
    var data = JSON.parse(canvas.text());
    if (!data.labels.length || !data.datasets.length) return;
    var chart = new Chart(canvas, {
        type: \x27line\x27,
        data: data,
        options: {
            lineTension : 0.2,
            borderWidth: 1,
            tooltips: {
                mode: \x27index\x27,
                intersect: false
            },
            scales: {
                xAxes: [{
                    gridLines: {
                        display: false
                    },
                    ticks: {
                        maxRotation: 0,
                        callback: function(value, index, values) {
                            if (index === 0 || index === values.length - 1) {
                                return value;
                            }
                            return \x27\x27;
                        }
                    }
                }],
                yAxes: [{
                    afterBuildTicks: function(scale) {
                        scale.ticks = [];
                        scale.ticks.push(scale.min);
                        scale.ticks.push((scale.max - scale.min) / 2);
                        scale.ticks.push(scale.max);
                    },
                    gridLines: {
                        drawBorder: false,
                    },
                    ticks: {
                        beginAtZero: true,
                        callback: function(value, index, values) {
                            if (index === 0 || index === values.length - 1) {
                                return value;
                            }
                            if (/^\\d+\\.5\$/.test(value.toString())) {
                                return \x27\x27;
                            }
                            if (index === Math.floor(values.length / 2)) {
                                return value !== 0.5 ? value : \x27\x27;
                            }
                            return \x27\x27;
                        }
                        
                    }
                }]
            }
        }
    });
    Mautic.chartObjects.push(chart);
};

Mautic.renderHourChart = function(canvas) {
    const data = JSON.parse(canvas.text());
    const chart = new Chart(canvas, {
        type: \x27line\x27,
        data,
        options: {
            tooltips: { mode: \x27index\x27, intersect: false },
            scales: {
                xAxes: [{
                    gridLines: { display: false },
                    ticks: {
                        autoSkip: true,
                        maxTicksLimit: 6,
                        maxRotation: 0,
                        callback: value => value.split(\x27 - \x27)[0]
                    }
                }],
                yAxes: [{
                    afterBuildTicks: scale => {
                        scale.ticks = [scale.min, (scale.max - scale.min) / 2, scale.max];
                    },
                    gridLines: { drawBorder: false },
                    ticks: {
                        beginAtZero: true,
                        callback: (value, index, values) => {
                            if (index === 0 || index === values.length - 1) return value;
                            if (/^\\d+\\.5\$/.test(value.toString())) return \x27\x27;
                            if (index === Math.floor(values.length / 2)) return value !== 0.5 ? value : \x27\x27;
                            return \x27\x27;
                        }
                    }
                }]
            }
        }
    });
    Mautic.chartObjects.push(chart);
};


/**
 * Render the chart.js pie chart
 *
 * @param mQuery element canvas
 */
Mautic.renderPieChart = function(canvas) {
    var data = JSON.parse(canvas.text());
    var options = {borderWidth: 1};
    var disableLegend = canvas.attr(\x27data-disable-legend\x27);
    if (typeof disableLegend !== \x27undefined\x27 && disableLegend !== false) {
        options.legend = {
            display: false
        }
    }
    // data = Mautic.emulateNoDataForPieChart(data);
    var chart = new Chart(canvas, {
        type: \x27pie\x27,
        data: data,
        options: options
    });
    Mautic.chartObjects.push(chart);
};

/**
 * Render the chart.js bar chart
 *
 * @param mQuery element canvas
 */
Mautic.renderBarChart = function(canvas) {
    var data = JSON.parse(canvas.text());
    var chart = new Chart(canvas, {
        type: \x27bar\x27,
        data: data,
        options: {
            scales: {
                xAxes: [{
                    barPercentage: 0.9,
                }]
            }
        }
    });
    Mautic.chartObjects.push(chart);
};

/**
 * Render the chart.js bar chart
 *
 * @param mQuery element canvas
 */
Mautic.renderLifechartBarChart = function(canvas) {
    var canvasWidth = mQuery(canvas).parent().width();
    var barWidth    = (canvasWidth < 300) ? 5 : 25;
    var data = JSON.parse(canvas.text());
    var chart = new Chart(canvas, {
        type: \x27bar\x27,
        data: data,
        options: {
            scales: {
                xAxes: [
                    {
                        barThickness: barWidth,
                    }
                ]
            }
        }
    });
    Mautic.chartObjects.push(chart);
};

/**
 * Render the chart.js simple bar chart
 *
 * @param mQuery element canvas
 */
Mautic.renderSimpleBarChart = function(canvas) {
    var data = JSON.parse(canvas.text());
    var chart = new Chart(canvas, {
        type: \x27bar\x27,
        data: data,
        options: {
            scales: {
                xAxes: [{
                    stacked: false,
                    ticks: {fontSize: 9},
                    gridLines: {display:false},
                }],
                yAxes: [{
                    display: false,
                    stacked: false,
                    ticks: {beginAtZero: true, display: false},
                    gridLines: {display:false}
                }],
                display: false
            },
            legend: {
                display: false
            }
        }
    });
    Mautic.chartObjects.push(chart);
};

/**
 * Render the chart.js simple bar chart
 *
 * @param mQuery element canvas
 */
Mautic.renderHorizontalBarChart = function(canvas) {
    var data = JSON.parse(canvas.text());
    var chart = new Chart(canvas, {
        type: \x27horizontalBar\x27,
        data: data,
        options: {
            scales: {
                xAxes: [{
                    display: true,
                    stacked: false,
                    gridLines: {display:false},
                    ticks: {beginAtZero: true,display: true, fontSize: 8, stepSize: 5}
                }],
                yAxes: [{
                    stacked: false,
                    ticks: {beginAtZero: true, display: true, fontSize: 9},
                    gridLines: {display:false},
                    barPercentage: 0.5,
                    categorySpacing: 1
                }],
                display: false
            },
            legend: {
                display: false
            },
            tooltips: {
                mode: \x27single\x27,
                bodyFontSize: 9,
                bodySpacing: 0,
                callbacks: {
                    title: function(tooltipItems, data) {
                        // Title doesn\x27t make sense for scatter since we format the data as a point
                        return \x27\x27;
                    },
                    label: function(tooltipItem, data) {
                        return  tooltipItem.xLabel + \x27: \x27 + tooltipItem.yLabel;
                    }
                }

            }
        }
    });
    Mautic.chartObjects.push(chart);
};

/**
 * Initialize graph date range selectors
 */
Mautic.initDateRangePicker = function (fromId, toId) {
    var dateFrom = mQuery(fromId);
    var dateTo = mQuery(toId);

    if (dateFrom.length && dateTo.length) {
        dateFrom.datetimepicker({
            format: \x27M j, Y\x27,
            onShow: function (ct) {
                this.setOptions({
                    maxDate: dateTo.val() ? new Date(dateTo.val()) : false
                });
            },
            timepicker: false,
            scrollMonth: false,
            scrollInput: false
        });

        dateTo.datetimepicker({
            format: \x27M j, Y\x27,
            onShow: function (ct) {
                this.setOptions({
                    maxDate: new Date(),
                    minDate: dateFrom.val() ? new Date(dateFrom.val()) : false
                });
            },
            timepicker: false,
            scrollMonth: false,
            scrollInput: false
        });
    }
};

/**
 * Helper function to timeframe based graphs
 *
 * @param element
 * @param action
 * @param query
 * @param callback
 */
Mautic.getChartData = function(element, action, query, callback) {
    var element = mQuery(element);
    var wrapper = element.closest(\x27ul\x27);
    var button  = mQuery(\x27#time-scopes .button-label\x27);
    wrapper.find(\x27a\x27).removeClass(\x27bg-primary\x27);
    element.addClass(\x27bg-primary\x27);
    button.text(element.text());

    // Append action
    query = query + \x27&action=\x27 + action;

    mQuery.ajax({
        showLoadingBar: true,
        url: mauticAjaxUrl,
        type: \x27POST\x27,
        data: query,
        dataType: \"json\",
        success: function (response) {
            if (response.success) {
                Mautic.stopPageLoadingBar();
                if (typeof callback == \x27function\x27) {
                    callback(response);
                } else if(typeof window[\"Mautic\"][callback] !== \x27undefined\x27) {
                    window[\"Mautic\"][callback].apply(\x27window\x27, [response]);
                }
            }
        },
        error: function (request, textStatus, errorThrown) {
            Mautic.processAjaxError(request, textStatus, errorThrown);
        }
    });
};

/**
 * Emulates empty data object if doughnut/pie chart data are empty.
 *
 *
 * @param data
 */
Mautic.emulateNoDataForPieChart = function (data) {
    var dataEmpty = true;
    mQuery.each(data, function (i, part) {
        if (part.value) {
            dataEmpty = false;
        }
    });
    if (dataEmpty) {
        data = [{
            value: 1,
            color: \"#efeeec\",
            highlight: \"#EBEBEB\",
            label: \"No data\"
        }];
    }
    return data;
};
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@bundles/CoreBundle/Assets/js/7.charts.js";
    }

    /**
     * @codeCoverageIgnore
     */
    public function getDebugInfo(): array
    {
        return array (  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "@bundles/CoreBundle/Assets/js/7.charts.js", "/var/www/html/mautic/app/bundles/CoreBundle/Assets/js/7.charts.js");
    }
}
