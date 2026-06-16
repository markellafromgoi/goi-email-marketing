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

/* @MauticPage/Tokens/tokens_help_bundle.html.twig */
class __TwigTemplate_0ea12358fb83df804b608ce459b725fb extends Template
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
        $context["childContainer"] = ('' === $tmp = \Twig\Extension\CoreExtension::captureOutput((function () use (&$context, $macros, $blocks) {
            // line 2
            yield "<p class=\"text-secondary pi-md\">";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.placeholder_tokens.landing_page_tokens.explanation"), "html", null, true);
            yield "</p>
<ul id=\"pageTokensAccordion\" class=\"accordion\" role=\"tablist\" aria-multiselectable=\"true\">
  <!-- Landing Page tokens -->
  <li class=\"panel\">
    <a role=\"button\" id=\"headingLandingPageTokens\" class=\"accordion-heading collapsed\" data-toggle=\"collapse\"
      data-parent=\"#pageTokensAccordion\" href=\"#collapseLandingPageTokens\" aria-expanded=\"false\"
      aria-controls=\"collapseLandingPageTokens\">
      <i class=\"ri-arrow-down-s-line accordion-arrow\"></i>
      <span class=\"accordion-title\">";
            // line 10
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.placeholder_tokens.landing_page_tokens"), "html", null, true);
            yield "</span>
    </a>
    <div id=\"collapseLandingPageTokens\" class=\"collapse accordion-wrapper\" role=\"tabpanel\"
      aria-labelledby=\"headingLandingPageTokens\">

      <table class=\"table table-hover\">
        <thead>
          <tr>
            <th>";
            // line 18
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.placeholder_tokens.variable_name"), "html", null, true);
            yield "</th>
            <th>";
            // line 19
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.placeholder_tokens.variable_syntax"), "html", null, true);
            yield "</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td>";
            // line 24
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.placeholder_tokens.landing_page.meta_description"), "html", null, true);
            yield "</td>
            <td><code>{pagemetadescription}</code></td>
          </tr>
          <tr>
            <td>";
            // line 28
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.placeholder_tokens.landing_page.title"), "html", null, true);
            yield "</td>
            <td><code>{pagetitle}</code></td>
          </tr>
          <tr>
            <td>";
            // line 32
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.placeholder_tokens.landing_page.language_bar"), "html", null, true);
            yield "</td>
            <td><code>{langbar}</code></td>
          </tr>
          <tr>
            <td>";
            // line 36
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.placeholder_tokens.landing_page.share_buttons"), "html", null, true);
            yield "</td>
            <td><code>{sharebuttons}</code></td>
          </tr>
        </tbody>
      </table>
    </div>
  </li>

  <!-- Preference Center Landing Page tokens -->
  <li class=\"panel\">
    <a role=\"button\" id=\"headingPreferenceCenterTokens\" class=\"accordion-heading collapsed\" data-toggle=\"collapse\"
      data-parent=\"#pageTokensAccordion\" href=\"#collapsePreferenceCenterTokens\" aria-expanded=\"false\"
      aria-controls=\"collapsePreferenceCenterTokens\">
      <i class=\"ri-arrow-down-s-line accordion-arrow\"></i>
      <span class=\"accordion-title\">";
            // line 50
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.placeholder_tokens.preference_center_tokens"), "html", null, true);
            yield "</span>
    </a>
    <div id=\"collapsePreferenceCenterTokens\" class=\"collapse accordion-wrapper\" role=\"tabpanel\"
      aria-labelledby=\"headingPreferenceCenterTokens\">

      <table class=\"table table-hover\">
        <thead>
          <tr>
            <th>";
            // line 58
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.placeholder_tokens.variable_name"), "html", null, true);
            yield "</th>
            <th>";
            // line 59
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.placeholder_tokens.variable_syntax"), "html", null, true);
            yield "</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td>";
            // line 64
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.placeholder_tokens.preference_center.lead_identifier"), "html", null, true);
            yield "</td>
            <td><code>{leadidentifier}</code></td>
          </tr>
          <tr>
            <td>";
            // line 68
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.placeholder_tokens.preference_center.category_list"), "html", null, true);
            yield "</td>
            <td><code>{categorylist}</code></td>
          </tr>
          <tr>
            <td>";
            // line 72
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.placeholder_tokens.preference_center.segment_list"), "html", null, true);
            yield "</td>
            <td><code>{segmentlist}</code></td>
          </tr>
          <tr>
            <td>";
            // line 76
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.placeholder_tokens.preference_center.preferred_channel"), "html", null, true);
            yield "</td>
            <td><code>{preferredchannel}</code></td>
          </tr>
          <tr>
            <td>";
            // line 80
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.placeholder_tokens.preference_center.channel_frequency"), "html", null, true);
            yield "</td>
            <td><code>{channelfrequency}</code></td>
          </tr>
          <tr>
            <td>";
            // line 84
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.placeholder_tokens.preference_center.save_preferences"), "html", null, true);
            yield "</td>
            <td><code>{saveprefsbutton}</code></td>
          </tr>
          <tr>
            <td>";
            // line 88
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.placeholder_tokens.landing_page.success_message"), "html", null, true);
            yield "</td>
            <td><code>{successmessage}</code></td>
          </tr>
        </tbody>
      </table>
    </div>
  </li>

  <!-- Mautic component tokens -->
  <li class=\"panel\">
    <a role=\"button\" id=\"headingComponentTokens\" class=\"accordion-heading collapsed\" data-toggle=\"collapse\"
      data-parent=\"#pageTokensAccordion\" href=\"#collapseComponentTokens\" aria-expanded=\"false\"
      aria-controls=\"collapseComponentTokens\">
      <i class=\"ri-arrow-down-s-line accordion-arrow\"></i>
      <span class=\"accordion-title\">";
            // line 102
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.placeholder_tokens.component_tokens"), "html", null, true);
            yield "</span>
    </a>
    <div id=\"collapseComponentTokens\" class=\"collapse accordion-wrapper\" role=\"tabpanel\"
      aria-labelledby=\"headingComponentTokens\">

      <table class=\"table table-hover\">
        <thead>
          <tr>
            <th>";
            // line 110
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.placeholder_tokens.variable_name"), "html", null, true);
            yield "</th>
            <th>";
            // line 111
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.placeholder_tokens.variable_syntax"), "html", null, true);
            yield "</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td>";
            // line 116
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.placeholder_tokens.component.asset_link"), "html", null, true);
            yield "</td>
            <td><code>{assetlink=25}</code></td>
          </tr>
          <tr>
            <td>";
            // line 120
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.placeholder_tokens.component.focus_item"), "html", null, true);
            yield "</td>
            <td><code>{focus=4}</code></td>
          </tr>
          <tr>
            <td>";
            // line 124
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.placeholder_tokens.component.form"), "html", null, true);
            yield "</td>
            <td><code>{form=83}</code></td>
          </tr>
          <tr>
            <td>";
            // line 128
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.placeholder_tokens.component.landing_page_link"), "html", null, true);
            yield "</td>
            <td><code>{pagelink=17}</code></td>
          </tr>
        </tbody>
      </table>
    </div>
  </li>
</ul>
";
            yield from [];
        })())) ? '' : new Markup($tmp, $this->env->getCharset());
        // line 137
        yield "
";
        // line 138
        yield from $this->load("@MauticCore/Components/content-section.html.twig", 138)->unwrap()->yield(CoreExtension::merge($context, ["heading" => "mautic.placeholder_tokens.landing_page_tokens", "childContainer" => (isset($context["childContainer"]) || array_key_exists("childContainer", $context) ? $context["childContainer"] : (function () { throw new RuntimeError('Variable "childContainer" does not exist.', 138, $this->source); })())]));
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@MauticPage/Tokens/tokens_help_bundle.html.twig";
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
        return array (  259 => 138,  256 => 137,  243 => 128,  236 => 124,  229 => 120,  222 => 116,  214 => 111,  210 => 110,  199 => 102,  182 => 88,  175 => 84,  168 => 80,  161 => 76,  154 => 72,  147 => 68,  140 => 64,  132 => 59,  128 => 58,  117 => 50,  100 => 36,  93 => 32,  86 => 28,  79 => 24,  71 => 19,  67 => 18,  56 => 10,  44 => 2,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "@MauticPage/Tokens/tokens_help_bundle.html.twig", "/var/www/html/mautic/app/bundles/PageBundle/Resources/views/Tokens/tokens_help_bundle.html.twig");
    }
}
