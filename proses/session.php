<?php
require_once __DIR__ . '/../app/bootstrap.php';

(new Session())->requireAuthenticated();
