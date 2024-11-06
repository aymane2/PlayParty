<?php

/**
 * This file has been auto-generated
 * by the Symfony Routing Component.
 */

return [
    false, // $matchHost
    [ // $staticRoutes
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
                .'|/rese(?'
                    .'|t\\-password/([^/]++)(*:35)'
                    .'|rvation/(?'
                        .'|details/([^/]++)(*:69)'
                        .'|cancel/([^/]++)(*:91)'
                    .')'
                .')'
                .'|/admin/(?'
                    .'|emails/([^/]++)(*:125)'
                    .'|reservations/([^/]++)/(?'
                        .'|edit(*:162)'
                        .'|delete(*:176)'
                        .'|valider(*:191)'
                        .'|annuler(*:206)'
                    .')'
                    .'|salles/([^/]++)/(?'
                        .'|edit(*:238)'
                        .'|delete(*:252)'
                    .')'
                    .'|utilisateurs/([^/]++)/delete(*:289)'
                .')'
                .'|/confirmation/([^/]++)(*:320)'
                .'|/salle/([^/]++)(?'
                    .'|(*:346)'
                    .'|/(?'
                        .'|reserver(*:366)'
                        .'|process_payment(*:389)'
                    .')'
                .')'
            .')/?$}sDu',
    ],
    [ // $dynamicRoutes
        35 => [[['_route' => 'reset_password_page', '_controller' => 'App\\Controller\\AccountauthController::resetPassword'], ['token'], null, null, false, true, null]],
        69 => [[['_route' => 'app_reservation_details', '_controller' => 'App\\Controller\\ReservationController::details'], ['id'], null, null, false, true, null]],
        91 => [[['_route' => 'app_reservation_cancel', '_controller' => 'App\\Controller\\ReservationController::cancel'], ['id'], null, null, false, true, null]],
        125 => [[['_route' => 'admin_emails_by_user', '_controller' => 'App\\Controller\\Admin\\AdminEmailController::listEmailsByUser'], ['userEmail'], null, null, false, true, null]],
        162 => [[['_route' => 'admin_reservation_edit', '_controller' => 'App\\Controller\\Admin\\AdminReservationController::editReservation'], ['id'], null, null, false, false, null]],
        176 => [[['_route' => 'admin_reservation_delete', '_controller' => 'App\\Controller\\Admin\\AdminReservationController::deleteReservation'], ['id'], ['POST' => 0], null, false, false, null]],
        191 => [[['_route' => 'admin_reservation_valider', '_controller' => 'App\\Controller\\Admin\\AdminReservationController::validerReservation'], ['id'], null, null, false, false, null]],
        206 => [[['_route' => 'admin_reservation_annuler', '_controller' => 'App\\Controller\\Admin\\AdminReservationController::annulerReservation'], ['id'], null, null, false, false, null]],
        238 => [[['_route' => 'admin_salle_edit', '_controller' => 'App\\Controller\\Admin\\AdminSalleController::editSalle'], ['id'], null, null, false, false, null]],
        252 => [[['_route' => 'admin_salle_delete', '_controller' => 'App\\Controller\\Admin\\AdminSalleController::deleteSalle'], ['id'], ['POST' => 0], null, false, false, null]],
        289 => [[['_route' => 'admin_utilisateur_delete', '_controller' => 'App\\Controller\\Admin\\AdminUserController::deleteUtilisateur'], ['id'], ['POST' => 0], null, false, false, null]],
        320 => [[['_route' => 'reservation_confirmation', '_controller' => 'App\\Controller\\ReservationController::confirmation'], ['id'], null, null, false, true, null]],
        346 => [[['_route' => 'app_salle', '_controller' => 'App\\Controller\\SalleController::viewSalle'], ['id'], null, null, false, true, null]],
        366 => [[['_route' => 'salle_reserver', '_controller' => 'App\\Controller\\SalleController::reserver'], ['id'], null, null, false, false, null]],
        389 => [
            [['_route' => 'process_payment', '_controller' => 'App\\Controller\\SalleController::processPayment'], ['id'], null, null, false, false, null],
            [null, null, null, null, false, false, 0],
        ],
    ],
    null, // $checkCondition
];
