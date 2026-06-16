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

/* @MauticSms/Sms/preview.html.twig */
class __TwigTemplate_894f2d5c82f02f5460188a8e1122e13e extends Template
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
        // line 2
        yield "<div class=\"d-flex jc-center pa-md\">
    <div class=\"phone-preview animation--slide-in-right\">
        <div class=\"phone-preview__silence-switch phone-preview__button--outer\"></div>
        <div class=\"phone-preview__volume-rocker--top phone-preview__button--outer\"></div>
        <div class=\"phone-preview__volume-rocker--bottom phone-preview__button--outer\"></div>
        <div class=\"phone-preview__power-button phone-preview__button--outer\"></div>

        <div class=\"phone-preview__top-section\">
            <div class=\"phone-preview__top-bar\">
                <div class=\"phone-preview__time\">12:00</div>
                <div class=\"phone-preview__notch\">
                    <div class=\"phone-preview__speaker\">
                        <div class=\"phone-preview__front-camera\"></div>
                    </div>
                </div>
                <div class=\"phone-preview__status-icons\">
                    <i class=\"ri-signal-tower-line\"></i>
                    <i class=\"ri-wifi-fill\"></i>
                    <i class=\"ri-battery-fill\"></i>
                </div>
            </div>
            <i class=\"phone-preview__back-arrow phone-preview__back-arrow--left\"></i>
            <div class=\"phone-preview__user-avatar\">
                <i class=\"ri-account-circle-fill\"></i>
            </div>
            <div class=\"phone-preview__user-name\">";
        // line 27
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Mautic\CoreBundle\Twig\Extension\ConfigExtension']->get("brand_name"), "html", null, true);
        yield "</div>
        </div>

        <div class=\"phone-preview__messages\">
            <div class=\"phone-preview__message phone-preview__message--from\">
                <span class=\"phone-preview__message-content\">";
        // line 32
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["sms"]) || array_key_exists("sms", $context) ? $context["sms"] : (function () { throw new RuntimeError('Variable "sms" does not exist.', 32, $this->source); })()), "getMessage", [], "method", false, false, false, 32), "html", null, true);
        yield "</span>
            </div>
            <div class=\"phone-preview__message phone-preview__message--to\">";
        // line 34
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.sms.preview.demo.message"), "html", null, true);
        yield "</div>
        </div>

        <div class=\"phone-preview__keyboard\">
            <div class=\"phone-preview__keyboard-input\">
                <div class=\"phone-preview__input-addon\">
                    <i class=\"ri-camera-fill\"></i>
                </div>
                <div class=\"phone-preview__cursor\">
                    <i class=\"ri-arrow-up-circle-fill phone-preview__send-button\"></i>
                </div>
                <input type=\"text\" class=\"phone-preview__input-field\" placeholder=\"";
        // line 45
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("mautic.sms.preview.input.placeholder"), "html", null, true);
        yield "\" maxlength=\"1000\"/>
            </div>

            <div class=\"phone-preview__keypad\">
                <div class=\"phone-preview__key-row\">
                    ";
        // line 50
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(["Q", "W", "E", "R", "T", "Y", "U", "I", "O", "P"]);
        foreach ($context['_seq'] as $context["_key"] => $context["letter"]) {
            // line 51
            yield "                    <div class=\"phone-preview__key--white phone-preview__key--clickable\">";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["letter"], "html", null, true);
            yield "</div>
                    ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['letter'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 53
        yield "                </div>
                <div class=\"phone-preview__key-spacer\"></div>
                <div class=\"phone-preview__key-row\">
                    ";
        // line 56
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(["A", "S", "D", "F", "G", "H", "J", "K", "L"]);
        foreach ($context['_seq'] as $context["_key"] => $context["letter"]) {
            // line 57
            yield "                    <div class=\"phone-preview__key--white phone-preview__key--clickable\">";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["letter"], "html", null, true);
            yield "</div>
                    ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['letter'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 59
        yield "                </div>
                <div class=\"phone-preview__key-spacer\"></div>
                <div class=\"phone-preview__key-row\">
                    <div class=\"phone-preview__key--white phone-preview__key--shift\">&#8679;</div>
                    ";
        // line 63
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(["Z", "X", "C", "V", "B", "N", "M"]);
        foreach ($context['_seq'] as $context["_key"] => $context["letter"]) {
            // line 64
            yield "                    <div class=\"phone-preview__key--white phone-preview__key--clickable\">";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["letter"], "html", null, true);
            yield "</div>
                    ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['letter'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 66
        yield "                    <div class=\"phone-preview__key--grey phone-preview__key--backspace\">
                        <i class=\"ri-delete-back-2-fill\"></i>
                    </div>
                </div>
                <div class=\"phone-preview__key-spacer\"></div>
                <div class=\"phone-preview__key-row\">
                    <div class=\"phone-preview__key--grey\">123</div>
                    <div class=\"phone-preview__key--grey phone-preview__key--emoji\">
                        <i class=\"ri-emoji-sticker-line\"></i>
                    </div>
                    <div class=\"phone-preview__key--space\">space</div>
                    <div class=\"phone-preview__key--grey phone-preview__key--return\">return</div>
                </div>
            </div>

            <div class=\"phone-preview__bottom-symbols\">
                <i class=\"ri-global-fill phone-preview__symbol--globe\"></i>
                <i class=\"ri-mic-fill phone-preview__symbol--mic\"></i>
            </div>
            <div class=\"phone-preview__home-button\"></div>
        </div>
    </div>
</div>
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@MauticSms/Sms/preview.html.twig";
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
        return array (  154 => 66,  145 => 64,  141 => 63,  135 => 59,  126 => 57,  122 => 56,  117 => 53,  108 => 51,  104 => 50,  96 => 45,  82 => 34,  77 => 32,  69 => 27,  42 => 2,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "@MauticSms/Sms/preview.html.twig", "/var/www/html/mautic/app/bundles/SmsBundle/Resources/views/Sms/preview.html.twig");
    }
}
