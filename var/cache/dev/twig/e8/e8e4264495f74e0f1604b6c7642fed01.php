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

/* biens/show.html.twig */
class __TwigTemplate_258a9bd8891a6a7fb60a7888404395a8 extends Template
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
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "biens/show.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "biens/show.html.twig"));

        $this->parent = $this->loadTemplate("base.html.twig", "biens/show.html.twig", 1);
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

        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["bien"]) || array_key_exists("bien", $context) ? $context["bien"] : (function () { throw new RuntimeError('Variable "bien" does not exist.', 3, $this->source); })()), "titre", [], "any", false, false, false, 3), "html", null, true);
        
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
        <div class=\"row\">
            <div class=\"col-md-8\">
                <!-- Affichage de l'image du bien -->
                <img src=\"";
        // line 10
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl((("uploads/biens/" . CoreExtension::getAttribute($this->env, $this->source, (isset($context["bien"]) || array_key_exists("bien", $context) ? $context["bien"] : (function () { throw new RuntimeError('Variable "bien" does not exist.', 10, $this->source); })()), "slug", [], "any", false, false, false, 10)) . ".jpg")), "html", null, true);
        yield "\" class=\"card-img-top\" alt=\"";
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["bien"]) || array_key_exists("bien", $context) ? $context["bien"] : (function () { throw new RuntimeError('Variable "bien" does not exist.', 10, $this->source); })()), "titre", [], "any", false, false, false, 10), "html", null, true);
        yield "\" style=\"height: 400px; object-fit: cover; width: 100%;\" onerror=\"this.src='https://via.placeholder.com/600x400';\">
            </div>
            <div class=\"col-md-4\">
                <!-- Informations principales du bien : titre, surface, ville, prix -->
                <h1>";
        // line 14
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["bien"]) || array_key_exists("bien", $context) ? $context["bien"] : (function () { throw new RuntimeError('Variable "bien" does not exist.', 14, $this->source); })()), "titre", [], "any", false, false, false, 14), "html", null, true);
        yield "</h1>
                <h2>";
        // line 15
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["bien"]) || array_key_exists("bien", $context) ? $context["bien"] : (function () { throw new RuntimeError('Variable "bien" does not exist.', 15, $this->source); })()), "surface", [], "any", false, false, false, 15), "html", null, true);
        yield " m²</h2>
                <p>";
        // line 16
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["bien"]) || array_key_exists("bien", $context) ? $context["bien"] : (function () { throw new RuntimeError('Variable "bien" does not exist.', 16, $this->source); })()), "ville", [], "any", false, false, false, 16), "html", null, true);
        yield " (";
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["bien"]) || array_key_exists("bien", $context) ? $context["bien"] : (function () { throw new RuntimeError('Variable "bien" does not exist.', 16, $this->source); })()), "codePostal", [], "any", false, false, false, 16), "html", null, true);
        yield ")</p>

                <div class=\"text-primary\" style=\"font-weight: bold;\">
                    ";
        // line 19
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatNumber(CoreExtension::getAttribute($this->env, $this->source, (isset($context["bien"]) || array_key_exists("bien", $context) ? $context["bien"] : (function () { throw new RuntimeError('Variable "bien" does not exist.', 19, $this->source); })()), "prix", [], "any", false, false, false, 19), 0, "", " "), "html", null, true);
        yield " €
                </div>
                <!-- Lien pour contacter l'agence avec le sujet pré-rempli -->
                <a href=\"";
        // line 22
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("contact", ["sujet" => CoreExtension::getAttribute($this->env, $this->source, (isset($context["bien"]) || array_key_exists("bien", $context) ? $context["bien"] : (function () { throw new RuntimeError('Variable "bien" does not exist.', 22, $this->source); })()), "titre", [], "any", false, false, false, 22)]), "html", null, true);
        yield "\" class=\"btn btn-primary mt-2\">Contacter ImmoLille</a>

                ";
        // line 25
        yield "                ";
        if (CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 25, $this->source); })()), "user", [], "any", false, false, false, 25)) {
            // line 26
            yield "                    <form method=\"post\" action=\"";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("biens.favori", ["id" => CoreExtension::getAttribute($this->env, $this->source, (isset($context["bien"]) || array_key_exists("bien", $context) ? $context["bien"] : (function () { throw new RuntimeError('Variable "bien" does not exist.', 26, $this->source); })()), "id", [], "any", false, false, false, 26)]), "html", null, true);
            yield "\" class=\"mt-2\">
                        ";
            // line 27
            $context["isFavori"] = (Twig\Extension\CoreExtension::length($this->env->getCharset(), Twig\Extension\CoreExtension::filter($this->env, CoreExtension::getAttribute($this->env, $this->source, (isset($context["bien"]) || array_key_exists("bien", $context) ? $context["bien"] : (function () { throw new RuntimeError('Variable "bien" does not exist.', 27, $this->source); })()), "favoris", [], "any", false, false, false, 27), function ($__f__) use ($context, $macros) { $context["f"] = $__f__; return (CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["f"]) || array_key_exists("f", $context) ? $context["f"] : (function () { throw new RuntimeError('Variable "f" does not exist.', 27, $this->source); })()), "utilisateur", [], "any", false, false, false, 27), "id", [], "any", false, false, false, 27) == CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 27, $this->source); })()), "user", [], "any", false, false, false, 27), "id", [], "any", false, false, false, 27)); })) > 0);
            // line 28
            yield "                        <button type=\"submit\" class=\"btn ";
            yield (((isset($context["isFavori"]) || array_key_exists("isFavori", $context) ? $context["isFavori"] : (function () { throw new RuntimeError('Variable "isFavori" does not exist.', 28, $this->source); })())) ? ("btn-danger") : ("btn-outline-danger"));
            yield "\">
                            <i class=\"fas fa-heart\"></i>
                            ";
            // line 30
            yield (((isset($context["isFavori"]) || array_key_exists("isFavori", $context) ? $context["isFavori"] : (function () { throw new RuntimeError('Variable "isFavori" does not exist.', 30, $this->source); })())) ? ("Retirer des favoris") : ("Ajouter en favori"));
            yield "
                        </button>
                    </form>
                ";
        } else {
            // line 34
            yield "                    <!-- Message pour inviter l'utilisateur non connecté à se connecter -->
                    <p class=\"mt-2\"><a href=\"";
            // line 35
            yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("login");
            yield "\">Connectez-vous</a> pour ajouter ce bien en favori.</p>
                ";
        }
        // line 37
        yield "            </div>
        </div>

        <!-- Description détaillée du bien -->
        <b>";
        // line 41
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["bien"]) || array_key_exists("bien", $context) ? $context["bien"] : (function () { throw new RuntimeError('Variable "bien" does not exist.', 41, $this->source); })()), "description", [], "any", false, false, false, 41), "html", null, true);
        yield "</b>

        <div class=\"row\">
            <div class=\"col-md-8\">
                <!-- Tableau des caractéristiques du bien -->
                <h2>Caractéristiques du bien</h2>
                <table class=\"table table-striped\">
                    <tr>
                        <td>Surface</td>
                        <td>";
        // line 50
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["bien"]) || array_key_exists("bien", $context) ? $context["bien"] : (function () { throw new RuntimeError('Variable "bien" does not exist.', 50, $this->source); })()), "surface", [], "any", false, false, false, 50), "html", null, true);
        yield " m²</td>
                    </tr>
                    <tr>
                        <td>Nombre de pièces</td>
                        <td>";
        // line 54
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["bien"]) || array_key_exists("bien", $context) ? $context["bien"] : (function () { throw new RuntimeError('Variable "bien" does not exist.', 54, $this->source); })()), "nombrePieces", [], "any", false, false, false, 54), "html", null, true);
        yield "</td>
                    </tr>
                    <tr>
                        <td>Adresse</td>
                        <td>";
        // line 58
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["bien"]) || array_key_exists("bien", $context) ? $context["bien"] : (function () { throw new RuntimeError('Variable "bien" does not exist.', 58, $this->source); })()), "adresse", [], "any", false, false, false, 58), "html", null, true);
        yield ", ";
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["bien"]) || array_key_exists("bien", $context) ? $context["bien"] : (function () { throw new RuntimeError('Variable "bien" does not exist.', 58, $this->source); })()), "codePostal", [], "any", false, false, false, 58), "html", null, true);
        yield " ";
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["bien"]) || array_key_exists("bien", $context) ? $context["bien"] : (function () { throw new RuntimeError('Variable "bien" does not exist.', 58, $this->source); })()), "ville", [], "any", false, false, false, 58), "html", null, true);
        yield "</td>
                    </tr>
                    <tr>
                        <td>Publié le</td>
                        <td>";
        // line 62
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, (isset($context["bien"]) || array_key_exists("bien", $context) ? $context["bien"] : (function () { throw new RuntimeError('Variable "bien" does not exist.', 62, $this->source); })()), "datePublication", [], "any", false, false, false, 62), "d/m/Y"), "html", null, true);
        yield "</td>
                    </tr>
                    <tr>
                        <td>Statut</td>
                        <td>";
        // line 66
        if (CoreExtension::getAttribute($this->env, $this->source, (isset($context["bien"]) || array_key_exists("bien", $context) ? $context["bien"] : (function () { throw new RuntimeError('Variable "bien" does not exist.', 66, $this->source); })()), "vendu", [], "any", false, false, false, 66)) {
            yield "Vendu";
        } else {
            yield "Disponible";
        }
        yield "</td>
                    </tr>
                </table>
            </div>
            <div class=\"col-md-4\">
                <!-- Section pour d'autres informations ou spécialités du bien -->
                <h2>Spécialités du bien</h2>
            </div>
        </div>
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
        return "biens/show.html.twig";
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
        return array (  223 => 66,  216 => 62,  205 => 58,  198 => 54,  191 => 50,  179 => 41,  173 => 37,  168 => 35,  165 => 34,  158 => 30,  152 => 28,  150 => 27,  145 => 26,  142 => 25,  137 => 22,  131 => 19,  123 => 16,  119 => 15,  115 => 14,  106 => 10,  100 => 6,  87 => 5,  64 => 3,  41 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends 'base.html.twig' %}

