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

/* pages/home.html.twig */
class __TwigTemplate_15f6428530ab7604fe7ac4a47b6d954d extends Template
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
            'title' => [$this, 'block_title'],
            'body' => [$this, 'block_body'],
        ];
    }

    protected function doGetParent(array $context): bool|string|Template|TemplateWrapper
    {
        // line 1
        return "base.html.twig";
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "pages/home.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "pages/home.html.twig"));

        $this->parent = $this->loadTemplate("base.html.twig", "pages/home.html.twig", 1);
        yield from $this->parent->unwrap()->yield($context, array_merge($this->blocks, $blocks));
        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

    }

    // line 3
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_title(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "title"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "title"));

        yield "ImmoLille";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        yield from [];
    }

    // line 5
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_body(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "body"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "body"));

        // line 6
        yield "
    <div class=\"container\">
        ";
        // line 9
        yield "        ";
        if (CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 9, $this->source); })()), "session", [], "any", false, false, false, 9), "flashBag", [], "any", false, false, false, 9), "has", ["success"], "method", false, false, false, 9)) {
            // line 10
            yield "            <div class=\"alert alert-success mt-3\">
                ";
            // line 11
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 11, $this->source); })()), "session", [], "any", false, false, false, 11), "flashBag", [], "any", false, false, false, 11), "get", ["success"], "method", false, false, false, 11), 0, [], "array", false, false, false, 11), "html", null, true);
            yield "
            </div>
        ";
        }
        // line 14
        yield "
        <div class=\"row justify-content-center\">
            <div class=\"col-12 col-md-8 text-center\">
                <h1 class=\"display-4 mb-4\"><strong>Agence Immobilière Lille</strong></h1>
                <p class=\"lead\">
                    ImmoLille – Votre expert immobilier à Lille 🏡 <br>
                    Spécialistes de l’achat, la vente et la location à Lille, nous vous accompagnons avec expertise et réactivité. Profitez de notre connaissance du marché et de notre réseau pour concrétiser vos projets en toute sérénité. <br>
                    <strong>📍 Rendez-nous visite ou contactez-nous au 0614287436 !</strong>
                </p>
            </div>
        </div>
    </div>

    <div class=\"container mt-5\">
        <h2>Les biens récemment ajoutés</h2>
        ";
        // line 29
        if ((Twig\Extension\CoreExtension::length($this->env->getCharset(), (isset($context["biens"]) || array_key_exists("biens", $context) ? $context["biens"] : (function () { throw new RuntimeError('Variable "biens" does not exist.', 29, $this->source); })())) > 0)) {
            // line 30
            yield "            <div class=\"row\">
                ";
            // line 31
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable((isset($context["biens"]) || array_key_exists("biens", $context) ? $context["biens"] : (function () { throw new RuntimeError('Variable "biens" does not exist.', 31, $this->source); })()));
            foreach ($context['_seq'] as $context["_key"] => $context["bien"]) {
                // line 32
                yield "                    <div class=\"col-3 mb-4\">
                        <div class=\"card\">
                            <div class=\"card-body\">
                                <h5 class=\"card-title\">
                                    <a href=\"";
                // line 36
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("biens.show", ["id" => CoreExtension::getAttribute($this->env, $this->source, $context["bien"], "id", [], "any", false, false, false, 36), "slug" => Twig\Extension\CoreExtension::trim(CoreExtension::getAttribute($this->env, $this->source, $context["bien"], "slug", [], "any", false, false, false, 36))]), "html", null, true);
                yield "\">";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["bien"], "titre", [], "any", false, false, false, 36), "html", null, true);
                yield "</a>
                                </h5>
                                <div class=\"card-text\">
                                    <p>";
                // line 39
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["bien"], "ville", [], "any", false, false, false, 39), "html", null, true);
                yield " (";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["bien"], "codePostal", [], "any", false, false, false, 39), "html", null, true);
                yield ")</p>
                                </div>
                                <div class=\"text-primary\" style=\"font-weight: bold;\">
                                    ";
                // line 42
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatNumber(CoreExtension::getAttribute($this->env, $this->source, $context["bien"], "prix", [], "any", false, false, false, 42), 0, "", " "), "html", null, true);
                yield " €
                                </div>
                            </div>
                        </div>
                    </div>
                ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['bien'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 48
            yield "            </div>
        ";
        } else {
            // line 50
            yield "            <p>Aucun bien récemment ajouté.</p>
        ";
        }
        // line 52
        yield "    </div>
";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "pages/home.html.twig";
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
        return array (  184 => 52,  180 => 50,  176 => 48,  164 => 42,  156 => 39,  148 => 36,  142 => 32,  138 => 31,  135 => 30,  133 => 29,  116 => 14,  110 => 11,  107 => 10,  104 => 9,  100 => 6,  87 => 5,  64 => 3,  41 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends 'base.html.twig' %}

{% block title %}ImmoLille{% endblock %}

{% block body %}

    <div class=\"container\">
        {# Affichage du message de succès après connexion #}
        {% if app.session.flashBag.has('success') %}
            <div class=\"alert alert-success mt-3\">
                {{ app.session.flashBag.get('success')[0] }}
            </div>
        {% endif %}

        <div class=\"row justify-content-center\">
            <div class=\"col-12 col-md-8 text-center\">
                <h1 class=\"display-4 mb-4\"><strong>Agence Immobilière Lille</strong></h1>
                <p class=\"lead\">
                    ImmoLille – Votre expert immobilier à Lille 🏡 <br>
                    Spécialistes de l’achat, la vente et la location à Lille, nous vous accompagnons avec expertise et réactivité. Profitez de notre connaissance du marché et de notre réseau pour concrétiser vos projets en toute sérénité. <br>
                    <strong>📍 Rendez-nous visite ou contactez-nous au 0614287436 !</strong>
                </p>
            </div>
        </div>
    </div>

    <div class=\"container mt-5\">
        <h2>Les biens récemment ajoutés</h2>
        {% if biens|length > 0 %}
            <div class=\"row\">
                {% for bien in biens %}
                    <div class=\"col-3 mb-4\">
                        <div class=\"card\">
                            <div class=\"card-body\">
                                <h5 class=\"card-title\">
                                    <a href=\"{{ path('biens.show', {id: bien.id, slug: bien.slug|trim}) }}\">{{ bien.titre }}</a>
                                </h5>
                                <div class=\"card-text\">
                                    <p>{{ bien.ville }} ({{ bien.codePostal }})</p>
                                </div>
                                <div class=\"text-primary\" style=\"font-weight: bold;\">
                                    {{ bien.prix | number_format(0, '', ' ') }} €
                                </div>
                            </div>
                        </div>
                    </div>
                {% endfor %}
            </div>
        {% else %}
            <p>Aucun bien récemment ajouté.</p>
        {% endif %}
    </div>
{% endblock %}", "pages/home.html.twig", "C:\\laragon\\Developpement\\agence_immo\\templates\\pages\\home.html.twig");
    }
}
