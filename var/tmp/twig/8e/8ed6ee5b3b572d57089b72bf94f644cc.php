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

/* @MauticLead/Tokens/tokens_help_bundle.html.twig */
class __TwigTemplate_67485604521037f1e15ac7d89251d1f4 extends Template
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
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.placeholder_tokens.placeholder_tokens.channels.explanation"), "html", null, true);
            yield "</p>

<ul id=\"tokensAccordion\" class=\"accordion\" role=\"tablist\" aria-multiselectable=\"true\">
    <!-- Contact fields tokens -->
    <li class=\"panel\">
        <a role=\"button\" id=\"headingContactFields\" class=\"accordion-heading collapsed\" data-toggle=\"collapse\"
            data-parent=\"#tokensAccordion\" href=\"#collapseContactFields\" aria-expanded=\"false\"
            aria-controls=\"collapseContactFields\">
            <i class=\"ri-arrow-down-s-line accordion-arrow\"></i>
            <span class=\"accordion-title\">";
            // line 11
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.placeholder_tokens.contact_fields"), "html", null, true);
            yield "</span>
        </a>
        <div id=\"collapseContactFields\" class=\"collapse accordion-wrapper\" role=\"tabpanel\"
            aria-labelledby=\"headingContactFields\">

            <table class=\"table table-hover\">
                <thead>
                    <tr>
                        <th>";
            // line 19
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.placeholder_tokens.variable_name"), "html", null, true);
            yield "</th>
                        <th>";
            // line 20
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.placeholder_tokens.variable_syntax"), "html", null, true);
            yield "</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>";
            // line 25
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.placeholder_tokens.contact.attribution"), "html", null, true);
            yield "</td>
                        <td><code>{contactfield=attribution}</code></td>
                    </tr>
                    <tr>
                        <td>";
            // line 29
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.placeholder_tokens.contact.attribution_date"), "html", null, true);
            yield "</td>
                        <td><code>{contactfield=attribution_date}</code></td>
                    </tr>
                    <tr>
                        <td>";
            // line 33
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.placeholder_tokens.contact.address1"), "html", null, true);
            yield "</td>
                        <td><code>{contactfield=address1}</code></td>
                    </tr>
                    <tr>
                        <td>";
            // line 37
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.placeholder_tokens.contact.address2"), "html", null, true);
            yield "</td>
                        <td><code>{contactfield=address2}</code></td>
                    </tr>
                    <tr>
                        <td>";
            // line 41
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.placeholder_tokens.contact.country"), "html", null, true);
            yield "</td>
                        <td><code>{contactfield=country}</code></td>
                    </tr>
                    <tr>
                        <td>";
            // line 45
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.placeholder_tokens.contact.city"), "html", null, true);
            yield "</td>
                        <td><code>{contactfield=city}</code></td>
                    </tr>
                    <tr>
                        <td>";
            // line 49
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.placeholder_tokens.contact.company"), "html", null, true);
            yield "</td>
                        <td><code>{contactfield=company}</code></td>
                    </tr>
                    <tr>
                        <td>";
            // line 53
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.placeholder_tokens.contact.id"), "html", null, true);
            yield "</td>
                        <td><code>{contactfield=id}</code></td>
                    </tr>
                    <tr>
                        <td>";
            // line 57
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.placeholder_tokens.contact.email"), "html", null, true);
            yield "</td>
                        <td><code>{contactfield=email}</code></td>
                    </tr>
                    <tr>
                        <td>";
            // line 61
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.placeholder_tokens.contact.facebook"), "html", null, true);
            yield "</td>
                        <td><code>{contactfield=facebook}</code></td>
                    </tr>
                    <tr>
                        <td>";
            // line 65
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.placeholder_tokens.contact.fax"), "html", null, true);
            yield "</td>
                        <td><code>{contactfield=fax}</code></td>
                    </tr>
                    <tr>
                        <td>";
            // line 69
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.placeholder_tokens.contact.firstname"), "html", null, true);
            yield "</td>
                        <td><code>{contactfield=firstname}</code></td>
                    </tr>
                    <tr>
                        <td>";
            // line 73
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.placeholder_tokens.contact.foursquare"), "html", null, true);
            yield "</td>
                        <td><code>{contactfield=foursquare}</code></td>
                    </tr>
                    <tr>
                        <td>";
            // line 77
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.placeholder_tokens.contact.googleplus"), "html", null, true);
            yield "</td>
                        <td><code>{contactfield=googleplus}</code></td>
                    </tr>
                    <tr>
                        <td>";
            // line 81
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.placeholder_tokens.contact.instagram"), "html", null, true);
            yield "</td>
                        <td><code>{contactfield=instagram}</code></td>
                    </tr>
                    <tr>
                        <td>";
            // line 85
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.placeholder_tokens.contact.ipaddress"), "html", null, true);
            yield "</td>
                        <td><code>{contactfield=ipAddress}</code></td>
                    </tr>
                    <tr>
                        <td>";
            // line 89
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.placeholder_tokens.contact.lastname"), "html", null, true);
            yield "</td>
                        <td><code>{contactfield=lastname}</code></td>
                    </tr>
                    <tr>
                        <td>";
            // line 93
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.placeholder_tokens.contact.linkedin"), "html", null, true);
            yield "</td>
                        <td><code>{contactfield=linkedin}</code></td>
                    </tr>
                    <tr>
                        <td>";
            // line 97
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.placeholder_tokens.contact.mobile"), "html", null, true);
            yield "</td>
                        <td><code>{contactfield=mobile}</code></td>
                    </tr>
                    <tr>
                        <td>";
            // line 101
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.placeholder_tokens.contact.phone"), "html", null, true);
            yield "</td>
                        <td><code>{contactfield=phone}</code></td>
                    </tr>
                    <tr>
                        <td>";
            // line 105
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.placeholder_tokens.contact.position"), "html", null, true);
            yield "</td>
                        <td><code>{contactfield=position}</code></td>
                    </tr>
                    <tr>
                        <td>";
            // line 109
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.placeholder_tokens.contact.skype"), "html", null, true);
            yield "</td>
                        <td><code>{contactfield=skype}</code></td>
                    </tr>
                    <tr>
                        <td>";
            // line 113
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.placeholder_tokens.contact.state"), "html", null, true);
            yield "</td>
                        <td><code>{contactfield=state}</code></td>
                    </tr>
                    <tr>
                        <td>";
            // line 117
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.placeholder_tokens.contact.twitter"), "html", null, true);
            yield "</td>
                        <td><code>{contactfield=twitter}</code></td>
                    </tr>
                    <tr>
                        <td>";
            // line 121
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.placeholder_tokens.contact.title"), "html", null, true);
            yield "</td>
                        <td><code>{contactfield=title}</code></td>
                    </tr>
                    <tr>
                        <td>";
            // line 125
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.placeholder_tokens.contact.website"), "html", null, true);
            yield "</td>
                        <td><code>{contactfield=website}</code></td>
                    </tr>
                    <tr>
                        <td>";
            // line 129
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.placeholder_tokens.contact.zipcode"), "html", null, true);
            yield "</td>
                        <td><code>{contactfield=zipcode}</code></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </li>

    <!-- Contact Owner fields tokens -->
    <li class=\"panel\">
        <a role=\"button\" id=\"headingOwnerFields\" class=\"accordion-heading collapsed\" data-toggle=\"collapse\"
            data-parent=\"#tokensAccordion\" href=\"#collapseOwnerFields\" aria-expanded=\"false\" aria-controls=\"collapseOwnerFields\">
            <i class=\"ri-arrow-down-s-line accordion-arrow\"></i>
            <span class=\"accordion-title\">";
            // line 142
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.placeholder_tokens.contact_owner_fields"), "html", null, true);
            yield "</span>
        </a>
        <div id=\"collapseOwnerFields\" class=\"collapse accordion-wrapper\" role=\"tabpanel\"
            aria-labelledby=\"headingOwnerFields\">

            <table class=\"table table-hover\">
                <thead>
                    <tr>
                        <th>";
            // line 150
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.placeholder_tokens.variable_name"), "html", null, true);
            yield "</th>
                        <th>";
            // line 151
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.placeholder_tokens.variable_syntax"), "html", null, true);
            yield "</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>";
            // line 156
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.placeholder_tokens.owner.firstname"), "html", null, true);
            yield "</td>
                        <td><code>{ownerfield=firstname}</code></td>
                    </tr>
                    <tr>
                        <td>";
            // line 160
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.placeholder_tokens.owner.lastname"), "html", null, true);
            yield "</td>
                        <td><code>{ownerfield=lastname}</code></td>
                    </tr>
                    <tr>
                        <td>";
            // line 164
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.placeholder_tokens.owner.email"), "html", null, true);
            yield "</td>
                        <td><code>{ownerfield=email}</code></td>
                    </tr>
                    <tr>
                        <td>";
            // line 168
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.placeholder_tokens.owner.position"), "html", null, true);
            yield "</td>
                        <td><code>{ownerfield=position}</code></td>
                    </tr>
                    <tr>
                        <td>";
            // line 172
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.placeholder_tokens.owner.signature"), "html", null, true);
            yield "</td>
                        <td><code>{ownerfield=signature}</code></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </li>

    <!-- Company Contact fields tokens -->
    <li class=\"panel\">
        <a role=\"button\" id=\"headingCompanyFields\" class=\"accordion-heading collapsed\" data-toggle=\"collapse\"
            data-parent=\"#tokensAccordion\" href=\"#collapseCompanyFields\" aria-expanded=\"false\"
            aria-controls=\"collapseCompanyFields\">
            <i class=\"ri-arrow-down-s-line accordion-arrow\"></i>
            <span class=\"accordion-title\">";
            // line 186
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.placeholder_tokens.company_contact_fields"), "html", null, true);
            yield "</span>
        </a>
        <div id=\"collapseCompanyFields\" class=\"collapse accordion-wrapper\" role=\"tabpanel\"
            aria-labelledby=\"headingCompanyFields\">

        <table class=\"table table-hover\">
            <thead>
                <tr>
                    <th>";
            // line 194
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.placeholder_tokens.variable_name"), "html", null, true);
            yield "</th>
                    <th>";
            // line 195
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.placeholder_tokens.variable_syntax"), "html", null, true);
            yield "</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>";
            // line 200
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.placeholder_tokens.company.address1"), "html", null, true);
            yield "</td>
                    <td><code>{contactfield=companyaddress1}</code></td>
                </tr>
                <tr>
                    <td>";
            // line 204
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.placeholder_tokens.company.address2"), "html", null, true);
            yield "</td>
                    <td><code>{contactfield=companyaddress2}</code></td>
                </tr>
                <tr>
                    <td>";
            // line 208
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.placeholder_tokens.company.annual_revenue"), "html", null, true);
            yield "</td>
                    <td><code>{contactfield=companyannual_revenue}</code></td>
                </tr>
                <tr>
                    <td>";
            // line 212
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.placeholder_tokens.company.city"), "html", null, true);
            yield "</td>
                    <td><code>{contactfield=companycity}</code></td>
                </tr>
                <tr>
                    <td>";
            // line 216
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.placeholder_tokens.company.country"), "html", null, true);
            yield "</td>
                    <td><code>{contactfield=companycountry}</code></td>
                </tr>
                <tr>
                    <td>";
            // line 220
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.placeholder_tokens.company.description"), "html", null, true);
            yield "</td>
                    <td><code>{contactfield=companydescription}</code></td>
                </tr>
                <tr>
                    <td>";
            // line 224
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.placeholder_tokens.company.email"), "html", null, true);
            yield "</td>
                    <td><code>{contactfield=companyemail}</code></td>
                </tr>
                <tr>
                    <td>";
            // line 228
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.placeholder_tokens.company.fax"), "html", null, true);
            yield "</td>
                    <td><code>{contactfield=companyfax}</code></td>
                </tr>
                <tr>
                    <td>";
            // line 232
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.placeholder_tokens.company.industry"), "html", null, true);
            yield "</td>
                    <td><code>{contactfield=companyindustry}</code></td>
                </tr>
                <tr>
                    <td>";
            // line 236
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.placeholder_tokens.company.name"), "html", null, true);
            yield "</td>
                    <td><code>{contactfield=companyname}</code></td>
                </tr>
                <tr>
                    <td>";
            // line 240
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.placeholder_tokens.company.number_of_employees"), "html", null, true);
            yield "</td>
                    <td><code>{contactfield=companynumber_of_employees}</code></td>
                </tr>
                <tr>
                    <td>";
            // line 244
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.placeholder_tokens.company.phone"), "html", null, true);
            yield "</td>
                    <td><code>{contactfield=companyphone}</code></td>
                </tr>
                <tr>
                    <td>";
            // line 248
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.placeholder_tokens.company.state"), "html", null, true);
            yield "</td>
                    <td><code>{contactfield=companystate}</code></td>
                </tr>
                <tr>
                    <td>";
            // line 252
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.placeholder_tokens.company.website"), "html", null, true);
            yield "</td>
                    <td><code>{contactfield=companywebsite}</code></td>
                </tr>
                <tr>
                    <td>";
            // line 256
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.placeholder_tokens.company.zipcode"), "html", null, true);
            yield "</td>
                    <td><code>{contactfield=companyzipcode}</code></td>
                </tr>
            </tbody>
        </table>
    </li>