{% block title %}{{ bien.titre }}{% endblock %}

{% block body %}
    <div class=\"container mt-5\">
        <div class=\"row\">
            <div class=\"col-md-8\">
                <!-- Affichage de l'image du bien -->
                <img src=\"{{ asset('uploads/biens/' ~ bien.slug ~ '.jpg') }}\" class=\"card-img-top\" alt=\"{{ bien.titre }}\" style=\"height: 400px; object-fit: cover; width: 100%;\" onerror=\"this.src='https://via.placeholder.com/600x400';\">
            </div>
            <div class=\"col-md-4\">
                <!-- Informations principales du bien : titre, surface, ville, prix -->
                <h1>{{ bien.titre }}</h1>
                <h2>{{ bien.surface }} m²</h2>
                <p>{{ bien.ville }} ({{ bien.codePostal }})</p>

                <div class=\"text-primary\" style=\"font-weight: bold;\">
                    {{ bien.prix | number_format(0, '', ' ') }} €
                </div>
                <!-- Lien pour contacter l'agence avec le sujet pré-rempli -->
                <a href=\"{{ path('contact', {'sujet': bien.titre}) }}\" class=\"btn btn-primary mt-2\">Contacter ImmoLille</a>

                {# Bouton Favori avec gestion de l'état  #}
                {% if app.user %}
                    <form method=\"post\" action=\"{{ path('biens.favori', {'id': bien.id}) }}\" class=\"mt-2\">
                        {% set isFavori = bien.favoris|filter(f => f.utilisateur.id == app.user.id)|length > 0 %}
                        <button type=\"submit\" class=\"btn {{ isFavori ? 'btn-danger' : 'btn-outline-danger' }}\">
                            <i class=\"fas fa-heart\"></i>
                            {{ isFavori ? 'Retirer des favoris' : 'Ajouter en favori' }}
                        </button>
                    </form>
                {% else %}
                    <!-- Message pour inviter l'utilisateur non connecté à se connecter -->
                    <p class=\"mt-2\"><a href=\"{{ path('login') }}\">Connectez-vous</a> pour ajouter ce bien en favori.</p>
                {% endif %}
            </div>
        </div>

        <!-- Description détaillée du bien -->
        <b>{{ bien.description }}</b>

        <div class=\"row\">
            <div class=\"col-md-8\">
                <!-- Tableau des caractéristiques du bien -->
                <h2>Caractéristiques du bien</h2>
                <table class=\"table table-striped\">
                    <tr>
                        <td>Surface</td>
                        <td>{{ bien.surface }} m²</td>
                    </tr>
                    <tr>
                        <td>Nombre de pièces</td>
                        <td>{{ bien.nombrePieces }}</td>
                    </tr>
                    <tr>
                        <td>Adresse</td>
                        <td>{{ bien.adresse }}, {{ bien.codePostal }} {{ bien.ville }}</td>
                    </tr>
                    <tr>
                        <td>Publié le</td>
                        <td>{{ bien.datePublication|date('d/m/Y') }}</td>
                    </tr>
                    <tr>
                        <td>Statut</td>
                        <td>{% if bien.vendu %}Vendu{% else %}Disponible{% endif %}</td>
                    </tr>
                </table>
            </div>
            <div class=\"col-md-4\">
                <!-- Section pour d'autres informations ou spécialités du bien -->
                <h2>Spécialités du bien</h2>
            </div>
        </div>
    </div>
{% endblock %}", "biens/show.html.twig", "C:\\laragon\\Developpement\\agence_immo\\templates\\biens\\show.html.twig");
    }
}
