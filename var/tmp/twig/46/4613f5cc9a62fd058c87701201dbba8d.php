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

/* @themes/_educate/html/email.html.twig */
class __TwigTemplate_fef2c3d74031f48c671f5cde32de26ce extends Template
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
        $this->sandbox = $this->extensions[SandboxExtension::class];
        $this->checkSecurity();
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 1
        yield "<mjml>
  <mj-head>
\t<!-- CSS-STYLE -->
\t<mj-style inline=\"inline\"> p, li {margin:0 !important; padding:0; line-height:140%;}
\t</mj-style>
  </mj-head>
  <!-- BODY -->
  <mj-body background-color=\"#d0d0d0\">
\t<mj-section padding-top=\"40px\" background-color=\"#ffffff\">
\t  <mj-column>
\t\t<mj-text font-size=\"11px\" align=\"center\">
\t\t  <p>
\t\t\t<span data-fr-verified=\"true\"><span data-fr-verified=\"true\" class=\"atwho-inserted\">{webview_text}</span>⁠⁠⁠⁠⁠⁠⁠</span>
\t\t  </p>
\t\t</mj-text>
\t\t<mj-spacer>
\t\t</mj-spacer>
\t\t<mj-image src=\"";
        // line 18
        yield $this->sandbox->ensureToStringAllowed($this->extensions['Mautic\CoreBundle\Twig\Extension\AssetExtension']->getOverridableUrl("images/placeholder-logo.png"), 18, $this->source);
        yield "\" width=\"70px\" padding-bottom=\"0px\" padding-top=\"0px\">
\t\t</mj-image>
\t  </mj-column>
\t</mj-section>
\t<mj-section background-color=\"#ffffff\" padding-top=\"0px\">
\t  <mj-column width=\"550px\">
\t\t<mj-text font-size=\"24px\" align=\"center\" font-weight=\"700\">
\t\t  <p>Maximize your experience
\t\t  </p>
\t\t</mj-text>
\t\t<mj-text font-size=\"16px\" align=\"center\">
\t\t  <p>Help users understand how to make the most of your products or services. Explain how to participate with your organization and provide useful tips.
\t\t  </p>
\t\t  <p>
\t\t\t<br data-cke-filler=\"true\"/>
\t\t  </p>
\t\t  <p>Start by replacing the logo and modifying the full-width banner to a new color or a high-quality image.
\t\t  </p>
\t\t</mj-text>
\t\t<mj-spacer align=\"center\">
\t\t</mj-spacer>
\t\t<mj-button href=\"https://\" background-color=\"#";
        // line 39
        yield $this->sandbox->ensureToStringAllowed($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->sandbox->ensureToStringAllowed($this->extensions['Mautic\CoreBundle\Twig\Extension\ThemesExtension']->getBrandPrimaryColor(), 39, $this->source), "html", null, true), 39, $this->source);
        yield "\" color=\"#";
        yield $this->sandbox->ensureToStringAllowed($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->sandbox->ensureToStringAllowed($this->extensions['Mautic\CoreBundle\Twig\Extension\ThemesExtension']->getTextOnBrandColor(), 39, $this->source), "html", null, true), 39, $this->source);
        yield "\" inner-padding=\"16px 32px\" border-radius=\"";
        yield $this->sandbox->ensureToStringAllowed($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->sandbox->ensureToStringAllowed($this->extensions['Mautic\CoreBundle\Twig\Extension\ThemesExtension']->getRoundedCorners("lg"), 39, $this->source), "html", null, true), 39, $this->source);
        yield "px ";
        yield $this->sandbox->ensureToStringAllowed($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->sandbox->ensureToStringAllowed($this->extensions['Mautic\CoreBundle\Twig\Extension\ThemesExtension']->getRoundedCorners("lg"), 39, $this->source), "html", null, true), 39, $this->source);
        yield "px ";
        yield $this->sandbox->ensureToStringAllowed($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->sandbox->ensureToStringAllowed($this->extensions['Mautic\CoreBundle\Twig\Extension\ThemesExtension']->getRoundedCorners("lg"), 39, $this->source), "html", null, true), 39, $this->source);
        yield "px ";
        yield $this->sandbox->ensureToStringAllowed($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->sandbox->ensureToStringAllowed($this->extensions['Mautic\CoreBundle\Twig\Extension\ThemesExtension']->getRoundedCorners("lg"), 39, $this->source), "html", null, true), 39, $this->source);
        yield "px\" font-size=\"16px\">
