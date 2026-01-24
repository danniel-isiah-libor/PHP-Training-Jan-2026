<div>
    <label for="<?php echo $attribute['id']; ?>" class="block text-sm/6 font-medium text-gray-100"><?php echo $attribute['label']; ?></label>
    <div class="mt-2">
        <input id="<?php echo $attribute['id']; ?>" type="<?php echo $attribute['type']; ?>" name="<?php echo $attribute['id']; ?>" autocomplete="given-name" class="block w-full rounded-md bg-white/5 px-3 py-1.5 text-base text-white outline-1 -outline-offset-1 outline-white/10 placeholder:text-gray-500 focus:outline-2 focus:-outline-offset-2 focus:outline-indigo-500 sm:text-sm/6" />
    </div>

    <p>
        <?php
        if (isset($errors[$attribute['id']])) {
            echo '<span class="text-sm/6 text-red-500">' . $errors[$attribute['id']] . '</span>';
        }
        ?>
    </p>
</div>