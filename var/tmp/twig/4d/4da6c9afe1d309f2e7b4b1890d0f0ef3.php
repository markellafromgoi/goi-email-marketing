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

/* @themes/formscape/html/page.html.twig */
class __TwigTemplate_010e425de14f7b7ec66a552d5563dad5 extends Template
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
        <img class=\"logo--medium\" src=\"";
        // line 6
        yield $this->extensions['Mautic\CoreBundle\Twig\Extension\AssetExtension']->getOverridableUrl("images/placeholder-logo.png");
        yield "\">
        <div class=\"h3\">
            <p>Get in touch</p>
        </div>
        <div class=\"subtitle header\">
            <p>We typically respond within 24 hours.</p>
        </div>
        <div style=\"padding: 10px;\">
            <p>{form=INSERT_FORM_ID_HERE}</p>
        </div>
        <div class=\"subtitle footer\">
            <p></p>
            <p></p>
            <p>";
        // line 19
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate("now", "Y"), "html", null, true);
        yield " © {brand=name}. All rights reserved.</p>
        </div>
    </div>
    <div class=\"sidebar--right\"></div>
</div>
<style>
    @font-face {
        font-family: \x27Inter\x27;
        src: url(\"";
        // line 27
        yield $this->extensions['Mautic\CoreBundle\Twig\Extension\AssetExtension']->getAssetUrl((("themes/" . (isset($context["template"]) || array_key_exists("template", $context) ? $context["template"] : (function () { throw new RuntimeError('Variable "template" does not exist.', 27, $this->source); })())) . "/assets/InterDisplay-Medium.woff2"), null, null, true);
        yield "\") format(\x27woff2\x27);
        font-weight: 500;
        font-style: normal;
        font-display: swap;
    }

    @font-face {
        font-family: \x27Inter\x27;
        src: url(\"";
        // line 35
        yield $this->extensions['Mautic\CoreBundle\Twig\Extension\AssetExtension']->getAssetUrl((("themes/" . (isset($context["template"]) || array_key_exists("template", $context) ? $context["template"] : (function () { throw new RuntimeError('Variable "template" does not exist.', 35, $this->source); })())) . "/assets/InterDisplay-Bold.woff2"), null, null, true);
        yield "\") format(\x27woff2\x27);
        font-weight: 600;
        font-style: normal;
        font-display: swap;
    }

    * {
        box-sizing: border-box;
        font-family: \x27Inter\x27, sans-serif;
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

    .sidebars {
        width: 100%;
        max-width: 100%;
        min-height: 100vh;
        display: flex;
        flex-direction: column-reverse;
        align-items: center;
        justify-content: center;
        padding: 10px;
        gap: 20px;
    }

    .sidebar--left {
        width: 100%;
        max-width: 100%;
        height: 100%;
        border-radius: 12px;
        padding: 25px 15px;
        display: flex;
        flex-direction: column;
        align-items: stretch;
        box-sizing: border-box;
        font-size: 12px;
    }

    .sidebar--right {
        width: 100%;
        max-width: 100%;
        display: flex;
        flex-direction: column;
        height: auto;
        margin: 0;
        padding: 20px 0;
        padding-left: 10px;
        min-height: 200px;
        background-repeat: repeat;
        background-position: center center;
        background-attachment: scroll;
        background-size: cover;
        background-image: url(";
        // line 96
        yield $this->extensions['Mautic\CoreBundle\Twig\Extension\AssetExtension']->getAssetUrl((("themes/" . (isset($context["template"]) || array_key_exists("template", $context) ? $context["template"] : (function () { throw new RuntimeError('Variable "template" does not exist.', 96, $this->source); })())) . "/assets/chris-lee-70l1tDAI6rM-unsplash.jpg"), null, null, true);
        yield ");
        border-radius: ";
        // line 97
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Mautic\CoreBundle\Twig\Extension\ThemesExtension']->getRoundedCorners("lg"), "html", null, true);
        yield "px;
    }

    .sidebar--left .mauticform_wrapper {
        margin: 0;
    }

    .h3 {
        padding: 0 10px;
        margin-top: 25px;
        margin-bottom: 5px;
        display: flex;
        font-weight: 700;
        font-size: 24px;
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

    .subtitle.header {
        margin-bottom: 40px;
    }

    .subtitle.footer {
        margin-top: 60px;
    }

    .logo--medium {
        padding: 0 10px;
        height: 50px;
        width: fit-content;
    }

    /* Media Queries for Larger Screens */

    /* Tablet and Up */
    @media (min-width: 768px) {
        .sidebars {
            flex-direction: row;
            justify-content: end;
            flex-wrap: nowrap;
            gap: 40px;
            padding: 40px;
        }

        .sidebar--left {
            width: 40%;
            min-width: 350px;
            max-width: 420px;
            padding: 50px 15px;
        }

        .sidebar--right {
            width: 40%;
            padding: 50px 0;
            align-self: stretch;
            border-radius: ";
        // line 161
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Mautic\CoreBundle\Twig\Extension\ThemesExtension']->getRoundedCorners("lg"), "html", null, true);
        yield "px;
        }

        .h3 {
            font-size: 28px;
        }

        .subtitle {
            max-width: fit-content;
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
        return "@themes/formscape/html/page.html.twig";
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
        return array (  234 => 161,  167 => 97,  163 => 96,  99 => 35,  88 => 27,  77 => 19,  61 => 6,  57 => 4,  50 => 3,  40 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "@themes/formscape/html/page.html.twig", "/var/www/html/mautic/themes/formscape/html/page.html.twig");
    }
}
