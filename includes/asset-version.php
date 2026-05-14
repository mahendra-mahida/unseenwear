<?php
if (!function_exists('bw_asset_version')) {
	function bw_asset_version($relativePath)
	{
		$absolutePath = dirname(__DIR__) . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $relativePath);
		if (is_file($absolutePath)) {
			return (string) filemtime($absolutePath);
		}

		return '1';
	}
}
