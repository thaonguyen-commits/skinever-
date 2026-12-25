<?php
declare(strict_types=1);
require __DIR__.'/config/app.php';
require __DIR__.'/core/Database.php';
require __DIR__.'/core/Helper.php';
require __DIR__.'/core/Auth.php';
foreach (glob(__DIR__.'/controllers/*.php') as $file) require $file;

$route = $_GET['r'] ?? 'home';

try {
    $app   = new AppController();
    $auth  = new AuthController();
    $user  = new UserController();
    $admin = new AdminController();

    $getRoutes = [
        'home'            => fn() => $app->home(),
        'about'           => fn() => $app->about(),
        'beauty'          => fn() => $app->beauty(),
        'product'         => fn() => $app->product(),
        'knowledge'       => fn() => $app->knowledge(),
        'article'         => fn() => $app->article(),
        'ingredients'     => fn() => $app->ingredients(),
        'login'           => fn() => $auth->form('login'),
        'register'        => fn() => $auth->form('register'),
        'forgot-password' => fn() => $auth->forgot_form(),
        'reset-password'  => fn() => $auth->reset_form(),
        'dashboard'       => fn() => $user->dashboard(),
        'cosmetics'       => fn() => $user->cosmetics(),
        'survey'          => fn() => $user->survey(),
        'skin-result'     => fn() => $user->result(),
        'skin-survey-review' => fn() => $user->review_survey(),
        'skin-history'    => fn() => $user->skin_history(),
        'skin-journal'    => fn() => $user->skin_journal(),
        'skin-journal-image' => fn() => $user->skin_journal_image(),
        'routines'        => fn() => $user->routines(),
        'notifications'   => fn() => $user->notifications(),
        'settings'        => fn() => $user->settings(),
        'favorites'       => fn() => $user->favorites(),
        'admin'           => fn() => $admin->dashboard(),
        'admin-records'   => fn() => $admin->records(),
        'admin-skin-questions' => fn() => $admin->skin_questions(),
    ];

    $postRoutes = [
        'login'                   => fn() => $auth->post('login'),
        'register'                => fn() => $auth->post('register'),
        'logout'                  => fn() => $auth->logout(),
        'forgot-submit'           => fn() => $auth->request_reset(),
        'reset-submit'            => fn() => $auth->reset_password(),
        'favorite-toggle'         => fn() => $user->toggle_favorite(),
        'cosmetic-save'           => fn() => $user->save_cosmetic(),
        'cosmetic-delete'         => fn() => $user->delete_cosmetic(),
        'survey-save'             => fn() => $user->save_survey(),
        'skin-survey-update'      => fn() => $user->update_survey(),
       'skin-journal-save'       => fn() => $user->save_skin_journal(),
        'skin-journal-delete'     => fn() => $user->delete_skin_journal(),
        'skin-data-delete'       => fn() => $user->delete_skin_data(),
        'routine-save'            => fn() => $user->save_routine(),
        'skin-routine-generate'   => fn() => $user->generate_skin_routine(),
        'routine-complete'        => fn() => $user->complete_step(),
        'routine-delete'          => fn() => $user->delete_routine(),
        'notification-read'       => fn() => $user->mark_notification(),
        'settings-save'           => fn() => $user->update_settings(),
        'password-save'           => fn() => $user->change_password(),
        'reminders-save'          => fn() => $user->save_reminder_settings(),
        'account-delete'          => fn() => $user->delete_account(),
        'feedback'                => fn() => $user->feedback(),
        'admin-user-save'         => fn() => $admin->save_user(),
        'admin-category-save'     => fn() => $admin->save_category(),
        'admin-feedback-save'     => fn() => $admin->save_feedback_status(),
        'admin-notification-send' => fn() => $admin->send_notification(),
        'article-save'            => fn() => $admin->save_article(),
        'admin-skin-question-save' => fn() => $admin->save_skin_question(),
        'admin-skin-rule-save'     => fn() => $admin->save_skin_rule(),
        'admin-skin-rule-delete'   => fn() => $admin->delete_skin_rule(),
        'ingredient-save'         => fn() => $admin->save_ingredient(),
        'beauty-save'             => fn() => $admin->save_beauty_product(),
        'record-delete'           => fn() => $admin->delete_record(),
        'password-reset-admin'    => fn() => $admin->reset_password(),
    ];

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if (!isset($postRoutes[$route])) {
            http_response_code(404);
            $result = ['title' => 'Không tìm thấy trang', 'view' => 'errors/404', 'data' => []];
        } else {
            $result = $postRoutes[$route]();
        }
    } else {
        $result = isset($getRoutes[$route])
            ? $getRoutes[$route]()
            : (function () {
                http_response_code(404);
                return ['title' => 'Không tìm thấy trang', 'view' => 'errors/404', 'data' => []];
            })();
    }
} catch (Throwable $ex) {
    http_response_code(500);
    if (APP_DEBUG) error_log((string)$ex);
    $result = ['title' => 'Dịch vụ tạm thời không khả dụng', 'view' => 'errors/500', 'data' => []];
}

$title = page_title($result['title']);
extract($result['data'], EXTR_SKIP);
$view = __DIR__.'/views/'.$result['view'].'.php';

require __DIR__.'/views/layouts/header.php';
if (is_file($view)) require $view;
else require __DIR__.'/views/errors/404.php';
require __DIR__.'/views/layouts/footer.php';



