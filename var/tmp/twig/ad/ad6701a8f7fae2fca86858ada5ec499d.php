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

/* @themes/mono/html/page.html.twig */
class __TwigTemplate_cba3da60dd57240940a5a7f0b44e40c7 extends Template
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
    <div class=\"wrapper--content\">
        <img class=\"logo--medium\" src=\"";
        // line 6
        yield $this->extensions['Mautic\CoreBundle\Twig\Extension\AssetExtension']->getOverridableUrl("images/placeholder-logo.png");
        yield "\">
        <div class=\"h3\">
            <p>Confirm attendance</p>
        </div>
        <div class=\"subtitle subtitle--header\">
            <p>Fill your information to check in for the event</p>
        </div>
        <div style=\"padding: 10px;\">
            <p>{form=INSERT_FORM_ID_HERE}</p>
        </div>
        <div class=\"subtitle subtitle--footer\">
            <p>By submitting this form, you agree to our <a href=\"https://\">privacy policy</a> and consent to the processing of your personal data. You can withdraw your consent at any time.</p>
        </div>
    </div>
</div>
<style>
    @font-face {
    font-family: \x27Syne\x27;
    src: url(\"";
        // line 24
        yield $this->extensions['Mautic\CoreBundle\Twig\Extension\AssetExtension']->getAssetUrl((("themes/" . (isset($context["template"]) || array_key_exists("template", $context) ? $context["template"] : (function () { throw new RuntimeError('Variable "template" does not exist.', 24, $this->source); })())) . "/assets/syne-v22-latin-500.woff2"), null, null, true);
        yield "\") format(\x27woff2\x27);
    font-weight: 500;
    font-style: normal;
    font-display: swap;
    }

    @font-face {
    font-family: \x27Syne\x27;
    src: url(\"";
        // line 32
        yield $this->extensions['Mautic\CoreBundle\Twig\Extension\AssetExtension']->getAssetUrl((("themes/" . (isset($context["template"]) || array_key_exists("template", $context) ? $context["template"] : (function () { throw new RuntimeError('Variable "template" does not exist.', 32, $this->source); })())) . "/assets/syne-v22-latin-700.woff2"), null, null, true);
        yield "\") format(\x27woff2\x27);
    font-weight: 700;
    font-style: normal;
    font-display: swap;
    }

    * {
        font-family: \x27Syne\x27, sans-serif;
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
        flex-wrap: wrap;
        background-color: bisque;
    }

    .wrapper--content {
        width: 100%;
        max-width: 100%;
        height: 100%;
        border-radius: ";
        // line 72
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Mautic\CoreBundle\Twig\Extension\ThemesExtension']->getRoundedCorners("lg"), "html", null, true);
        yield "px;
        background-color: #F7F1ED;
        padding: 65px 15px;
        display: flex;
        flex-direction: column;
        box-sizing: border-box;
        font-size: 12px;
        box-shadow: rgba(0, 0, 0, 0.05) 0px 6px 24px 0px, rgba(0, 0, 0, 0.08) 0px 0px 0px 1px;
    }

    .sidebar--right {
        display: flex;
        flex-direction: column;
        justify-content: flex-end;
        width: 100%;
        max-width: 100%;
        min-width: 290px;
        height: auto;
        min-height: 200px;
        margin: 0;
        padding: 100px 15px;
        background-repeat: repeat;
        background-position: center center;
        background-attachment: scroll;
        background-size: cover;
        background-image: url(";
        // line 97
        yield $this->extensions['Mautic\CoreBundle\Twig\Extension\AssetExtension']->getAssetUrl((("themes/" . (isset($context["template"]) || array_key_exists("template", $context) ? $context["template"] : (function () { throw new RuntimeError('Variable "template" does not exist.', 97, $this->source); })())) . "/assets/mymind-3dmu0gu23uc-unsplash.jpg"), null, null, true);
        yield ");
        border-radius: 44px 0px 44px 0px;
    }

    .wrapper--content .mauticform_wrapper {
        margin: 0;
    }

    .wrapper--content .mauticform-button-wrapper {
        text-align: center;
    }

    .h3 {
        padding: 0 10px;
        margin-top: 25px;
        margin-bottom: 15px;
        display: flex;
        font-size: 27px;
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
    }

    .subtitle.subtitle--header {
        margin-bottom: 40px;
    }

    .subtitle.subtitle--footer {
        margin-top: 60px;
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
            flex-direction: row;
            flex-wrap: nowrap;
            gap: 100px;
            padding: 40px;
        }

        .wrapper--content {
            width: 30%;
            min-width: 420px;
            max-width: 480px;
            padding: 50px 35px;
        }

        .sidebar--right {
            width: 50%;
            padding: 50px;
            align-self: stretch;
        }

        .h3 {
            font-size: 37px;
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
        return "@themes/mono/html/page.html.twig";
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
        return array (  164 => 97,  136 => 72,  93 => 32,  82 => 24,  61 => 6,  57 => 4,  50 => 3,  40 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "@themes/mono/html/page.html.twig", "/var/www/html/mautic/themes/mono/html/page.html.twig");
    }
}
