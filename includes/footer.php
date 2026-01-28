</div>
<?php
// Calculate relative path to assets from current page location
$scriptPath = $_SERVER['SCRIPT_NAME'];
$dirPath = dirname($scriptPath);
// Count directory depth (number of / separators, excluding leading /)
$depth = $dirPath === '/' || $dirPath === '\\' ? 0 : substr_count(trim($dirPath, '/'), '/') + 1;
$jsPath = ($depth > 0 ? str_repeat('../', $depth) : '') . 'assets/js/main.js';
?>
<script src="<?= $jsPath ?>"></script>
</body>
</html>
