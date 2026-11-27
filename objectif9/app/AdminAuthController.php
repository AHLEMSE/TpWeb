<?php



class AdminAuthController
{
    private AdminModel $admins;
    private AuthView $view;

    public function __construct(AdminModel $admins, AuthView $view)
    {
        $this->admins = $admins;
        $this->view   = $view;
    }

    // ---------------------------------------------------------------- Login
    public function login(): void
    {
        if (isset($_SESSION['admin_id'])) {          // déjà connecté
            $this->redirect('admin.php');
        }

        $error = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $admin = $this->admins->authenticate(
                $this->postString('username'),
                $this->postString('password', false)
            );

            if ($admin !== null) {
                session_regenerate_id(true);
                unset($_SESSION['user_id'], $_SESSION['user_name']);   // un seul rôle à la fois

                $_SESSION['admin_id']       = $admin['id'];
                $_SESSION['admin_username'] = $admin['username'];

                $this->redirect('admin.php');
            }

            usleep(500000);   // pause d'une demi-seconde : ralentit les essais en série
            $error = 'Incorrect username or password.';
        }

        $this->view->adminLogin(['error' => $error]);
    }

    // ---------------------------------------------------------------- Logout
    public function logout(): void
    {
        unset($_SESSION['admin_id'], $_SESSION['admin_username']);
        session_regenerate_id(true);

        $this->redirect('admin_login.php');
    }

    // ---------------------------------------------------------------- Outils internes

    // Lit un texte du formulaire, sans planter si la valeur est inattendue
    private function postString(string $key, bool $trim = true): string
    {
        $value = $_POST[$key] ?? '';
        if (!is_string($value)) {
            return '';
        }
        return $trim ? trim($value) : $value;
    }

    private function redirect(string $url): void
    {
        header('Location: ' . $url);
        exit;
    }
}