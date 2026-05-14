<?php
$currentPage = basename($_SERVER['PHP_SELF']);
include_once __DIR__ . '/asset-version.php';
?>
<script src="js/jquery-3.2.1.min.js?v=<?php echo bw_asset_version('js/jquery-3.2.1.min.js'); ?>"></script>
<script src="js/popper.min.js?v=<?php echo bw_asset_version('js/popper.min.js'); ?>"></script>
<script src="js/bootstrap.min.js?v=<?php echo bw_asset_version('js/bootstrap.min.js'); ?>"></script>
<?php if ($currentPage === 'contact.php'): ?>
<script src="js/form-validator.min.js?v=<?php echo bw_asset_version('js/form-validator.min.js'); ?>"></script>
<script src="js/contact-form-script.js?v=<?php echo bw_asset_version('js/contact-form-script.js'); ?>"></script>
<?php endif; ?>
<script src="js/custom.js?v=<?php echo bw_asset_version('js/custom.js'); ?>"></script>
<script>
function hidePageLoader() {
	var pageLoader = document.getElementById('page-loader');
	if (!pageLoader || pageLoader.classList.contains('is-hidden')) {
		return;
	}
	pageLoader.classList.add('is-hidden');
	window.setTimeout(function () {
		if (pageLoader && pageLoader.parentNode) {
			pageLoader.parentNode.removeChild(pageLoader);
		}
	}, 460);
}
window.addEventListener('load', hidePageLoader);
window.setTimeout(hidePageLoader, 2500);
</script>