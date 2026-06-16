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

/* @MauticFocus/Builder/generate.js.twig */
class __TwigTemplate_e85b0576da6858ef1a7f1d41aeab23ee extends Template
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
        // line 7
        $context["style"] = CoreExtension::getAttribute($this->env, $this->source, (isset($context["focus"]) || array_key_exists("focus", $context) ? $context["focus"] : (function () { throw new RuntimeError('Variable "focus" does not exist.', 7, $this->source); })()), "style", [], "any", false, false, false, 7);
        // line 8
        $context["props"] = CoreExtension::getAttribute($this->env, $this->source, (isset($context["focus"]) || array_key_exists("focus", $context) ? $context["focus"] : (function () { throw new RuntimeError('Variable "focus" does not exist.', 8, $this->source); })()), "properties", [], "any", false, false, false, 8);
        // line 9
        $context["useScrollEvent"] = CoreExtension::inFilter(CoreExtension::getAttribute($this->env, $this->source, (isset($context["props"]) || array_key_exists("props", $context) ? $context["props"] : (function () { throw new RuntimeError('Variable "props" does not exist.', 9, $this->source); })()), "when", [], "any", false, false, false, 9), ["scroll_slight", "scroll_middle", "scroll_bottom"]);
        // line 10
        $context["useUnloadEvent"] = ("leave" == CoreExtension::getAttribute($this->env, $this->source, (isset($context["props"]) || array_key_exists("props", $context) ? $context["props"] : (function () { throw new RuntimeError('Variable "props" does not exist.', 10, $this->source); })()), "when", [], "any", false, false, false, 10));
        // line 11
        $context["useTimeout"] = ((CoreExtension::getAttribute($this->env, $this->source, ($context["props"] ?? null), "timeout", [], "any", true, true, false, 11)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, (isset($context["props"]) || array_key_exists("props", $context) ? $context["props"] : (function () { throw new RuntimeError('Variable "props" does not exist.', 11, $this->source); })()), "timeout", [], "any", false, false, false, 11), 0)) : (0));
        // line 12
        $context["animate"] = ( !CoreExtension::getAttribute($this->env, $this->source, ($context["props"] ?? null), "animate", [], "any", true, true, false, 12) || (CoreExtension::getAttribute($this->env, $this->source, ($context["props"] ?? null), "animate", [], "any", true, true, false, 12) &&  !Twig\Extension\CoreExtension::testEmpty(CoreExtension::getAttribute($this->env, $this->source, (isset($context["props"]) || array_key_exists("props", $context) ? $context["props"] : (function () { throw new RuntimeError('Variable "props" does not exist.', 12, $this->source); })()), "animate", [], "any", false, false, false, 12))));
        // line 13
        $context["linkActivation"] = ( !CoreExtension::getAttribute($this->env, $this->source, ($context["props"] ?? null), "link_activation", [], "any", true, true, false, 13) || (CoreExtension::getAttribute($this->env, $this->source, ($context["props"] ?? null), "link_activation", [], "any", true, true, false, 13) &&  !Twig\Extension\CoreExtension::testEmpty(CoreExtension::getAttribute($this->env, $this->source, (isset($context["props"]) || array_key_exists("props", $context) ? $context["props"] : (function () { throw new RuntimeError('Variable "props" does not exist.', 13, $this->source); })()), "link_activation", [], "any", false, false, false, 13))));
        // line 14
        $context["clickUrl"] = ((array_key_exists("clickUrl", $context)) ? (Twig\Extension\CoreExtension::default((isset($context["clickUrl"]) || array_key_exists("clickUrl", $context) ? $context["clickUrl"] : (function () { throw new RuntimeError('Variable "clickUrl" does not exist.', 14, $this->source); })()), CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["props"]) || array_key_exists("props", $context) ? $context["props"] : (function () { throw new RuntimeError('Variable "props" does not exist.', 14, $this->source); })()), "content", [], "any", false, false, false, 14), "link_url", [], "any", false, false, false, 14))) : (CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["props"]) || array_key_exists("props", $context) ? $context["props"] : (function () { throw new RuntimeError('Variable "props" does not exist.', 14, $this->source); })()), "content", [], "any", false, false, false, 14), "link_url", [], "any", false, false, false, 14)));
        // line 16
        if (("5seconds" == CoreExtension::getAttribute($this->env, $this->source, (isset($context["props"]) || array_key_exists("props", $context) ? $context["props"] : (function () { throw new RuntimeError('Variable "props" does not exist.', 16, $this->source); })()), "when", [], "any", false, false, false, 16))) {
            // line 17
            $context["useTimeout"] = 5;
        } elseif (("minute" == CoreExtension::getAttribute($this->env, $this->source,         // line 18
(isset($context["props"]) || array_key_exists("props", $context) ? $context["props"] : (function () { throw new RuntimeError('Variable "props" does not exist.', 18, $this->source); })()), "when", [], "any", false, false, false, 18))) {
            // line 19
            $context["useTimeout"] = 60;
        }
        // line 22
        if (((isset($context["useTimeout"]) || array_key_exists("useTimeout", $context) ? $context["useTimeout"] : (function () { throw new RuntimeError('Variable "useTimeout" does not exist.', 22, $this->source); })()) > 0)) {
            // line 23
            $context["timeout"] = ((isset($context["useTimeout"]) || array_key_exists("useTimeout", $context) ? $context["useTimeout"] : (function () { throw new RuntimeError('Variable "useTimeout" does not exist.', 23, $this->source); })()) * 1000);
        }
        // line 26
        $context["cssContent"] = $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticFocus/Builder/style.less.twig", ["preview" =>         // line 27
(isset($context["preview"]) || array_key_exists("preview", $context) ? $context["preview"] : (function () { throw new RuntimeError('Variable "preview" does not exist.', 27, $this->source); })()), "focus" =>         // line 28
(isset($context["focus"]) || array_key_exists("focus", $context) ? $context["focus"] : (function () { throw new RuntimeError('Variable "focus" does not exist.', 28, $this->source); })())], false);
        // line 31
        $context["parentCssContent"] = $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticFocus/Builder/parent.less.twig", ["preview" =>         // line 32
