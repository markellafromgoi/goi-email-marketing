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

/* @bundles/CoreBundle/Assets/js/15.maps.js */
class __TwigTemplate_85db0ba4b3a9c45a1ca02648c8f79096 extends Template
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
        yield "class MauticMap {

    static TYPES = {
        \x27markers\x27: 0,
        \x27regions\x27: 1,
    };

    static SETTINGS = {
        backgroundColor: \x27transparent\x27,
        zoomOnScroll: false,
        zoomAnimate: true,
        markerStyle: {
            initial: {
                fill: \x27#40C7B5\x27
            },
            selected: {
                fill: \x27#40C7B5\x27
            }
        },
        regionStyle: {
            initial: {
                \"fill\": \x27#dce0e5\x27,
                \"fill-opacity\": 1,
                \"stroke\": \x27none\x27,
                \"stroke-width\": 0,
                \"stroke-opacity\": 1
            },
            hover: {
                \"fill-opacity\": 0.7,
                \"cursor\": \x27pointer\x27
            }
        },
        map: \x27world_mill_en\x27,
        series: {
            regions: [{
                scale: [\x27#b9ebe4\x27, \x27#40C7B5\x27],
                normalizeFunction: \x27polynomial\x27,
            }]
        },
        onRegionOver: () => {
            document.body.style.cursor = \x27pointer\x27;
        },
        onRegionOut: () =>
        {
            document.body.style.cursor = \x27default\x27;
        }
    }

    constructor(wrapper, typeKey = \x27regions\x27 ) {
        this.type = MauticMap.TYPES[typeKey];
        this.scope = mQuery(wrapper);
        this.mapData = this.getMapData();
        this.settings = MauticMap.SETTINGS;
        this.map = this.getMapsInScope();
        this.legendEnabled = this.isLegendEnabled();
        this.statUnit = this.getStatUnitFromItem(this.map);

        this.settings.onRegionTipShow = (event, label, index) => {
            if (this.mapData) {
                const value = this.mapData[index];

                if (value > 0) {
                    const tooltip = `<b>\${label.html()}</b></br>\${value} \${this.statUnit}\${(value > 1) ? \x27s\x27 : \x27\x27}`;
                    label.html(tooltip);
                }
            }
        }

        if (this.legendEnabled) {
            this.settings.series.regions[0].legend = {
                horizontal: true,
                title: \x27<div data-map-legend=\"true\"></div>\x27,
            }
        }

        this.mapOptions = this.scope.find(\x27[data-map-option]\x27);
    }

    init() {
        this.initSeries(this.mapData);
        this.initMap();
    }

    initSeries(data) {
        if (this.type === MauticMap.TYPES[\x27regions\x27]) {
            this.settings.series.regions[0].values = data;
            this.settings.markers = {};
        }

        if(this.type === MauticMap.TYPES[\x27markers\x27]) {
            this.settings.series.regions[0].values = {};
            this.settings.markers = data;
        }
    }

    isLegendEnabled() {
        return this.map.data(\x27legend-enabled\x27);
    }

    getMapsInScope() {
        return this.scope.find(\x27.vector-map\x27);
    }

    getStatUnitFromItem(item) {
        return mQuery(item).data(\x27stat-unit\x27);
    }

    setStatUnit(value) {
        this.statUnit = value;
    }

    getMapData() {
        const map = this.getMapsInScope();
        let data = map.data(\x27map-data\x27);

        if (typeof data === \x27undefined\x27 || !data.length) {
            try {
                data = JSON.parse(map.text());
                map.data(\x27map-data\x27, data)
                map.attr(\x27data-map-data\x27, JSON.stringify(data));
            } catch (error) {
                return {};
            }
        }

        return data;
    }

    renderMap() {
        // Map render causes a JS error on FF when the element is hidden
        if (this.scope.is(\x27:visible\x27)) {
            this.map.text(\x27\x27);
            this.map.vectorMap(this.settings);
            mQuery(this.map).addClass(\x27map-rendered\x27);
        }
    };

    /**
     * Destroy a jVector map
     */
    destroyMap() {
        if (this.map.length) {
            const mapObj = this.map.vectorMap(\x27get\x27, \x27mapObject\x27);

            if (mapObj) {
                mapObj.removeAllMarkers();
                mapObj.remove();
                this.map.empty();
                this.map.removeClass(\x27map-rendered\x27);
            }
        }
    };

    /**
     * Get legend content from option
     */
    getOptionLegendText(option) {
        return option.data(\x27legend-text\x27);
    }

    /**
     * Add click listeners to map option buttons
     */
    addMapOptionsListener() {
        if (this.mapOptions.length) {
            mQuery(this.mapOptions).on(\x27click\x27, (event) => {
                const currentOption = mQuery(event.currentTarget);
                const newValues = currentOption.data(\x27map-series\x27);
                const legendText = this.getOptionLegendText(currentOption);
                const statUnit = this.getStatUnitFromItem(currentOption);

                this.setMapValues(newValues);
                this.setActiveOption(currentOption);

                if (this.legendEnabled) {
                    this.setLegend(legendText);
                }

                if (statUnit) {
                    this.setStatUnit(statUnit);
                }
            });

            if (this.legendEnabled) {
                const defaultOption = mQuery(this.mapOptions[0]);
                const legendText = this.getOptionLegendText(defaultOption);
                this.setLegend(legendText);
            }
        }
    }

    setActiveOption(option) {
        this.mapOptions.removeClass(\x27active\x27);
        option.addClass(\x27active\x27);
    }

    setLegend(legendText) {
        const mapLegend = this.scope.find(\x27[data-map-legend]\x27);
        mQuery(mapLegend).text(legendText);
    }

    setMapValues(values) {
        const mapObject = this.map.vectorMap(\x27get\x27, \x27mapObject\x27);
        const dataSeries = mapObject.series.regions[0];
        this.mapData = values;
        mapObject.reset();

        if (this.type === MauticMap.TYPES[\x27regions\x27] && dataSeries) {
            // Force map color scaling
            this.unsetExtremeValues(dataSeries);
            dataSeries.setValues(values);
        } else if (this.type === MauticMap.TYPES[\x27markers\x27]) {
            this.settings.markers[0].setValues(values)
        }
    }

    unsetExtremeValues(dataSeries) {
        dataSeries.params.min = undefined;
        dataSeries.params.max = undefined;
    }

    initMap() {
        if (this.scope.length) {
            // Check if map is not already rendered
            if (this.scope.children(\x27.map-rendered\x27).length) {
                return;
            }

            const map = this.getMapsInScope()

            this.renderMap(map);
            this.addMapOptionsListener();
        }
    }
}

Mautic.initMap = (wrapper, typeKey) => {
    const map = new MauticMap(wrapper, typeKey);
    map.init();

    if (!Mautic.mapObjects) Mautic.mapObjects = [];
    Mautic.mapObjects.push(map);

    return map;
}";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@bundles/CoreBundle/Assets/js/15.maps.js";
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
        return new Source("", "@bundles/CoreBundle/Assets/js/15.maps.js", "/var/www/html/mautic/app/bundles/CoreBundle/Assets/js/15.maps.js");
    }
}