\t\t  <p>Call to action
\t\t  </p>
\t\t</mj-button>
\t\t<mj-spacer align=\"center\" height=\"40px\">
\t\t</mj-spacer>
\t\t<mj-image src=\"";
        // line 45
        yield $this->sandbox->ensureToStringAllowed($this->extensions['Mautic\CoreBundle\Twig\Extension\AssetExtension']->getOverridableUrl("images/placeholder-image.png"), 45, $this->source);
        yield "\">
\t\t</mj-image>
\t\t<mj-text font-size=\"22px\" font-weight=\"700\">
\t\t  <p>Pick your strategy
\t\t  </p>
\t\t</mj-text>
\t\t<mj-text font-size=\"16px\">
\t\t  <p>Emphasize your product\x27s benefits, provide care instructions, or demonstrate real-world usage examples.
\t\t  </p>
\t\t</mj-text>
\t\t<mj-spacer align=\"center\" height=\"40px\">
\t\t</mj-spacer>
\t\t<mj-image src=\"";
        // line 57
        yield $this->sandbox->ensureToStringAllowed($this->extensions['Mautic\CoreBundle\Twig\Extension\AssetExtension']->getOverridableUrl("images/placeholder-image.png"), 57, $this->source);
        yield "\">
\t\t</mj-image>
\t\t<mj-text font-size=\"22px\" font-weight=\"700\">
\t\t  <p>Break it down
\t\t  </p>
\t\t</mj-text>
\t\t<mj-text font-size=\"16px\">
\t\t  <p>Segment your content into brief paragraphs for easy scanning, particularly on smaller screens.
\t\t  </p>
\t\t</mj-text>
\t\t<mj-spacer align=\"center\" height=\"40px\">
\t\t</mj-spacer>
\t\t<mj-image src=\"";
        // line 69
        yield $this->sandbox->ensureToStringAllowed($this->extensions['Mautic\CoreBundle\Twig\Extension\AssetExtension']->getOverridableUrl("images/placeholder-image.png"), 69, $this->source);
        yield "\">
\t\t</mj-image>
\t\t<mj-text font-size=\"22px\" font-weight=\"700\">
\t\t  <p>One more thing
\t\t  </p>
\t\t</mj-text>
\t\t<mj-text font-size=\"16px\">
\t\t  <p>This is an ideal spot to offer extra resources like downloadable materials, available apps, or a product registration link.
\t\t  </p>
\t\t</mj-text>
\t\t<mj-spacer align=\"center\" height=\"40px\">
\t\t</mj-spacer>
\t  </mj-column>
\t</mj-section>
\t<mj-section padding-top=\"30px\" padding-bottom=\"30px\" background-color=\"#f4f4f4\">
\t  <mj-column width=\"275px\">
\t\t<mj-spacer>
\t\t</mj-spacer>
\t\t<mj-text font-size=\"22px\" font-weight=\"700\">
\t\t  <p>Close with support
\t\t  </p>
\t\t</mj-text>
\t  </mj-column>
\t  <mj-column width=\"275px\">
\t\t<mj-text font-size=\"16px\">
\t\t  <p>Inform readers how to contact you with questions or where to find help when needed.
\t\t  </p>
\t\t</mj-text>
\t  </mj-column>
\t</mj-section>
\t<mj-section padding-top=\"0\" padding-bottom=\"20px\" background-color=\"#";
        // line 99
        yield $this->sandbox->ensureToStringAllowed($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->sandbox->ensureToStringAllowed($this->extensions['Mautic\CoreBundle\Twig\Extension\ThemesExtension']->getBrandPrimaryColor(), 99, $this->source), "html", null, true), 99, $this->source);
        yield "\">
\t  <mj-column>
\t\t<mj-spacer height=\"40px\">
\t\t</mj-spacer>
\t\t<mj-image src=\"";
        // line 103
        yield $this->sandbox->ensureToStringAllowed($this->extensions['Mautic\CoreBundle\Twig\Extension\AssetExtension']->getOverridableUrl("images/placeholder-logo-inverse.png"), 103, $this->source);
        yield "\" width=\"70px\" padding-bottom=\"0px\">
