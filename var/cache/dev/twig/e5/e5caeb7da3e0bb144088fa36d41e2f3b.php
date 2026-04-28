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

/* biens/index.html.twig */
class __TwigTemplate_b2e8f0c890b5445f6bc057ed2e8a55a5 extends Template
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
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "biens/index.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "biens/index.html.twig"));

        $this->parent = $this->loadTemplate("base.html.twig", "biens/index.html.twig", 1);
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

        yield "Liste des biens disponibles - ImmoLille";
        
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
        yield "    <div class=\"container mt-5\">
        <h1>Liste des biens disponibles</h1>
        <p>Découvrez nos biens immobiliers à Lille et dans sa métropole.</p>

        ";
        // line 11
        yield "        <form method=\"get\" action=\"";
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("biens");
        yield "\" class=\"mb-5\">
            <div class=\"row g-3\">
                ";
        // line 14
        yield "                <div class=\"col-md-2\">
                    <label for=\"prix_min\" class=\"form-label\">Prix min (€)</label>
                    <input type=\"number\" class=\"form-control\" id=\"prix_min\" name=\"prix_min\" value=\"";
        // line 16
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 16, $this->source); })()), "request", [], "any", false, false, false, 16), "query", [], "any", false, false, false, 16), "get", ["prix_min"], "method", false, false, false, 16), "html", null, true);
        yield "\" min=\"0\" step=\"1000\" placeholder=\"Ex. 100000\">
                </div>
                ";
        // line 19
        yield "                <div class=\"col-md-2\">
                    <label for=\"prix_max\" class=\"form-label\">Prix max (€)</label>
                    <input type=\"number\" class=\"form-control\" id=\"prix_max\" name=\"prix_max\" value=\"";
        // line 21
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 21, $this->source); })()), "request", [], "any", false, false, false, 21), "query", [], "any", false, false, false, 21), "get", ["prix_max"], "method", false, false, false, 21), "html", null, true);
        yield "\" min=\"0\" step=\"1000\" placeholder=\"Ex. 500000\">
                </div>
                ";
        // line 24
        yield "                <div class=\"col-md-2\">
                    <label for=\"ville\" class=\"form-label\">Ville</label>
                    <input type=\"text\" class=\"form-control\" id=\"ville\" name=\"ville\" value=\"";
        // line 26
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 26, $this->source); })()), "request", [], "any", false, false, false, 26), "query", [], "any", false, false, false, 26), "get", ["ville"], "method", false, false, false, 26), "html", null, true);
        yield "\" placeholder=\"Ex. Lille\">
                </div>
                ";
        // line 29
        yield "                <div class=\"col-md-2\">
                    <label for=\"surface_min\" class=\"form-label\">Surface min (m²)</label>
                    <input type=\"number\" class=\"form-control\" id=\"surface_min\" name=\"surface_min\" value=\"";
        // line 31
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 31, $this->source); })()), "request", [], "any", false, false, false, 31), "query", [], "any", false, false, false, 31), "get", ["surface_min"], "method", false, false, false, 31), "html", null, true);
        yield "\" min=\"0\" step=\"5\" placeholder=\"Ex. 50\">
                </div>
                ";
        // line 34
        yield "                <div class=\"col-md-2\">
                    <label for=\"surface_max\" class=\"form-label\">Surface max (m²)</label>
                    <input type=\"number\" class=\"form-control\" id=\"surface_max\" name=\"surface_max\" value=\"";
        // line 36
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 36, $this->source); })()), "request", [], "any", false, false, false, 36), "query", [], "any", false, false, false, 36), "get", ["surface_max"], "method", false, false, false, 36), "html", null, true);
        yield "\" min=\"0\" step=\"5\" placeholder=\"Ex. 200\">
                </div>
                ";
        // line 39
        yield "                <div class=\"col-md-2\">
                    <label for=\"nombre_pieces\" class=\"form-label\">Pièces</label>
                    <select class=\"form-select\" id=\"nombre_pieces\" name=\"nombre_pieces\">
                        <option value=\"\">Tous</option>
                        ";
        // line 43
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(range(1, 6));
        foreach ($context['_seq'] as $context["_key"] => $context["i"]) {
            // line 44
            yield "                            <option value=\"";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["i"], "html", null, true);
            yield "\" ";
            yield (((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 44, $this->source); })()), "request", [], "any", false, false, false, 44), "query", [], "any", false, false, false, 44), "get", ["nombre_pieces"], "method", false, false, false, 44) == $context["i"])) ? ("selected") : (""));
            yield ">";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["i"], "html", null, true);
            yield "</option>
                        ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['i'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 46
        yield "                        <option value=\"6+\" ";
        yield (((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 46, $this->source); })()), "request", [], "any", false, false, false, 46), "query", [], "any", false, false, false, 46), "get", ["nombre_pieces"], "method", false, false, false, 46) == "6+")) ? ("selected") : (""));
        yield ">6+</option>
                    </select>
                </div>
                ";
        // line 50
        yield "                <div class=\"col-md-2\">
                    <label for=\"statut\" class=\"form-label\">Statut</label>
                    <select class=\"form-select\" id=\"statut\" name=\"statut\">
                        <option value=\"\" ";
        // line 53
        yield (((null === CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 53, $this->source); })()), "request", [], "any", false, false, false, 53), "query", [], "any", false, false, false, 53), "get", ["statut"], "method", false, false, false, 53))) ? ("selected") : (""));
        yield ">Tous</option>
                        <option value=\"disponible\" ";
        // line 54
        yield (((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 54, $this->source); })()), "request", [], "any", false, false, false, 54), "query", [], "any", false, false, false, 54), "get", ["statut"], "method", false, false, false, 54) == "disponible")) ? ("selected") : (""));
        yield ">Disponible</option>
                        <option value=\"vendu\" ";
        // line 55
        yield (((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 55, $this->source); })()), "request", [], "any", false, false, false, 55), "query", [], "any", false, false, false, 55), "get", ["statut"], "method", false, false, false, 55) == "vendu")) ? ("selected") : (""));
        yield ">Vendu</option>
                    </select>
                </div>
            </div>

            <div class=\"row mt-3\">
                <div class=\"col-md-12\">
                    <button type=\"submit\" class=\"btn btn-primary\">Rechercher</button>
                    <a href=\"";
        // line 63
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("biens");
        yield "\" class=\"btn btn-secondary\">Réinitialiser</a>
                </div>
            </div>
        </form>

        ";
        // line 69
        yield "        <div class=\"row\">
            ";
        // line 70
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable((isset($context["biens"]) || array_key_exists("biens", $context) ? $context["biens"] : (function () { throw new RuntimeError('Variable "biens" does not exist.', 70, $this->source); })()));
        $context['_iterated'] = false;
        foreach ($context['_seq'] as $context["_key"] => $context["bien"]) {
            // line 71
            yield "                <div class=\"col-md-4 mb-4\">
                    <div class=\"card h-100\">
                        <img src=\"";
            // line 73
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl((("uploads/biens/" . CoreExtension::getAttribute($this->env, $this->source, $context["bien"], "slug", [], "any", false, false, false, 73)) . ".jpg")), "html", null, true);
            yield "\" class=\"card-img-top\" alt=\"";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["bien"], "titre", [], "any", false, false, false, 73), "html", null, true);
            yield "\" style=\"height: 200px; object-fit: cover;\" onerror=\"this.src='https://via.placeholder.com/300x200';\">
                        <div class=\"card-body\">
                            <h5 class=\"card-title\">
                                ";
            // line 77
            yield "                                <a href=\"";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("biens.show", ["slug" => CoreExtension::getAttribute($this->env, $this->source, $context["bien"], "slug", [], "any", false, false, false, 77), "id" => CoreExtension::getAttribute($this->env, $this->source, $context["bien"], "id", [], "any", false, false, false, 77)]), "html", null, true);
            yield "\">";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["bien"], "titre", [], "any", false, false, false, 77), "html", null, true);
            yield "</a>
                            </h5>
                            <p class=\"card-text\">";
            // line 79
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["bien"], "description", [], "any", false, false, false, 79), "html", null, true);
            yield "</p>
                            <ul class=\"list-unstyled\">
                                <li><strong>Prix :</strong> ";
            // line 81
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatNumber(CoreExtension::getAttribute($this->env, $this->source, $context["bien"], "prix", [], "any", false, false, false, 81), 0, "", " "), "html", null, true);
            yield " €</li>
                                <li><strong>Surface :</strong> ";
            // line 82
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["bien"], "surface", [], "any", false, false, false, 82), "html", null, true);
            yield " m²</li>
                                <li><strong>Pièces :</strong> ";
            // line 83
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["bien"], "nombrePieces", [], "any", false, false, false, 83), "html", null, true);
            yield "</li>
                                <li><strong>Adresse :</strong> ";
            // line 84
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["bien"], "adresse", [], "any", false, false, false, 84), "html", null, true);
            yield ", ";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["bien"], "codePostal", [], "any", false, false, false, 84), "html", null, true);
            yield " ";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["bien"], "ville", [], "any", false, false, false, 84), "html", null, true);
            yield "</li>
                                <li><strong>Publié le :</strong> ";
            // line 85
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, $context["bien"], "datePublication", [], "any", false, false, false, 85), "d/m/Y"), "html", null, true);
            yield "</li>
                                <li><strong>Statut :</strong> ";
            // line 86
            if (CoreExtension::getAttribute($this->env, $this->source, $context["bien"], "vendu", [], "any", false, false, false, 86)) {
                yield "Vendu";
            } else {
                yield "Disponible";
            }
            yield "</li>
                            </ul>
                        </div>
                    </div>
                </div>
            ";
            $context['_iterated'] = true;
        }
        // line 91
        if (!$context['_iterated']) {
            // line 92
            yield "                <div class=\"col-12\">
                    <p class=\"text-muted\">Aucun bien disponible pour le moment.</p>
                </div>
            ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['bien'], $context['_parent'], $context['_iterated']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 96
        yield "        </div>
    </div>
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
        return "biens/index.html.twig";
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
        return array (  301 => 96,  292 => 92,  290 => 91,  276 => 86,  272 => 85,  264 => 84,  260 => 83,  256 => 82,  252 => 81,  247 => 79,  239 => 77,  231 => 73,  227 => 71,  222 => 70,  219 => 69,  211 => 63,  200 => 55,  196 => 54,  192 => 53,  187 => 50,  180 => 46,  167 => 44,  163 => 43,  157 => 39,  152 => 36,  148 => 34,  143 => 31,  139 => 29,  134 => 26,  130 => 24,  125 => 21,  121 => 19,  116 => 16,  112 => 14,  106 => 11,  100 => 6,  87 => 5,  64 => 3,  41 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends 'base.html.twig' %}

{% block title %}Liste des biens disponibles - ImmoLille{% endblock %}

{% block body %}
    <div class=\"container mt-5\">
        <h1>Liste des biens disponibles</h1>
        <p>Découvrez nos biens immobiliers à Lille et dans sa métropole.</p>

        {# Formulaire de filtres #}
        <form method=\"get\" action=\"{{ path('biens') }}\" class=\"mb-5\">
            <div class=\"row g-3\">
                {# Prix minimum #}
                <div class=\"col-md-2\">
                    <label for=\"prix_min\" class=\"form-label\">Prix min (€)</label>
                    <input type=\"number\" class=\"form-control\" id=\"prix_min\" name=\"prix_min\" value=\"{{ app.request.query.get('prix_min') }}\" min=\"0\" step=\"1000\" placeholder=\"Ex. 100000\">
                </div>
                {# Prix maximum #}
                <div class=\"col-md-2\">
                    <label for=\"prix_max\" class=\"form-label\">Prix max (€)</label>
                    <input type=\"number\" class=\"form-control\" id=\"prix_max\" name=\"prix_max\" value=\"{{ app.request.query.get('prix_max') }}\" min=\"0\" step=\"1000\" placeholder=\"Ex. 500000\">
                </div>
                {# Ville #}
                <div class=\"col-md-2\">
                    <label for=\"ville\" class=\"form-label\">Ville</label>
                    <input type=\"text\" class=\"form-control\" id=\"ville\" name=\"ville\" value=\"{{ app.request.query.get('ville') }}\" placeholder=\"Ex. Lille\">
                </div>
                {# Surface minimum #}
                <div class=\"col-md-2\">
                    <label for=\"surface_min\" class=\"form-label\">Surface min (m²)</label>
                    <input type=\"number\" class=\"form-control\" id=\"surface_min\" name=\"surface_min\" value=\"{{ app.request.query.get('surface_min') }}\" min=\"0\" step=\"5\" placeholder=\"Ex. 50\">
                </div>
                {# Surface maximum #}
                <div class=\"col-md-2\">
                    <label for=\"surface_max\" class=\"form-label\">Surface max (m²)</label>
                    <input type=\"number\" class=\"form-control\" id=\"surface_max\" name=\"surface_max\" value=\"{{ app.request.query.get('surface_max') }}\" min=\"0\" step=\"5\" placeholder=\"Ex. 200\">
                </div>
                {# Nombre de pièces #}
                <div class=\"col-md-2\">
                    <label for=\"nombre_pieces\" class=\"form-label\">Pièces</label>
                    <select class=\"form-select\" id=\"nombre_pieces\" name=\"nombre_pieces\">
                        <option value=\"\">Tous</option>
                        {% for i in 1..6 %}
                            <option value=\"{{ i }}\" {{ app.request.query.get('nombre_pieces') == i ? 'selected' : '' }}>{{ i }}</option>
                        {% endfor %}
                        <option value=\"6+\" {{ app.request.query.get('nombre_pieces') == '6+' ? 'selected' : '' }}>6+</option>
                    </select>
                </div>
                {# Filtre Vendu/Disponible #}
                <div class=\"col-md-2\">
                    <label for=\"statut\" class=\"form-label\">Statut</label>
                    <select class=\"form-select\" id=\"statut\" name=\"statut\">
                        <option value=\"\" {{ app.request.query.get('statut') is null ? 'selected' : '' }}>Tous</option>
                        <option value=\"disponible\" {{ app.request.query.get('statut') == 'disponible' ? 'selected' : '' }}>Disponible</option>
                        <option value=\"vendu\" {{ app.request.query.get('statut') == 'vendu' ? 'selected' : '' }}>Vendu</option>
                    </select>
                </div>
            </div>

            <div class=\"row mt-3\">
                <div class=\"col-md-12\">
                    <button type=\"submit\" class=\"btn btn-primary\">Rechercher</button>
                    <a href=\"{{ path('biens') }}\" class=\"btn btn-secondary\">Réinitialiser</a>
                </div>
            </div>
        </form>

        {# Liste des biens #}
        <div class=\"row\">
            {% for bien in biens %}
                <div class=\"col-md-4 mb-4\">
                    <div class=\"card h-100\">
                        <img src=\"{{ asset('uploads/biens/' ~ bien.slug ~ '.jpg') }}\" class=\"card-img-top\" alt=\"{{ bien.titre }}\" style=\"height: 200px; object-fit: cover;\" onerror=\"this.src='https://via.placeholder.com/300x200';\">
                        <div class=\"card-body\">
                            <h5 class=\"card-title\">
                                {# Lien vers la page de détail sans regex explicite dans le template #}
                                <a href=\"{{ path('biens.show', {'slug': bien.slug, 'id': bien.id}) }}\">{{ bien.titre }}</a>
                            </h5>
                            <p class=\"card-text\">{{ bien.description }}</p>
                            <ul class=\"list-unstyled\">
                                <li><strong>Prix :</strong> {{ bien.prix|number_format(0, '', ' ') }} €</li>
                                <li><strong>Surface :</strong> {{ bien.surface }} m²</li>
                                <li><strong>Pièces :</strong> {{ bien.nombrePieces }}</li>
                                <li><strong>Adresse :</strong> {{ bien.adresse }}, {{ bien.codePostal }} {{ bien.ville }}</li>
                                <li><strong>Publié le :</strong> {{ bien.datePublication|date('d/m/Y') }}</li>
                                <li><strong>Statut :</strong> {% if bien.vendu %}Vendu{% else %}Disponible{% endif %}</li>
                            </ul>
                        </div>
                    </div>
                </div>
            {% else %}
                <div class=\"col-12\">
                    <p class=\"text-muted\">Aucun bien disponible pour le moment.</p>
                </div>
            {% endfor %}
        </div>
    </div>
{% endblock %}", "biens/index.html.twig", "C:\\laragon\\Developpement\\agence_immo\\templates\\biens\\index.html.twig");
    }
}
