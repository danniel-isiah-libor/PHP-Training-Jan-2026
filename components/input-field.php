<?php
// Extract attributes from associative array
$label = $field['label'] ?? 'Field';
$type = $field['type'] ?? 'text';
$name = $field['name'] ?? $field['id'] ?? '';
$id = $field['id'] ?? $name;
$colSpan = $field['colSpan'] ?? 'col-span-12 md:col-span-6';
$required = $field['required'] ?? false;
$placeholder = $field['placeholder'] ?? '';
$value = $field['value'] ?? '';
?>

<div class="<?php echo $colSpan; ?>">
    <label for="<?php echo $id; ?>" class="block mb-2 font-medium">
        <?php echo $label; ?>
        <?php if ($required): ?>
            <span class="text-red-500">*</span>
        <?php endif; ?>
    </label>
    <input
        type="<?php echo $type; ?>"
        name="<?php echo $name; ?>"
        id="<?php echo $id; ?>"
        <?php if ($required): ?>required<?php endif; ?>
        <?php if ($placeholder): ?>placeholder="<?php echo $placeholder; ?>" <?php endif; ?>
        <?php if ($value): ?>value="<?php echo $value; ?>" <?php endif; ?>
        class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
</div>