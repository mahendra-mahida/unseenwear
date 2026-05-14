<?php include_once __DIR__ . '/asset-version.php'; ?>

<script>
(function () {
	try {
		var storedTheme = localStorage.getItem('bwTheme');
		var root = document.documentElement;
		if (storedTheme === 'bw-dark' || storedTheme === 'dark') {
			root.setAttribute('data-theme', 'dark');
			root.style.colorScheme = 'dark';
		} else {
			root.removeAttribute('data-theme');
			root.style.colorScheme = 'light';
		}
	} catch (error) {}
}());
</script>
<link rel="stylesheet" href="css/bootstrap.min.css?v=<?php echo bw_asset_version('css/bootstrap.min.css'); ?>">
<link rel="stylesheet" href="css/apple-ui.css?v=<?php echo bw_asset_version('css/apple-ui.css'); ?>">
<link rel="stylesheet" href="css/mobile-responsive.css?v=<?php echo bw_asset_version('css/mobile-responsive.css'); ?>">
<link rel="stylesheet" href="css/ui-polish.css?v=<?php echo bw_asset_version('css/ui-polish.css'); ?>">
<link rel="stylesheet" href="css/dark-theme.css?v=<?php echo bw_asset_version('css/dark-theme.css'); ?>">