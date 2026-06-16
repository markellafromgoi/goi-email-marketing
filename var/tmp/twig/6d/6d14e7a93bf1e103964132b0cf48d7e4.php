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

/* @themes/_showcase/html/email.html.twig */
class __TwigTemplate_7078322a08be624221bdf534aa87077f extends Template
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
        yield "<mjml>
  <mj-head>
\t<!-- CSS-STYLE -->
\t<mj-style inline=\"inline\"> p, li {margin:0 !important; padding:0; line-height:140%;}
\t</mj-style>
  </mj-head>
  <!-- BODY -->
  <mj-body background-color=\"#d0d0d0\">
\t<mj-section background-color=\"#ffffff\">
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
        yield $this->extensions['Mautic\CoreBundle\Twig\Extension\AssetExtension']->getOverridableUrl("images/placeholder-logo.png");
        yield "\" width=\"70px\">
\t\t</mj-image>
\t  </mj-column>
\t</mj-section>
\t<mj-section background-color=\"#ffffff\">
\t  <mj-column width=\"550px\">
\t\t<mj-text font-size=\"30px\" align=\"center\" font-weight=\"700\">
\t\t  <p>Your main headline goes here
\t\t  </p>
\t\t</mj-text>
\t  </mj-column>
\t</mj-section>
\t<mj-section background-color=\"#ffffff\">
\t  <mj-column>
\t\t<mj-image src=\"";
        // line 32
        yield $this->extensions['Mautic\CoreBundle\Twig\Extension\AssetExtension']->getOverridableUrl("images/placeholder-image.png");
        yield "\" padding-right=\"0px\" padding-left=\"0px\">
\t\t</mj-image>
\t  </mj-column>
\t</mj-section>
\t<mj-section background-color=\"#ffffff\">
\t  <mj-column width=\"550px\">
\t\t<mj-text font-size=\"24px\" align=\"center\" font-weight=\"700\">
\t\t  <p>This is where you describe what makes this product special
\t\t  </p>
\t\t</mj-text>
\t\t<mj-text font-size=\"16px\" align=\"center\">
\t\t  <p>To create a strong first impression, replace this banner with a high-quality image.
\t\t  </p>
\t\t  <p>
\t\t\t<br data-cke-filler=\"true\"/>
\t\t  </p>
\t\t  <p>Focus on its unique features, benefits, and why customers love it. Don\x27t forget to mention if it\x27s a limited edition or on sale.
\t\t  </p>
\t\t</mj-text>
\t\t<mj-button href=\"https://\" background-color=\"#";
        // line 51
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Mautic\CoreBundle\Twig\Extension\ThemesExtension']->getBrandPrimaryColor(), "html", null, true);
        yield "\" color=\"#";
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Mautic\CoreBundle\Twig\Extension\ThemesExtension']->getTextOnBrandColor(), "html", null, true);
        yield "\" inner-padding=\"16px 32px\" border-radius=\"";
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Mautic\CoreBundle\Twig\Extension\ThemesExtension']->getRoundedCorners("lg"), "html", null, true);
        yield "px ";
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Mautic\CoreBundle\Twig\Extension\ThemesExtension']->getRoundedCorners("lg"), "html", null, true);
        yield "px ";
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Mautic\CoreBundle\Twig\Extension\ThemesExtension']->getRoundedCorners("lg"), "html", null, true);
        yield "px ";
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Mautic\CoreBundle\Twig\Extension\ThemesExtension']->getRoundedCorners("lg"), "html", null, true);
        yield "px\" font-size=\"16px\">
\t\t  <p>Buy now
\t\t  </p>
\t\t</mj-button>
\t\t<mj-spacer>
\t\t</mj-spacer>
\t  </mj-column>
\t</mj-section>
\t<mj-section background-color=\"#fafafa\" padding-top=\"30px\" padding-bottom=\"30px\">
\t  <mj-column width=\"275px\">
\t\t<mj-image src=\"";
        // line 61
        yield $this->extensions['Mautic\CoreBundle\Twig\Extension\AssetExtension']->getOverridableUrl("images/placeholder-image.png");
        yield "\">
