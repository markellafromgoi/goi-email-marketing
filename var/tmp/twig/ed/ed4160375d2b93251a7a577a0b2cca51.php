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

/* @themes/capture/html/page.html.twig */
class __TwigTemplate_8b4eb6e61234a414f06357494ad6ec05 extends Template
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

        $this->blocks = [
            'content' => [$this, 'block_content'],
        ];
    }

    protected function doGetParent(array $context): bool|string|Template|TemplateWrapper
    {
        // line 1
        return $this->load((("@themes/" . (isset($context["template"]) || array_key_exists("template", $context) ? $context["template"] : (function () { throw new RuntimeError('Variable "template" does not exist.', 1, $this->source); })())) . "/html/base.html.twig"), 1);
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        yield from $this->getParent($context)->unwrap()->yield($context, array_merge($this->blocks, $blocks));
    }

    // line 3
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_content(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 4
        yield "<div class=\"wrapper\">
    <div class=\"wrapper--row wrapper--header\">
        <img class=\"logo--medium\" src=\"";
        // line 6
        yield $this->extensions['Mautic\CoreBundle\Twig\Extension\AssetExtension']->getOverridableUrl("images/placeholder-logo.png");
        yield "\">
        <div><a href=\"#\" target=\"_blank\" class=\"button\">Call us now</a>
        </div>
    </div>
    <div class=\"wrapper--content\">
        <div class=\"wrapper--content-header\">
            <div class=\"content-header--main\">
                <div class=\"prefix\">
                    <p>Local business</p>
                </div>
                <div class=\"h3\">
                    <p>HVAC service</p>
                </div>
                <div class=\"subtitle subtitle--header\">
                    <p>Expert HVAC repair at your door today.</p>
                    <p>Simple, fast, done right.</p>
                </div>
            </div>
        </div>
        <div class=\"wrapper--content-body\">
            <div style=\"padding: 10px;\">
                <p>{form=1}</p>
            </div>
            <div class=\"wrapper--row security-info\">
                <img class=\"icon--small\" src=\"";
        // line 30
        yield $this->extensions['Mautic\CoreBundle\Twig\Extension\AssetExtension']->getAssetUrl((("themes/" . (isset($context["template"]) || array_key_exists("template", $context) ? $context["template"] : (function () { throw new RuntimeError('Variable "template" does not exist.', 30, $this->source); })())) . "/assets/lock-fill.png"), null, null, true);
        yield "\">
                <div class=\"text--secondary\">
                    <p></p><p>100% secure. We never share your information.</p><p></p>
                </div>
            </div>
            <div class=\"wrapper--row stars\">
                <div>
                    <img alt=\"star-s-fill.png\" src=\"";
        // line 37
        yield $this->extensions['Mautic\CoreBundle\Twig\Extension\AssetExtension']->getAssetUrl((("themes/" . (isset($context["template"]) || array_key_exists("template", $context) ? $context["template"] : (function () { throw new RuntimeError('Variable "template" does not exist.', 37, $this->source); })())) . "/assets/star-s-fill.png"), null, null, true);
        yield "\" id=\"ions8\">
                    <img alt=\"star-s-fill.png\" src=\"";
        // line 38
        yield $this->extensions['Mautic\CoreBundle\Twig\Extension\AssetExtension']->getAssetUrl((("themes/" . (isset($context["template"]) || array_key_exists("template", $context) ? $context["template"] : (function () { throw new RuntimeError('Variable "template" does not exist.', 38, $this->source); })())) . "/assets/star-s-fill.png"), null, null, true);
        yield "\" id=\"ib1us\">
                    <img alt=\"star-s-fill.png\" src=\"";
        // line 39
        yield $this->extensions['Mautic\CoreBundle\Twig\Extension\AssetExtension']->getAssetUrl((("themes/" . (isset($context["template"]) || array_key_exists("template", $context) ? $context["template"] : (function () { throw new RuntimeError('Variable "template" does not exist.', 39, $this->source); })())) . "/assets/star-s-fill.png"), null, null, true);
        yield "\" id=\"ilkl4\">
                    <img alt=\"star-s-fill.png\" src=\"";
        // line 40
        yield $this->extensions['Mautic\CoreBundle\Twig\Extension\AssetExtension']->getAssetUrl((("themes/" . (isset($context["template"]) || array_key_exists("template", $context) ? $context["template"] : (function () { throw new RuntimeError('Variable "template" does not exist.', 40, $this->source); })())) . "/assets/star-s-fill.png"), null, null, true);
        yield "\" id=\"i3ouj\">
                    <img alt=\"star-s-fill.png\" src=\"";
        // line 41
        yield $this->extensions['Mautic\CoreBundle\Twig\Extension\AssetExtension']->getAssetUrl((("themes/" . (isset($context["template"]) || array_key_exists("template", $context) ? $context["template"] : (function () { throw new RuntimeError('Variable "template" does not exist.', 41, $this->source); })())) . "/assets/star-s-fill.png"), null, null, true);
        yield "\" id=\"ivxvj\">
                </div>
                <div>
                    <p>4.9/5 stars by 200+ customers</p>
                </div>
            </div>
            <iframe frameborder=\"0\" src=\"https://maps.google.com/maps?&amp;q=Moutstraat 60 9000 Ghent&amp;z=15&amp;t=q&amp;output=embed\" class=\"gmap\"></iframe>
            <div class=\"subtitle subtitle--footer\">
                <p>Moutstraat 60, 9000 Ghent | Belgium</p>
                <p>+12 3 456 78 90</p>
                <p>example.com</p>
            </div>
        </div>
    </div>

    <div class=\"wrapper--content\">
        <div class=\"wrapper--content-header wrapper--content-header--secondary\">
            <div>
                <p>Customer reviews</p>
            </div>
            <img src=\"";
        // line 61
        yield $this->extensions['Mautic\CoreBundle\Twig\Extension\AssetExtension']->getAssetUrl((("themes/" . (isset($context["template"]) || array_key_exists("template", $context) ? $context["template"] : (function () { throw new RuntimeError('Variable "template" does not exist.', 61, $this->source); })())) . "/assets/chat-quote-line.png"), null, null, true);
        yield "\">
        </div>
        <div class=\"wrapper--content-body\">
            <div class=\"wrapper--row customer-review\">
                <img class=\"customer-review--picture\" src=\"";
        // line 65
        yield $this->extensions['Mautic\CoreBundle\Twig\Extension\AssetExtension']->getAssetUrl((("themes/" . (isset($context["template"]) || array_key_exists("template", $context) ? $context["template"] : (function () { throw new RuntimeError('Variable "template" does not exist.', 65, $this->source); })())) . "/assets/user-smile-fill_2.png"), null, null, true);
        yield "\">
                <div>
                    <img src=\"";
        // line 67
        yield $this->extensions['Mautic\CoreBundle\Twig\Extension\AssetExtension']->getAssetUrl((("themes/" . (isset($context["template"]) || array_key_exists("template", $context) ? $context["template"] : (function () { throw new RuntimeError('Variable "template" does not exist.', 67, $this->source); })())) . "/assets/double-quotes-l.png"), null, null, true);
        yield "\">
                    <div class=\"customer-review--name\">
                        <p>Jhonny Mayo</p>
                    </div>
                    <div class=\"customer-review--text text--secondary\">
                        <p>Excellent service at a reasonable rate. They were on time and the job done was immaculate. I\x27ll definitely be using them again in the future</p>
                    </div>
                </div>
            </div>
            <div class=\"wrapper--row customer-review\">
                <img class=\"customer-review--picture\" src=\"";
        // line 77
        yield $this->extensions['Mautic\CoreBundle\Twig\Extension\AssetExtension']->getAssetUrl((("themes/" . (isset($context["template"]) || array_key_exists("template", $context) ? $context["template"] : (function () { throw new RuntimeError('Variable "template" does not exist.', 77, $this->source); })())) . "/assets/user-smile-fill_2.png"), null, null, true);
        yield "\">
                <div>
                    <img src=\"";
        // line 79
        yield $this->extensions['Mautic\CoreBundle\Twig\Extension\AssetExtension']->getAssetUrl((("themes/" . (isset($context["template"]) || array_key_exists("template", $context) ? $context["template"] : (function () { throw new RuntimeError('Variable "template" does not exist.', 79, $this->source); })())) . "/assets/double-quotes-l.png"), null, null, true);
        yield "\">
                    <div class=\"customer-review--name\">
                        <p>Sarah Miller</p>
                    </div>
                    <div class=\"customer-review--text text--secondary\">
                        <p>Fast response time and top-notch work. The technician explained everything clearly and had my AC running perfectly in no time. Couldn\x27t be happier with the service.</p>
                    </div>
                </div>
            </div>
            <div class=\"wrapper--row customer-review\">
                <img class=\"customer-review--picture\" src=\"";
        // line 89
        yield $this->extensions['Mautic\CoreBundle\Twig\Extension\AssetExtension']->getAssetUrl((("themes/" . (isset($context["template"]) || array_key_exists("template", $context) ? $context["template"] : (function () { throw new RuntimeError('Variable "template" does not exist.', 89, $this->source); })())) . "/assets/user-smile-fill_2.png"), null, null, true);
        yield "\">
                <div>
                    <img src=\"";
        // line 91
        yield $this->extensions['Mautic\CoreBundle\Twig\Extension\AssetExtension']->getAssetUrl((("themes/" . (isset($context["template"]) || array_key_exists("template", $context) ? $context["template"] : (function () { throw new RuntimeError('Variable "template" does not exist.', 91, $this->source); })())) . "/assets/double-quotes-l.png"), null, null, true);
        yield "\">
                    <div class=\"customer-review--name\">
                        <p>Mike Patterson</p>
                    </div>
                    <div class=\"customer-review--text text--secondary\">
                        <p>Called in the morning with a broken furnace, and they were here by afternoon. Clean, professional, and efficient work. No surprises on the bill - exactly what was quoted.</p>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
<style>
    @font-face {
    font-family: \x27IBM Plex Sans\x27;
    src: url(\"";
        // line 107
        yield $this->extensions['Mautic\CoreBundle\Twig\Extension\AssetExtension']->getAssetUrl((("themes/" . (isset($context["template"]) || array_key_exists("template", $context) ? $context["template"] : (function () { throw new RuntimeError('Variable "template" does not exist.', 107, $this->source); })())) . "/assets/ibm-plex-sans-v19-latin-500.woff2"), null, null, true);
        yield "\") format(\x27woff2\x27);
    font-weight: 500;
    font-style: normal;
    font-display: swap;
    }

    @font-face {
    font-family: \x27IBM Plex Sans\x27;
    src: url(\"";
        // line 115
        yield $this->extensions['Mautic\CoreBundle\Twig\Extension\AssetExtension']->getAssetUrl((("themes/" . (isset($context["template"]) || array_key_exists("template", $context) ? $context["template"] : (function () { throw new RuntimeError('Variable "template" does not exist.', 115, $this->source); })())) . "/assets/ibm-plex-sans-v19-latin-700.woff2"), null, null, true);
        yield "\") format(\x27woff2\x27);
    font-weight: 700;
    font-style: normal;
    font-display: swap;
    }

    * {
        font-family: \x27IBM Plex Sans\x27, sans-serif;
        box-sizing: border-box;
    }

    body {
        margin: 0;
        padding: 0;
    }

    p {
        margin: 0;
        padding: 0;
        line-height: 1.4em;
    }

    .wrapper {
        width: 100%;
        max-width: 100%;
        min-height: 100vh;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        padding: 10px;
        gap: 20px;
        background-repeat: no-repeat;
        background-position: center center;
        background-attachment: fixed;
        background-size: cover;
        background-image: url(\x27";
        // line 151
        yield $this->extensions['Mautic\CoreBundle\Twig\Extension\AssetExtension']->getAssetUrl((("themes/" . (isset($context["template"]) || array_key_exists("template", $context) ? $context["template"] : (function () { throw new RuntimeError('Variable "template" does not exist.', 151, $this->source); })())) . "/assets/elimende-inagella-zx7VUt9txos-unsplash.jpg"), null, null, true);
        yield "\x27);
    }

    .wrapper--content {
        width: 100%;
        height: 100%;
        display: flex;
        flex-direction: column;
        box-sizing: border-box;
        font-size: 12px;
        border-radius: ";
        // line 161
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Mautic\CoreBundle\Twig\Extension\ThemesExtension']->getRoundedCorners("lg"), "html", null, true);
        yield "px;
        box-shadow: rgb(0 0 0 / 30%) 0px 6px 24px 5px, rgba(0, 0, 0, 0.08) 0px 0px 0px 1px;
    }

    .wrapper--content-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        background: linear-gradient(160deg, rgba(0,0,0,1) 20%, rgba(0,0,0,0.3) 100%);
        backdrop-filter: blur(8px);
        border-radius: ";
        // line 171
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Mautic\CoreBundle\Twig\Extension\ThemesExtension']->getRoundedCorners("lg"), "html", null, true);
        yield "px ";
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Mautic\CoreBundle\Twig\Extension\ThemesExtension']->getRoundedCorners("lg"), "html", null, true);
        yield "px 0 0;
        padding: 20px 20px 15px;
        font-weight: bold;
        font-size: 14px;
        color: white;
    }

    .wrapper--content-header--secondary {
        background-color: #161616;
    }

    .wrapper--content-body {
        display: flex;
        flex-direction: column;
        background-color: #ffffff;
        padding: 25px 20px;
        border-radius: ";
        // line 187
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Mautic\CoreBundle\Twig\Extension\ThemesExtension']->getRoundedCorners("lg"), "html", null, true);
        yield "px;
    }

    .prefix {
        text-transform: uppercase;
        font-size: 80%;
        margin-top: 30px;
    }

    .wrapper--content-header + .wrapper--content-body {
            border-radius: 0 0 ";
        // line 197
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Mautic\CoreBundle\Twig\Extension\ThemesExtension']->getRoundedCorners("lg"), "html", null, true);
        yield "px ";
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Mautic\CoreBundle\Twig\Extension\ThemesExtension']->getRoundedCorners("lg"), "html", null, true);
        yield "px;
        }

    .button {
        display: inline-block;
        text-decoration: none;
        border-radius: ";
        // line 203
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Mautic\CoreBundle\Twig\Extension\ThemesExtension']->getRoundedCorners("lg"), "html", null, true);
        yield "px ";
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Mautic\CoreBundle\Twig\Extension\ThemesExtension']->getRoundedCorners("lg"), "html", null, true);
        yield "px ";
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Mautic\CoreBundle\Twig\Extension\ThemesExtension']->getRoundedCorners("lg"), "html", null, true);
        yield "px ";
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Mautic\CoreBundle\Twig\Extension\ThemesExtension']->getRoundedCorners("lg"), "html", null, true);
        yield "px;
        background-color: #000000;
        font-size: 16px;
        color: #ffffff;
        border: 10px solid #000000;
        width: 100%;
    }

    .wrapper--content .mauticform_wrapper {
        margin: 0;
    }

    .wrapper--content .mauticform-button-wrapper {
        text-align: center;
    }

    .wrapper--row {
        display: flex;
        flex-direction: row;
        align-items: center;
        width: 100%;
    }

    .wrapper--header {
        justify-content: space-between;
        min-width: 420px;
        max-width: 480px;
        padding: 0px 15px;
    }

    .content-header--main {
        display: flex;
        flex-direction: column;
        align-items: center;
        flex-grow: 1;
    }

    .security-info {
        margin-bottom: 20px;
        justify-content: center;
    }

    .stars {
        justify-content: center;
        gap: 10px;
        margin-bottom: 40px;
    }

    .customer-review {
        gap: 10px;
    }

    .customer-review + .customer-review {
        margin-top: 40px;
    }

    .customer-review--name {
        font-size: 15px;
        font-weight: bold;
        margin-bottom: 5px;
    }

    .customer-review--picture {
        height: 60px;
        width: fit-content;
        border-radius: 12px;
    }

    .gmap {
        border-radius: ";
        // line 272
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Mautic\CoreBundle\Twig\Extension\ThemesExtension']->getRoundedCorners("md"), "html", null, true);
        yield "px;
        overflow: hidden;
    }

    .text--secondary {
        font-size: 11px;
        color: #525252;
    }

    .icon--small {
        height: 14px;
        width: fit-content;
        margin-right: 4px;
    }

    .h3 {
        padding: 0 10px;
        margin-top: 15px;
        margin-bottom: 15px;
        display: flex;
        font-size: 35px;
        max-width: fit-content;
        font-weight: bold;
        text-align: center;
        align-self: center;
    }

    .h3 p {
        line-height: 1em;
    }

    .subtitle {
        padding: 0 10px;
        font-size: 13px;
        color: #525252;
        margin: 0;
        display: flex;
        width: 100%;
        max-width: fit-content;
        align-self: center;
        display: flex;
        flex-direction: column;
    }

    .subtitle.subtitle--header {
        margin-bottom: 20px;
        text-align: center;
        color: #c5c5c5;
    }

    .subtitle.subtitle--footer {
        margin-top: 60px;
        text-align: center;
    }

    .logo--medium {
        padding: 0 10px;
        height: 50px;
        width: fit-content;
        align-self: center;
    }

    /* Media Queries for Larger Screens */

    /* Tablet and Up */
    @media (min-width: 768px) {
        .wrapper {
            padding: 40px;
        }

        .wrapper--content {
            width: 30%;
            min-width: 420px;
            max-width: 470px;
        }

        .wrapper--content-body {
            padding: 40px 35px;
        }

        .wrapper--content-header {
            padding: 15px 30px 12px;
        }

        .h3 {
            font-size: 44px;
        }

        .subtitle {
            max-width: fit-content;
        }

        .wrapper-header {
            padding: 0 35px;
        }
    }
</style>
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@themes/capture/html/page.html.twig";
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
        return array (  403 => 272,  325 => 203,  314 => 197,  301 => 187,  280 => 171,  267 => 161,  254 => 151,  215 => 115,  204 => 107,  185 => 91,  180 => 89,  167 => 79,  162 => 77,  149 => 67,  144 => 65,  137 => 61,  114 => 41,  110 => 40,  106 => 39,  102 => 38,  98 => 37,  88 => 30,  61 => 6,  57 => 4,  50 => 3,  40 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "@themes/capture/html/page.html.twig", "/var/www/html/mautic/themes/capture/html/page.html.twig");
    }
}
