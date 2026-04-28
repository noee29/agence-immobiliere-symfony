<?php

/**
 * This file has been auto-generated
 * by the Symfony Routing Component.
 */

return [
    false, // $matchHost
    [ // $staticRoutes
        '/_wdt/styles' => [[['_route' => '_wdt_stylesheet', '_controller' => 'web_profiler.controller.profiler::toolbarStylesheetAction'], null, null, null, false, false, null]],
        '/_profiler' => [[['_route' => '_profiler_home', '_controller' => 'web_profiler.controller.profiler::homeAction'], null, null, null, true, false, null]],
        '/_profiler/search' => [[['_route' => '_profiler_search', '_controller' => 'web_profiler.controller.profiler::searchAction'], null, null, null, false, false, null]],
        '/_profiler/search_bar' => [[['_route' => '_profiler_search_bar', '_controller' => 'web_profiler.controller.profiler::searchBarAction'], null, null, null, false, false, null]],
        '/_profiler/phpinfo' => [[['_route' => '_profiler_phpinfo', '_controller' => 'web_profiler.controller.profiler::phpinfoAction'], null, null, null, false, false, null]],
        '/_profiler/xdebug' => [[['_route' => '_profiler_xdebug', '_controller' => 'web_profiler.controller.profiler::xdebugAction'], null, null, null, false, false, null]],
        '/_profiler/open' => [[['_route' => '_profiler_open_file', '_controller' => 'web_profiler.controller.profiler::openAction'], null, null, null, false, false, null]],
        '/admin' => [
            [['_route' => 'admin_biens_index', '_controller' => 'App\\Controller\\AdminBiensController::index'], null, null, null, false, false, null],
            [['_route' => 'admin', '_controller' => 'App\\Controller\\SecurityController::admin'], null, null, null, false, false, null],
        ],
        '/admin/ajouter' => [[['_route' => 'admin_ajouter_biens', '_controller' => 'App\\Controller\\AdminBiensController::ajouter'], null, null, null, false, false, null]],
        '/admin/utilisateurs' => [[['_route' => 'admin_utilisateurs_index', '_controller' => 'App\\Controller\\AdminUtilisateurController::index'], null, ['GET' => 0], null, true, false, null]],
        '/contact' => [[['_route' => 'contact', '_controller' => 'App\\Controller\\ContactController::index'], null, null, null, false, false, null]],
        '/login' => [[['_route' => 'login', '_controller' => 'App\\Controller\\SecurityController::login'], null, null, null, false, false, null]],
        '/register' => [[['_route' => 'register', '_controller' => 'App\\Controller\\SecurityController::register'], null, null, null, false, false, null]],
        '/logout' => [[['_route' => 'app_logout', '_controller' => 'App\\Controller\\SecurityController::logout'], null, null, null, false, false, null]],
        '/mon-compte' => [[['_route' => 'mon_compte', '_controller' => 'App\\Controller\\UserController::monCompte'], null, null, null, false, false, null]],
        '/home' => [[['_route' => 'home', '_controller' => 'App\\Controller\\HomeController::index'], null, null, null, false, false, null]],
        '/biens' => [[['_route' => 'biens', '_controller' => 'App\\Controller\\BiensController::index'], null, null, null, false, false, null]],
    ],
    [ // $regexpList
        0 => '{^(?'
                .'|/_(?'
                    .'|error/(\\d+)(?:\\.([^/]++))?(*:38)'
                    .'|wdt/([^/]++)(*:57)'
                    .'|profiler/(?'
                        .'|font/([^/\\.]++)\\.woff2(*:98)'
                        .'|([^/]++)(?'
                            .'|/(?'
                                .'|search/results(*:134)'
                                .'|router(*:148)'
                                .'|exception(?'
                                    .'|(*:168)'
                                    .'|\\.css(*:181)'
                                .')'
                            .')'
                            .'|(*:191)'
                        .')'
                    .')'
                .')'
                .'|/admin/(?'
                    .'|biens/([^/]++)(?'
                        .'|(*:229)'
                        .'|/supprimer(*:247)'
                    .')'
                    .'|utilisateurs/([^/]++)/(?'
                        .'|modifier(*:289)'
                        .'|supprimer(*:306)'
                    .')'
                .')'
                .'|/biens/(?'
                    .'|([^/\\-]++)\\-([^/]++)(*:346)'
                    .'|([^/]++)/favori(*:369)'
                .')'
                .'|/mon\\-compte/favori/([^/]++)/supprimer(*:416)'
            .')/?$}sDu',
    ],
    [ // $dynamicRoutes
        38 => [[['_route' => '_preview_error', '_controller' => 'error_controller::preview', '_format' => 'html'], ['code', '_format'], null, null, false, true, null]],
        57 => [[['_route' => '_wdt', '_controller' => 'web_profiler.controller.profiler::toolbarAction'], ['token'], null, null, false, true, null]],
        98 => [[['_route' => '_profiler_font', '_controller' => 'web_profiler.controller.profiler::fontAction'], ['fontName'], null, null, false, false, null]],
        134 => [[['_route' => '_profiler_search_results', '_controller' => 'web_profiler.controller.profiler::searchResultsAction'], ['token'], null, null, false, false, null]],
        148 => [[['_route' => '_profiler_router', '_controller' => 'web_profiler.controller.router::panelAction'], ['token'], null, null, false, false, null]],
        168 => [[['_route' => '_profiler_exception', '_controller' => 'web_profiler.controller.exception_panel::body'], ['token'], null, null, false, false, null]],
        181 => [[['_route' => '_profiler_exception_css', '_controller' => 'web_profiler.controller.exception_panel::stylesheet'], ['token'], null, null, false, false, null]],
        191 => [[['_route' => '_profiler', '_controller' => 'web_profiler.controller.profiler::panelAction'], ['token'], null, null, false, true, null]],
        229 => [[['_route' => 'admin_modifier_biens', '_controller' => 'App\\Controller\\AdminBiensController::modifier'], ['id'], ['GET' => 0, 'POST' => 1], null, false, true, null]],
        247 => [[['_route' => 'admin_supprimer_biens', '_controller' => 'App\\Controller\\AdminBiensController::supprimer'], ['id'], ['POST' => 0], null, false, false, null]],
        289 => [[['_route' => 'admin_utilisateurs_modifier', '_controller' => 'App\\Controller\\AdminUtilisateurController::modifier'], ['id'], ['GET' => 0, 'POST' => 1], null, false, false, null]],
        306 => [[['_route' => 'admin_utilisateurs_supprimer', '_controller' => 'App\\Controller\\AdminUtilisateurController::supprimer'], ['id'], ['POST' => 0], null, false, false, null]],
        346 => [[['_route' => 'biens.show', '_controller' => 'App\\Controller\\BiensController::show'], ['slug', 'id'], null, null, false, true, null]],
        369 => [[['_route' => 'biens.favori', '_controller' => 'App\\Controller\\BiensController::toggleFavori'], ['id'], ['POST' => 0], null, false, false, null]],
        416 => [
            [['_route' => 'mon_compte_supprimer_favori', '_controller' => 'App\\Controller\\UserController::supprimerFavori'], ['id'], ['POST' => 0], null, false, false, null],
            [null, null, null, null, false, false, 0],
        ],
    ],
    null, // $checkCondition
];
