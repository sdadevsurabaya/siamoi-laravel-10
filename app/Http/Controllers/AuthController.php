<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\URL;
use Carbon\Carbon;

use App\Models\User;
use App\Models\UserToken;
use App\Models\LogUserLogin;

class AuthController extends Controller
{
    public function __construct()
    {
        date_default_timezone_set('Asia/Jakarta');
    }

    /* =========================================================
     |  LOGIN PAGE (GET) — tidak auto-redirect pakai session('nik')
     |  Hanya redirect kalau benar-benar sudah Auth::check()
     * =======================================================*/
    public function showLogin()
    {
        if (Auth::check()) {
            return $this->redirectByRole(auth()->user());
        }
        return view('auth.login', ['title' => 'Login']);
    }

    /* =========================================================
     |  LOGIN ACTION (POST)
     * =======================================================*/
    public function login(Request $request)
    {
        $data = $request->validate([
            'nik'      => ['required','string'],
            'password' => ['required','string'],
        ]);

        $user = User::where('nik', $data['nik'])->first();

        if (! $user) {
            Session::flash('message', '<div class="alert alert-danger" role="alert">User is not registered!</div>');
            return back();
        }

        if ((int) $user->is_active !== 1) {
            Session::flash('message', '<div class="alert alert-danger" role="alert">This user has not been activated!</div>');
            return back();
        }

        if (! Hash::check($data['password'], $user->password)) {
            Session::flash('message', '<div class="alert alert-danger" role="alert">Wrong password!</div>');
            return back();
        }

        // Catat login
        LogUserLogin::create([
            'id_user'         => $user->id,
            'nama_user'       => $user->name,
            'user_login_time' => now()->format('Y-m-d H:i:s'),
            'user_logout_time'=> null,
        ]);

        // Login guard + set session yang dibutuhkan middleware segment (nik, role_id, dll)
        Auth::login($user);
        session([
            'email'   => $user->email,
            'role_id' => $user->role_id,
            'id'      => $user->id,
            'username'=> $user->name,
            'nik'     => $user->nik,
            'unit'    => $user->unit,
        ]);

        // Redirect ke halaman sesuai role (fallback ke user.index)
        return redirect()->intended(
            route($this->routeNameByRole((int)$user->role_id))
        );
    }

    /* =========================================================
     |  LOGOUT
     * =======================================================*/
    public function logout(Request $request)
    {
        if (Auth::check()) {
            $u = auth()->user();
            LogUserLogin::create([
                'id_user'          => $u->id,
                'nama_user'        => $u->name,
                'user_login_time'  => null,
                'user_logout_time' => now()->format('Y-m-d H:i:s'),
            ]);
        }

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        Session::flash('message', '<div class="alert alert-success" role="alert">You have been logout!</div>');
        return redirect()->route('auth.show');
    }

    /* =========================================================
     |  REGISTRATION / VERIFY / FORGOT / RESET / CHANGE
     |  (Tetap disediakan — tidak diubah banyak)
     * =======================================================*/
    public function registration(Request $request)
    {
        if ($request->isMethod('get')) {
            return view('auth.registration', ['title' => 'Registration']);
        }

        $data = $request->validate([
            'name'      => ['required','string'],
            'email'     => ['required','email','unique:user,email'],
            'password1' => ['required','string','min:3','same:password2'],
            'password2' => ['required','string','min:3','same:password1'],
        ], [
            'email.unique'  => 'This email has already registered!',
            'password1.min' => 'password too short!',
            'password1.same'=> 'password dont match!',
        ]);

        $user = User::create([
            'name'        => $data['name'],
            'email'       => $data['email'],
            'image'       => 'default.jpg',
            'password'    => Hash::make($data['password1']),
            'role_id'     => 2,
            'is_active'   => 0,
            'date_created'=> time(),
        ]);

        $token = base64_encode(random_bytes(32));
        UserToken::create([
            'email'        => $user->email,
            'token'        => $token,
            'date_created' => time(),
        ]);

        $this->sendEmail($user->email, $token, 'verify');

        Session::flash('message', '<div class="alert alert-success" role="alert">Congratulations! your account has been created, please activate your account soon.</div>');
        return redirect()->route('auth.show');
    }

