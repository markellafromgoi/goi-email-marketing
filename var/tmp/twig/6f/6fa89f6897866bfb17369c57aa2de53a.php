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

/* @FMElfinder/Elfinder/helper/main.js.twig */
class __TwigTemplate_024e40efc4f802b2c318c40b1975990f extends Template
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
        yield "(function(){
    \"use strict\";
    var // jQuery and jQueryUI version
        jqver = \x273.3.1\x27,
        uiver = \x271.12.1\x27,

        // Detect language (optional)
        lang = (function() {
            var locq = window.location.search,
                map = {
                    \x27pt\x27 : \x27pt_BR\x27,
                    \x27ug\x27 : \x27ug_CN\x27,
                    \x27zh\x27 : \x27zh_CN\x27
                },
                full = {
                    \x27zh_tw\x27 : \x27zh_TW\x27,
                    \x27zh_cn\x27 : \x27zh_CN\x27,
                    \x27fr_ca\x27 : \x27fr_CA\x27
                },
                fullLang, locm, lang;
            if (locq && (locm = locq.match(/lang=([a-zA-Z_-]+)/))) {
                // detection by url query (?lang=xx)
                fullLang = locm[1];
            } else {
                // detection by browser language
                fullLang = (navigator.browserLanguage || navigator.language || navigator.userLanguage || \x27\x27);
            }
            fullLang = fullLang.replace(\x27-\x27, \x27_\x27).substr(0,5).toLowerCase();
            if (full[fullLang]) {
                lang = full[fullLang];
            } else {
                lang = (fullLang || \x27en\x27).substr(0,2);
                if (map[lang]) {
                    lang = map[lang];
                }
            }
            return lang;
        })(),

        // Start elFinder (REQUIRED)
        start = function(elFinder, editors, config) {
            // load jQueryUI CSS
            elFinder.prototype.loadCss(\x27//cdnjs.cloudflare.com/ajax/libs/jqueryui/\x27+uiver+\x27/themes/smoothness/jquery-ui.css\x27);

            \$(function() {
                var optEditors = {
                        commandsOptions: {
                            edit: {
                                editors: Array.isArray(editors)? editors : []
                            }
                        }
                    },
                    opts = {};

                // Interpretation of \"elFinderConfig\"
                if (config && config.managers) {
                    \$.each(config.managers, function(id, mOpts) {
                        opts = Object.assign(opts, config.defaultOpts || {});
                        // editors marges to opts.commandOptions.edit
                        try {
                            mOpts.commandsOptions.edit.editors = mOpts.commandsOptions.edit.editors.concat(editors || []);
                        } catch(e) {
                            Object.assign(mOpts, optEditors);
                        }
                        // Make elFinder
                        \$(\x27#\x27 + id).elfinder(
                            // 1st Arg - options
                            \$.extend(true, { lang: lang }, opts, mOpts || {}),
                            // 2nd Arg - before boot up function
                            function(fm, extraObj) {
                                // `init` event callback function
                                fm.bind(\x27init\x27, function() {
                                    // Optional for Japanese decoder \"encoding-japanese\"
                                    if (fm.lang === \x27ja\x27) {
                                        require(
                                            [ \x27encoding-japanese\x27 ],
                                            function(Encoding) {
                                                if (Encoding && Encoding.convert) {
                                                    fm.registRawStringDecoder(function(s) {
                                                        return Encoding.convert(s, {to:\x27UNICODE\x27,type:\x27string\x27});
                                                    });
                                                }
                                            }
                                        );
                                    }
                                });
                            }
                        );
                    });
                } else {
                    alert(\x27\"elFinderConfig\" object is wrong.\x27);
                }
            });
        },

        // JavaScript loader (REQUIRED)
        load = function() {
            require([
                    \x27elfinder\x27
                    , \x27extras/editors.default.min\x27               // load text, image editors
                    , \x27elFinderConfig\x27
                    //\t, \x27extras/quicklook.googledocs.min\x27          // optional preview for GoogleApps contents on the GoogleDrive volume
                ],
                start,
                function(error) {
                    alert(error.message);
                }
            );
        },

        // is IE8 or :? for determine the jQuery version to use (optional)
        old = (typeof window.addEventListener === \x27undefined\x27 && typeof document.getElementsByClassName === \x27undefined\x27)
            ||
            (!window.chrome && !document.unqueID && !window.opera && !window.sidebar && \x27WebkitAppearance\x27 in document.documentElement.style && document.body.style && typeof document.body.style.webkitFilter === \x27undefined\x27);

    // config of RequireJS (REQUIRED)
    require.config({
        baseUrl : \"";
        // line 118
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["mainUrl"]) || array_key_exists("mainUrl", $context) ? $context["mainUrl"] : (function () { throw new RuntimeError('Variable "mainUrl" does not exist.', 118, $this->source); })()), "js", null, true);
        yield "\",
        paths : {
            \x27jquery\x27   : \x27//cdnjs.cloudflare.com/ajax/libs/jquery/\x27+(old? \x271.12.4\x27 : jqver)+\x27/jquery.min\x27,
            \x27jquery-ui\x27: \x27//cdnjs.cloudflare.com/ajax/libs/jqueryui/\x27+uiver+\x27/jquery-ui.min\x27,
            \x27elfinder\x27 : \x27elfinder.min\x27,
            \x27encoding-japanese\x27: \x27//cdn.rawgit.com/polygonplanet/encoding.js/1.0.26/encoding.min\x27
        },
        waitSeconds : 10 // optional
    });

    // load JavaScripts (REQUIRED)
    load();

})();
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@FMElfinder/Elfinder/helper/main.js.twig";
    }

    /**
     * @codeCoverageIgnore
     */
    public function isTraitable(): bool
    {
        return false;
    }

    /**
     * @codeCoverageIgnore
     */
    public function getDebugInfo(): array
    {
        return array (  161 => 118,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "@FMElfinder/Elfinder/helper/main.js.twig", "/var/www/html/mautic/vendor/helios-ag/fm-elfinder-bundle/src/Resources/views/Elfinder/helper/main.js.twig");
    }
}
