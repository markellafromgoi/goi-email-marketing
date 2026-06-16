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

/* @MauticLead/Lead/form.html.twig */
class __TwigTemplate_a4bb8ea21e732253db05d53f5b2eb6db extends Template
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
            'mauticContent' => [$this, 'block_mauticContent'],
            'headerTitle' => [$this, 'block_headerTitle'],
            'content' => [$this, 'block_content'],
        ];
    }

    protected function doGetParent(array $context): bool|string|Template|TemplateWrapper
    {
        // line 7
        return "@MauticCore/Default/content.html.twig";
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $this->parent = $this->load("@MauticCore/Default/content.html.twig", 7);
        yield from $this->parent->unwrap()->yield($context, array_merge($this->blocks, $blocks));
    }

    // line 9
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_mauticContent(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        yield "lead";
        yield from [];
    }

    // line 11
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_headerTitle(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 12
        yield "  ";
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["lead"]) || array_key_exists("lead", $context) ? $context["lead"] : (function () { throw new RuntimeError('Variable "lead" does not exist.', 12, $this->source); })()), "id", [], "any", false, false, false, 12)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 13
            yield "    ";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.lead.lead.header.edit", ["%name%" => $this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans(CoreExtension::getAttribute($this->env, $this->source,             // line 14
(isset($context["lead"]) || array_key_exists("lead", $context) ? $context["lead"] : (function () { throw new RuntimeError('Variable "lead" does not exist.', 14, $this->source); })()), "primaryIdentifier", [], "any", false, false, false, 14))]), "html", null, true);
            // line 15
            yield "
      ";
            // line 16
            yield $this->extensions['Mautic\CoreBundle\Twig\Extension\ContentExtension']->getCustomContent("lead.name.after", $context);
            yield "
  ";
        } else {
            // line 18
            yield "    ";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.lead.lead.header.new"), "html", null, true);
            yield "
  ";
        }
        yield from [];
    }

    // line 22
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_content(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 23
        yield "  ";
        $context["groups"] = Twig\Extension\CoreExtension::sort($this->env, $this->env->hasExtension(\Twig\Extension\SandboxExtension::class) && $this->env->getExtension(\Twig\Extension\SandboxExtension::class)->isSandboxed($this->source), Twig\Extension\CoreExtension::keys((isset($context["fields"]) || array_key_exists("fields", $context) ? $context["fields"] : (function () { throw new RuntimeError('Variable "fields" does not exist.', 23, $this->source); })())));
        // line 24
        yield "  ";
        $context["img"] = $this->extensions['Mautic\LeadBundle\Twig\Extension\LeadExtension']->getAvatar((isset($context["lead"]) || array_key_exists("lead", $context) ? $context["lead"] : (function () { throw new RuntimeError('Variable "lead" does not exist.', 24, $this->source); })()));
        // line 25
        yield "  ";
        yield         $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->renderBlock((isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 25, $this->source); })()), 'form_start');
        yield "
  <!-- start: box layout -->
  <div class=\"box-layout\">
      <!-- step container -->
      <div class=\"col-md-3 height-auto\">
          <div class=\"pr-lg pl-lg pt-md pb-md\">
              <div class=\"media\">
                  <div class=\"media-body\">
                      <img class=\"img-rounded img-bordered img-responsive media-object contact-avatar\" src=\"";
        // line 33
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["img"]) || array_key_exists("img", $context) ? $context["img"] : (function () { throw new RuntimeError('Variable "img" does not exist.', 33, $this->source); })()), "html", null, true);
        yield "\" alt=\"\">
                  </div>
              </div>

              <div class=\"row mt-xs\">
                  <div class=\"col-sm-12\">
                      ";
        // line 39
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 39, $this->source); })()), "preferred_profile_image", [], "any", false, false, false, 39), 'label');
        yield "
                      ";
        // line 40
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 40, $this->source); })()), "preferred_profile_image", [], "any", false, false, false, 40), 'widget');
        yield "
                  </div>
                  <div class=\"col-sm-12 ";
        // line 42
        if ((false == CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 42, $this->source); })()), "custom_avatar", [], "any", false, false, false, 42), "vars", [], "any", false, false, false, 42), "valid", [], "any", false, false, false, 42))) {
            yield "has-error";
        }
        yield "\"
                       id=\"customAvatarContainer\"
                       style=\"";
        // line 44
        if (("custom" != CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 44, $this->source); })()), "preferred_profile_image", [], "any", false, false, false, 44), "vars", [], "any", false, false, false, 44), "data", [], "any", false, false, false, 44))) {
            yield "display: none;";
        }
        yield "\">
                      ";
        // line 45
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 45, $this->source); })()), "custom_avatar", [], "any", false, false, false, 45), 'widget');
        yield "
                      ";
        // line 46
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 46, $this->source); })()), "custom_avatar", [], "any", false, false, false, 46), 'errors');
        yield "
                  </div>
              </div>

              <hr/>

              <ul class=\"list-group list-group-tabs\">
                  ";
        // line 53
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable((isset($context["groups"]) || array_key_exists("groups", $context) ? $context["groups"] : (function () { throw new RuntimeError('Variable "groups" does not exist.', 53, $this->source); })()));
        $context['loop'] = [
          'parent' => $context['_parent'],
          'index0' => 0,
          'index'  => 1,
          'first'  => true,
        ];
        if (is_array($context['_seq']) || (is_object($context['_seq']) && $context['_seq'] instanceof \Countable)) {
            $length = count($context['_seq']);
            $context['loop']['revindex0'] = $length - 1;
            $context['loop']['revindex'] = $length;
            $context['loop']['length'] = $length;
            $context['loop']['last'] = 1 === $length;
        }
        foreach ($context['_seq'] as $context["_key"] => $context["g"]) {
            // line 54
            yield "                      ";
            if ((($tmp =  !Twig\Extension\CoreExtension::testEmpty(CoreExtension::getAttribute($this->env, $this->source, (isset($context["fields"]) || array_key_exists("fields", $context) ? $context["fields"] : (function () { throw new RuntimeError('Variable "fields" does not exist.', 54, $this->source); })()), $context["g"], [], "array", false, false, false, 54))) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                // line 55
                yield "                          <li class=\"list-group-item ";
                if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["loop"], "first", [], "any", false, false, false, 55)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    yield "active";
                }
                yield "\">
                              <a href=\"#";
                // line 56
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["g"], "html", null, true);
                yield "\" class=\"list-group-item-heading steps\" data-toggle=\"tab\">
                                  ";
                // line 57
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans(("mautic.lead.field.group." . $context["g"])), "html", null, true);
                yield "
                              </a>
                          </li>
                      ";
            }
            // line 61
            yield "                  ";
            ++$context['loop']['index0'];
            ++$context['loop']['index'];
            $context['loop']['first'] = false;
            if (isset($context['loop']['revindex0'], $context['loop']['revindex'])) {
                --$context['loop']['revindex0'];
                --$context['loop']['revindex'];
                $context['loop']['last'] = 0 === $context['loop']['revindex0'];
            }
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['g'], $context['_parent'], $context['loop']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 62
        yield "              </ul>
          </div>
      </div>
      <!--/ step container -->

      <!-- container -->
      <div class=\"col-md-9 height-auto bdr-l\">
          <div class=\"tab-content\">
              <!-- pane -->
              ";
        // line 71
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable((isset($context["groups"]) || array_key_exists("groups", $context) ? $context["groups"] : (function () { throw new RuntimeError('Variable "groups" does not exist.', 71, $this->source); })()));
        $context['loop'] = [
          'parent' => $context['_parent'],
          'index0' => 0,
          'index'  => 1,
          'first'  => true,
        ];
        if (is_array($context['_seq']) || (is_object($context['_seq']) && $context['_seq'] instanceof \Countable)) {
            $length = count($context['_seq']);
            $context['loop']['revindex0'] = $length - 1;
            $context['loop']['revindex'] = $length;
            $context['loop']['length'] = $length;
            $context['loop']['last'] = 1 === $length;
        }
        foreach ($context['_seq'] as $context["_key"] => $context["group"]) {
            // line 72
            yield "                  ";
            if (CoreExtension::getAttribute($this->env, $this->source, ($context["fields"] ?? null), $context["group"], [], "array", true, true, false, 72)) {
                // line 73
                yield "                      ";
                $context["groupFields"] = CoreExtension::getAttribute($this->env, $this->source, (isset($context["fields"]) || array_key_exists("fields", $context) ? $context["fields"] : (function () { throw new RuntimeError('Variable "fields" does not exist.', 73, $this->source); })()), $context["group"], [], "array", false, false, false, 73);
                // line 74
                yield "                      ";
                if ((($tmp =  !Twig\Extension\CoreExtension::testEmpty((isset($context["groupFields"]) || array_key_exists("groupFields", $context) ? $context["groupFields"] : (function () { throw new RuntimeError('Variable "groupFields" does not exist.', 74, $this->source); })()))) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    // line 75
                    yield "                          <div class=\"tab-pane fade ";
                    if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["loop"], "first", [], "any", false, false, false, 75)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                        yield "in active";
                    }
                    yield " bdr-rds-0 bdr-w-0\" id=\"";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["group"], "html", null, true);
                    yield "\">
                              <div class=\"col-lg-8 pa-md bg-light-xs bdr-b\">
                                ";
                    // line 77
                    if ((($tmp =  !CoreExtension::getAttribute($this->env, $this->source, (isset($context["lead"]) || array_key_exists("lead", $context) ? $context["lead"] : (function () { throw new RuntimeError('Variable "lead" does not exist.', 77, $this->source); })()), "id", [], "any", false, false, false, 77)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                        // line 78
                        yield "                                    ";
                        yield $this->extensions['Mautic\CoreBundle\Twig\Extension\OverrideIncludeExtension']->includeWithEvent($this->env, $context, "@MauticCore/Notification/inline_notification.html.twig", ["title" => "mautic.contact.import.tip.title", "content" => "mautic.contact.import.tip.description", "alert_type" => "info", "dismissible" => true, "action_label" => "mautic.contact.import.tip.button", "action_link" => $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("mautic_import_action", ["object" => "contacts", "objectAction" => "new"])]);
                        // line 85
                        yield "
                                ";
                    }
                    // line 87
                    yield "
                                  <h4 class=\"fw-sb mt-md\">";
                    // line 88
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans(("mautic.lead.field.group." . $context["group"])), "html", null, true);
                    yield "</h4>
                              </div>
                              <div class=\"col-lg-12 pa-md\">
                                  ";
                    // line 91
                    if (("core" == $context["group"])) {
                        // line 92
                        yield "                                      ";
                        if (((CoreExtension::getAttribute($this->env, $this->source, ($context["form"] ?? null), "title", [], "any", true, true, false, 92) || CoreExtension::getAttribute($this->env, $this->source, ($context["form"] ?? null), "firstname", [], "any", true, true, false, 92)) || CoreExtension::getAttribute($this->env, $this->source, ($context["form"] ?? null), "lastname", [], "any", true, true, false, 92))) {
                            // line 93
                            yield "                                          <div class=\"form-group mb-0\">
                                              <label class=\"control-label mb-xs\">";
                            // line 94
                            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.core.name"), "html", null, true);
                            yield "</label>
                                              <div class=\"row\">
                                                  ";
                            // line 96
                            if (CoreExtension::getAttribute($this->env, $this->source, ($context["form"] ?? null), "title", [], "any", true, true, false, 96)) {
                                // line 97
                                yield "                                                      <div class=\"col-sm-2\">
                                                          ";
                                // line 98
                                yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 98, $this->source); })()), "title", [], "any", false, false, false, 98), 'widget', ["attr" => ["placeholder" => CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 98, $this->source); })()), "title", [], "any", false, false, false, 98), "vars", [], "any", false, false, false, 98), "label", [], "any", false, false, false, 98)]]);
                                yield "
                                                      </div>
                                                  ";
                            }
                            // line 101
                            yield "                                                  ";
                            if (CoreExtension::getAttribute($this->env, $this->source, ($context["form"] ?? null), "firstname", [], "any", true, true, false, 101)) {
                                // line 102
                                yield "                                                      <div class=\"col-sm-3\">
                                                          ";
                                // line 103
                                yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 103, $this->source); })()), "firstname", [], "any", false, false, false, 103), 'widget', ["attr" => ["placeholder" => CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 103, $this->source); })()), "firstname", [], "any", false, false, false, 103), "vars", [], "any", false, false, false, 103), "label", [], "any", false, false, false, 103)]]);
                                yield "
                                                      </div>
                                                  ";
                            }
                            // line 106
                            yield "                                                  ";
                            if (CoreExtension::getAttribute($this->env, $this->source, ($context["form"] ?? null), "lastname", [], "any", true, true, false, 106)) {
                                // line 107
                                yield "                                                      <div class=\"col-sm-3\">
                                                          ";
                                // line 108
                                yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 108, $this->source); })()), "lastname", [], "any", false, false, false, 108), 'widget', ["attr" => ["placeholder" => CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 108, $this->source); })()), "lastname", [], "any", false, false, false, 108), "vars", [], "any", false, false, false, 108), "label", [], "any", false, false, false, 108)]]);
                                yield "
                                                      </div>
                                                  ";
                            }
                            // line 111
                            yield "                                              </div>
                                              <hr class=\"mnr-md mnl-md\">
                                          </div>
                                      ";
                        }
                        // line 115
                        yield "                                      <div class=\"form-group mb-0\">
                                          <label class=\"control-label mb-xs\">";
                        // line 116
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 116, $this->source); })()), "email", [], "any", false, false, false, 116), "vars", [], "any", false, false, false, 116), "label", [], "any", false, false, false, 116), "html", null, true);
                        yield "</label>
                                          <div class=\"row\">
                                              <div class=\"col-sm-8\">
                                                  ";
                        // line 119
                        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 119, $this->source); })()), "email", [], "any", false, false, false, 119), 'widget', ["attr" => ["placeholder" => CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 119, $this->source); })()), "email", [], "any", false, false, false, 119), "vars", [], "any", false, false, false, 119), "label", [], "any", false, false, false, 119)]]);
                        yield "
                                              </div>
                                          </div>
                                      </div>
                                      <hr class=\"mnr-md mnl-md\">
                                      <div class=\"form-group mb-0\">
                                          <label>";
                        // line 125
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.company.company"), "html", null, true);
                        yield "</label>
                                          <div class=\"row\">
                                              ";
                        // line 127
                        if (CoreExtension::getAttribute($this->env, $this->source, ($context["form"] ?? null), "companies", [], "any", true, true, false, 127)) {
                            // line 128
                            yield "                                                  <div class=\"col-sm-4\">
                                                      ";
                            // line 129
                            yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 129, $this->source); })()), "companies", [], "any", false, false, false, 129), 'widget');
                            yield "
                                                  </div>
                                              ";
                        }
                        // line 132
                        yield "                                              ";
                        if (CoreExtension::getAttribute($this->env, $this->source, ($context["form"] ?? null), "position", [], "any", true, true, false, 132)) {
                            // line 133
                            yield "                                                  <div class=\"col-sm-4\">
                                                      ";
                            // line 134
                            yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 134, $this->source); })()), "position", [], "any", false, false, false, 134), 'widget', ["attr" => ["placeholder" => CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 134, $this->source); })()), "position", [], "any", false, false, false, 134), "vars", [], "any", false, false, false, 134), "label", [], "any", false, false, false, 134)]]);
                            yield "
                                                  </div>
                                              ";
                        }
                        // line 137
                        yield "                                          </div>
                                      </div>
                                      <hr class=\"mnr-md mnl-md\">
                                      ";
                        // line 140
                        if ((((((CoreExtension::getAttribute($this->env, $this->source, ($context["form"] ?? null), "address1", [], "any", true, true, false, 140) || CoreExtension::getAttribute($this->env, $this->source, ($context["form"] ?? null), "address2", [], "any", true, true, false, 140)) || CoreExtension::getAttribute($this->env, $this->source, ($context["form"] ?? null), "city", [], "any", true, true, false, 140)) || CoreExtension::getAttribute($this->env, $this->source, ($context["form"] ?? null), "state", [], "any", true, true, false, 140)) || CoreExtension::getAttribute($this->env, $this->source, ($context["form"] ?? null), "zipcode", [], "any", true, true, false, 140)) || CoreExtension::getAttribute($this->env, $this->source, ($context["form"] ?? null), "country", [], "any", true, true, false, 140))) {
                            // line 141
                            yield "                                          <div class=\"form-group mb-0\">
                                              <label class=\"control-label mb-xs\">";
                            // line 142
                            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.lead.field.address"), "html", null, true);
                            yield "</label>
                                              ";
                            // line 143
                            if (CoreExtension::getAttribute($this->env, $this->source, ($context["form"] ?? null), "address1", [], "any", true, true, false, 143)) {
                                // line 144
                                yield "                                                  <div class=\"row mb-xs\">
                                                      <div class=\"col-sm-8\">
                                                          ";
                                // line 146
                                yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 146, $this->source); })()), "address1", [], "any", false, false, false, 146), 'widget', ["attr" => ["placeholder" => CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 146, $this->source); })()), "address1", [], "any", false, false, false, 146), "vars", [], "any", false, false, false, 146), "label", [], "any", false, false, false, 146)]]);
                                yield "
                                                      </div>
                                                  </div>
                                              ";
                            }
                            // line 150
                            yield "                                              ";
                            if (CoreExtension::getAttribute($this->env, $this->source, ($context["form"] ?? null), "address2", [], "any", true, true, false, 150)) {
                                // line 151
                                yield "                                                  <div class=\"row mb-xs\">
                                                      <div class=\"col-sm-8\">
                                                          ";
                                // line 153
                                yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 153, $this->source); })()), "address2", [], "any", false, false, false, 153), 'widget', ["attr" => ["placeholder" => CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 153, $this->source); })()), "address2", [], "any", false, false, false, 153), "vars", [], "any", false, false, false, 153), "label", [], "any", false, false, false, 153)]]);
                                yield "
                                                      </div>
                                                  </div>
                                              ";
                            }
                            // line 157
                            yield "                                              <div class=\"row mb-xs\">
                                                  ";
                            // line 158
                            if (CoreExtension::getAttribute($this->env, $this->source, ($context["form"] ?? null), "city", [], "any", true, true, false, 158)) {
                                // line 159
                                yield "                                                      <div class=\"col-sm-4\">
                                                          ";
                                // line 160
                                yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 160, $this->source); })()), "city", [], "any", false, false, false, 160), 'widget', ["attr" => ["placeholder" => CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 160, $this->source); })()), "city", [], "any", false, false, false, 160), "vars", [], "any", false, false, false, 160), "label", [], "any", false, false, false, 160)]]);
                                yield "
                                                      </div>
                                                  ";
                            }
                            // line 163
                            yield "                                                  ";
                            if (CoreExtension::getAttribute($this->env, $this->source, ($context["form"] ?? null), "state", [], "any", true, true, false, 163)) {
                                // line 164
                                yield "                                                      <div class=\"col-sm-4\">
                                                          ";
                                // line 165
                                yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 165, $this->source); })()), "state", [], "any", false, false, false, 165), 'widget', ["attr" => ["placeholder" => CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 165, $this->source); })()), "state", [], "any", false, false, false, 165), "vars", [], "any", false, false, false, 165), "label", [], "any", false, false, false, 165)]]);
                                yield "
                                                      </div>
                                                  ";
                            }
                            // line 168
                            yield "                                              </div>
                                              <div class=\"row\">
                                                  ";
                            // line 170
                            if (CoreExtension::getAttribute($this->env, $this->source, ($context["form"] ?? null), "zipcode", [], "any", true, true, false, 170)) {
                                // line 171
                                yield "                                                      <div class=\"col-sm-4\">
                                                          ";
                                // line 172
                                yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 172, $this->source); })()), "zipcode", [], "any", false, false, false, 172), 'widget', ["attr" => ["placeholder" => CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 172, $this->source); })()), "zipcode", [], "any", false, false, false, 172), "vars", [], "any", false, false, false, 172), "label", [], "any", false, false, false, 172)]]);
                                yield "
                                                      </div>
                                                  ";
                            }
                            // line 175
                            yield "                                                  ";
                            if (CoreExtension::getAttribute($this->env, $this->source, ($context["form"] ?? null), "country", [], "any", true, true, false, 175)) {
                                // line 176
                                yield "                                                      <div class=\"col-sm-4\">
                                                          ";
                                // line 177
                                yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 177, $this->source); })()), "country", [], "any", false, false, false, 177), 'widget', ["attr" => ["placeholder" => CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 177, $this->source); })()), "country", [], "any", false, false, false, 177), "vars", [], "any", false, false, false, 177), "label", [], "any", false, false, false, 177)]]);
                                yield "
                                                      </div>
                                                  ";
                            }
                            // line 180
                            yield "                                              </div>
                                          </div>
                                          <hr class=\"mnr-md mnl-md\">
                                      ";
                        }
                        // line 184
                        yield "                                      ";
                        if ((CoreExtension::getAttribute($this->env, $this->source, ($context["form"] ?? null), "attribution", [], "any", true, true, false, 184) && CoreExtension::getAttribute($this->env, $this->source, ($context["form"] ?? null), "attribution_date", [], "any", true, true, false, 184))) {
                            // line 185
                            yield "                                          <div class=\"form-group mb-0\">
                                              <div class=\"row\">
                                                  <div class=\"col-sm-4\">
                                                    <label class=\"control-label mb-xs\" data-toggle=\"tooltip\" data-placement=\"top\" title=\"";
                            // line 188
                            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.lead.attribution.tooltip"), "html", null, true);
                            yield "\">";
                            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.lead.attribution"), "html", null, true);
                            yield " <i class=\"ri-question-line\"></i></label>
                                                      ";
                            // line 189
                            yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 189, $this->source); })()), "attribution", [], "any", false, false, false, 189), 'widget', ["attr" => ["placeholder" => CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 189, $this->source); })()), "attribution", [], "any", false, false, false, 189), "vars", [], "any", false, false, false, 189), "label", [], "any", false, false, false, 189), "preaddon" => "ri-cash-line"]]);
                            yield "
                                                  </div>
                                                  <div class=\"col-sm-4\">
                                                    <label class=\"control-label mb-xs\" data-toggle=\"tooltip\" data-placement=\"top\" title=\"";
                            // line 192
                            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.lead.attribution_date.tooltip"), "html", null, true);
                            yield "\">";
                            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.lead.attribution_date"), "html", null, true);
                            yield " <i class=\"ri-question-line\"></i></label>
                                                      ";
                            // line 193
                            yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 193, $this->source); })()), "attribution_date", [], "any", false, false, false, 193), 'widget', ["attr" => ["placeholder" => CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 193, $this->source); })()), "attribution_date", [], "any", false, false, false, 193), "vars", [], "any", false, false, false, 193), "label", [], "any", false, false, false, 193)]]);
                            yield "
                                                  </div>
                                              </div>
                                          </div>
                                          <hr class=\"mnr-md mnl-md\">
                                      ";
                        }
                        // line 199
                        yield "                                  ";
                    }
                    // line 200
                    yield "                                  <div class=\"form-group mb-0\">
                                      <div class=\"row\">
                                          ";
                    // line 202
                    $context['_parent'] = $context;
                    $context['_seq'] = CoreExtension::ensureTraversable((isset($context["groupFields"]) || array_key_exists("groupFields", $context) ? $context["groupFields"] : (function () { throw new RuntimeError('Variable "groupFields" does not exist.', 202, $this->source); })()));
                    foreach ($context['_seq'] as $context["alias"] => $context["field"]) {
                        // line 203
                        yield "                                              ";
                        if (((("company" != $context["alias"]) && CoreExtension::getAttribute($this->env, $this->source, ($context["form"] ?? null), $context["alias"], [], "array", true, true, false, 203)) &&  !CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 203, $this->source); })()), $context["alias"], [], "array", false, false, false, 203), "isRendered", [], "any", false, false, false, 203))) {
                            // line 204
                            yield "                                                  <div class=\"col-sm-8\">
                                                      ";
                            // line 205
                            yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 205, $this->source); })()), $context["alias"], [], "array", false, false, false, 205), 'row');
                            yield "
                                                  </div>
                                              ";
                        } else {
                            // line 208
                            yield "                                                  ";
                            CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 208, $this->source); })()), $context["alias"], [], "array", false, false, false, 208), "setRendered", [], "any", false, false, false, 208);
                            // line 209
                            yield "                                              ";
                        }
                        // line 210
                        yield "                                          ";
                    }
                    $_parent = $context['_parent'];
                    unset($context['_seq'], $context['alias'], $context['field'], $context['_parent']);
                    $context = array_intersect_key($context, $_parent) + $_parent;
                    // line 211
                    yield "                                      </div>
                                  </div>
                                  ";
                    // line 213
                    if (("core" == $context["group"])) {
                        // line 214
                        yield "                                      <hr class=\"mnr-md mnl-md\">
                                      <div class=\"row\">
                                          <div class=\"col-sm-8\">
                                              ";
                        // line 217
                        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 217, $this->source); })()), "stage", [], "any", false, false, false, 217), 'label');
                        yield "
                                              ";
                        // line 218
                        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 218, $this->source); })()), "stage", [], "any", false, false, false, 218), 'widget');
                        yield "
                                          </div>
                                      </div>
                                      <hr class=\"mnr-md mnl-md\">
                                      <div class=\"form-group mb-0\">
                                          <div class=\"row\">
                                              <div class=\"col-sm-4\">
                                                  ";
                        // line 225
                        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 225, $this->source); })()), "owner", [], "any", false, false, false, 225), 'label');
                        yield "
                                                  ";
                        // line 226
                        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 226, $this->source); })()), "owner", [], "any", false, false, false, 226), 'widget');
                        yield "
                                              </div>
                                              <div class=\"col-sm-4\">
                                                  ";
                        // line 229
                        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 229, $this->source); })()), "tags", [], "any", false, false, false, 229), 'label');
                        yield "
                                                  ";
                        // line 230
                        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 230, $this->source); })()), "tags", [], "any", false, false, false, 230), 'widget');
                        yield "
                                              </div>
                                          </div>
                                      </div>
                                  ";
                    }
                    // line 235
                    yield "                              </div>
                          </div>
                      ";
                }
                // line 238
                yield "                  ";
            }
            // line 239
            yield "              ";
            ++$context['loop']['index0'];
            ++$context['loop']['index'];
            $context['loop']['first'] = false;
            if (isset($context['loop']['revindex0'], $context['loop']['revindex'])) {
                --$context['loop']['revindex0'];
                --$context['loop']['revindex'];
                $context['loop']['last'] = 0 === $context['loop']['revindex0'];
            }
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['group'], $context['_parent'], $context['loop']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 240
        yield "              <!--/ #pane -->
          </div>
      </div>
      <!--/ end: container -->
  </div>
  ";
        // line 245
        yield         $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->renderBlock((isset($context["form"]) || array_key_exists("form", $context) ? $context["form"] : (function () { throw new RuntimeError('Variable "form" does not exist.', 245, $this->source); })()), 'form_end');
        yield "
  <!--/ end: box layout -->
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@MauticLead/Lead/form.html.twig";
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
        return array (  628 => 245,  621 => 240,  607 => 239,  604 => 238,  599 => 235,  591 => 230,  587 => 229,  581 => 226,  577 => 225,  567 => 218,  563 => 217,  558 => 214,  556 => 213,  552 => 211,  546 => 210,  543 => 209,  540 => 208,  534 => 205,  531 => 204,  528 => 203,  524 => 202,  520 => 200,  517 => 199,  508 => 193,  502 => 192,  496 => 189,  490 => 188,  485 => 185,  482 => 184,  476 => 180,  470 => 177,  467 => 176,  464 => 175,  458 => 172,  455 => 171,  453 => 170,  449 => 168,  443 => 165,  440 => 164,  437 => 163,  431 => 160,  428 => 159,  426 => 158,  423 => 157,  416 => 153,  412 => 151,  409 => 150,  402 => 146,  398 => 144,  396 => 143,  392 => 142,  389 => 141,  387 => 140,  382 => 137,  376 => 134,  373 => 133,  370 => 132,  364 => 129,  361 => 128,  359 => 127,  354 => 125,  345 => 119,  339 => 116,  336 => 115,  330 => 111,  324 => 108,  321 => 107,  318 => 106,  312 => 103,  309 => 102,  306 => 101,  300 => 98,  297 => 97,  295 => 96,  290 => 94,  287 => 93,  284 => 92,  282 => 91,  276 => 88,  273 => 87,  269 => 85,  266 => 78,  264 => 77,  254 => 75,  251 => 74,  248 => 73,  245 => 72,  228 => 71,  217 => 62,  203 => 61,  196 => 57,  192 => 56,  185 => 55,  182 => 54,  165 => 53,  155 => 46,  151 => 45,  145 => 44,  138 => 42,  133 => 40,  129 => 39,  120 => 33,  108 => 25,  105 => 24,  102 => 23,  95 => 22,  86 => 18,  81 => 16,  78 => 15,  76 => 14,  74 => 13,  71 => 12,  64 => 11,  53 => 9,  42 => 7,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "@MauticLead/Lead/form.html.twig", "/var/www/html/mautic/app/bundles/LeadBundle/Resources/views/Lead/form.html.twig");
    }
}