<!-- Custom fields tokens -->
<li class=\"panel\">
    <a role=\"button\" id=\"headingCustomFields\" class=\"accordion-heading collapsed\" data-toggle=\"collapse\"
      data-parent=\"#tokensAccordion\" href=\"#collapseCustomFields\" aria-expanded=\"false\"
      aria-controls=\"collapseCustomFields\">
      <i class=\"ri-arrow-down-s-line accordion-arrow\"></i>
      <span class=\"accordion-title\">";
            // line 269
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.placeholder_tokens.custom_fields"), "html", null, true);
            yield "</span>
    </a>

    <div id=\"collapseCustomFields\" class=\"collapse accordion-wrapper\" role=\"tabpanel\"
      aria-labelledby=\"headingCustomFields\">
      <div class=\"accordion-content\">
        <h4 class=\"mb-xs fw-sb\">";
            // line 275
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.placeholder_tokens.custom_fields.date_and_time"), "html", null, true);
            yield "</h4>
        <p>";
            // line 276
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.placeholder_tokens.custom_fields.date_and_time.description"), "html", null, true);
            yield "</p>
      </div>
      <table class=\"table table-hover\">
        <thead>
          <tr>
            <th>";
            // line 281
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.placeholder_tokens.variable_name"), "html", null, true);
            yield "</th>
            <th>";
            // line 282
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.placeholder_tokens.variable_syntax"), "html", null, true);
            yield "</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td>";
            // line 287
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.placeholder_tokens.custom_fields.datetime"), "html", null, true);
            yield "</td>
            <td><code>{contactfield=aliasofyourcustomdatefield|datetime}</code></td>
          </tr>
          <tr>
            <td>";
            // line 291
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.placeholder_tokens.custom_fields.date"), "html", null, true);
            yield "</td>
            <td><code>{contactfield=aliasofyourcustomdatefield|date}</code></td>
          </tr>
          <tr>
            <td>";
            // line 295
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.placeholder_tokens.custom_fields.time"), "html", null, true);
            yield "</td>
            <td><code>{contactfield=aliasofyourcustomdatefield|time}</code></td>
          </tr>
        </tbody>
      </table>
      
      <div class=\"accordion-content\">
        <h4 class=\"mb-xs fw-sb\">";
            // line 302
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.placeholder_tokens.custom_fields.label"), "html", null, true);
            yield "</h4>
        <p>";
            // line 303
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.placeholder_tokens.custom_fields.label.description"), "html", null, true);
            yield "</p>
      </div>
      <table class=\"table table-hover\">
        <thead>
          <tr>
            <th>";
            // line 308
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.placeholder_tokens.variable_name"), "html", null, true);
            yield "</th>
            <th>";
            // line 309
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.placeholder_tokens.variable_syntax"), "html", null, true);
            yield "</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td>";
            // line 314
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.placeholder_tokens.custom_fields.label.field"), "html", null, true);
            yield "</td>
            <td><code>{contactfield=aliasofyourselectfield|label}</code></td>
          </tr>
        </tbody>
      </table>
      
      <div class=\"accordion-content\">
        <div class=\"alert alert-info\">
          ";
            // line 322
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.placeholder_tokens.custom_fields.note"), "html", null, true);
            yield "
        </div>
      </div>
    </div>
  </li>