\t\t</mj-image>
\t\t<mj-spacer>
\t\t</mj-spacer>
\t\t<mj-text font-family=\"Ubuntu, Helvetica, Arial, sans-serif\" line-height=\"1.5\" align=\"center\" padding-top=\"0px\" padding-bottom=\"0px\" font-size=\"12px\" color=\"#";
        // line 107
        yield $this->sandbox->ensureToStringAllowed($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->sandbox->ensureToStringAllowed($this->extensions['Mautic\CoreBundle\Twig\Extension\ThemesExtension']->getTextOnBrandColor(), 107, $this->source), "html", null, true), 107, $this->source);
        yield "\">
\t\t  <p>{brand=name}
\t\t\t<br/>11111 Beautiful City, 1212 Nice Street
\t\t\t<br/>Brazil
\t\t\t<br/>
\t\t  </p>
\t\t</mj-text>
\t\t<mj-spacer>
\t\t</mj-spacer>
\t\t<mj-text font-size=\"11px\" align=\"center\" color=\"#";
        // line 116
        yield $this->sandbox->ensureToStringAllowed($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->sandbox->ensureToStringAllowed($this->extensions['Mautic\CoreBundle\Twig\Extension\ThemesExtension']->getTextOnBrandHelperColor(), 116, $this->source), "html", null, true), 116, $this->source);
        yield "\">
\t\t  <p>Fancy seeing you down here. You’re getting this email because you gave us your email address.
\t\t  </p>
\t\t  <p>Want to change how you receive these emails?
\t\t  </p>
\t\t</mj-text>
\t\t<mj-text font-size=\"11px\" align=\"center\" color=\"#";
        // line 122
        yield $this->sandbox->ensureToStringAllowed($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->sandbox->ensureToStringAllowed($this->extensions['Mautic\CoreBundle\Twig\Extension\ThemesExtension']->getTextOnBrandHelperColor(), 122, $this->source), "html", null, true), 122, $this->source);
        yield "\">
\t\t  <p>
\t\t\t<span data-fr-verified=\"true\"><span data-fr-verified=\"true\" class=\"atwho-inserted\">{unsubscribe_text}</span>⁠⁠⁠⁠⁠⁠⁠</span>
\t\t  </p>
\t\t</mj-text>
\t\t<mj-spacer>
\t\t</mj-spacer>
\t  </mj-column>
\t</mj-section>
  </mj-body>
</mjml>
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@themes/_educate/html/email.html.twig";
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
        return array (  204 => 122,  195 => 116,  183 => 107,  176 => 103,  169 => 99,  136 => 69,  121 => 57,  106 => 45,  87 => 39,  63 => 18,  44 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "@themes/_educate/html/email.html.twig", "/var/www/html/mautic/themes/_educate/html/email.html.twig");
    }
    
    public function checkSecurity()
    {
        static $tags = [];
        static $filters = ["escape" => 39];
        static $functions = ["getOverridableUrl" => 18, "getBrandPrimaryColor" => 39, "getTextOnBrandColor" => 39, "getRoundedCorners" => 39, "getTextOnBrandHelperColor" => 116];

        try {
            $this->sandbox->checkSecurity(
                [],
                ['escape'],
                ['getOverridableUrl', 'getBrandPrimaryColor', 'getTextOnBrandColor', 'getRoundedCorners', 'getTextOnBrandHelperColor'],
                $this->source
            );
        } catch (SecurityError $e) {
            $e->setSourceContext($this->source);

            if ($e instanceof SecurityNotAllowedTagError && isset($tags[$e->getTagName()])) {
                $e->setTemplateLine($tags[$e->getTagName()]);
            } elseif ($e instanceof SecurityNotAllowedFilterError && isset($filters[$e->getFilterName()])) {
                $e->setTemplateLine($filters[$e->getFilterName()]);
            } elseif ($e instanceof SecurityNotAllowedFunctionError && isset($functions[$e->getFunctionName()])) {
                $e->setTemplateLine($functions[$e->getFunctionName()]);
            }

            throw $e;
        }

    }
}
