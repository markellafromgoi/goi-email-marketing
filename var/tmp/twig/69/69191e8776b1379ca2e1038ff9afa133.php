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

/* @themes/reachout/html/page.html.twig */
class __TwigTemplate_ac02d602269cf1e9ad14c8dd76e4bf8b extends Template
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
        yield "<div class=\"sidebars\">
    <div class=\"sidebar--left\">
        <div class=\"company-wrapper\">
            <img class=\"logo--small\" src=\"";
        // line 7
        yield $this->extensions['Mautic\CoreBundle\Twig\Extension\AssetExtension']->getOverridableUrl("images/placeholder-logo.png");
        yield "\">
            <div class=\"company-name\">
                <p>{brand=name}</p>
            </div>
        </div>
        <div class=\"h3\">
            <p>Chat with us</p>
        </div>
        <div class=\"subtitle\">
            <p>Speak to our team via live chat</p>
        </div>
        <div class=\"icon-list\">
            <div class=\"icon-row\"><img src=\"";
        // line 19
        yield $this->extensions['Mautic\CoreBundle\Twig\Extension\AssetExtension']->getAssetUrl((("themes/" . (isset($context["template"]) || array_key_exists("template", $context) ? $context["template"] : (function () { throw new RuntimeError('Variable "template" does not exist.', 19, $this->source); })())) . "/assets/chat-1-line.png"), null, null, true);
        yield "\"
                    class=\"icon-img\">
                <p>Start a live chat</p>
            </div>
            <div class=\"icon-row\"><img src=\"";
        // line 23
        yield $this->extensions['Mautic\CoreBundle\Twig\Extension\AssetExtension']->getAssetUrl((("themes/" . (isset($context["template"]) || array_key_exists("template", $context) ? $context["template"] : (function () { throw new RuntimeError('Variable "template" does not exist.', 23, $this->source); })())) . "/assets/mail-send-line.png"), null, null, true);
        yield "\"
                    class=\"icon-img\">
                <p class=\"icon-label\"></p>
                <p class=\"icon-label\"></p>
                <p>Shoot us an email</p>
                <p></p>
                <p></p>
            </div>
            <div class=\"icon-row\"><img src=\"";
        // line 31
        yield $this->extensions['Mautic\CoreBundle\Twig\Extension\AssetExtension']->getAssetUrl((("themes/" . (isset($context["template"]) || array_key_exists("template", $context) ? $context["template"] : (function () { throw new RuntimeError('Variable "template" does not exist.', 31, $this->source); })())) . "/assets/twitter-x-line.png"), null, null, true);
        yield "\"
                    class=\"icon-img\">
                <p class=\"icon-label\"></p>
                <p>Message us on X</p>
                <p></p>
            </div>
        </div>
        <div class=\"h3\">
            <p></p>
            <p>Call us</p>
            <p></p>
        </div>
        <div class=\"subtitle\">
            <p></p>
            <p>Call our team Mon-Fri from 8am to 5pm (UTC-3).</p>
            <p></p>
        </div>
        <div class=\"icon-list\">
            <div class=\"icon-row\"><img src=\"";
        // line 49
        yield $this->extensions['Mautic\CoreBundle\Twig\Extension\AssetExtension']->getAssetUrl((("themes/" . (isset($context["template"]) || array_key_exists("template", $context) ? $context["template"] : (function () { throw new RuntimeError('Variable "template" does not exist.', 49, $this->source); })())) . "/assets/phone-line.png"), null, null, true);
        yield "\"
                    class=\"icon-img\">
                <p class=\"icon-label\"></p>
                <p>+1 (555) 000-0000</p>
                <p></p>
            </div>
        </div>
        <div class=\"h3\">
            <p></p>
            <p>Visit us</p>
            <p></p>
        </div>
        <div class=\"subtitle\">
            <p></p>
            <p></p>
            <p>Chat with us in person at our Melbourne HQ.</p>
        </div>
        <div class=\"icon-list\">
            <div class=\"icon-row\"><img src=\"";
        // line 67
        yield $this->extensions['Mautic\CoreBundle\Twig\Extension\AssetExtension']->getAssetUrl((("themes/" . (isset($context["template"]) || array_key_exists("template", $context) ? $context["template"] : (function () { throw new RuntimeError('Variable "template" does not exist.', 67, $this->source); })())) . "/assets/map-pin-2-line.png"), null, null, true);
        yield "\"
                    class=\"icon-img\">
                <p></p>
                <p>100 Smith Street, Collingwood VIC 3066</p>
                <p></p>
            </div>
            <div class=\"icon-row\"><img src=\"";
        // line 73
        yield $this->extensions['Mautic\CoreBundle\Twig\Extension\AssetExtension']->getAssetUrl((("themes/" . (isset($context["template"]) || array_key_exists("template", $context) ? $context["template"] : (function () { throw new RuntimeError('Variable "template" does not exist.', 73, $this->source); })())) . "/assets/map-pin-2-line.png"), null, null, true);
        yield "\"
                    class=\"icon-img\">
                <p></p>
                <p>128 Clarence Street, Sydney NSW 2000</p>
                <p></p>
            </div>
        </div>
    </div>
    <div class=\"sidebar--right\">
        <div class=\"logo--big\">
            <div class=\"gjs-cell\"><img src=\"";
        // line 83
        yield $this->extensions['Mautic\CoreBundle\Twig\Extension\AssetExtension']->getOverridableUrl("images/placeholder-logo.png");
        yield "\">
            </div>
        </div>
        <div>
            <p>{form=INSERT_FORM_ID_HERE}</p>
        </div>
    </div>
