<?php
require 'config.php';

(new AdminAuthController(new AdminModel(), new AuthView()))->login();
