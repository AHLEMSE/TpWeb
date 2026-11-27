<?php




class AuthController
{
    private const ALLOWED_DOMAIN = 'esi.dz';   

    private UserModel $users;
    private AuthView $view;

    public function __construct(UserModel $users, AuthView $view)
    {
        $this->users = $users;
        $this->view  = $view;
    }

    
    public function login(): void
    {
        $error = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $user = $this->users->authenticate(
                $this->postEmail(),
                $this->postString('password', false)
            );

            if ($user === null) {
              
                $error = 'Incorrect email or password.';
            } elseif ($user['is_blocked']) {
                $error = 'This account has been suspended. Please contact the administrator.';
            } else {
                $this->openSession($user);
                $this->redirect($this->nextPage());
            }
        }

        $this->view->login([
            'error'      => $error,
            'registered' => isset($_GET['registered']),
            'mustLogin'  => ($_GET['next'] ?? '') === 'proposal.php',
        ]);
    }

    
    public function logout(): void
    {
        unset($_SESSION['user_id'], $_SESSION['user_name']);
        session_regenerate_id(true);

        $this->redirect('index.php');
    }

    
    public function register(): void
    {
        $errors = [];
        $name   = '';
        $email  = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name     = $this->postString('name');
            $email    = $this->postEmail();
            $password = $this->postString('password', false);
            $confirm  = $this->postString('confirm', false);

            if ($name === '') {
                $errors[] = 'Please enter your full name.';
            }
            if (!$this->isEsiEmail($email)) {
                $errors[] = 'Only ESI email addresses (@' . self::ALLOWED_DOMAIN . ') are accepted.';
            }
            if (strlen($password) < 8) {
                $errors[] = 'The password must contain at least 8 characters.';
            }
            if ($password !== $confirm) {
                $errors[] = 'The two passwords do not match.';
            }

            if (!$errors) {
                if ($this->users->emailExists($email)) {
                    $errors[] = 'An account already exists with this email.';
                } else {
                    $this->users->create($name, $email, $password);
                    $this->redirect('login.php?registered=1');
                }
            }
        }

        $this->view->register([
            'errors'        => $errors,
            'name'          => $name,
            'email'         => $email,
            'allowedDomain' => self::ALLOWED_DOMAIN,
        ]);
    }

    // ---------------------------------------------------------------- Outils internes

        private function openSession(array $user): void
    {
        session_regenerate_id(true);
        unset($_SESSION['admin_id'], $_SESSION['admin_username']);   // un seul rôle à la fois

        $_SESSION['user_id']   = $user['id'];
        $_SESSION['user_name'] = $user['full_name'];
    }

    // Page demandée avant la connexion (liste blanche : une seule page autorisée)
    private function nextPage(): string
    {
        return (($_GET['next'] ?? '') === 'proposal.php') ? 'proposal.php' : 'index.php';
    }

    private function isEsiEmail(string $email): bool
    {
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return false;
        }
        $domain = strtolower(substr(strrchr($email, '@'), 1));

        return $domain === self::ALLOWED_DOMAIN;
    }

   
    private function postString(string $key, bool $trim = true): string
    {
        $value = $_POST[$key] ?? '';
        if (!is_string($value)) {
            return '';
        }
        return $trim ? trim($value) : $value;
    }

    private function postEmail(): string
    {
        return strtolower($this->postString('email'));
    }

    private function redirect(string $url): void
    {
        header('Location: ' . $url);
        exit;
    }
}