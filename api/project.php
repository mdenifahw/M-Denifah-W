<?php
declare(strict_types=1);

// Serverless entrypoint for Vercel -> delegates directly to root project.php
chdir(dirname(__DIR__));
require dirname(__DIR__) . '/project.php';
