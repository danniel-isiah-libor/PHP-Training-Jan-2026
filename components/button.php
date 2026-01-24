<?php
// Extract button attributes from associative array
$text = $button['text'] ?? 'Submit';
$type = $button['type'] ?? 'submit';
$action = $button['action'] ?? '';
$colSpan = $button['colSpan'] ?? 'col-span-12';
$class = $button['class'] ?? 'w-full bg-blue-500 text-white py-3 px-6 rounded-md hover:bg-blue-600 transition-colors font-medium';
?>

<div class="<?php echo $colSpan; ?>">
    <button
        type="<?php echo $type; ?>"
        <?php if ($action): ?>formaction="<?php echo $action; ?>" <?php endif; ?>
        class="<?php echo $class; ?>">
        <?php echo $text; ?>
    </button>
</div>