(isset($context["preview"]) || array_key_exists("preview", $context) ? $context["preview"] : (function () { throw new RuntimeError('Variable "preview" does not exist.', 32, $this->source); })())], false);
        // line 35
        if (("bar" === (isset($context["style"]) || array_key_exists("style", $context) ? $context["style"] : (function () { throw new RuntimeError('Variable "style" does not exist.', 35, $this->source); })()))) {
            // line 36
            $context["iframeClass"] = ((("mf-bar-iframe mf-bar-iframe-" . CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["props"]) || array_key_exists("props", $context) ? $context["props"] : (function () { throw new RuntimeError('Variable "props" does not exist.', 36, $this->source); })()), "bar", [], "any", false, false, false, 36), "placement", [], "any", false, false, false, 36)) . " mf-bar-iframe-") . CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["props"]) || array_key_exists("props", $context) ? $context["props"] : (function () { throw new RuntimeError('Variable "props" does not exist.', 36, $this->source); })()), "bar", [], "any", false, false, false, 36), "size", [], "any", false, false, false, 36));
            // line 37
            if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["props"]) || array_key_exists("props", $context) ? $context["props"] : (function () { throw new RuntimeError('Variable "props" does not exist.', 37, $this->source); })()), "bar", [], "any", false, false, false, 37), "sticky", [], "any", false, false, false, 37)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                // line 38
                $context["iframeClass"] = ((isset($context["iframeClass"]) || array_key_exists("iframeClass", $context) ? $context["iframeClass"] : (function () { throw new RuntimeError('Variable "iframeClass" does not exist.', 38, $this->source); })()) . " mf-bar-iframe-sticky");
            }
        } elseif ((("modal" ===         // line 40
(isset($context["style"]) || array_key_exists("style", $context) ? $context["style"] : (function () { throw new RuntimeError('Variable "style" does not exist.', 40, $this->source); })())) || ("notification" === (isset($context["style"]) || array_key_exists("style", $context) ? $context["style"] : (function () { throw new RuntimeError('Variable "style" does not exist.', 40, $this->source); })())))) {
            // line 41
            $context["iframeClass"] = ((((("mf-" . (isset($context["style"]) || array_key_exists("style", $context) ? $context["style"] : (function () { throw new RuntimeError('Variable "style" does not exist.', 41, $this->source); })())) . "-iframe mf-") . (isset($context["style"]) || array_key_exists("style", $context) ? $context["style"] : (function () { throw new RuntimeError('Variable "style" does not exist.', 41, $this->source); })())) . "-iframe-") . Twig\Extension\CoreExtension::replace(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["props"]) || array_key_exists("props", $context) ? $context["props"] : (function () { throw new RuntimeError('Variable "props" does not exist.', 41, $this->source); })()), (isset($context["style"]) || array_key_exists("style", $context) ? $context["style"] : (function () { throw new RuntimeError('Variable "style" does not exist.', 41, $this->source); })()), [], "array", false, false, false, 41), "placement", [], "any", false, false, false, 41), ["_" => "-"]));
        } else {
            // line 43
            $context["iframeClass"] = (("mf-" . (isset($context["style"]) || array_key_exists("style", $context) ? $context["style"] : (function () { throw new RuntimeError('Variable "style" does not exist.', 43, $this->source); })())) . "-iframe");
        }
        // line 45
        yield "(function (window) {
    if (typeof window.MauticFocusParentHeadStyleInserted == \x27undefined\x27) {
        window.MauticFocusParentHeadStyleInserted = false;
    }

    window.MauticFocus";
        // line 50
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["focus"]) || array_key_exists("focus", $context) ? $context["focus"] : (function () { throw new RuntimeError('Variable "focus" does not exist.', 50, $this->source); })()), "id", [], "any", false, false, false, 50), "js", null, true);
        yield " = function () {
        var Focus = {
            debug: ";
        // line 52
        yield ((("dev" == CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 52, $this->source); })()), "environment", [], "any", false, false, false, 52))) ? ("true") : ("false"));
        yield ",
            modalsDismissed: {},
            ignoreConverted: ";
        // line 54
        if ((( !("notification" === CoreExtension::getAttribute($this->env, $this->source, (isset($context["focus"]) || array_key_exists("focus", $context) ? $context["focus"] : (function () { throw new RuntimeError('Variable "focus" does not exist.', 54, $this->source); })()), "type", [], "any", false, false, false, 54)) && CoreExtension::getAttribute($this->env, $this->source, ($context["props"] ?? null), "stop_after_conversion", [], "any", true, true, false, 54)) &&  !Twig\Extension\CoreExtension::testEmpty(CoreExtension::getAttribute($this->env, $this->source, (isset($context["props"]) || array_key_exists("props", $context) ? $context["props"] : (function () { throw new RuntimeError('Variable "props" does not exist.', 54, $this->source); })()), "stop_after_conversion", [], "any", false, false, false, 54)))) {
            yield "true";
        } else {
            yield "false";
        }
        yield ",
            ignoreClosed: ";
        // line 55
        if ((CoreExtension::getAttribute($this->env, $this->source, ($context["props"] ?? null), "stop_after_close", [], "any", true, true, false, 55) &&  !Twig\Extension\CoreExtension::testEmpty(CoreExtension::getAttribute($this->env, $this->source, (isset($context["props"]) || array_key_exists("props", $context) ? $context["props"] : (function () { throw new RuntimeError('Variable "props" does not exist.', 55, $this->source); })()), "stop_after_close", [], "any", false, false, false, 55)))) {
            yield "true";
        } else {
            yield "false";
        }
        yield ",

            // Initialize the focus
            initialize: function () {
                if (Focus.debug)
                    console.log(\x27initialize()\x27);

                Focus.insertStyleIntoHead();
                Focus.registerFocusEvent();

                // Add class to body
                Focus.addClass(document.getElementsByTagName(\x27body\x27)[0], \x27MauticFocus";
        // line 66
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::capitalize($this->env->getCharset(), (isset($context["style"]) || array_key_exists("style", $context) ? $context["style"] : (function () { throw new RuntimeError('Variable "style" does not exist.', 66, $this->source); })())), "js", null, true);
        yield "\x27);
            },

            // Register click events for toggling bar, closing windows, etc
            registerClickEvents: function () {
                ";
        // line 71
        if (("bar" == (isset($context["style"]) || array_key_exists("style", $context) ? $context["style"] : (function () { throw new RuntimeError('Variable "style" does not exist.', 71, $this->source); })()))) {
            // line 72
            yield "                var isTop = Focus.hasClass(Focus.iframeFocus, \x27mf-bar-top\x27);
                Focus.setDefaultBarPosition(isTop);

                var collapser = document.getElementsByClassName(\x27mf-bar-collapser-";
            // line 75
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["focus"]) || array_key_exists("focus", $context) ? $context["focus"] : (function () { throw new RuntimeError('Variable "focus" does not exist.', 75, $this->source); })()), "id", [], "any", false, false, false, 75), "js", null, true);
            yield "\x27);

                if (collapser[0]) {
                    collapser[0].addEventListener(\x27click\x27, function () {
                        Focus.toggleBarCollapse(collapser[0], false);
                    });
                }
                ";
        } else {
            // line 83
            yield "                var closer = Focus.iframeDoc.getElementsByClassName(\x27mf-";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["style"]) || array_key_exists("style", $context) ? $context["style"] : (function () { throw new RuntimeError('Variable "style" does not exist.', 83, $this->source); })()), "js", null, true);
            yield "-close\x27);
                var aTag = closer[0].getElementsByTagName(\x27a\x27);
                var container = Focus.iframeDoc.getElementsByClassName(\x27mf-";
            // line 85
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["style"]) || array_key_exists("style", $context) ? $context["style"] : (function () { throw new RuntimeError('Variable "style" does not exist.', 85, $this->source); })()), "js", null, true);
            yield "\x27);

                container.onclick = function(e) {
                    if (e) { e.stopPropagation(); }
                    else { window.event.cancelBubble = true; }
                };

                aTag[0].addEventListener(\x27click\x27, function (event) {
                    if (typeof Focus.modalsDismissed[\"";
            // line 93
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["focus"]) || array_key_exists("focus", $context) ? $context["focus"] : (function () { throw new RuntimeError('Variable "focus" does not exist.', 93, $this->source); })()), "id", [], "any", false, false, false, 93), "js", null, true);
            yield "\"] == \x27undefined\x27) {
                        Focus.incrementCloseCount();
                    }
                    document.dispatchEvent(new CustomEvent(\"focus_";
            // line 96
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["focus"]) || array_key_exists("focus", $context) ? $context["focus"] : (function () { throw new RuntimeError('Variable "focus" does not exist.', 96, $this->source); })()), "id", [], "any", false, false, false, 96), "js", null, true);
            yield "_close\"));
                });

                document.addEventListener(\"focus_";
            // line 99
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["focus"]) || array_key_exists("focus", $context) ? $context["focus"] : (function () { throw new RuntimeError('Variable "focus" does not exist.', 99, $this->source); })()), "id", [], "any", false, false, false, 99), "js", null, true);
            yield "_close\", function (event) {
                    // Prevent multiple engagements for link clicks on exit intent
                    Focus.modalsDismissed[\"";
            // line 101
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["focus"]) || array_key_exists("focus", $context) ? $context["focus"] : (function () { throw new RuntimeError('Variable "focus" does not exist.', 101, $this->source); })()), "id", [], "any", false, false, false, 101), "js", null, true);
            yield "\"] = true;

                    // Remove iframe
                    if (Focus.iframe.parentNode) {
                        Focus.iframe.parentNode.removeChild(Focus.iframe);
                    }

                    var overlays = document.getElementsByClassName(\x27mf-modal-overlay-";
            // line 108
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["focus"]) || array_key_exists("focus", $context) ? $context["focus"] : (function () { throw new RuntimeError('Variable "focus" does not exist.', 108, $this->source); })()), "id", [], "any", false, false, false, 108), "js", null, true);
            yield "\x27);
                    if (overlays.length) {
                        overlays[0].parentNode.removeChild(overlays[0]);
                    }
                });
                ";
        }
        // line 114
        yield "
                ";
        // line 115
        if (("link" == CoreExtension::getAttribute($this->env, $this->source, (isset($context["focus"]) || array_key_exists("focus", $context) ? $context["focus"] : (function () { throw new RuntimeError('Variable "focus" does not exist.', 115, $this->source); })()), "type", [], "any", false, false, false, 115))) {
            // line 116
            yield "                var links = Focus.iframeDoc.getElementsByClassName(\x27mf-link\x27);
                if (links.length) {
                    links[0].addEventListener(\x27click\x27, function (event) {
                        Focus.convertVisitor();
                    });
                }
                ";
        } elseif (("form" == CoreExtension::getAttribute($this->env, $this->source,         // line 122
(isset($context["focus"]) || array_key_exists("focus", $context) ? $context["focus"] : (function () { throw new RuntimeError('Variable "focus" does not exist.', 122, $this->source); })()), "type", [], "any", false, false, false, 122))) {
            // line 123
            yield "                var buttons = Focus.iframeDoc.getElementsByClassName(\x27mauticform-button\x27);
                if (buttons.length) {
                    buttons[0].addEventListener(\x27click\x27, function (event) {
                        Focus.convertVisitor();
                    });
                }
                ";
        }
        // line 130
        yield "            },
            setDefaultBarPosition: function (isTop) {
                if (isTop) {
                    Focus.iframe.style.marginTop = 0;
                }else {
                    Focus.iframe.style.marginBottom = 0;
                }
            },
            toggleBarCollapse: function (collapser, useCookie) {
                var svg = collapser.getElementsByTagName(\x27svg\x27);
                var g = svg[0].getElementsByTagName(\x27g\x27);
                var currentSize = svg[0].getAttribute(\x27data-transform-size\x27);
                var currentDirection = svg[0].getAttribute(\x27data-transform-direction\x27);
                var currentScale = svg[0].getAttribute(\x27data-transform-scale\x27);

                if (useCookie) {
                    if (Focus.cookies.hasItem(\x27mf-bar-collapser-";
        // line 146
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["focus"]) || array_key_exists("focus", $context) ? $context["focus"] : (function () { throw new RuntimeError('Variable "focus" does not exist.', 146, $this->source); })()), "id", [], "any", false, false, false, 146), "js", null, true);
        yield "\x27)) {
                        var newDirection = Focus.cookies.getItem(\x27mf-bar-collapser-";
        // line 147
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["focus"]) || array_key_exists("focus", $context) ? $context["focus"] : (function () { throw new RuntimeError('Variable "focus" does not exist.', 147, $this->source); })()), "id", [], "any", false, false, false, 147), "js", null, true);
        yield "\x27);
                        if (isNaN(newDirection)) {
                            var newDirection = currentDirection;
                        }
                    } else {
                        // Set cookie with current direction
                        var newDirection = currentDirection;
                    }
                } else {
                    var newDirection = (parseInt(currentDirection) * -1);
                    Focus.cookies.setItem(\x27mf-bar-collapser-";
        // line 157
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["focus"]) || array_key_exists("focus", $context) ? $context["focus"] : (function () { throw new RuntimeError('Variable "focus" does not exist.', 157, $this->source); })()), "id", [], "any", false, false, false, 157), "js", null, true);
        yield "\x27, newDirection);
                }

                setTimeout(function () {
                    g[0].setAttribute(\x27transform\x27, \x27scale(\x27 + currentScale + \x27) rotate(\x27 + newDirection + \x27 \x27 + currentSize + \x27 \x27 + currentSize + \x27)\x27);
                    svg[0].setAttribute(\x27data-transform-direction\x27, newDirection);
                }, 500);

                var isTop = Focus.hasClass(Focus.iframeFocus, \x27mf-bar-top\x27);
                if ((!isTop && newDirection == 90) || (isTop && newDirection == -90)) {
                    // Open it up
                    Focus.setDefaultBarPosition(isTop);
                    Focus.removeClass(collapser, \x27mf-bar-collapsed\x27);
                    Focus.enableIframeResizer();

                } else {
                    // Collapse it
                    var iframeHeight = Focus.iframe.style.height;

                    iframeHeight.replace(\x27px\x27, \x27\x27);
                    var newMargin = (parseInt(iframeHeight) * -1) + \x27px\x27;
                    if (isTop) {
                        Focus.iframe.style.marginTop = newMargin;
                    } else {
                        Focus.iframe.style.marginBottom = newMargin;
                    }

                    Focus.addClass(collapser, \x27mf-bar-collapsed\x27);
                    Focus.disableIFrameResizer();
                }
            },

            // Register scroll events, etc
            registerFocusEvent: function () {

                window.addEventListener(\x27resize\x27, function () {
                    Focus.disableIFrameResizer();
                    Focus.enableIframeResizer();
                });

                if (Focus.debug)
                    console.log(\x27registerFocusEvent()\x27);

                ";
        // line 200
        if ((($tmp = (isset($context["useScrollEvent"]) || array_key_exists("useScrollEvent", $context) ? $context["useScrollEvent"] : (function () { throw new RuntimeError('Variable "useScrollEvent" does not exist.', 200, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 201
            yield "                if (Focus.debug)
                    console.log(\x27scroll event registered\x27);

                ";
            // line 204
            if ((($tmp = (isset($context["useTimeout"]) || array_key_exists("useTimeout", $context) ? $context["useTimeout"] : (function () { throw new RuntimeError('Variable "useTimeout" does not exist.', 204, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                // line 205
                yield "                if (Focus.debug)
                    console.log(\x27timeout event registered\x27);

                setTimeout(function () {
                    window.addEventListener(\x27scroll\x27, Focus.engageVisitorAtScrollPosition);
                }, ";
                // line 210
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["timeout"]) || array_key_exists("timeout", $context) ? $context["timeout"] : (function () { throw new RuntimeError('Variable "timeout" does not exist.', 210, $this->source); })()), "js", null, true);
                yield ");

                ";
            } else {
                // line 213
                yield "
                window.addEventListener(\x27scroll\x27, Focus.engageVisitorAtScrollPosition);

                ";
            }
            // line 217
            yield "
                ";
        } elseif ((($tmp =         // line 218
(isset($context["useUnloadEvent"]) || array_key_exists("useUnloadEvent", $context) ? $context["useUnloadEvent"] : (function () { throw new RuntimeError('Variable "useUnloadEvent" does not exist.', 218, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 219
            yield "                if (Focus.debug)
                    console.log(\x27show when visitor leaves\x27);

                ";
            // line 222
            if ((($tmp = (isset($context["useTimeout"]) || array_key_exists("useTimeout", $context) ? $context["useTimeout"] : (function () { throw new RuntimeError('Variable "useTimeout" does not exist.', 222, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                // line 223
                yield "                if (Focus.debug)
                    console.log(\x27timeout event registered\x27);

                setTimeout(function () {
                    document.documentElement.addEventListener(\x27mouseleave\x27, Focus.engageVisitor);
                }, ";
                // line 228
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["timeout"]) || array_key_exists("timeout", $context) ? $context["timeout"] : (function () { throw new RuntimeError('Variable "timeout" does not exist.', 228, $this->source); })()), "js", null, true);
                yield ");

                ";
            } else {
                // line 231
                yield "
                document.documentElement.addEventListener(\x27mouseleave\x27, Focus.engageVisitor);

                ";
            }
            // line 235
            yield "
                // Add a listener to every link
                ";
            // line 237
            if ((($tmp = (isset($context["linkActivation"]) || array_key_exists("linkActivation", $context) ? $context["linkActivation"] : (function () { throw new RuntimeError('Variable "linkActivation" does not exist.', 237, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                // line 238
                yield "
                var elements = document.getElementsByTagName(\x27a\x27);

                for (var i = 0, len = elements.length; i < len; i++) {
                    var href = elements[i].getAttribute(\x27href\x27);
                    if (href && href.indexOf(\x27#\x27) != 0 && href.indexOf(\x27javascript:\x27) != 0) {
                        elements[i].onclick = function (event) {
                            if (typeof Focus.modalsDismissed[\"";
                // line 245
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["focus"]) || array_key_exists("focus", $context) ? $context["focus"] : (function () { throw new RuntimeError('Variable "focus" does not exist.', 245, $this->source); })()), "id", [], "any", false, false, false, 245), "js", null, true);
                yield "\"] == \x27undefined\x27) {
                                if (Focus.engageVisitor()) {
                                    event.preventDefault();
                                }
                            }
                        }
                    }
                }
                ";
            }
            // line 254
            yield "
                ";
        } else {
            // line 256
            yield "                if (Focus.debug)
                    console.log(\x27show immediately\x27);

                ";
            // line 259
            if ((($tmp = (isset($context["useTimeout"]) || array_key_exists("useTimeout", $context) ? $context["useTimeout"] : (function () { throw new RuntimeError('Variable "useTimeout" does not exist.', 259, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                // line 260
                yield "                if (Focus.debug)
                    console.log(\x27timeout event registered\x27);

                setTimeout(function () {
                    // Give a slight delay to allow browser to process style injection into header
                    Focus.engageVisitor();
                }, ";
                // line 266
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["timeout"]) || array_key_exists("timeout", $context) ? $context["timeout"] : (function () { throw new RuntimeError('Variable "timeout" does not exist.', 266, $this->source); })()), "js", null, true);
                yield ");

                ";
            } else {
                // line 269
                yield "
                // Give a slight delay to allow browser to process style injection into header
                Focus.engageVisitor();

                ";
            }
            // line 274
            yield "
                ";
        }
        // line 276
        yield "            },

            // Insert global style into page head
            insertStyleIntoHead: function () {
                if (!window.MauticFocusParentHeadStyleInserted) {
                    if (Focus.debug)
                        console.log(\x27insertStyleIntoHead()\x27);

                    var css = \"";
        // line 284
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["parentCssContent"]) || array_key_exists("parentCssContent", $context) ? $context["parentCssContent"] : (function () { throw new RuntimeError('Variable "parentCssContent" does not exist.', 284, $this->source); })()), "js");
        yield "\",
                        head = document.head || document.getElementsByTagName(\x27head\x27)[0],
                        style = document.createElement(\x27style\x27);

                    head.appendChild(style);
                    style.type = \x27text/css\x27;
                    if (style.styleSheet) {
                        style.styleSheet.cssText = css;
                    } else {
                        style.appendChild(document.createTextNode(css));
                    }
                } else if (Focus.debug) {
                    console.log(\x27Shared style already inserted into head\x27);
                }
            },

            // Inserts styling into the iframe\x27s head
            insertFocusStyleIntoIframeHead: function () {
                // Insert style into iframe header
                var frameDoc = Focus.iframe.contentDocument;
                var frameHead = frameDoc.getElementsByTagName(\x27head\x27).item(0);

                var css = \"";
        // line 306
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["cssContent"]) || array_key_exists("cssContent", $context) ? $context["cssContent"] : (function () { throw new RuntimeError('Variable "cssContent" does not exist.', 306, $this->source); })()), "js");
        yield "\";
                var style = frameDoc.createElement(\x27style\x27);

                style.type = \x27text/css\x27;
                if (style.styleSheet) {
                    style.styleSheet.cssText = css;
                } else {
                    style.appendChild(frameDoc.createTextNode(css));
                }
                frameHead.appendChild(style);

                var metaTag = frameDoc.createElement(\x27meta\x27);
                metaTag.name = \"viewport\"
                metaTag.content = \"width=device-width,initial-scale=1,minimum-scale=1.0 maximum-scale=1.0\"
                frameHead.appendChild(metaTag);
            },

            // Generates the focus HTML
            engageVisitor: function () {
                var now = Math.floor(Date.now() / 1000);

                if (Focus.cookies.hasItem(\x27mautic_focus_";
        // line 327
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["focus"]) || array_key_exists("focus", $context) ? $context["focus"] : (function () { throw new RuntimeError('Variable "focus" does not exist.', 327, $this->source); })()), "id", [], "any", false, false, false, 327), "js", null, true);
        yield "\x27)) {
                    if (Focus.debug)
                        console.log(\x27Cookie exists thus checking frequency\x27);

                    var lastEngaged = parseInt(Focus.cookies.getItem(\x27mautic_focus_";
        // line 331
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["focus"]) || array_key_exists("focus", $context) ? $context["focus"] : (function () { throw new RuntimeError('Variable "focus" does not exist.', 331, $this->source); })()), "id", [], "any", false, false, false, 331), "js", null, true);
        yield "\x27)),
                        frequency = \x27";
        // line 332
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["props"]) || array_key_exists("props", $context) ? $context["props"] : (function () { throw new RuntimeError('Variable "props" does not exist.', 332, $this->source); })()), "frequency", [], "any", false, false, false, 332), "js", null, true);
        yield "\x27,
                        engage;

                    if (Focus.ignoreConverted && lastEngaged == -1) {
                        if (Focus.debug)
                            console.log(\x27Visitor converted; abort\x27);

                        return false;
                    }

                    switch (frequency) {
                        case \x27once\x27:
                            engage = false;
                            if (Focus.debug)
                                console.log(\x27Engage once, abort\x27);

                            break;
                        case \x27everypage\x27:
                            engage = true;
                            if (Focus.debug)
                                console.log(\x27Engage on every page, continue\x27);

                            break;
                        case \x27q2min\x27:
                            engage = (now - lastEngaged) >= 120;
                            if (Focus.debug) {
                                var debugMsg = \x27Engage q2 minute, \x27;
                                if (engage) {
                                    debugMsg += \x27continue\x27;
                                } else {
                                    debugMsg += \x27engage in \x27 + (120 - (now - lastEngaged)) + \x27 seconds\x27;
                                }
                                console.log(debugMsg);
                            }

                            break;
                        case \x27q15min\x27:
                            engage = (now - lastEngaged) >= 900;
                            if (Focus.debug) {
                                var debugMsg = \x27Engage q15 minute, \x27;
                                if (engage) {
                                    debugMsg += \x27continue\x27;
                                } else {
                                    debugMsg += \x27engage in \x27 + (120 - (now - lastEngaged)) + \x27 seconds\x27;
                                }
                                console.log(debugMsg);
                            }

                            break;
                        case \x27hourly\x27:
                            engage = (now - lastEngaged) >= 3600;
                            if (Focus.debug) {
                                var debugMsg = \x27Engage hourly, \x27;
                                if (engage) {
                                    debugMsg += \x27continue\x27;
                                } else {
                                    debugMsg += \x27engage in \x27 + (120 - (now - lastEngaged)) + \x27 seconds\x27;
                                }
                                console.log(debugMsg);
                            }

                            break;
                        case \x27daily\x27:
                            engage = (now - lastEngaged) >= 86400;
                            if (Focus.debug) {
                                var debugMsg = \x27Engage daily, \x27;
                                if (engage) {
                                    debugMsg += \x27continue\x27;
                                } else {
                                    debugMsg += \x27engage in \x27 + (120 - (now - lastEngaged)) + \x27 seconds\x27;
                                }
                                console.log(debugMsg);
                            }

                            break;
                    }

                    if (!engage) {

                        return false;
                    }
                }

                if (Focus.ignoreClosed && Focus.getCloseCount() > 0) {
                    if (Focus.debug)
                        console.log(\x27Visitor has closed the focus; abort\x27);

                    return false;
                }

                if (Focus.debug)
                    console.log(\x27engageVisitor()\x27);

                // Inject iframe
                Focus.createIframe();

                // Inject content into iframe
                Focus.iframeDoc.open();
                Focus.iframeDoc.write(\"{focus_content}\");
                Focus.iframeDoc.close();

                var animate = ";
        // line 433
        if ((($tmp = (isset($context["animate"]) || array_key_exists("animate", $context) ? $context["animate"] : (function () { throw new RuntimeError('Variable "animate" does not exist.', 433, $this->source); })())) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            yield "true";
        } else {
            yield "false";
        }
        yield ";

                Focus.iframe.onload = function() {
                    if (Focus.debug)
                        console.log(\x27iframe loaded for \x27+Focus.iframe.getAttribute(\x27src\x27));

                    // Resize iframe
                    if (Focus.enableIframeResizer()) {
                        // Give iframe chance to resize
                        setTimeout(function () {
                            if (animate) {
                                Focus.addClass(Focus.iframe, \"mf-animate\");
                            }
                            Focus.addClass(Focus.iframe, \"mf-loaded\");
                        }, 35);
                    } else {
                        if (animate) {
                            Focus.addClass(Focus.iframe, \"mf-animate\");
                        }
                        Focus.addClass(Focus.iframe, \"mf-loaded\");
                    }
                }

                // Set body margin to 0
                Focus.iframeDoc.getElementsByTagName(\x27body\x27)[0].style.margin = 0;
                Focus.iframeDoc.getElementsByTagName(\x27body\x27)[0].style.overflowX = \x27hidden\x27;

                // Find elements that should be moved to parent
                var move = Focus.iframeDoc.getElementsByClassName(\x27mf-move-to-parent\x27);
                for (var i = 0; i < move.length; i++) {
                    var bodyFirstChild = document.body.firstChild;
                    Focus.addClass(move[i], \x27mf-moved-";
        // line 464
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["focus"]) || array_key_exists("focus", $context) ? $context["focus"] : (function () { throw new RuntimeError('Variable "focus" does not exist.', 464, $this->source); })()), "id", [], "any", false, false, false, 464), "js", null, true);
        yield "\x27);
                    bodyFirstChild.parentNode.insertBefore(move[i], Focus.iframe);
                }

                // Find elements that should be copied to parent
                var copy = Focus.iframeDoc.getElementsByClassName(\x27mf-copy-to-parent\x27);
                for (var i = 0; i < copy.length; i++) {
                    var bodyFirstChild = document.body.firstChild;
                    var clone = copy[i].cloneNode(true);
                    Focus.addClass(clone, \x27mf-moved-";
        // line 473
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["focus"]) || array_key_exists("focus", $context) ? $context["focus"] : (function () { throw new RuntimeError('Variable "focus" does not exist.', 473, $this->source); })()), "id", [], "any", false, false, false, 473), "js", null, true);
        yield "\x27);
                    bodyFirstChild.parentNode.insertBefore(clone, Focus.iframe);
                }

                // Get the main focus element
                var focus = Focus.iframeDoc.getElementsByClassName(\x27mautic-focus\x27);
                Focus.iframeFocus = focus[0];

                // Insert style into iframe head
                Focus.insertFocusStyleIntoIframeHead();

                // Register events
                Focus.registerClickEvents();

                ";
        // line 487
        if (("leave" == CoreExtension::getAttribute($this->env, $this->source, (isset($context["props"]) || array_key_exists("props", $context) ? $context["props"] : (function () { throw new RuntimeError('Variable "props" does not exist.', 487, $this->source); })()), "when", [], "any", false, false, false, 487))) {
            // line 488
            yield "                // Ensure user can leave
                document.documentElement.removeEventListener(\x27mouseleave\x27, Focus.engageVisitor);
                ";
        }
        // line 491
        yield "
                // Add cookie of last engagement
                if (Focus.debug)
                    console.log(\x27mautic_focus_";
        // line 494
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["focus"]) || array_key_exists("focus", $context) ? $context["focus"] : (function () { throw new RuntimeError('Variable "focus" does not exist.', 494, $this->source); })()), "id", [], "any", false, false, false, 494), "js", null, true);
        yield " cookie set for \x27 + now);

                Focus.cookies.removeItem(\x27mautic_focus_";
        // line 496
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["focus"]) || array_key_exists("focus", $context) ? $context["focus"] : (function () { throw new RuntimeError('Variable "focus" does not exist.', 496, $this->source); })()), "id", [], "any", false, false, false, 496), "js", null, true);
        yield "\x27);
                Focus.cookies.setItem(\x27mautic_focus_";
        // line 497
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["focus"]) || array_key_exists("focus", $context) ? $context["focus"] : (function () { throw new RuntimeError('Variable "focus" does not exist.', 497, $this->source); })()), "id", [], "any", false, false, false, 497), "js", null, true);
        yield "\x27, now, Infinity, \x27/\x27);

                ";
        // line 499
        if (("bar" == (isset($context["style"]) || array_key_exists("style", $context) ? $context["style"] : (function () { throw new RuntimeError('Variable "style" does not exist.', 499, $this->source); })()))) {
            // line 500
            yield "                var collapser = document.getElementsByClassName(\x27mf-bar-collapser-";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["focus"]) || array_key_exists("focus", $context) ? $context["focus"] : (function () { throw new RuntimeError('Variable "focus" does not exist.', 500, $this->source); })()), "id", [], "any", false, false, false, 500), "js", null, true);
            yield "\x27);

                if (animate) {
                    // Give iframe chance to resize
                    setTimeout(function () {
                        Focus.toggleBarCollapse(collapser[0], true);
                    }, 35);
                } else {
                    Focus.toggleBarCollapse(collapser[0], true);
                }
                ";
        }
        // line 511
        yield "
                return true;
            },

            // Enable iframe resizer
            enableIframeResizer: function () {
                if (typeof Focus.iframeResizerEnabled !== \x27undefined\x27) {
                    return true;
                }
                if (typeof Focus.iframe === \x27undefined\x27) {
                    return false;
                }

                ";
        // line 524
        if (CoreExtension::inFilter((isset($context["style"]) || array_key_exists("style", $context) ? $context["style"] : (function () { throw new RuntimeError('Variable "style" does not exist.', 524, $this->source); })()), ["modal", "notification", "bar"])) {
            // line 525
            yield "                Focus.iframeHeight = 0;
                Focus.iframeWidth = 0;
                Focus.iframeResizeInterval = setInterval(function () {
                    if (Focus.iframeHeight !== Focus.iframe.style.height) {
                        var useHeight = ((window.innerHeight < Focus.iframeFocus.offsetHeight) ?
                            window.innerHeight : Focus.iframeFocus.offsetHeight);

                        useHeight += 10;
                        useHeight = useHeight + \x27px\x27;

                        if (Focus.debug) {
                            console.log(\x27window inner height = \x27 + window.innerHeight);
                            console.log(\x27iframe offset height = \x27 + Focus.iframeFocus.offsetHeight);
                            console.log(\x27iframe height set to \x27 + useHeight)
                        }

                        Focus.iframe.style.height = useHeight;
                        Focus.iframeHeight = useHeight;
                    }

                    ";
            // line 545
            if (CoreExtension::inFilter((isset($context["style"]) || array_key_exists("style", $context) ? $context["style"] : (function () { throw new RuntimeError('Variable "style" does not exist.', 545, $this->source); })()), ["modal", "notification"])) {
                // line 546
                yield "                    if (Focus.iframeWidth !== Focus.iframe.style.width) {
                        if (Focus.debug) {
                            console.log(\x27window inner width = \x27 + window.innerWidth);
                            console.log(\x27iframe offset width = \x27 +  Focus.iframeFocus.offsetWidth);
                        }

                        if (window.innerWidth <  Focus.iframeFocus.offsetWidth) {
                            // Responsive iframe
                            Focus.addClass(Focus.iframeFocus, \x27mf-responsive\x27);
                            Focus.addClass(Focus.iframe, \x27mf-responsive\x27);
                            Focus.iframe.style.width = window.innerWidth + \x27px\x27;
                            Focus.iframe.width = window.innerWidth;
                            if (Focus.debug)
                                console.log(\x27iframe set to responsive width: \x27);

                        } else {
                            Focus.iframe.style.width =  Focus.iframeFocus.offsetWidth + \x27px\x27;
                            Focus.iframe.width =  Focus.iframeFocus.offsetWidth + \x27px\x27;
                            Focus.removeClass(Focus.iframeFocus, \x27mf-responsive\x27);
                            Focus.removeClass(Focus.iframe, \x27mf-responsive\x27);

                            if (Focus.debug)
                                console.log(\x27iframe not a responsive width\x27);
                        }

                        Focus.iframeWidth = Focus.iframe.style.width;
                    }
                    ";
            }
            // line 574
            yield "                }, 35);

                Focus.iframeResizerEnabled = true;

                return true;
                ";
        } else {
            // line 580
            yield "
                return false;
                ";
        }
        // line 583
        yield "            },

            // Disable iframe resizer
            disableIFrameResizer: function () {
                if (typeof Focus.iframeResizerEnabled !== \x27undefined\x27) {
                    delete(Focus.iframeResizerEnabled);
                }

                ";
        // line 591
        if (CoreExtension::inFilter((isset($context["style"]) || array_key_exists("style", $context) ? $context["style"] : (function () { throw new RuntimeError('Variable "style" does not exist.', 591, $this->source); })()), ["modal", "notification", "bar"])) {
            // line 592
            yield "                clearInterval(Focus.iframeResizeInterval);
                ";
        }
        // line 594
        yield "            },

            // Create iframe to load into body
            createIframe: function () {
                if (Focus.debug)
                    console.log(\x27createIframe()\x27);

                Focus.iframe = document.createElement(\x27iframe\x27);
                Focus.iframe.style.border = 0;
                Focus.iframe.style.width = \"100%\";
                Focus.iframe.style.height = \"100%\";
                Focus.iframe.src = \"about:blank\";
                Focus.iframe.scrolling = \"auto\";
                Focus.iframe.className = \"";
        // line 607
        yield (isset($context["iframeClass"]) || array_key_exists("iframeClass", $context) ? $context["iframeClass"] : (function () { throw new RuntimeError('Variable "iframeClass" does not exist.', 607, $this->source); })());
        yield "\";

                var bodyFirstChild = document.body.firstChild;
                bodyFirstChild.parentNode.insertBefore(Focus.iframe, bodyFirstChild);

                Focus.iframeDoc = Focus.iframe.contentWindow.document;
            },

            // Execute event at current position
            engageVisitorAtScrollPosition: function (event) {
                var visualHeight = \"innerHeight\" in window
                    ? window.innerHeight
                    : document.documentElement.offsetHeight;

                var scrollPos = window.pageYOffset,
                    atPos = 0;

                ";
        // line 624
        if (("scroll_slight" === CoreExtension::getAttribute($this->env, $this->source, (isset($context["props"]) || array_key_exists("props", $context) ? $context["props"] : (function () { throw new RuntimeError('Variable "props" does not exist.', 624, $this->source); })()), "when", [], "any", false, false, false, 624))) {
            // line 625
            yield "                atPos = 10;
                ";
        } elseif (("scroll_middle" === CoreExtension::getAttribute($this->env, $this->source,         // line 626
(isset($context["props"]) || array_key_exists("props", $context) ? $context["props"] : (function () { throw new RuntimeError('Variable "props" does not exist.', 626, $this->source); })()), "when", [], "any", false, false, false, 626))) {
            // line 627
            yield "                scrollPos += (visualHeight / 2);
                atPos = (document.body.scrollHeight / 2);
                ";
        } elseif (("scroll_bottom" === CoreExtension::getAttribute($this->env, $this->source,         // line 629
(isset($context["props"]) || array_key_exists("props", $context) ? $context["props"] : (function () { throw new RuntimeError('Variable "props" does not exist.', 629, $this->source); })()), "when", [], "any", false, false, false, 629))) {
            // line 630
            yield "                scrollPos += visualHeight;
                atPos = document.body.scrollHeight;
                ";
        }
        // line 633
        yield "
                if (Focus.debug)
                    console.log(\x27scrolling: \x27 + scrollPos + \x27 >= \x27 + atPos);

                if (scrollPos >= atPos) {
                    window.removeEventListener(\x27scroll\x27, Focus.engageVisitorAtScrollPosition);
                    Focus.engageVisitor();
                }
            },

            // Create cookie noting visitor has been converted if applicable
            convertVisitor: function () {
                if (Focus.ignoreConverted) {
                    if (Focus.debug)
                        console.log(\x27Visitor converted\x27);

                    Focus.cookies.setItem(\x27mautic_focus_";
        // line 649
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["focus"]) || array_key_exists("focus", $context) ? $context["focus"] : (function () { throw new RuntimeError('Variable "focus" does not exist.', 649, $this->source); })()), "id", [], "any", false, false, false, 649), "js", null, true);
        yield "\x27, -1, Infinity, \x27/\x27);
                } else if (Focus.debug) {
                    console.log(\x27Visitor converted but ignoreConverted not enabled\x27);
                }
            },

            // Element has class
            hasClass: function (element, hasClass) {
                return ( (\" \" + element.className + \" \").replace(/[\\n\\t]/g, \" \").indexOf(\" \" + hasClass + \" \") > -1 );
            },

            // Add class to element
            addClass: function (element, addClass) {
                if (!Focus.hasClass(element, addClass)) {
                    element.className += \" \" + addClass;
                }
            },

            // Remove class from element
            removeClass: function (element, removeClass) {
                element.className = element.className.replace(new RegExp(\x27\\\\b\x27 + removeClass + \x27\\\\b\x27), \x27\x27);
            },

            getCloseCount() {
                if (Focus.cookies.hasItem(\x27mautic_focus_";
        // line 673
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["focus"]) || array_key_exists("focus", $context) ? $context["focus"] : (function () { throw new RuntimeError('Variable "focus" does not exist.', 673, $this->source); })()), "id", [], "any", false, false, false, 673), "js", null, true);
        yield "_closed\x27)) {
                    return parseInt(Focus.cookies.getItem(\x27mautic_focus_";
        // line 674
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["focus"]) || array_key_exists("focus", $context) ? $context["focus"] : (function () { throw new RuntimeError('Variable "focus" does not exist.', 674, $this->source); })()), "id", [], "any", false, false, false, 674), "js", null, true);
        yield "_closed\x27))
                } else {
                    return 0;
                }
            },

            incrementCloseCount() {
                var closeCount = Focus.getCloseCount();
                Focus.cookies.setItem(\x27mautic_focus_";
        // line 682
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["focus"]) || array_key_exists("focus", $context) ? $context["focus"] : (function () { throw new RuntimeError('Variable "focus" does not exist.', 682, $this->source); })()), "id", [], "any", false, false, false, 682), "js", null, true);
        yield "_closed\x27, ++closeCount);
            },

            // Cookie handling
            cookies: {
                /**
                 * :: cookies.js ::
                 * https://developer.mozilla.org/en-US/docs/Web/API/document.cookie
                 * http://www.gnu.org/licenses/gpl-3.0-standalone.html
                 */
                getItem: function (sKey) {
                    if (!sKey) {
                        return null;
                    }
                    return decodeURIComponent(document.cookie.replace(new RegExp(\"(?:(?:^|.*;)\\\\s*\" + encodeURIComponent(sKey).replace(/[\\-\\.\\+\\*]/g, \"\\\\\$&\") + \"\\\\s*\\\\=\\\\s*([^;]*).*\$)|^.*\$\"), \"\$1\")) || null;
                },
                setItem: function (sKey, sValue, vEnd, sPath, sDomain) {
                    if (!sKey || /^(?:expires|max\\-age|path|domain|secure)\$/i.test(sKey)) {
                        return false;
                    }

                    this.removeItem(sKey);

                    var sExpires = \"\";
                    if (vEnd) {
                        switch (vEnd.constructor) {
                            case Number:
                                sExpires = vEnd === Infinity ? \"; expires=Fri, 31 Dec 9999 23:59:59 GMT\" : \"; max-age=\" + vEnd;
                                break;
                            case String:
                                sExpires = \"; expires=\" + vEnd;
                                break;
                            case Date:
                                sExpires = \"; expires=\" + vEnd.toUTCString();
                                break;
                        }
                    }
                    document.cookie = encodeURIComponent(sKey) + \"=\" + encodeURIComponent(sValue) + sExpires + (sDomain ? \"; domain=\" + sDomain : \"\") + (sPath ? \"; path=\" + sPath : \"\") + \"; secure\";
                    return true;
                },
                removeItem: function (sKey, sPath, sDomain) {
                    if (!this.hasItem(sKey)) {
                        return false;
                    }
                    document.cookie = encodeURIComponent(sKey) + \"=; expires=Thu, 01 Jan 1970 00:00:00 GMT\" + (sDomain ? \"; domain=\" + sDomain : \"\") + (sPath ? \"; path=\" + sPath : \"\");
                    return true;
                },
                hasItem: function (sKey) {
                    if (!sKey) {
                        return false;
                    }
                    return (new RegExp(\"(?:^|;\\\\s*)\" + encodeURIComponent(sKey).replace(/[\\-\\.\\+\\*]/g, \"\\\\\$&\") + \"\\\\s*\\\\=\")).test(document.cookie);
                },
                keys: function () {
                    var aKeys = document.cookie.replace(/((?:^|\\s*;)[^\\=]+)(?=;|\$)|^\\s*|\\s*(?:\\=[^;]*)?(?:\\1|\$)/g, \"\").split(/\\s*(?:\\=[^;]*)?;\\s*/);
                    for (var nLen = aKeys.length, nIdx = 0; nIdx < nLen; nIdx++) {
                        aKeys[nIdx] = decodeURIComponent(aKeys[nIdx]);
                    }
                    return aKeys;
                }
            }
        };

        return Focus;
    }

    // Initialize
    MauticFocus";
        // line 749
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["focus"]) || array_key_exists("focus", $context) ? $context["focus"] : (function () { throw new RuntimeError('Variable "focus" does not exist.', 749, $this->source); })()), "id", [], "any", false, false, false, 749), "js", null, true);
        yield "().initialize();
})(window);
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@MauticFocus/Builder/generate.js.twig";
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
        return array (  1012 => 749,  942 => 682,  931 => 674,  927 => 673,  900 => 649,  882 => 633,  877 => 630,  875 => 629,  871 => 627,  869 => 626,  866 => 625,  864 => 624,  844 => 607,  829 => 594,  825 => 592,  823 => 591,  813 => 583,  808 => 580,  800 => 574,  770 => 546,  768 => 545,  746 => 525,  744 => 524,  729 => 511,  714 => 500,  712 => 499,  707 => 497,  703 => 496,  698 => 494,  693 => 491,  688 => 488,  686 => 487,  669 => 473,  657 => 464,  619 => 433,  515 => 332,  511 => 331,  504 => 327,  480 => 306,  455 => 284,  445 => 276,  441 => 274,  434 => 269,  428 => 266,  420 => 260,  418 => 259,  413 => 256,  409 => 254,  397 => 245,  388 => 238,  386 => 237,  382 => 235,  376 => 231,  370 => 228,  363 => 223,  361 => 222,  356 => 219,  354 => 218,  351 => 217,  345 => 213,  339 => 210,  332 => 205,  330 => 204,  325 => 201,  323 => 200,  277 => 157,  264 => 147,  260 => 146,  242 => 130,  233 => 123,  231 => 122,  223 => 116,  221 => 115,  218 => 114,  209 => 108,  199 => 101,  194 => 99,  188 => 96,  182 => 93,  171 => 85,  165 => 83,  154 => 75,  149 => 72,  147 => 71,  139 => 66,  121 => 55,  113 => 54,  108 => 52,  103 => 50,  96 => 45,  93 => 43,  90 => 41,  88 => 40,  85 => 38,  83 => 37,  81 => 36,  79 => 35,  77 => 32,  76 => 31,  74 => 28,  73 => 27,  72 => 26,  69 => 23,  67 => 22,  64 => 19,  62 => 18,  60 => 17,  58 => 16,  56 => 14,  54 => 13,  52 => 12,  50 => 11,  48 => 10,  46 => 9,  44 => 8,  42 => 7,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "@MauticFocus/Builder/generate.js.twig", "/var/www/html/mautic/plugins/MauticFocusBundle/Resources/views/Builder/generate.js.twig");
    }
}
