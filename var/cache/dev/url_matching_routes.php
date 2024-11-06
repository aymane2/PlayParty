<?php

/**
 * This file has been auto-generated
 * by the Symfony Routing Component.
 */

return [
    false, // $matchHost
    [ // $staticRoutes
        '/_profiler' => [[['_route' => '_profiler_home', '_controller' => 'web_profiler.controller.profiler::homeAction'], null, null, null, true, false, null]],
        '/_profiler/search' => [[['_route' => '_profiler_search', '_controller' => 'web_profiler.controller.profiler::searchAction'], null, null, null, false, false, null]],
        '/_profiler/search_bar' => [[['_route' => '_profiler_search_bar', '_controller' => 'web_profiler.controller.profiler::searchBarAction'], null, null, null, false, false, null]],
        '/_profiler/phpinfo' => [[['_route' => '_profiler_phpinfo', '_controller' => 'web_profiler.controller.profiler::phpinfoAction'], null, null, null, false, false, null]],
        '/_profiler/xdebug' => [[['_route' => '_profiler_xdebug', '_controller' => 'web_profiler.controller.profiler::xdebugAction'], null, null, null, false, false, null]],
        '/_profiler/open' => [[['_route' => '_profiler_open_file', '_controller' => 'web_profiler.controller.profiler::openAction'], null, null, null, false, false, null]],
        '/login' => [[['_route' => 'login_page', '_controller' => 'App\\Controller\\AccountauthController::login'], null, null, null, false, false, null]],
        '/forget_password' => [[['_route' => 'forget_password_page', '_controller' => 'App\\Controller\\AccountauthController::requestResetPassword'], null, null, null, false, false, null]],
        '/logout' => [[['_route' => 'app_logout', '_controller' => 'App\\Controller\\AccountauthController::logout'], null, null, null, false, false, null]],
        '/admin' => [[['_route' => 'admin_dashboard', '_controller' => 'App\\Controller\\Admin\\AdminDashboardController::dashboard'], null, null, null, true, false, null]],
        '/admin/disponibilites' => [[['_route' => 'admin_disponibilites', '_controller' => 'App\\Controller\\Admin\\AdminDisponibiliteController::index'], null, null, null, true, false, null]],
        '/admin/emails' => [[['_route' => 'admin_emails', '_controller' => 'App\\Controller\\Admin\\AdminEmailController::listEmails'], null, null, null, true, false, null]],
        '/admin/emails/admin/test-mongodb' => [[['_route' => 'admin_test_mongodb', '_controller' => 'App\\Controller\\Admin\\AdminEmailController::testMongoDB'], null, null, null, false, false, null]],
        '/admin/reservations' => [[['_route' => 'admin_reservations', '_controller' => 'App\\Controller\\Admin\\AdminReservationController::index'], null, null, null, true, false, null]],
        '/admin/salles' => [[['_route' => 'admin_salles', '_controller' => 'App\\Controller\\Admin\\AdminSalleController::index'], null, null, null, true, false, null]],
        '/admin/salles/nouvelle' => [[['_route' => 'admin_salle_nouvelle', '_controller' => 'App\\Controller\\Admin\\AdminSalleController::nouvelleSalle'], null, null, null, false, false, null]],
        '/admin/utilisateurs' => [[['_route' => 'admin_utilisateurs', '_controller' => 'App\\Controller\\Admin\\AdminUserController::index'], null, null, null, true, false, null]],
        '/contact' => [[['_route' => 'app_contact', '_controller' => 'App\\Controller\\ContactController::contact'], null, null, null, false, false, null]],
        '/home' => [[['_route' => 'home_page', '_controller' => 'App\\Controller\\HomeController::index'], null, null, null, false, false, null]],
        '/salles/recherche' => [[['_route' => 'salle_recherche', '_controller' => 'App\\Controller\\HomeController::rechercheSalle'], null, null, null, false, false, null]],
        '/profile' => [[['_route' => 'profile_page', '_controller' => 'App\\Controller\\ProfileController::editProfile'], null, null, null, false, false, null]],
        '/admin/profile' => [[['_route' => 'admin_profile', '_controller' => 'App\\Controller\\ProfileController::editAdminProfile'], null, null, null, false, false, null]],
        '/register' => [[['_route' => 'register_page', '_controller' => 'App\\Controller\\RegistrationController::register'], null, null, null, false, false, null]],
        '/verify/email' => [[['_route' => 'app_verify_email', '_controller' => 'App\\Controller\\RegistrationController::verifyUserEmail'], null, null, null, false, false, null]],
        '/payment/success' => [[['_route' => 'payment_success', '_controller' => 'App\\Controller\\ReservationController::paymentSuccess'], null, null, null, false, false, null]],
        '/payment/cancel' => [[['_route' => 'payment_cancel', '_controller' => 'App\\Controller\\ReservationController::paymentCancel'], null, null, null, false, false, null]],
        '/profile/reservations' => [[['_route' => 'app_profile_reservations', '_controller' => 'App\\Controller\\ReservationController::userReservations'], null, null, null, false, false, null]],
        '/salles' => [[['_route' => 'app_salles', '_controller' => 'App\\Controller\\SalleController::listSalles'], null, null, null, false, false, null]],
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
                .'|/rese(?'
                    .'|t\\-password/([^/]++)(*:230)'
                    .'|rvation/(?'
                        .'|details/([^/]++)(*:265)'
                        .'|cancel/([^/]++)(*:288)'
                    .')'
                .')'
                .'|/admin/(?'
                    .'|emails/([^/]++)(*:323)'
                    .'|reservations/([^/]++)/(?'
                        .'|edit(*:360)'
                        .'|delete(*:374)'
                        .'|valider(*:389)'
                        .'|annuler(*:404)'
                    .')'
                    .'|salles/([^/]++)/(?'
                        .'|edit(*:436)'
                        .'|delete(*:450)'
                    .')'
                    .'|utilisateurs/([^/]++)/delete(*:487)'
                .')'
                .'|/confirmation/([^/]++)(*:518)'
                .'|/salle/([^/]++)(?'
                    .'|(*:544)'
                    .'|/(?'
                        .'|reserver(*:564)'
                        .'|process_payment(*:587)'
                    .')'
                .')'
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
        230 => [[['_route' => 'reset_password_page', '_controller' => 'App\\Controller\\AccountauthController::resetPassword'], ['token'], null, null, false, true, null]],
        265 => [[['_route' => 'app_reservation_details', '_controller' => 'App\\Controller\\ReservationController::details'], ['id'], null, null, false, true, null]],
        288 => [[['_route' => 'app_reservation_cancel', '_controller' => 'App\\Controller\\ReservationController::cancel'], ['id'], null, null, false, true, null]],
        323 => [[['_route' => 'admin_emails_by_user', '_controller' => 'App\\Controller\\Admin\\AdminEmailController::listEmailsByUser'], ['userEmail'], null, null, false, true, null]],
        360 => [[['_route' => 'admin_reservation_edit', '_controller' => 'App\\Controller\\Admin\\AdminReservationController::editReservation'], ['id'], null, null, false, false, null]],
        374 => [[['_route' => 'admin_reservation_delete', '_controller' => 'App\\Controller\\Admin\\AdminReservationController::deleteReservation'], ['id'], ['POST' => 0], null, false, false, null]],
        389 => [[['_route' => 'admin_reservation_valider', '_controller' => 'App\\Controller\\Admin\\AdminReservationController::validerReservation'], ['id'], null, null, false, false, null]],
        404 => [[['_route' => 'admin_reservation_annuler', '_controller' => 'App\\Controller\\Admin\\AdminReservationController::annulerReservation'], ['id'], null, null, false, false, null]],
        436 => [[['_route' => 'admin_salle_edit', '_controller' => 'App\\Controller\\Admin\\AdminSalleController::editSalle'], ['id'], null, null, false, false, null]],
        450 => [[['_route' => 'admin_salle_delete', '_controller' => 'App\\Controller\\Admin\\AdminSalleController::deleteSalle'], ['id'], ['POST' => 0], null, false, false, null]],
        487 => [[['_route' => 'admin_utilisateur_delete', '_controller' => 'App\\Controller\\Admin\\AdminUserController::deleteUtilisateur'], ['id'], ['POST' => 0], null, false, false, null]],
        518 => [[['_route' => 'reservation_confirmation', '_controller' => 'App\\Controller\\ReservationController::confirmation'], ['id'], null, null, false, true, null]],
        544 => [[['_route' => 'app_salle', '_controller' => 'App\\Controller\\SalleController::viewSalle'], ['id'], null, null, false, true, null]],
        564 => [[['_route' => 'salle_reserver', '_controller' => 'App\\Controller\\SalleController::reserver'], ['id'], null, null, false, false, null]],
        587 => [
            [['_route' => 'process_payment', '_controller' => 'App\\Controller\\SalleController::processPayment'], ['id'], null, null, false, false, null],
            [null, null, null, null, false, false, 0],
        ],
    ],
    null, // $checkCondition
];
