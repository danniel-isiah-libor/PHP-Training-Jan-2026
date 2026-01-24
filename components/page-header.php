<?php
// Extract page header configuration from associative array
$title = $pageHeader['title'] ?? 'Page Title';
$subtitle = $pageHeader['subtitle'] ?? '';
$showHeader = $pageHeader['show'] ?? true;
?>

<?php if ($showHeader): ?>
    <div class="grid grid-cols-12 gap-4">
        <div class="col-span-12">
            <h1 class="text-3xl font-bold text-gray-800"><?php echo $title; ?></h1>
            <?php if ($subtitle): ?>
                <p class="text-gray-600 mt-2"><?php echo $subtitle; ?></p>
            <?php endif; ?>
        </div>
    </div>
<?php endif; ?>