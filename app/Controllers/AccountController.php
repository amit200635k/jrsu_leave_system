<?php
namespace App\Controllers;
use App\Core\Auth; use App\Core\Security; use App\Core\Csrf; use App\Services\AuthService;
class AccountController {
 public function password(): void { Auth::requireLogin(); view('account/password'); }
 public function updatePassword(): void { Auth::requireLogin(); Csrf::check(); $r=AuthService::changePassword(Auth::currentUser()['id'], $_POST['old_password']??'', $_POST['new_password']??''); $_SESSION[$r['success']?'success':'error']=$r['message']; redirect(APP_URL.'account/password'); }
}
