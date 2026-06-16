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

/* @FMElfinder/Elfinder/ckeditor.html.twig */
class __TwigTemplate_4dde5aac4fec3e9f86117496d252c809 extends Template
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
        yield "<!DOCTYPE html>
<html>
<head>
    <meta charset=\"utf-8\">
    <meta http-equiv=\"X-UA-Compatible\" content=\"IE=edge,chrome=1\">
    <meta name=\"viewport\" content=\"width=device-width, initial-scale=1, maximum-scale=2\">
    <script data-main=\"";
        // line 7
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("ef_main_js");
        yield "\" src=\"//cdnjs.cloudflare.com/ajax/libs/require.js/2.3.6/require.min.js\"></script>
    <script>
        function getUrlParam(paramName) {
            const reParam = new RegExp(\x27(?:[\\?&]|&amp;)\x27 + paramName + \x27=([^&]+)\x27, \x27i\x27);
            const match = window.location.search.match(reParam);

            return (match && match.length > 1) ? match[1] : \x27\x27 ;
        }
        const funcNum = getUrlParam(\x27CKEditorFuncNum\x27);
        const mode = getUrlParam(\x27mode\x27);
        define(\x27elFinderConfig\x27, {
            // elFinder options (REQUIRED)
            // Documentation for client options:
            // https://github.com/Studio-42/elFinder/wiki/Client-configuration-options
            defaultOpts : {
                url : \x27";
        // line 22
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("ef_connect", ["instance" => (isset($context["instance"]) || array_key_exists("instance", $context) ? $context["instance"] : (function () { throw new RuntimeError('Variable "instance" does not exist.', 22, $this->source); })()), "homeFolder" => (isset($context["homeFolder"]) || array_key_exists("homeFolder", $context) ? $context["homeFolder"] : (function () { throw new RuntimeError('Variable "homeFolder" does not exist.', 22, $this->source); })())]), "html", null, true);
        yield "\x27,
                lang : \x27";
        // line 23
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["locale"]) || array_key_exists("locale", $context) ? $context["locale"] : (function () { throw new RuntimeError('Variable "locale" does not exist.', 23, $this->source); })()), "html", null, true);
        yield "\x27,
                onlyMimes: ";
        // line 24
        yield (isset($context["onlyMimes"]) || array_key_exists("onlyMimes", $context) ? $context["onlyMimes"] : (function () { throw new RuntimeError('Variable "onlyMimes" does not exist.', 24, $this->source); })());
        yield ",
                getFileCallback : function(file) {
                    if (funcNum) {
                        ";
        // line 27
        if ((($tmp = (isset($context["relative_path"]) || array_key_exists("relative_path", $context) ? $context["relative_path"] : (function () { throw new RuntimeError('Variable "relative_path" does not exist.', 27, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 28
            yield "                        window.opener.CKEDITOR.tools.callFunction(funcNum, \x27";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["pathPrefix"]) || array_key_exists("pathPrefix", $context) ? $context["pathPrefix"] : (function () { throw new RuntimeError('Variable "pathPrefix" does not exist.', 28, $this->source); })()), "html", null, true);
            yield "\x27+file.url.replace(\"";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 28, $this->source); })()), "request", [], "any", false, false, false, 28), "schemeAndHttpHost", [], "any", false, false, false, 28), "html", null, true);
            yield "/\", \"\"));
                        ";
        } else {
            // line 30
            yield "                        window.opener.CKEDITOR.tools.callFunction(funcNum, file.url);
                        ";
        }
        // line 32
        yield "                        window.close();
                    }
                },
                commandsOptions : {
                    edit : {
                        extraOptions : {
                            // set API key to enable Creative Cloud image editor
                            // see https://console.adobe.io/
                            creativeCloudApiKey : \x27\x27,
                            // browsing manager URL for CKEditor, TinyMCE
                            // uses self location with the empty value
                            managerUrl : \x27\x27
                        }
                    },
                    quicklook : {
                        // to enable CAD-Files and 3D-Models preview with sharecad.org
                        sharecadMimes : [\x27image/vnd.dwg\x27, \x27image/vnd.dxf\x27, \x27model/vnd.dwf\x27, \x27application/vnd.hp-hpgl\x27, \x27application/plt\x27, \x27application/step\x27, \x27model/iges\x27, \x27application/vnd.ms-pki.stl\x27, \x27application/sat\x27, \x27image/cgm\x27, \x27application/x-msmetafile\x27],
                        // to enable preview with Google Docs Viewer
                        googleDocsMimes : [\x27application/pdf\x27, \x27image/tiff\x27, \x27application/vnd.ms-office\x27, \x27application/msword\x27, \x27application/vnd.ms-word\x27, \x27application/vnd.ms-excel\x27, \x27application/vnd.ms-powerpoint\x27, \x27application/vnd.openxmlformats-officedocument.wordprocessingml.document\x27, \x27application/vnd.openxmlformats-officedocument.spreadsheetml.sheet\x27, \x27application/vnd.openxmlformats-officedocument.presentationml.presentation\x27, \x27application/postscript\x27, \x27application/rtf\x27],
                        // to enable preview with Microsoft Office Online Viewer
                        // these MIME types override \"googleDocsMimes\"
                        officeOnlineMimes : [\x27application/vnd.ms-office\x27, \x27application/msword\x27, \x27application/vnd.ms-word\x27, \x27application/vnd.ms-excel\x27, \x27application/vnd.ms-powerpoint\x27, \x27application/vnd.openxmlformats-officedocument.wordprocessingml.document\x27, \x27application/vnd.openxmlformats-officedocument.spreadsheetml.sheet\x27, \x27application/vnd.openxmlformats-officedocument.presentationml.presentation\x27, \x27application/vnd.oasis.opendocument.text\x27, \x27application/vnd.oasis.opendocument.spreadsheet\x27, \x27application/vnd.oasis.opendocument.presentation\x27]
                    }
                },
                // bootCalback calls at before elFinder boot up
                bootCallback : function(fm, extraObj) {
                    /* any bind functions etc. */
                    fm.bind(\x27init\x27, function() {
                        // any your code
                    });
                    // for example set document.title dynamically.
                    var title = document.title;
                    fm.bind(\x27open\x27, function() {
                        var path = \x27\x27,
                            cwd  = fm.cwd();
                        if (cwd) {
                            path = fm.path(cwd.hash) || null;
                        }
                        document.title = path? path + \x27:\x27 + title : title;
                    }).bind(\x27destroy\x27, function() {
                        document.title = title;
                    });
                }
            },
            managers : {
                // \x27DOM Element ID\x27: { /* elFinder options of this DOM Element */ }
                \x27elfinder\x27: {}
            }
        });
    </script>
</head>
<body>

<!-- Element where elFinder will be created (REQUIRED) -->
<div id=\"elfinder\"></div>

</body>
</html>
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@FMElfinder/Elfinder/ckeditor.html.twig";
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
        return array (  96 => 32,  92 => 30,  84 => 28,  82 => 27,  76 => 24,  72 => 23,  68 => 22,  50 => 7,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "@FMElfinder/Elfinder/ckeditor.html.twig", "/var/www/html/mautic/vendor/helios-ag/fm-elfinder-bundle/src/Resources/views/Elfinder/ckeditor.html.twig");
    }
}
