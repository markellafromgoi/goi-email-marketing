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

/* @bundles/EmailBundle/Assets/js/heatmap.js */
class __TwigTemplate_dacc153fe93b35f39706ea3df9980122 extends Template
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
        yield "(function(window, document, Mautic, \$, Math) {
    class Heatmap {
        constructor(emailId) {
            this.emailId = emailId;
            this.mode = \x27total\x27;
            this.content = null;
            this.clickStats = null;
            this.\$modal = null;
            this.\$iframe = null;
            this.\$iframeBody = null;
            this.iframeDocument = null;
            this.totalClicks  = null;
            this.totalUniqueClicks = null;
            this.legendTemplate = null;
            this.links = [];
            this.gradient = [
                [44, 59, 182],   // #2c3bb6
                [10, 133, 255],  // #0a85ff
                [240, 223, 66],  // #f0df42
                [248, 195, 68],  // #f8c344
                [255, 132, 58],  // #ff843a
                [248, 56, 52]    // #f83834
            ];
        }

        init() {
            this.fetchHeatmap(function() {
                this.render();
            }.bind(this));
        }

        render() {
            this.renderModal();
            this.bindEvents();
            this.\$modal.modal(\x27show\x27);
        }

        fetchHeatmap(callback) {
            Mautic.ajaxActionRequest(\x27email:heatmap\x27, {id: this.emailId}, function(response){
                this.content = response.content;
                this.clickStats = response.clickStats;
                this.totalClicks = response.totalClicks;
                this.totalUniqueClicks = response.totalUniqueClicks;
                this.legendTemplate = response.legendTemplate;
                callback();
            }.bind(this), false, true, \"GET\");
        }

        waitForIframeContent(callback) {
            const self = this;
            const interval = setInterval(function () {
                const height = self.\$iframeBody.height();
                if (height > 0 && self.lastHeight === height) {
                    callback();
                    clearInterval(interval);
                } else {
                    self.lastHeight = height;
                }
            }, 100);
        }

        bindEvents() {
            const self = this;

            self.\$iframe[0].addEventListener(\x27load\x27, function() {
                self.waitForIframeContent(function() {
                    self.renderLabels();
                    self.bindMouseEvents();
                });
            });

            \$(window).on(\x27resize\x27, function() {
                self.labelPositions();
            });

            self.\$modal.on(\x27hidden.bs.modal\x27, function () {
                \$(this).remove();
            });

            \$(\x27[data-toggle=\"heatmap-total\"]\x27).click(function(e) {
                e.preventDefault();
                if (self.mode === \x27total\x27) return;
                self.mode = \x27total\x27;
                \$(\x27[data-heatmap-clicks]\x27).html(self.totalClicks);
                \$(\x27[data-toggle=\"heatmap-unique\"]\x27).removeClass(\x27active\x27);
                \$(this).addClass(\x27active\x27);
                self.removeLabels();
                self.renderLabels();
            });

            \$(\x27[data-toggle=\"heatmap-unique\"]\x27).click(function(e) {
                e.preventDefault();
                if (self.mode === \x27unique\x27) return;
                self.mode = \x27unique\x27;
                \$(\x27[data-heatmap-clicks]\x27).html(self.totalUniqueClicks);
                \$(\x27[data-toggle=\"heatmap-total\"]\x27).removeClass(\x27active\x27);
                \$(this).addClass(\x27active\x27);
                self.removeLabels();
                self.renderLabels();
            });

            \$(\x27div.heatmap-legend\x27).on(\x27scroll mousewheel touchmove\x27, function(e) {
                e.preventDefault();
            });
        }

        bindMouseEvents() {
            const self = this;

            const moveUp = function() {
                const \$label = \$(this).hasClass(\x27heatmap-link\x27) ? \$(this).data(\x27heatmap-label\x27) : \$(this);
                \$label.css(\x27z-index\x27, 2050);
            }
            const moveDown = function() {
                const \$label = \$(this).hasClass(\x27heatmap-link\x27) ? \$(this).data(\x27heatmap-label\x27) : \$(this);
                \$label.css(\x27z-index\x27, 1050);
            }

            self.\$iframeBody.on(\x27mouseenter focus\x27, \x27.heatmap-label, a.heatmap-link\x27, moveUp);
            self.\$iframeBody.on(\x27mouseleave blur\x27, \x27.heatmap-label, a.heatmap-link\x27, moveDown);
        }

        renderModal() {
            this.\$modal = \$(\"<div />\").attr({\"class\": \"modal fade heatmap-modal\"});
            const \$modalDialogDiv = \$(\"<div />\").attr({\"class\": \"modal-dialog modal-dialog-heatmap\"});
            const \$modalContentDiv = \$(\"<div />\").attr({\"class\": \"modal-content\"});
            this.\$iframe = \$(\x27<iframe class=\"heatmap-iframe\">\x27 + this.content + \x27</iframe>\x27);
            \$modalContentDiv.append(this.\$iframe);

            this.\$modal.append(\$modalDialogDiv.append(\$modalContentDiv));
            \$(\x27body\x27).append(this.\$modal);

            this.iframeDocument = this.\$iframe[0].contentDocument || this.\$iframe[0].contentWindow.document;
            this.iframeDocument.open();
            this.iframeDocument.write(this.content);

            const cssLink = document.createElement(\"link\");
            const baseUrl = window.mauticBaseUrl || \x27/\x27;
            cssLink.href = baseUrl + \x27app/bundles/EmailBundle/Assets/css/heatmap.css\x27;
            cssLink.rel = \"stylesheet\";
            cssLink.type = \"text/css\";
            this.iframeDocument.head.appendChild(cssLink);

            this.\$iframeBody = \$(\x27body\x27, this.iframeDocument);
            this.\$iframeBody.addClass(\x27heatmap-iframe-body\x27);
            \$modalContentDiv.append(this.legendTemplate);
            \$modalContentDiv.append(\x27<button type=\"button\" class=\"modal-heatmap-close close\" data-dismiss=\"modal\"><span aria-hidden=\"true\">×</span></button>\x27);
            this.iframeDocument.close();
        }

        renderLabels() {
            const self = this;
            self.clickStats.forEach(function(link) {
                const \$a = \$(\x27a[href=\"\x27 + link.url + \x27\"]\x27, self.\$iframeBody);
                \$a.addClass(\x27heatmap-link\x27);
                \$a.each(function() {
                    const \$el = \$(this);
                    self.links.push(\$el);

                    const rate = self.mode === \x27total\x27 ? link.hits_rate : link.unique_hits_rate;
                    const percent = Math.round(rate * 100);
                    const text =  (self.mode === \x27total\x27 ? link.hits_text : link.unique_hits_text) + \x27 (\x27 + percent.toString() + \x27%)\x27;

                    const \$label = \$(\x27<div class=\"heatmap-label\"><p>\x27 + text + \x27</p></div>\x27);
                    const bgColor = self.interpolateColor(rate);
                    const bgColorLeft = self.interpolateColor(rate - 0.1);
                    const bgColorRight = self.interpolateColor(rate + 0.1);
                    \$label.css({
                        \x27background-color\x27: bgColor,
                        \x27background\x27: \x27linear-gradient(to right, \x27 +bgColorLeft+ \x27, \x27+ bgColorRight +\x27)\x27
                    });
                    const \$border = \$(\x27<div class=\"heatmap-label-border\"></div>\x27);
                    \$border.css({
                        \x27border\x27: \x271px dashed \x27 + bgColor,
                        \x27border-bottom\x27: \x27none\x27
                    });
                    \$label.append(\$border);
                    \$label.attr(\x27title\x27, link.url);

                    self.\$iframeBody.append(\$label);
                    \$el.data(\x27heatmap-label\x27, \$label);
                    \$el.data(\x27heatmap-label-border\x27, \$border);
                    \$label.data(\x27a\x27, \$a);
                });
            });
            self.labelPositions();
        }

        removeLabels() {
            if (!this.links.length) return;

            \$(this.links).each(function() {
                \$(this).data(\x27heatmap-label\x27).remove();
            });
            this.links = [];
        }

        labelPositions() {
            const self = this;

            \$(self.links).each(function() {
                const \$el = \$(this);
                const \$label = \$el.data(\x27heatmap-label\x27);
                const \$border = \$el.data(\x27heatmap-label-border\x27);
                const position = \$el.position();
                \$label.css({
                    position: \x27absolute\x27,
                    top: position.top + \$el.outerHeight(),
                    left: position.left - 1,
                    \x27min-width\x27: Math.max(\$el.outerWidth(), 60) + 2
                });
                \$border.css({
                    position: \x27absolute\x27,
                    bottom: \x27100%\x27,
                    left: 0,
                    width: \$el.outerWidth(),
                    height: \$el.outerHeight()
                });
            });
        }

        interpolateColor(rate) {
            if (rate <= 0) {
                return \x27rgb(\x27 + this.gradient[0].join(\x27,\x27) + \x27)\x27;
            }
            if (rate >= 1) {
                const lastIndex = this.gradient.length - 1;
                return \x27rgb(\x27 + this.gradient[lastIndex].join(\x27,\x27) + \x27)\x27;
            }

            const segmentCount = this.gradient.length - 1;
            const segmentWidth = 1 / segmentCount;
            const segmentIndex = Math.floor(rate / segmentWidth);
            const segmentPercent = (rate - segmentIndex * segmentWidth) / segmentWidth;

            const color1 = this.gradient[segmentIndex];
            const color2 = this.gradient[segmentIndex + 1];

            const r = Math.round(color1[0] + (color2[0] - color1[0]) * segmentPercent);
            const g = Math.round(color1[1] + (color2[1] - color1[1]) * segmentPercent);
            const b = Math.round(color1[2] + (color2[2] - color1[2]) * segmentPercent);

            return \x27rgb(\x27 + r + \x27,\x27 + g + \x27,\x27 + b + \x27)\x27;
        }
    }

    \$(document).ready(function() {
        \$(\x27body\x27).on(\x27click\x27, \x27[data-toggle=\"email-heatmap\"]\x27, function(e) {
            const emailId = \$(this).data(\x27email\x27);
            const heatmap = new Heatmap(emailId);
            heatmap.init();
            e.preventDefault();
        });
    });

})(window, document, Mautic, mQuery, Math);
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@bundles/EmailBundle/Assets/js/heatmap.js";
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
        return new Source("", "@bundles/EmailBundle/Assets/js/heatmap.js", "/var/www/html/mautic/app/bundles/EmailBundle/Assets/js/heatmap.js");
    }
}