</div>
<style>
    * {
        box-sizing: border-box;
        font-family: sans-serif;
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

    p a {
        color: black;
        text-decoration: none;
    }

    .sidebars {
        width: 100%;
        max-width: 100%;
        display: flex;
        flex-direction: column-reverse;
        align-items: center;
        min-height: 100vh;
        padding: 10px;
        gap: 20px;
    }

    .sidebar--left {
        width: 100%;
        max-width: 100%;
        height: 100%;
        background-color: #fafafa;
        border-radius: ";
        // line 129
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Mautic\CoreBundle\Twig\Extension\ThemesExtension']->getRoundedCorners("lg"), "html", null, true);
        yield "px;
        padding: 25px 15px;
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        box-sizing: border-box;
    }

    .sidebar--right {
        display: flex;
        flex-direction: column;
        width: 100%;
        max-width: 100%;
        height: auto;
        padding: 60px 25px 20px;
        margin: 0;
        font-size: 13px;
    }

    .sidebar--right .mauticform_wrapper {
        margin: 0;
    }

    .company-wrapper {
        display: flex;
        flex-direction: row;
        align-items: center;
        width: 100%;
        max-width: fit-content;
    }

    .company-name {
        font-size: 14px;
        font-weight: bold;
    }

    .h3 {
        padding: 0 10px;
        margin-top: 45px;
        margin-bottom: 5px;
        display: flex;
        font-weight: 700;
        font-size: 17px;
        max-width: fit-content;
    }

    .subtitle {
        padding: 0 10px;
        font-size: 13px;
        color: #525252;
        margin: 0;
        display: flex;
        width: 100%;
        max-width: fit-content;
    }

    .icon-list {
        display: flex;
        flex-direction: column;
        width: 100%;
        margin-top: 15px;
    }

    .icon-row {
        display: flex;
        align-items: center;
        font-weight: 700;
        line-height: 1em;
        min-height: 35px;
        font-size: 14px;
        background-color: transparent;
        transition: all 0.3s cubic-bezier(0.075, 0.82, 0.165, 1);
        flex-grow: 1;
        padding: 12px 10px;
        border-radius: ";
        // line 203
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Mautic\CoreBundle\Twig\Extension\ThemesExtension']->getRoundedCorners("md"), "html", null, true);
        yield "px;
        max-width: 100%;
        margin-bottom: 2px;
    }

    .icon-img {
        margin: 0 8px 0 0;
        width: 20px;
        height: 20px;
    }

    .icon-row:hover {
        background-color: #e9e9e9;
    }

    .logo--small {
        padding: 0 10px;
        height: 25px;
        width: fit-content;
    }

    .logo--big {
        height: 100px;
        width: fit-content;
    }

    /* Media Queries for Larger Screens */

    /* Tablet and Up */
    @media (min-width: 768px) {
        .sidebars {
            flex-direction: row;
            justify-content: center;
            flex-wrap: nowrap;
            gap: 100px;
        }

        .sidebar--left {
            width: 30%;
            min-width: 350px;
            max-width: fit-content;
            padding: 50px 15px;
        }

        .sidebar--right {
            width: 30%;
            padding: 50px 0;
            min-width: 290px;
        }

        .h3 {
            font-size: 17px;
        }

        .subtitle {
            max-width: fit-content;
        }

        .icon-row {
            padding: 6px 15px;
            margin-bottom: 0;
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
        return "@themes/reachout/html/page.html.twig";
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
        return array (  285 => 203,  208 => 129,  159 => 83,  146 => 73,  137 => 67,  116 => 49,  95 => 31,  84 => 23,  77 => 19,  62 => 7,  57 => 4,  50 => 3,  40 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "@themes/reachout/html/page.html.twig", "/var/www/html/mautic/themes/reachout/html/page.html.twig");
    }
}
