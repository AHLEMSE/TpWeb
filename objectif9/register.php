<?php
require 'config.php';

(new AuthController(new UserModel(), new AuthView()))->register();