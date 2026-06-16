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

/* @themes/_welcome/html/email.html.twig */
class __TwigTemplate_ec7ce2f85e5e74f8be74907343c4dac9 extends Template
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
  <mj-body background-color=\"#f4f4f4\">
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
\t  <mj-column>
\t\t<mj-text font-size=\"24px\" align=\"center\" font-weight=\"700\">
\t\t  <p>Start customizing your email
\t\t  </p>
\t\t</mj-text>
\t\t<mj-spacer align=\"center\">
\t\t</mj-spacer>
\t\t<mj-image src=\"";
        // line 30
        yield $this->sandbox->ensureToStringAllowed($this->extensions['Mautic\CoreBundle\Twig\Extension\AssetExtension']->getOverridableUrl("images/placeholder-image.png"), 30, $this->source);
        yield "\" padding-right=\"0px\" padding-left=\"0px\" padding-bottom=\"0px\">
\t\t</mj-image>
\t  </mj-column>
\t</mj-section>
\t<mj-section background-color=\"#ffffff\">
\t  <mj-column width=\"530px\">
\t\t<mj-text font-size=\"16px\" align=\"center\">
\t\t  <p>Design a standout email by strategically placing content blocks in key areas. Test different layouts to maximize reader engagement and conversion.
\t\t  </p>
\t\t</mj-text>
\t\t<mj-spacer height=\"40px\">
\t\t</mj-spacer>
\t\t<mj-text font-size=\"22px\" font-weight=\"700\" align=\"center\">
\t\t  <p>For e-commerce businesses
\t\t  </p>
\t\t</mj-text>
\t\t<mj-text font-size=\"16px\" align=\"center\">
\t\t  <p>Engage customers at every stage: welcome new buyers, reconnect with inactive shoppers, or reward loyal patrons with exclusive offers.
\t\t  </p>
\t\t</mj-text>
\t\t<mj-spacer align=\"center\">
\t\t</mj-spacer>
\t\t<mj-text font-size=\"22px\" font-weight=\"700\" align=\"center\">
\t\t  <p>For service-based businesses
\t\t  </p>
\t\t</mj-text>
\t\t<mj-text font-size=\"16px\" align=\"center\">
\t\t  <p>Nurture your email list: greet new subscribers warmly, express gratitude to event attendees, and reach out to dormant contacts with a friendly reminder.
\t\t  </p>
\t\t</mj-text>
\t\t<mj-spacer>
\t\t</mj-spacer>
\t\t<mj-button href=\"https://\" background-color=\"#";
        // line 62
        yield $this->sandbox->ensureToStringAllowed($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->sandbox->ensureToStringAllowed($this->extensions['Mautic\CoreBundle\Twig\Extension\ThemesExtension']->getBrandPrimaryColor(), 62, $this->source), "html", null, true), 62, $this->source);
        yield "\" color=\"#";
        yield $this->sandbox->ensureToStringAllowed($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->sandbox->ensureToStringAllowed($this->extensions['Mautic\CoreBundle\Twig\Extension\ThemesExtension']->getTextOnBrandColor(), 62, $this->source), "html", null, true), 62, $this->source);
        yield "\" inner-padding=\"16px 32px\" border-radius=\"";
        yield $this->sandbox->ensureToStringAllowed($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->sandbox->ensureToStringAllowed($this->extensions['Mautic\CoreBundle\Twig\Extension\ThemesExtension']->getRoundedCorners("lg"), 62, $this->source), "html", null, true), 62, $this->source);
        yield "px ";
        yield $this->sandbox->ensureToStringAllowed($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->sandbox->ensureToStringAllowed($this->extensions['Mautic\CoreBundle\Twig\Extension\ThemesExtension']->getRoundedCorners("lg"), 62, $this->source), "html", null, true), 62, $this->source);
        yield "px ";
        yield $this->sandbox->ensureToStringAllowed($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->sandbox->ensureToStringAllowed($this->extensions['Mautic\CoreBundle\Twig\Extension\ThemesExtension']->getRoundedCorners("lg"), 62, $this->source), "html", null, true), 62, $this->source);
        yield "px ";
        yield $this->sandbox->ensureToStringAllowed($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->sandbox->ensureToStringAllowed($this->extensions['Mautic\CoreBundle\Twig\Extension\ThemesExtension']->getRoundedCorners("lg"), 62, $this->source), "html", null, true), 62, $this->source);
        yield "px\" font-size=\"16px\">