</ul>
";
            yield from [];
        })())) ? '' : new Markup($tmp, $this->env->getCharset());
        // line 329
        yield "
";
        // line 330
        yield from $this->load("@MauticCore/Components/content-section.html.twig", 330)->unwrap()->yield(CoreExtension::merge($context, ["heading" => "mautic.placeholder_tokens.contact.tokens", "childContainer" => (isset($context["childContainer"]) || array_key_exists("childContainer", $context) ? $context["childContainer"] : (function () { throw new RuntimeError('Variable "childContainer" does not exist.', 330, $this->source); })())]));
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@MauticLead/Tokens/tokens_help_bundle.html.twig";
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
        return array (  589 => 330,  586 => 329,  575 => 322,  564 => 314,  556 => 309,  552 => 308,  544 => 303,  540 => 302,  530 => 295,  523 => 291,  516 => 287,  508 => 282,  504 => 281,  496 => 276,  492 => 275,  483 => 269,  467 => 256,  460 => 252,  453 => 248,  446 => 244,  439 => 240,  432 => 236,  425 => 232,  418 => 228,  411 => 224,  404 => 220,  397 => 216,  390 => 212,  383 => 208,  376 => 204,  369 => 200,  361 => 195,  357 => 194,  346 => 186,  329 => 172,  322 => 168,  315 => 164,  308 => 160,  301 => 156,  293 => 151,  289 => 150,  278 => 142,  262 => 129,  255 => 125,  248 => 121,  241 => 117,  234 => 113,  227 => 109,  220 => 105,  213 => 101,  206 => 97,  199 => 93,  192 => 89,  185 => 85,  178 => 81,  171 => 77,  164 => 73,  157 => 69,  150 => 65,  143 => 61,  136 => 57,  129 => 53,  122 => 49,  115 => 45,  108 => 41,  101 => 37,  94 => 33,  87 => 29,  80 => 25,  72 => 20,  68 => 19,  57 => 11,  44 => 2,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "@MauticLead/Tokens/tokens_help_bundle.html.twig", "/var/www/html/mautic/app/bundles/LeadBundle/Resources/views/Tokens/tokens_help_bundle.html.twig");
    }
}
