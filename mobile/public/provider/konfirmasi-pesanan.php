<?php
require_once __DIR__ . '/../../app/layout.php';
require_once __DIR__ . '/../../app/provider_pages.php';
require_role('provider');
provider_page('konfirmasi-pesanan');