\t\t</mj-image>
\t\t<mj-text font-size=\"18px\" font-weight=\"700\">
\t\t  <p>Left column
\t\t  </p>
\t\t</mj-text>
\t\t<mj-text font-size=\"14px\">
\t\t  <p>Use this space for secondary information. You could highlight a product feature, share a brief story, or provide additional context.
\t\t  </p>
\t\t</mj-text>
\t  </mj-column>
\t  <mj-column width=\"275px\">
\t\t<mj-image src=\"";
        // line 73
        yield $this->extensions['Mautic\CoreBundle\Twig\Extension\AssetExtension']->getOverridableUrl("images/placeholder-image.png");
        yield "\">
\t\t</mj-image>
\t\t<mj-text font-size=\"18px\" font-weight=\"700\">
\t\t  <p>Right column
\t\t  </p>
\t\t</mj-text>
\t\t<mj-text font-size=\"14px\">
\t\t  <p>This column can contain complementary information. Consider adding an image, a quote, or bullet points to break up the text.
\t\t  </p>
\t\t</mj-text>
\t  </mj-column>
\t</mj-section>
\t<mj-section padding-top=\"0\" padding-bottom=\"20px\" background-color=\"#ffffff\">
\t  <mj-column>
\t\t<mj-spacer>
\t\t</mj-spacer>
\t\t<mj-social font-size=\"12px\" icon-size=\"30px\" border-radius=\"12px\" mode=\"horizontal\">
\t\t  <mj-social-element name=\"facebook\" background-color=\"#";
        // line 90
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Mautic\CoreBundle\Twig\Extension\ThemesExtension']->getBrandPrimaryColor(), "html", null, true);
        yield "\" border-radius=\"14px 14px 14px 14px\" padding-right=\"10px\">
\t\t  </mj-social-element>
\t\t  <mj-social-element name=\"instagram\" background-color=\"#";
        // line 92
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Mautic\CoreBundle\Twig\Extension\ThemesExtension']->getBrandPrimaryColor(), "html", null, true);
        yield "\" border-radius=\"14px 14px 14px 14px\" padding-right=\"10px\" padding-left=\"10px\">
\t\t  </mj-social-element>
\t\t  <mj-social-element name=\"youtube\" background-color=\"#";
        // line 94
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Mautic\CoreBundle\Twig\Extension\ThemesExtension']->getBrandPrimaryColor(), "html", null, true);
        yield "\" border-radius=\"14px 14px 14px 14px\" padding-left=\"10px\">
\t\t  </mj-social-element>
\t\t</mj-social>
\t\t<mj-spacer>
\t\t</mj-spacer>
\t\t<mj-text font-family=\"Ubuntu, Helvetica, Arial, sans-serif\" line-height=\"1.5\" align=\"center\" padding-top=\"0px\" padding-bottom=\"0px\" font-size=\"12px\">
\t\t  <p>{brand=name}
\t\t\t<br/>11111 Beautiful City, 1212 Nice Street
\t\t\t<br/>Brazil
\t\t\t<br/>
\t\t  </p>
\t\t</mj-text>
\t\t<mj-spacer>
\t\t</mj-spacer>
\t\t<mj-text font-size=\"11px\" align=\"center\" color=\"#6d6d6d\">
\t\t  <p>Fancy seeing you down here. You’re getting this email because you gave us your email address.
\t\t  </p>
\t\t  <p>Want to change how you receive these emails?
\t\t  </p>
\t\t</mj-text>
\t\t<mj-text font-size=\"11px\" align=\"center\" color=\"#6d6d6d\">
\t\t  <p>
\t\t\t<span data-fr-verified=\"true\"><span data-fr-verified=\"true\" class=\"atwho-inserted\">{unsubscribe_text}</span>⁠⁠⁠⁠⁠⁠⁠</span>
\t\t  </p>
\t\t</mj-text>
\t\t<mj-spacer height=\"60px\">
\t\t</mj-spacer>
\t  </mj-column>
\t</mj-section>
\t<!-- SECTION POLICY -->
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
        return "@themes/_showcase/html/email.html.twig";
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
        return array (  168 => 94,  163 => 92,  158 => 90,  138 => 73,  123 => 61,  100 => 51,  78 => 32,  61 => 18,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "@themes/_showcase/html/email.html.twig", "/var/www/html/mautic/themes/_showcase/html/email.html.twig");
    }
}