    public function verify(Request $request)
    {
        $email = (string) $request->query('email');
        $token = (string) $request->query('token');

        $user = User::where('email', $email)->first();
        if (! $user) {
            Session::flash('message', '<div class="alert alert-danger" role="alert">Account activation failed, wrong email!</div>');
            return redirect()->route('auth.show');
        }

        $userToken = UserToken::where('token', $token)->first();
        if (! $userToken) {
            Session::flash('message', '<div class="alert alert-danger" role="alert">Account activation failed, wrong token!</div>');
            return redirect()->route('auth.show');
        }

        if (time() - (int)$userToken->date_created >= 60 * 60 * 24) {
            User::where('email', $email)->delete();
            UserToken::where('email', $email)->delete();
            Session::flash('message', '<div class="alert alert-danger" role="alert">Account activation failed, user token expired!</div>');
            return redirect()->route('auth.show');
        }

        $user->is_active = 1;
        $user->save();
        UserToken::where('email', $email)->delete();

        Session::flash('message', '<div class="alert alert-success" role="alert">'.$email.' Has been activated!. Please login.</div>');
        return redirect()->route('auth.show');
    }

    public function forgotPassword(Request $request)
    {
        if ($request->isMethod('get')) {
            return view('auth.forgot-password', ['title' => 'Forgot Password']);
        }

        $data = $request->validate(['email' => ['required','email']]);

        $user = User::where('email', $data['email'])->where('is_active', 1)->first();
        if (! $user) {
            Session::forget(['email','role_id']);
            Session::flash('message', '<div class="alert alert-danger" role="alert">Email is not registered or activated!</div>');
            return back();
        }

        $token = base64_encode(random_bytes(32));
        UserToken::create([
            'email'        => $data['email'],
            'token'        => $token,
            'date_created' => time(),
        ]);

        $this->sendEmail($data['email'], $token, 'forgot');

        Session::flash('message', '<div class="alert alert-success" role="alert">Please check your email to reset password!</div>');
        return back();
    }

    public function resetPassword(Request $request)
    {
        $email = (string) $request->query('email');
        $token = (string) $request->query('token');

        $user = User::where('email', $email)->first();
        if (! $user) {
            Session::flash('message', '<div class="alert alert-danger" role="alert">Reset password failed. Wrong email!</div>');
            return redirect()->route('auth.show');
        }

        $userToken = UserToken::where('token', $token)->first();
        if (! $userToken) {
            Session::flash('message', '<div class="alert alert-danger" role="alert">Reset password failed, wrong token!</div>');
            return redirect()->route('auth.show');
        }

        if (time() - (int)$userToken->date_created >= 60 * 60 * 24) {
            UserToken::where('email', $email)->delete();
            Session::flash('message', '<div class="alert alert-danger" role="alert">Reset password failed, user token expired!</div>');
            return redirect()->route('auth.show');
        }

        session(['reset_email' => $email]);
        Session::flash('message', '<div class="alert alert-success" role="alert">'.$email.' Has been request to reset password. Please update/change your password account!</div>');
        return redirect()->route('auth.changePassword');
    }

    public function changePassword(Request $request)
    {
        if (! session('reset_email')) {
            return redirect()->route('auth.show');
        }

        if ($request->isMethod('get')) {
            return view('auth.change-password', ['title' => 'Change Password']);
        }

        $data = $request->validate([
            'password1' => ['required','string','min:3','same:password2'],
            'password2' => ['required','string','min:3','same:password1'],
        ]);

        $email = session('reset_email');
        User::where('email', $email)->update([
            'password' => Hash::make($data['password1']),
        ]);

        UserToken::where('email', $email)->delete();
        Session::forget('reset_email');

        Session::flash('message', '<div class="alert alert-success" role="alert">Password has been changed. Please login!</div>');
        return redirect()->route('auth.show');
    }

    public function blocked()
    {
        return view('auth.blocked', ['title' => 'Access Blocked']);
    }

    /* =========================================================
     |  Helpers
     * =======================================================*/
    private function sendEmail(string $email, string $token, string $type): void
    {
        $subject = $type === 'verify' ? 'Account Verification' : 'Reset Password';
        $actionUrl = $type === 'verify'
            ? URL::to('auth/verify?email='.$email.'&token='.urlencode($token))
            : URL::to('auth/resetPassword?email='.$email.'&token='.urlencode($token));

        $html = view('emails.generic', [
            'title' => $subject,
            'body'  => $type === 'verify'
                ? 'Click this link to verify your account : <a href="'.$actionUrl.'">Activate</a>'
                : 'Click this link to reset your password : <a href="'.$actionUrl.'">Reset Password</a>',
        ])->render();

        Mail::send([], [], function ($message) use ($email, $subject, $html) {
            $message->to($email)->subject($subject)->setBody($html, 'text/html');
        });
    }

    private function routeNameByRole(int $roleId): string
    {
        // mapping role → named route
        return [
            1 => 'admin.index',
            9 => 'admin.index',
            2 => 'transaksi.aset',
            6 => 'audit.index',
            7 => 'trademark.merek_trademark',
            8 => 'trademark.homefront',
        ][$roleId] ?? 'user.index';
    }

    private function redirectByRole(User $user)
    {
        return redirect()->route($this->routeNameByRole((int)$user->role_id));
    }
}