\t\t  <p>Call to action here
\t\t  </p>
\t\t</mj-button>
\t\t<mj-spacer align=\"center\">
\t\t</mj-spacer>
\t\t<mj-divider border-width=\"2px\" border-color=\"#d0d0d0\">
\t\t</mj-divider>
\t\t<mj-spacer height=\"40px\">
\t\t</mj-spacer>
\t\t<mj-text font-size=\"22px\" font-weight=\"700\" align=\"center\">
\t\t  <p>Highlight recent events
\t\t  </p>
\t\t</mj-text>
\t\t<mj-text font-size=\"16px\" align=\"center\">
\t\t  <p>Inform your readers about your latest activities and important updates they may have overlooked.
\t\t  </p>
\t\t</mj-text>
\t\t<mj-spacer>
\t\t</mj-spacer>
\t  </mj-column>
\t</mj-section>
\t<mj-section padding-top=\"0\" padding-bottom=\"20px\" background-color=\"#";
        // line 84
        yield $this->sandbox->ensureToStringAllowed($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->sandbox->ensureToStringAllowed($this->extensions['Mautic\CoreBundle\Twig\Extension\ThemesExtension']->getBrandPrimaryColor(), 84, $this->source), "html", null, true), 84, $this->source);
        yield "\">
\t  <mj-column>
\t\t<mj-spacer height=\"40px\">
\t\t</mj-spacer>
\t\t<mj-image src=\"";
        // line 88
        yield $this->sandbox->ensureToStringAllowed($this->extensions['Mautic\CoreBundle\Twig\Extension\AssetExtension']->getOverridableUrl("images/placeholder-logo-inverse.png"), 88, $this->source);
        yield "\" width=\"70px\" padding-bottom=\"0px\">
\t\t</mj-image>
\t\t<mj-spacer>
\t\t</mj-spacer>
\t\t<mj-text font-family=\"Ubuntu, Helvetica, Arial, sans-serif\" line-height=\"1.5\" align=\"center\" padding-top=\"0px\" padding-bottom=\"0px\" font-size=\"12px\" color=\"#";
        // line 92
        yield $this->sandbox->ensureToStringAllowed($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->sandbox->ensureToStringAllowed($this->extensions['Mautic\CoreBundle\Twig\Extension\ThemesExtension']->getTextOnBrandColor(), 92, $this->source), "html", null, true), 92, $this->source);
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
        // line 101
        yield $this->sandbox->ensureToStringAllowed($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->sandbox->ensureToStringAllowed($this->extensions['Mautic\CoreBundle\Twig\Extension\ThemesExtension']->getTextOnBrandHelperColor(), 101, $this->source), "html", null, true), 101, $this->source);
        yield "\">
\t\t  <p>Fancy seeing you down here. You’re getting this email because you gave us your email address.
\t\t  </p>
\t\t  <p>Want to change how you receive these emails?
\t\t  </p>
\t\t</mj-text>
\t\t<mj-text font-size=\"11px\" align=\"center\" color=\"#";
        // line 107
        yield $this->sandbox->ensureToStringAllowed($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->sandbox->ensureToStringAllowed($this->extensions['Mautic\CoreBundle\Twig\Extension\ThemesExtension']->getTextOnBrandHelperColor(), 107, $this->source), "html", null, true), 107, $this->source);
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
        return "@themes/_welcome/html/email.html.twig";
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
        return array (  183 => 107,  174 => 101,  162 => 92,  155 => 88,  148 => 84,  113 => 62,  78 => 30,  63 => 18,  44 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "@themes/_welcome/html/email.html.twig", "/var/www/html/mautic/themes/_welcome/html/email.html.twig");
    }
    
    public function checkSecurity()
    {
        static $tags = [];
        static $filters = ["escape" => 62];
        static $functions = ["getOverridableUrl" => 18, "getBrandPrimaryColor" => 62, "getTextOnBrandColor" => 62, "getRoundedCorners" => 62, "getTextOnBrandHelperColor" => 101];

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
